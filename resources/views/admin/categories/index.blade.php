@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="mb-5 flex justify-end">
        <a class="inline-flex h-10 items-center rounded-md bg-accent px-5 text-sm font-bold text-white no-underline hover:bg-accent-dark hover:text-white" href="{{ route('admin.categories.create') }}">Add Category</a>
    </div>
    <div class="overflow-x-auto rounded-lg border border-line bg-white">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-[#f1f1f1] text-left text-[11px] font-medium uppercase tracking-[0.04em] text-muted">
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Name</th>
                    <th class="px-4 py-3 font-medium">Trending</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Created At</th>
                    <th class="px-4 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b border-line">
                        <td class="px-4 py-3">{{ $category->id }}</td>
                        <td class="px-4 py-3">{{ $category->name }}</td>
                        <td class="px-4 py-3">{{ $category->trending === '1' ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3">{{ $category->status === '1' ? 'Show' : 'Hide' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $category->created_at }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a class="rounded-md bg-[#17a2b8] px-3 py-1.5 text-xs font-bold text-white no-underline hover:text-white" href="{{ route('admin.categories.edit', $category->id) }}">Edit</a>
                                <form method="post" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md bg-[#dc3545] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#b02a37]" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-10 text-center text-muted" colspan="6">No Record Found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
