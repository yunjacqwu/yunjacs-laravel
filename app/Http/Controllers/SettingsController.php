<?php

namespace App\Http\Controllers;

use App\Support\BillingForm;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidatorInstance;

/**
 * Three forms on one page. Each posts to its own route and shows its errors in its own error bag,
 * so a failed form does not hide the others.
 */
class SettingsController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        [$first, $last] = array_pad(explode(' ', $user->name, 2), 2, '');

        $values = [
            'account' => ['first_name' => $first, 'last_name' => $last, 'email' => $user->email, 'phone' => $user->phone],
            'billing' => BillingForm::defaults($user),
        ];

        // A form that failed shows what was typed, not what is saved
        $failed = session('settings_failed');
        if ($failed && session()->has('settings_input')) {
            $values[$failed] = session('settings_input');
        }

        return view('settings', ['user' => $user, 'values' => $values]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();
        $input = $request->only(['first_name', 'last_name', 'email', 'phone']);

        $data = [
            'first_name' => $input['first_name'] ?? '',
            'last_name' => $input['last_name'] ?? '',
            'name' => trim(($input['first_name'] ?? '').' '.($input['last_name'] ?? '')),
            'email' => $input['email'] ?? '',
            'phone' => $input['phone'] ?? '',
            'avatar' => $request->file('avatar'),
        ];

        $validator = Validator::make($data, [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'name' => ['max:100', Rule::unique('users', 'name')->ignore($user->id)],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'regex:/^\d{10,13}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ], [
            'first_name.required' => 'Nama depan wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'name.unique' => 'Nama sudah dipakai akun lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Nomor telepon harus 10 sampai 13 angka.',
            'phone.unique' => 'Nomor telepon sudah dipakai akun lain.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
            'avatar.image' => 'Foto harus berupa gambar JPG, PNG, atau WebP.',
            'avatar.mimes' => 'Foto harus berupa gambar JPG, PNG, atau WebP.',
        ]);

        if ($validator->fails()) {
            return $this->failed('account', $validator, $input);
        }

        $validated = $validator->validated();
        $attributes = ['name' => $validated['name'], 'email' => $validated['email'], 'phone' => $validated['phone']];

        // Optional new photo, saved under a random name; the previous photo is removed afterwards
        $previous = $user->avatar;
        if ($data['avatar']) {
            $attributes['avatar'] = 'u'.$user->id.'_'.bin2hex(random_bytes(8)).'.'.$data['avatar']->extension();
            $data['avatar']->move(public_path('uploads/avatars'), $attributes['avatar']);
        }

        $user->forceFill($attributes)->save();

        if ($previous && $previous !== ($attributes['avatar'] ?? null) && basename($previous) === $previous) {
            File::delete(public_path('uploads/avatars/'.$previous));
        }

        return redirect()->route('settings')->withFragment('account')->with('saved', 'account');
    }

    public function updateBilling(Request $request): RedirectResponse
    {
        $input = $request->only(array_keys(BillingForm::rules()));

        $validator = BillingForm::validator($input);
        if ($validator->fails()) {
            return $this->failed('billing', $validator, $input);
        }

        $data = $validator->validated();
        $request->user()->forceFill([
            'billing_name' => BillingForm::fullName($data),
            'company' => $data['company'] ?? '',
            'address' => $data['address'],
            'city' => $data['city'],
            'province' => $data['province'],
            'postal_code' => $data['postal_code'],
            'billing_email' => $data['email'],
            'billing_phone' => $data['phone'],
        ])->save();

        return redirect()->route('settings')->withFragment('billing')->with('saved', 'billing');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->only(['current_password', 'new_password', 'confirm_password']), [
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'same:confirm_password'],
            'confirm_password' => ['required', 'string'],
        ], [
            'current_password.required' => 'Isi password saat ini.',
            'current_password.current_password' => 'Password saat ini salah.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.same' => 'Konfirmasi password tidak sama.',
            'confirm_password.required' => 'Isi konfirmasi password.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('settings')->withFragment('password')->withErrors($validator, 'password');
        }

        // The model hashes the value on save
        $request->user()->forceFill(['password' => $validator->validated()['new_password']])->save();
        $request->session()->regenerate();

        return redirect()->route('settings')->withFragment('password')->with('saved', 'password');
    }

    private function failed(string $section, ValidatorInstance $validator, array $input): RedirectResponse
    {
        return redirect()->route('settings')
            ->withFragment($section)
            ->withErrors($validator, $section)
            ->with(['settings_failed' => $section, 'settings_input' => $input]);
    }
}
