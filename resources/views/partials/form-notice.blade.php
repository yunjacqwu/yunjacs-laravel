{{-- Result of one settings form: its errors, or the saved message. Needs $section (error bag and saved key) and $savedText. --}}
@if ($errors->getBag($section)->any())
    <div class="mb-5 rounded-md border-l-4 border-[#b3261e] bg-[#fdecea] px-[18px] py-3.5 text-sm text-[#5c1410]" role="alert">
        <ul class="m-0 list-disc pl-[18px]">
            @foreach ($errors->getBag($section)->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@elseif (session('saved') === $section)
    <div class="mb-5 rounded-md border-l-4 border-accent bg-[#e7f4ed] px-[18px] py-3.5 text-sm text-[#054d2a]" role="status">{{ $savedText }}</div>
@endif
