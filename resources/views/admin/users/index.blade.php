@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <div class="mb-5 flex justify-end">
        <a class="inline-flex h-10 items-center rounded-md bg-accent px-5 text-sm font-bold text-white no-underline hover:bg-accent-dark hover:text-white" href="{{ route('admin.users.create') }}">Add User</a>
    </div>
    <div class="overflow-x-auto rounded-lg border border-line bg-white">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-[#f1f1f1] text-left text-[11px] font-medium uppercase tracking-[0.04em] text-muted">
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Name</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium">Phone Number</th>
                    <th class="px-4 py-3 font-medium">Role</th>
                    <th class="px-4 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-b border-line">
                        <td class="px-4 py-3">{{ $user->id }}</td>
                        <td class="px-4 py-3">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">{{ $user->phone }}</td>
                        <td class="px-4 py-3">{{ $user->role }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a class="rounded-md bg-[#17a2b8] px-3 py-1.5 text-xs font-bold text-white no-underline hover:text-white" href="{{ route('admin.users.edit', $user->id) }}">Edit</a>
                                <form method="post" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md bg-[#dc3545] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#b02a37]" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
