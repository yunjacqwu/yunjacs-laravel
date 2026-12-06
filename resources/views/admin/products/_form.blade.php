{{-- Product form for create and edit. Needs $product (null when creating), $categories, $action, $method, $submit. --}}
@php($p = $product ?? (object) [])
@php($v = fn ($key, $default = '') => old($key, $p->$key ?? $default))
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

<form class="grid max-w-[900px] grid-cols-2 gap-5 rounded-lg border border-line bg-white p-6 max-[700px]:grid-cols-1" method="post" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="col-span-2">
        <label class="{{ $label }}" for="category_id">Category</label>
        <select class="{{ $input }}" id="category_id" name="category_id" required>
            <option value="">Select category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $v('category_id') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-span-2">
        <label class="{{ $label }}" for="name">Name</label>
        <input class="{{ $input }}" id="name" name="name" type="text" value="{{ $v('name') }}" required>
    </div>
    <div class="col-span-2">
        <label class="{{ $label }}" for="small_description">Small Description</label>
        <textarea class="w-full rounded-md border border-[#d6d6d6] px-3 py-2 text-[15px]" id="small_description" name="small_description" rows="2">{{ $v('small_description') }}</textarea>
    </div>
    <div class="col-span-2">
        <label class="{{ $label }}" for="long_description">Long Description</label>
        <textarea class="w-full rounded-md border border-[#d6d6d6] px-3 py-2 text-[15px]" id="long_description" name="long_description" rows="4" required>{{ $v('long_description') }}</textarea>
    </div>
    <div>
        <label class="{{ $label }}" for="price">Price</label>
        <input class="{{ $input }}" id="price" name="price" type="text" value="{{ $v('price') }}" placeholder="6.499.000" required>
    </div>
    <div>
        <label class="{{ $label }}" for="offerprice">Offer Price</label>
        <input class="{{ $input }}" id="offerprice" name="offerprice" type="text" value="{{ $v('offerprice') }}" placeholder="6.499.000" required>
    </div>
    <div>
        <label class="{{ $label }}" for="tax">Tax</label>
        <input class="{{ $input }}" id="tax" name="tax" type="text" value="{{ $v('tax') }}" required>
    </div>
    <div>
        <label class="{{ $label }}" for="quantity">Quantity</label>
        <input class="{{ $input }}" id="quantity" name="quantity" type="number" min="0" value="{{ $v('quantity') }}" required>
    </div>
    <div>
        <label class="{{ $label }}" for="weight">Weight</label>
        <input class="{{ $input }}" id="weight" name="weight" type="text" value="{{ $v('weight') }}" required>
    </div>
    <div class="flex items-end">
        <label class="inline-flex items-center gap-2 text-sm">
            <input class="h-5 w-5 accent-accent" name="status" type="checkbox" value="1" @checked(session()->hasOldInput() ? old('status') : ($p->status ?? '0') === '1')>
            Show / Hide
        </label>
    </div>
    <div class="col-span-2">
        <label class="{{ $label }}" for="image">Image (PNG or JPG)</label>
        @if (filled($p->image ?? null))
            <img class="mb-3 h-[70px] w-[70px] rounded object-cover" src="{{ asset('uploads/product/'.$p->image) }}" alt="">
        @endif
        <input class="{{ $input }} py-2" id="image" name="image" type="file" accept="image/png,image/jpeg" @unless ($product) required @endunless>
        @if ($product)<p class="mt-1 text-xs text-muted">Leave empty to keep the current image.</p>@endif
    </div>

    <div class="col-span-2 flex gap-3">
        <button class="inline-flex h-11 items-center rounded-md bg-accent px-6 text-sm font-bold text-white hover:bg-accent-dark" type="submit">{{ $submit }}</button>
        <a class="inline-flex h-11 items-center rounded-md border border-line px-6 text-sm font-bold text-ink no-underline hover:bg-[#f3f7f5]" href="{{ route('admin.products.index') }}">Back</a>
    </div>
</form>
