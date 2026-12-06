{{-- Billing fields, shared by Checkout and (later) Settings. Needs $defaults: values by field name. The caller provides the grid. --}}
@php($value = fn ($key) => old($key, $defaults[$key] ?? ''))
@php($input = 'h-12 w-full rounded-lg border border-[#d6d6d6] bg-white px-4 text-base text-ink placeholder:text-[#8a8a8a] focus:border-accent focus:outline-3 focus:outline-accent focus:outline-offset-1')
@php($label = 'mb-2 block text-sm font-medium text-ink')

<div class="col-span-1">
    <label class="{{ $label }}" for="first_name">First name</label>
    <input class="{{ $input }}" id="first_name" name="first_name" type="text" value="{{ $value('first_name') }}" placeholder="Your first name" maxlength="100" required autocomplete="given-name">
</div>
<div class="col-span-1">
    <label class="{{ $label }}" for="last_name">Last name</label>
    <input class="{{ $input }}" id="last_name" name="last_name" type="text" value="{{ $value('last_name') }}" placeholder="Your last name" maxlength="100" autocomplete="family-name">
</div>
<div class="col-span-2">
    <label class="{{ $label }}" for="company">Company Name <span class="text-muted">(optional)</span></label>
    <input class="{{ $input }}" id="company" name="company" type="text" value="{{ $value('company') }}" placeholder="Company name" maxlength="100" autocomplete="organization">
</div>
<div class="col-span-4">
    <label class="{{ $label }}" for="address">Street Address</label>
    <input class="{{ $input }}" id="address" name="address" type="text" value="{{ $value('address') }}" placeholder="Street, house number, RT/RW" maxlength="255" required autocomplete="street-address">
</div>
<div class="col-span-1">
    <label class="{{ $label }}" for="country">Country / Region</label>
    <select class="{{ $input }}" id="country" name="country">
        <option value="Indonesia" selected>Indonesia</option>
    </select>
</div>
<div class="col-span-1">
    <label class="{{ $label }}" for="province">States</label>
    <select class="{{ $input }}" id="province" name="province" required>
        <option value="">Selects</option>
        @foreach (config('provinces') as $province)
            <option value="{{ $province }}" @selected($value('province') === $province)>{{ $province }}</option>
        @endforeach
    </select>
</div>
<div class="col-span-2">
    <label class="{{ $label }}" for="city">City</label>
    <input class="{{ $input }}" id="city" name="city" type="text" value="{{ $value('city') }}" placeholder="City" maxlength="100" required autocomplete="address-level2">
</div>
<div class="col-span-1">
    <label class="{{ $label }}" for="postal_code">Zip Code</label>
    <input class="{{ $input }}" id="postal_code" name="postal_code" type="text" value="{{ $value('postal_code') }}" placeholder="12345" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" required autocomplete="postal-code">
</div>
<div class="col-span-2">
    <label class="{{ $label }}" for="email">Email</label>
    <input class="{{ $input }}" id="email" name="email" type="email" value="{{ $value('email') }}" placeholder="Email Address" maxlength="191" required autocomplete="email">
</div>
<div class="col-span-2">
    <label class="{{ $label }}" for="phone">Phone</label>
    <input class="{{ $input }}" id="phone" name="phone" type="tel" value="{{ $value('phone') }}" placeholder="Phone number" inputmode="numeric" pattern="[0-9]{10,13}" maxlength="13" required autocomplete="tel">
</div>
