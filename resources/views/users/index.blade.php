@extends('layout.layout')

@section('title', 'User')
@section('content')
    <div class="bg-white p-5">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-2xl font-bold ">Users</h2>
            <div class="space-x-2">
                <a href="{{ route('audio') }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-semibold p-2 rounded cursor-pointer text-sm">Audio
                    Length
                </a>
                <a href="{{ route('calculate.distance') }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-semibold p-2 rounded cursor-pointer text-sm">Calculate
                    Distance</a>
                <a href="{{ route('users.create') }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-semibold p-2 rounded cursor-pointer text-sm">Add New
                    User</a>
                <a href="{{ url('/export') }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-semibold p-2 rounded cursor-pointer text-sm">Export
                    To CSV</a>
            </div>
        </div>
        @if (session('success'))
            <p class="my-4 text-green-500 font-semibold">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="my-4 text-green-500 font-semibold">{{ session('error') }}</p>
        @endif
        <div class="overflow-x-auto">
            <table class="w-full bg-white border border-gray-300">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 border-b text-left text-xs font-medium">ID</th>
                        <th class="px-6 py-3 border-b text-left text-xs font-medium">Profile</th>
                        <th class="px-6 py-3 border-b text-left text-xs font-medium">Name</th>
                        <th class="px-6 py-3 border-b text-left text-xs font-medium">Email</th>
                        <th class="px-6 py-3 border-b text-left text-xs font-medium">Mobile</th>
                        <th class="px-6 py-3 border-b text-left text-xs font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-6 py-2 text-sm whitespace-nowrap">{{ $user->id }}</td>
                            <td class="px-6 py-2 text-sm whitespace-nowrap">
                                @if ($user->profile_pic)
                                    <img src="{{ asset('storage/' . $user->profile_pic) }}" alt="Profile"
                                        class="w-12 h-12 rounded-full" />
                                @else
                                    <span class="w-12 h-12 rounded-full">No Image </span>
                                @endif
                            </td>
                            <td class="px-6 py-2 text-sm whitespace-nowrap">{{ $user->name }}</td>
                            <td class="px-6 py-2 text-sm whitespace-nowrap">{{ $user->email }}</td>
                            <td class="px-6 py-2 text-sm whitespace-nowrap">{{ $user->mobile }}</td>
                            <td class="px-6 py-2 text-sm whitespace-nowrap flex space-x-2">
                                <a href="{{ route('users.edit', $user) }}"
                                    class="text-blue-500 font-semibold cursor-pointer">Edit</a>
                                <form action="{{ route('users.destroy', $user) }}" method="POST"
                                    onsubmit="return confirm('Are you sure want to delete this user!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 font-semibold cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class=" px-6 py-4 text-center">No users found</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection
