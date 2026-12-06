{{-- Category form for create and edit. Needs $category (null when creating), $action, $method, $submit. --}}
@php($c = $category ?? (object) [])
@php($v = fn ($key, $default = '') => old($key, $c->$key ?? $default))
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
        <label class="{{ $label }}" for="description">Description</label>
        <textarea class="w-full rounded-md border border-[#d6d6d6] px-3 py-2 text-[15px]" id="description" name="description" rows="3" required>{{ $v('description') }}</textarea>
    </div>
    <div class="flex gap-8">
        <label class="inline-flex items-center gap-2 text-sm">
            <input class="h-5 w-5 accent-accent" name="trending" type="checkbox" value="1" @checked(session()->hasOldInput() ? old('trending') : ($c->trending ?? '0') === '1')>
            Trending
        </label>
        <label class="inline-flex items-center gap-2 text-sm">
            <input class="h-5 w-5 accent-accent" name="status" type="checkbox" value="1" @checked(session()->hasOldInput() ? old('status') : ($c->status ?? '0') === '1')>
            Status
        </label>
    </div>

    <div class="flex gap-3">
        <button class="inline-flex h-11 items-center rounded-md bg-accent px-6 text-sm font-bold text-white hover:bg-accent-dark" type="submit">{{ $submit }}</button>
        <a class="inline-flex h-11 items-center rounded-md border border-line px-6 text-sm font-bold text-ink no-underline hover:bg-[#f3f7f5]" href="{{ route('admin.categories.index') }}">Back</a>
    </div>
</form>
