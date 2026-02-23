<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use Illuminate\Support\Facades\Storage;

class GuestController extends Controller
{
    public function step1()
    {
        $guests = Guest::latest()->take(5)->get();
        return view('guest.step1', compact('guests'));
    }

    public function postStep1(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:25',
            'instansi' => 'required|string|max:25',
            'address' => 'required|string|max:50',
            'phone' => 'required|numeric|digits_between:10,13',
            'purpose' => 'required|string|max:50',
        ]);

        $request->session()->put('guest', $request->only('name', 'instansi', 'address', 'phone', 'purpose'));

        return redirect()->route('guest.step2');
    }

    public function step2()
    {
        if (!session()->has('guest')) {
            return redirect()->route('guest.step1');
        }
        return view('guest.step2');
    }

    public function postStep2(Request $request)
    {
        $request->validate([
            'photo' => 'required',
        ]);

        // Photo comes as base64 string from camera
        $request->session()->put('guest_photo', $request->photo);

        return redirect()->route('guest.step3');
    }

    public function step3()
    {
        if (!session()->has('guest') || !session()->has('guest_photo')) {
            return redirect()->route('guest.step1');
        }

        return view('guest.step3', [
            'guest' => session('guest'),
            'photo' => session('guest_photo')
        ]);
    }

    public function store(Request $request)
    {
        if (!session()->has('guest') || !session()->has('guest_photo')) {
            return redirect()->route('guest.step1');
        }

        $guestData = session('guest');
        $photoBase64 = session('guest_photo');

        // Process Base64 Image
        $image = str_replace('data:image/jpeg;base64,', '', $photoBase64);
        $image = str_replace(' ', '+', $image);
        $imageName = 'guest_photos/' . time() . '.jpg';

        Storage::disk('public')->put($imageName, base64_decode($image));

        Guest::create([
            'name' => $guestData['name'],
            'instansi' => $guestData['instansi'],
            'address' => $guestData['address'],
            'phone' => $guestData['phone'],
            'purpose' => $guestData['purpose'],
            'photo_path' => $imageName,
        ]);

        // Clear session
        $request->session()->forget(['guest', 'guest_photo']);

        return redirect()->route('guest.step1')->with('success', 'Kunjungan berhasil dicatat!');
    }
}
