@extends('layout.layout')

@section('title', 'Audio Length')
@section('content')
    <div class="w-full max-w-2xl mx-auto bg-white p-6">
        <h1 class="text-xl font-medium">Audio Length</h1>

        <form method="POST" class="" action="{{ route('audio.length') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid md:grid-cols-2 gap-3">
                <div class="my-4">
                    <label for="audio_file" class="block text-sm font-medium mb-2"> Audio File<span
                            class="text-red-500">*</span></label>
                    <input id="audio_file" name="audio_file" type="file" required accept=".mp3"
                        class="w-full px-3 py-2 border border-gray-400 rounded-md" step="any" />
                    @error('audio_file')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="flex justify-between">
                <a class="bg-gray-500 text-white py-2 px-4 rounded" href="{{ route('users.index') }}">Cancel</a>
                <button type="submit" class="bg-blue-500 text-white rounded px-2 cursor-pointer">Get Length</button>
            </div>
        </form>

        @if (session('duration'))
            <p class="my-4 font-semibold">Duration: {{ session('duration') }}</p>
        @endif
        @if (session('error'))
            <p class="my-4 font-semibold text-red-500">{{ session('error') }}</p>
        @endif
    </div>
@endsection
