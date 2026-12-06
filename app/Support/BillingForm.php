<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidatorInstance;

/**
 * Billing address rules, messages and prefill, shared by Checkout and Settings.
 */
final class BillingForm
{
    public static function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'country' => ['required', Rule::in(['Indonesia'])],
            'province' => ['required', Rule::in(config('provinces'))],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'regex:/^\d{5}$/'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['required', 'regex:/^\d{10,13}$/'],
        ];
    }

    public static function messages(): array
    {
        return [
            'first_name.required' => 'Nama depan wajib diisi.',
            'first_name.max' => 'Nama depan maksimal 100 karakter.',
            'company.max' => 'Nama perusahaan maksimal 100 karakter.',
            'address.required' => 'Alamat wajib diisi.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'country.in' => 'Pengiriman saat ini hanya ke Indonesia.',
            'province.required' => 'Pilih provinsi.',
            'province.in' => 'Pilih provinsi.',
            'city.required' => 'Kota wajib diisi.',
            'city.max' => 'Kota maksimal 100 karakter.',
            'postal_code.regex' => 'Kode pos harus 5 angka.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 191 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Nomor telepon harus 10 sampai 13 angka.',
        ];
    }

    /** Billing rules plus the caller's own rules; the combined name must fit in 100 characters. */
    public static function validator(array $input, array $rules = [], array $messages = []): ValidatorInstance
    {
        $validator = Validator::make($input, array_merge(self::rules(), $rules), array_merge(self::messages(), $messages));

        $validator->after(function ($validator) use ($input) {
            $fullName = trim(($input['first_name'] ?? '').' '.($input['last_name'] ?? ''));
            if (mb_strlen($fullName) > 100) {
                $validator->errors()->add('first_name', 'Nama depan wajib diisi (nama lengkap maksimal 100 karakter).');
            }
        });

        return $validator;
    }

    public static function fullName(array $data): string
    {
        return trim($data['first_name'].' '.($data['last_name'] ?? ''));
    }

    /** Prefill: the saved billing details, or the account's own until they are saved (as in the old checkout). */
    public static function defaults(User $user): array
    {
        [$first, $last] = array_pad(explode(' ', $user->billing_name ?: $user->name, 2), 2, '');

        return [
            'first_name' => $first,
            'last_name' => $last,
            'company' => $user->company ?? '',
            'address' => $user->address ?? '',
            'country' => 'Indonesia',
            'province' => $user->province ?? '',
            'city' => $user->city ?? '',
            'postal_code' => $user->postal_code ?? '',
            'email' => $user->billing_email ?: $user->email,
            'phone' => $user->billing_phone ?: $user->phone,
        ];
    }
}
