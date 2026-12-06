<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => DB::table('products')->orderBy('id')->get(['id', 'name', 'price', 'status', 'created_at']),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', ['categories' => $this->categories()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(imageRequired: true));

        $image = $this->storeImage($request);
        DB::table('products')->insert($this->columns($data) + ['image' => $image]);

        return redirect()->route('admin.products.index')->with('status', 'Product Added Successfully');
    }

    public function edit(int $id): View
    {
        return view('admin.products.edit', [
            'product' => $this->find($id),
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $product = $this->find($id);
        $data = $request->validate($this->rules(imageRequired: false));

        // Keep the old picture unless a new one was uploaded; remove the old file only after the update worked
        $image = $request->hasFile('image') ? $this->storeImage($request) : $product->image;
        DB::table('products')->where('id', $id)->update($this->columns($data) + ['image' => $image]);

        if ($image !== $product->image && filled($product->image) && basename($product->image) === $product->image) {
            File::delete(public_path('uploads/product/'.$product->image));
        }

        return redirect()->route('admin.products.edit', $id)->with('status', 'Product Updated Successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::table('products')->where('id', $id)->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product Deleted Successfully');
    }

    private function find(int $id): object
    {
        return DB::table('products')->where('id', $id)->first() ?? abort(404);
    }

    private function categories()
    {
        return DB::table('categories')->orderBy('id')->get(['id', 'name']);
    }

    /** Price and offer price keep the dotted text form ("6.499.000") that the shop reads. */
    private function rules(bool $imageRequired): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'small_description' => ['nullable', 'string', 'max:500'],
            'long_description' => ['required', 'string'],
            'price' => ['required', 'string', 'max:50', 'regex:/^[\d.,]+$/'],
            'offerprice' => ['required', 'string', 'max:50', 'regex:/^[\d.,]+$/'],
            'tax' => ['required', 'string', 'max:20'],
            'quantity' => ['required', 'integer', 'min:0'],
            'weight' => ['required', 'string', 'max:50'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:png,jpg,jpeg'],
        ];
    }

    /** Fields saved as they were typed; status is a checkbox stored as '1' or '0'. */
    private function columns(array $data): array
    {
        return [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'small_description' => $data['small_description'] ?? '',
            'long_description' => $data['long_description'],
            'price' => $data['price'],
            'offerprice' => $data['offerprice'],
            'tax' => $data['tax'],
            'quantity' => $data['quantity'],
            'weight' => $data['weight'],
            'status' => request()->boolean('status') ? '1' : '0',
        ];
    }

    /** Saves the uploaded picture under a random name in the folder the shop reads. */
    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $name = time().'_'.bin2hex(random_bytes(4)).'.'.$file->extension();
        $file->move(public_path('uploads/product'), $name);

        return $name;
    }
}
