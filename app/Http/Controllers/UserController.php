<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use getID3;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'mobile' => ['required', 'regex:/^[0-9]{10}$/', 'min:10', 'max:10'],
            'password' => ['required', 'string', 'max:255'],
            'profile_pic' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:2048']
        ]);

        if ($request->hasFile('profile_pic')) {
            $validated['profile_pic'] = $request->file('profile_pic')->store('profile_pic', 'public');
        }

        $validated['password'] =  Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'mobile' => ['required', 'regex:/^[0-9]{10}$/', 'min:10', 'max:10'],
            'password' => ['nullable', 'string', 'max:255'],
            'profile_pic' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048']
        ]);

        if ($request->hasFile('profile_pic')) {

            if ($user->profile_pic) {
                Storage::disk('public')->delete($user->profile_pic);
            }
            $validated['profile_pic'] = $request->file('profile_pic')->store('profile_pic', 'public');
        }

        if (!empty($validated['password'])) {
            $validated['password'] =  Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->profile_pic) {
            Storage::disk('public')->delete($user->profile_pic);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function export()
    {
        try {
            // Use chunk for better memory management with large datasets
            $filename = "users_" . date('Y-m-d_H-i-s') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
                'Pragma' => 'public',
            ];

            $callback = function () {
                $file = fopen('php://output', 'w');

                // Add BOM for Excel UTF-8 support
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

                // Headers
                fputcsv($file, ['ID', 'Name', 'Email', 'Mobile', 'Profile', 'Created At']);

                // Stream data in chunks to avoid memory issues
                User::chunk(1000, function ($users) use ($file) {
                    foreach ($users as $user) {
                        fputcsv($file, [
                            $user->id,
                            $user->name,
                            $user->email,
                            $user->mobile ?? '',
                            $user->profile_pic ? asset('storage/' . $user->profile_pic) : '',
                            $user->created_at->format('Y-m-d H:i:s')
                        ]);
                    }
                });

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('User export error: ' . $e->getMessage());
            return back()->with('error', 'Error exporting users. Please try again.');
        }
    }

    public function calculateDistance(Request $request)
    {
        $request->validate([
            'lat1' => ['required', 'numeric'],
            'lat2' => ['required', 'numeric'],
            'lon1' => ['required', 'numeric'],
            'lon1' => ['required', 'numeric'],
        ]);

        $distance = $this->harversineDistance($request->lat1, $request->lon1, $request->lat2, $request->lon2);

        return back()->with('distance', round($distance, 2));
    }

    private function harversineDistance($lat1, $lon1, $lat2, $lon2)
    {

        $earthRadius = 6371;

        $dlat = deg2rad($lat2 - $lat1);
        $dlon = deg2rad($lon1 - $lon2);

        $a = sin($dlat / 2) * sin($dlat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dlon / 2) * sin($dlon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function audioLength(Request $request)
    {
        $request->validate([
            'audio_file' => ['required', 'file', 'mimes:mp3,wav,ogg']
        ]);

        if ($request->hasFile('audio_file')) {
            $file = $request->file('audio_file');
            $path = $file->storeAs('temp', $file->getClientOriginalName(), 'public');
            $fullPath = storage_path('app/public/' . $path);

            try {
                $getId3 = new getID3;
                $fileInfo = $getId3->analyze($fullPath);
                $duration = $fileInfo['playtime_seconds'] ?? 0;

                Storage::disk('public')->delete($path);

                $minutes = floor($duration / 60);
                $seconds = floor($duration % 60);

                return back()->with('duration', sprintf('%d:%02d', $minutes, $seconds));
            } catch (Exception $e) {
                Storage::disk('public')->delete($path);
                return back()->with('error', 'Failed to analyze audio file' . $e->getMessage());
            }
        }
    }
}
