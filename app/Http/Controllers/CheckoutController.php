<?php

namespace App\Http\Controllers;

use App\Support\BillingForm;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;

class CheckoutController extends Controller
{
    private const PAYMENT_METHODS = ['cod', 'bank', 'mbanking'];

    public function show(Request $request): View
    {
        $user = $request->user();

        $items = DB::table('cart')
            ->where('user_id', $user->id)
            ->orderBy('id')
            ->get(['id', 'image', 'product_name', 'product_size', 'quantity', 'price', 'subtotal']);

        return view('checkout', [
            'items' => $items,
            'total' => $items->sum(fn ($item) => (float) $item->subtotal),
            'defaults' => BillingForm::defaults($user) + ['payment_method' => 'cod'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = BillingForm::validator($request->all(), $this->extraRules(), $this->extraMessages());

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $user = $request->user();
        $fullName = BillingForm::fullName($data);

        // The order ships to the billing address unless a different one was given
        $ship = $request->boolean('ship_different')
            ? ['address' => $data['ship_address'], 'city' => $data['ship_city'], 'province' => $data['ship_province'], 'postal_code' => $data['ship_postal_code']]
            : ['address' => $data['address'], 'city' => $data['city'], 'province' => $data['province'], 'postal_code' => $data['postal_code']];

        try {
            $code = DB::transaction(fn () => $this->placeOrders($user->id, $data, $ship, $fullName));
        } catch (RuntimeException) {
            // Expected: empty cart or not enough stock
            return back()->withInput()->withErrors(['cart' => 'Pesanan belum bisa dibuat: stok ada yang tidak cukup atau keranjang kosong. Periksa keranjangmu lalu coba lagi.']);
        }

        return redirect()->route('order.success', ['code' => $code]);
    }

    public function success(Request $request): View|RedirectResponse
    {
        $code = $request->query('code');
        if (! is_string($code) || $code === '') {
            return redirect()->route('shop');
        }

        // Only the owner of the order can see it
        $summary = DB::table('orders')
            ->where('order_code', $code)
            ->where('user_id', $request->user()->id)
            ->groupBy('order_code')
            ->selectRaw('SUM(subtotal) AS amount, MIN(name) AS sender, MIN(payment_method) AS payment_method, MIN(status) AS status, MIN(created_at) AS created_at')
            ->first();

        if (! $summary) {
            return redirect()->route('shop');
        }

        return view('order-success', [
            'code' => $code,
            'summary' => $summary,
            'method' => ['cod' => 'Cash On Delivery', 'bank' => 'Bank', 'mbanking' => 'MBanking'][$summary->payment_method] ?? $summary->payment_method,
            'status' => ['process' => 'Process'][$summary->status] ?? ucfirst($summary->status),
            'paidAt' => Carbon::parse($summary->created_at)->format('M j, Y, H:i:s'),
        ]);
    }

    /**
     * Creates one order row per cart item, reduces stock, and empties the cart.
     * Runs inside a transaction: if any item is short of stock, nothing is saved.
     */
    private function placeOrders(int $userId, array $data, array $ship, string $fullName): string
    {
        $items = DB::table('cart')->where('user_id', $userId)->orderBy('id')->lockForUpdate()->get();
        if ($items->isEmpty()) {
            throw new RuntimeException('empty cart');
        }

        $code = $this->newOrderCode();

        foreach ($items as $item) {
            // The WHERE clause makes the update fail when stock is short
            $reserved = DB::table('products')
                ->where('id', $item->product_id)
                ->where('quantity', '>=', $item->quantity)
                ->decrement('quantity', $item->quantity);

            if ($reserved !== 1) {
                throw new RuntimeException('stock not enough for product '.$item->product_id);
            }

            DB::table('orders')->insert([
                'order_code' => $code,
                'user_id' => $userId,
                'product_id' => $item->product_id,
                'size' => $item->product_size,
                'quantity' => $item->quantity,
                'subtotal' => $item->subtotal,
                'name' => $fullName,
                'company' => $data['company'] ?? '',
                'address' => $ship['address'],
                'city' => $ship['city'],
                'province' => $ship['province'],
                'postal_code' => $ship['postal_code'],
                'billing_address' => $data['address'],
                'billing_city' => $data['city'],
                'billing_province' => $data['province'],
                'billing_postal_code' => $data['postal_code'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'notes' => $data['notes'] ?? null,
                'payment_method' => $data['payment_method'],
            ]);
        }

        DB::table('cart')->where('user_id', $userId)->delete();

        return $code;
    }

    /** Twelve-digit order code: yymmdd and six random digits, unique per checkout. */
    private function newOrderCode(): string
    {
        for ($try = 0; ; $try++) {
            $code = date('ymd').str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            if (! DB::table('orders')->where('order_code', $code)->exists()) {
                return $code;
            }
            if ($try >= 5) {
                throw new RuntimeException('no free order code');
            }
        }
    }

    /** Checkout-only fields; the billing fields come from BillingForm. */
    private function extraRules(): array
    {
        $provinces = config('provinces');

        return [
            'ship_different' => ['nullable', 'boolean'],
            // Shipping fields are checked only when "Ship to a different address" is ticked
            'ship_address' => ['exclude_unless:ship_different,1', 'required', 'string', 'max:255'],
            'ship_province' => ['exclude_unless:ship_different,1', 'required', Rule::in($provinces)],
            'ship_city' => ['exclude_unless:ship_different,1', 'required', 'string', 'max:100'],
            'ship_postal_code' => ['exclude_unless:ship_different,1', 'required', 'regex:/^\d{5}$/'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(self::PAYMENT_METHODS)],
        ];
    }

    private function extraMessages(): array
    {
        return [
            'ship_address.required' => 'Alamat pengiriman wajib diisi.',
            'ship_province.required' => 'Pilih provinsi pengiriman.',
            'ship_province.in' => 'Pilih provinsi pengiriman.',
            'ship_city.required' => 'Kota pengiriman wajib diisi.',
            'ship_postal_code.required' => 'Kode pos pengiriman harus 5 angka.',
            'ship_postal_code.regex' => 'Kode pos pengiriman harus 5 angka.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Pilih metode pembayaran.',
        ];
    }
}
