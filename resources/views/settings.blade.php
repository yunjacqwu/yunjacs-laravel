@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    @include('partials.account-banner', ['title' => '#SettingProfile', 'text' => 'Set your profile for detail identity'])

    @php($input = 'h-12 w-full rounded-md border border-[#d6d6d6] bg-white px-4 text-[15px] text-[#555] placeholder:text-[#9a9a9a] focus:border-accent focus:outline-none focus:ring-3 focus:ring-accent/25')
    @php($label = 'mb-2 block text-sm')
    @php($pill = 'inline-flex min-h-[45px] items-center rounded-full bg-accent px-7 text-sm font-bold text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#075f34]')
    @php($card = 'min-w-0 scroll-mt-6 rounded-lg border border-line bg-white')
    @php($title = 'm-0 border-b border-line px-6 pt-[18px] pb-[18px] text-[19.5px] font-medium leading-[27px]')
    @php($account = $values['account'])

    <main class="grid grid-cols-[312px_minmax(0,1fr)] items-start gap-6 px-[4.1667%] pt-12 pb-16 max-[1000px]:grid-cols-1 max-[1000px]:px-5 max-[1000px]:pt-8">
        @include('partials.account-nav', ['active' => 'settings'])

        <div class="grid min-w-0 gap-5">
            <section class="{{ $card }}" id="account" aria-labelledby="account-title">
                <h2 class="{{ $title }}" id="account-title">Account Settings</h2>
                <form class="p-6 max-[700px]:p-5" method="post" action="{{ route('settings.account') }}" enctype="multipart/form-data">
                    @csrf
                    @include('partials.form-notice', ['section' => 'account', 'savedText' => 'Perubahan akun tersimpan.'])

                    <div class="grid grid-cols-[minmax(0,512px)_1fr] items-start gap-8 max-[700px]:grid-cols-1">
                        <div class="grid gap-[17px]">
                            <div>
                                <label class="{{ $label }}" for="first_name">First name</label>
                                <input class="{{ $input }}" id="first_name" name="first_name" type="text" value="{{ $account['first_name'] }}" maxlength="100" required autocomplete="given-name">
                            </div>
                            <div>
                                <label class="{{ $label }}" for="last_name">Last Name</label>
                                <input class="{{ $input }}" id="last_name" name="last_name" type="text" value="{{ $account['last_name'] }}" maxlength="100" autocomplete="family-name">
                            </div>
                            <div>
                                <label class="{{ $label }}" for="email">Email</label>
                                <input class="{{ $input }}" id="email" name="email" type="email" value="{{ $account['email'] }}" maxlength="191" required autocomplete="email">
                            </div>
                            <div>
                                <label class="{{ $label }}" for="phone">Phone Number</label>
                                <input class="{{ $input }}" id="phone" name="phone" type="tel" value="{{ $account['phone'] }}" inputmode="numeric" pattern="[0-9]{10,13}" maxlength="13" required autocomplete="tel">
                            </div>
                            <button class="{{ $pill }} justify-self-start" type="submit">Save Changes</button>
                        </div>

                        <div class="flex flex-col items-center gap-[18px] pt-[31px] pr-2 text-center">
                            @if (filled($user->avatar))
                                <img class="h-56 w-56 rounded-full object-cover max-[700px]:h-40 max-[700px]:w-40" id="avatar-preview" src="{{ asset('uploads/avatars/'.$user->avatar) }}" alt="Foto profil">
                                <span class="hidden" id="avatar-initial" aria-hidden="true"></span>
                            @else
                                <span class="inline-flex h-56 w-56 items-center justify-center rounded-full bg-accent text-[96px] font-bold text-white max-[700px]:h-40 max-[700px]:w-40 max-[700px]:text-[68px]" id="avatar-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                <img class="hidden h-56 w-56 rounded-full object-cover max-[700px]:h-40 max-[700px]:w-40" id="avatar-preview" src="" alt="Foto profil">
                            @endif
                            <input class="peer sr-only" id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp">
                            <label class="inline-flex min-h-[47px] cursor-pointer items-center rounded-full border border-accent bg-white px-7 text-sm font-bold text-accent transition-all duration-300 hover:-translate-y-0.5 peer-focus-visible:outline-3 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent" for="avatar">Chose Image</label>
                            <p class="m-0 max-w-[260px] text-xs text-muted" id="avatar-hint">JPG, PNG, atau WebP, maksimal 2 MB. Klik Save Changes untuk menyimpan.</p>
                        </div>
                    </div>
                </form>
            </section>

            <section class="{{ $card }}" id="billing" aria-labelledby="billing-title">
                <h2 class="{{ $title }}" id="billing-title">Billing Address</h2>
                <form class="p-6 max-[700px]:p-5" method="post" action="{{ route('settings.billing') }}">
                    @csrf
                    @include('partials.form-notice', ['section' => 'billing', 'savedText' => 'Alamat tersimpan. Alamat ini terisi otomatis saat checkout.'])

                    <div class="mb-6 grid grid-cols-4 gap-x-4 gap-y-[17px] max-[1000px]:grid-cols-2 max-[700px]:grid-cols-1 max-[700px]:[&>*]:col-span-1">
                        @include('partials.billing-fields', ['defaults' => $values['billing']])
                    </div>
                    <button class="{{ $pill }}" type="submit">Save Changes</button>
                </form>
            </section>

            <section class="{{ $card }}" id="password" aria-labelledby="password-title">
                <h2 class="{{ $title }}" id="password-title">Change Password</h2>
                <form class="p-6 max-[700px]:p-5" method="post" action="{{ route('settings.password') }}">
                    @csrf
                    @include('partials.form-notice', ['section' => 'password', 'savedText' => 'Password berhasil diganti.'])

                    <div class="mb-6 grid grid-cols-2 gap-x-4 gap-y-[17px] max-[700px]:grid-cols-1">
                        <div class="col-span-2 max-[700px]:col-span-1">
                            <label class="{{ $label }}" for="current_password">Current Password</label>
                            @include('partials.password-field', ['name' => 'current_password', 'autocomplete' => 'current-password'])
                        </div>
                        <div>
                            <label class="{{ $label }}" for="new_password">New Password</label>
                            @include('partials.password-field', ['name' => 'new_password', 'autocomplete' => 'new-password'])
                        </div>
                        <div>
                            <label class="{{ $label }}" for="confirm_password">Confirm Password</label>
                            @include('partials.password-field', ['name' => 'confirm_password', 'autocomplete' => 'new-password'])
                        </div>
                    </div>
                    <button class="{{ $pill }}" type="submit">Change Password</button>
                </form>
            </section>
        </div>
    </main>

    <script>
        (function () {
            // Show or hide a typed password
            document.querySelectorAll('[data-pw-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var input = document.getElementById(btn.dataset.pwToggle);
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    btn.firstElementChild.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
                });
            });

            // Preview the chosen photo before it is saved
            var avatar = document.getElementById('avatar');
            avatar.addEventListener('change', function () {
                var file = this.files[0];
                var hint = document.getElementById('avatar-hint');
                if (!file) return;
                if (file.size > 2 * 1024 * 1024) {
                    this.value = '';
                    hint.textContent = 'Ukuran foto maksimal 2 MB.';
                    return;
                }
                var preview = document.getElementById('avatar-preview');
                var initial = document.getElementById('avatar-initial');
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                if (initial) initial.classList.add('hidden');
                hint.textContent = file.name + ' dipilih. Klik Save Changes untuk menyimpan.';
            });
        })();
    </script>
@endsection
