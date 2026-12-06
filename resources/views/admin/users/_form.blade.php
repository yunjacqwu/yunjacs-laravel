{{-- User form for create and edit. Needs $user (null when creating), $action, $method, $submit. Role is only on edit. --}}
@php($u = $user ?? (object) [])
@php($v = fn ($key, $default = '') => old($key, $u->$key ?? $default))
@php($input = 'h-11 w-full rounded-md border border-[#d6d6d6] bg-white px-3 text-[15px] focus:border-accent focus:outline-none focus:ring-3 focus:ring-accent/25')
@php($label = 'mb-1.5 block text-sm font-medium')

@if ($errors->any())
    <div class="mb-6 rounded-md border-l-4 border-[#b3261e] bg-[#fdecea] px-4 py-3 text-sm text-[#5c1410]" role="alert">
        <ul class="m-0 list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form class="grid max-w-[700px] gap-5 rounded-lg border border-line bg-white p-6" method="post" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div>
        <label class="{{ $label }}" for="name">Name</label>
        <input class="{{ $input }}" id="name" name="name" type="text" value="{{ $v('name') }}" required>
    </div>
    <div>
        <label class="{{ $label }}" for="email">Email</label>
        <input class="{{ $input }}" id="email" name="email" type="email" value="{{ $v('email') }}" required>
    </div>
    <div>
        <label class="{{ $label }}" for="phone">Phone Number</label>
        <input class="{{ $input }}" id="phone" name="phone" type="text" value="{{ $v('phone') }}" required>
    </div>
    @if ($user)
        <div>
            <label class="{{ $label }}" for="role">Role</label>
            <select class="{{ $input }}" id="role" name="role" required>
                @foreach (['user' => 'User', 'admin' => 'Admin'] as $value => $text)
                    <option value="{{ $value }}" @selected($v('role') === $value)>{{ $text }}</option>
                @endforeach
            </select>
        </div>
    @endif
    <div>
        <label class="{{ $label }}" for="password">{{ $user ? 'New Password (leave empty to keep)' : 'Password' }}</label>
        <input class="{{ $input }}" id="password" name="password" type="password" minlength="8" autocomplete="new-password" @unless ($user) required @endunless>
    </div>
    <div>
        <label class="{{ $label }}" for="password_confirmation">Confirm Password</label>
        <input class="{{ $input }}" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @unless ($user) required @endunless>
    </div>

    <div class="flex gap-3">
        <button class="inline-flex h-11 items-center rounded-md bg-accent px-6 text-sm font-bold text-white hover:bg-accent-dark" type="submit">{{ $submit }}</button>
        <a class="inline-flex h-11 items-center rounded-md border border-line px-6 text-sm font-bold text-ink no-underline hover:bg-[#f3f7f5]" href="{{ route('admin.users.index') }}">Back</a>
    </div>
</form>
