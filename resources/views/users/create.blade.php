@extends('layout.layout')

@section('title', 'Crate User')
@section('content')
    <div class="w-full max-w-2xl mx-auto bg-white p-6">
        <h1 class="text-xl font-medium">Create New User</h1>

        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Name --}}
            <div class="my-4">
                <label for="name" class="block text-sm font-medium mb-2"> Name <span class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                    class="w-full px-3 py-2 border border-gray-400 rounded-md" placeholder="Enter Name" />
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="my-4">
                <label for="email" class="block text-sm font-medium mb-2"> Email <span
                        class="text-red-500">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    class="w-full px-3 py-2 border border-gray-400 rounded-md" placeholder="Enter Email" />
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mobile --}}
            <div class="my-4">
                <label for="mobile" class="block text-sm font-medium mb-2"> Mobile <span
                        class="text-red-500">*</span></label>
                <input id="mobile" name="mobile" type="text" value="{{ old('mobile') }}" required
                    class="w-full px-3 py-2 border border-gray-400 rounded-md" placeholder="Enter Mobile No." />
                @error('mobile')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Password --}}
            <div class="my-4">
                <label for="password" class="block text-sm font-medium mb-2"> Password <span
                        class="text-red-500">*</span></label>
                <input id="password" name="password" type="password" value="{{ old('password') }}" required
                    class="w-full px-3 py-2 border border-gray-400 rounded-md" placeholder="Enter Password" />
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Profile Pic --}}
            <div class="my-4">
                <label for="profile_pic" class="block text-sm font-medium mb-2"> Profile Image <span
                        class="text-red-500">*</span></label>
                <input id="profile_pic" name="profile_pic" type="file" accept=".png,.jpg,.jpeg" required
                    class="w-full px-3 py-2 border border-gray-400 rounded-md" />
                @error('profile_pic')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between">
                <a class="bg-gray-500 text-white py-2 px-4 rounded" href="{{ route('users.index') }}">Cancel</a>
                <button type="submit" class="bg-blue-500 text-white rounded px-2 cursor-pointer">Create User</button>
            </div>
        </form>
    </div>
@endsection
