@extends('layout.layout')

@section('title', 'Calculate Distance')
@section('content')
    <div class="w-full max-w-2xl mx-auto bg-white p-6">
        <h1 class="text-xl font-medium">Calculate Distance</h1>

        <form method="POST" class="" action="{{ route('calculate.distance') }}">
            @csrf

            <div class="grid md:grid-cols-2 gap-3">
                <div class="my-4">
                    <label for="lat1" class="block text-sm font-medium mb-2"> Latitude 1 <span
                            class="text-red-500">*</span></label>
                    <input id="lat1" name="lat1" type="number" required
                        class="w-full px-3 py-2 border border-gray-400 rounded-md" placeholder="Enter Name" step="any" />
                    @error('lat1')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="my-4">
                    <label for="lon1" class="block text-sm font-medium mb-2"> Longitude 1 <span
                            class="text-red-500">*</span></label>
                    <input id="lon1" name="lon1" type="number" required
                        class="w-full px-3 py-2 border border-gray-400 rounded-md"
                        placeholder="Enter First Location Longitude" step="any" />
                    @error('lon1')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="my-4">
                    <label for="lat2" class="block text-sm font-medium mb-2"> Latitude 2 <span
                            class="text-red-500">*</span></label>
                    <input id="lat2" name="lat2" type="number" required
                        class="w-full px-3 py-2 border border-gray-400 rounded-md"
                        placeholder="Enter Second Location Latitude" step="any" />
                    @error('lat2')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="my-4">
                    <label for="lon2" class="block text-sm font-medium mb-2"> Longitude 2 <span
                            class="text-red-500">*</span></label>
                    <input id="lon2" name="lon2" type="number" required
                        class="w-full px-3 py-2 border border-gray-400 rounded-md"
                        placeholder="Enter Second Location Longitude" step="any" />
                    @error('lon2')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="flex justify-between">
                <a class="bg-gray-500 text-white py-2 px-4 rounded" href="{{ route('users.index') }}">Cancel</a>
                <button type="submit" class="bg-blue-500 text-white rounded px-2 cursor-pointer">Calculate</button>
            </div>
        </form>

        @if (session('distance'))
            <p class="my-4 font-semibold">Distance: {{ session('distance') }} Km</p>
        @endif
    </div>
@endsection
