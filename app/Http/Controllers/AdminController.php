<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Guest;

class AdminController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('admin/dashboard');
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ]);
    }

    public function dashboard()
    {
        $guests = Guest::latest()->get();
        return view('admin.dashboard', compact('guests'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }

    public function destroy($id)
    {
        $guest = Guest::findOrFail($id);

        // Delete photo if exists
        if ($guest->photo_path && Storage::disk('public')->exists($guest->photo_path)) {
            Storage::disk('public')->delete($guest->photo_path);
        }

        $guest->delete();

        return back()->with('success', 'Data tamu berhasil dihapus.');
    }

    public function destroyDateRange(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $start = $request->start_date . ' 00:00:00';
        $end = $request->end_date . ' 23:59:59';

        $guests = Guest::whereBetween('created_at', [$start, $end])->get();
        $count = $guests->count();

        foreach ($guests as $guest) {
            if ($guest->photo_path && Storage::disk('public')->exists($guest->photo_path)) {
                Storage::disk('public')->delete($guest->photo_path);
            }
            $guest->delete();
        }

        return back()->with('success', "$count data tamu berhasil dihapus.");
    }

    // Profile & Admin Management Methods

    public function profile()
    {
        $admins = \App\Models\User::all(); // Get all admins including current user
        return view('admin.profile', compact('admins'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|confirmed|min:8',
        ]);

        $request->user()->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|min:8',
        ]);

        \App\Models\User::create([
            'name' => $request->username, // Auto-fill name with username
            'username' => $request->username,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return back()->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function resetAdminPassword(Request $request, \App\Models\User $user)
    {
        // Prevent resetting own password via this method (security check)
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Gunakan form ganti password untuk akun sendiri.');
        }

        $password = \Illuminate\Support\Str::random(10); // Generate random password

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($password),
        ]);

        return back()->with('generated_password', $password)->with('reset_user', $user->username);
    }

    public function deleteAdmin(\App\Models\User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Admin berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $start = $request->start_date . ' 00:00:00';
        $end = $request->end_date . ' 23:59:59';

        $guests = Guest::whereBetween('created_at', [$start, $end])
            ->latest()
            ->get();

        // Generate HTML content for better Excel compatibility
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <style>
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #000000; padding: 5px; text-align: left; vertical-align: top; }
                th { background-color: #f2f2f2; font-weight: bold; }
                .text { mso-number-format:"\@"; } /* Force text format */
                .date { mso-number-format:"dd\/mm\/yyyy hh:mm"; }
            </style>
        </head>
        <body>
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 150px;">Waktu</th>
                        <th style="width: 200px;">Nama</th>
                        <th style="width: 200px;">Instansi</th>
                        <th style="width: 250px;">Alamat</th>
                        <th style="width: 150px;">No HP</th>
                        <th style="width: 250px;">Keperluan</th>
                    </tr>
                </thead>
                <tbody>';

        $no = 1;
        foreach ($guests as $guest) {
            $html .= '<tr>';
            $html .= '<td>' . $no++ . '</td>';
            $html .= '<td>' . $guest->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') . '</td>';
            $html .= '<td class="text">' . htmlspecialchars($guest->name) . '</td>';
            $html .= '<td class="text">' . htmlspecialchars($guest->instansi) . '</td>';
            $html .= '<td class="text">' . htmlspecialchars($guest->address ?? '-') . '</td>';
            $html .= '<td class="text">' . htmlspecialchars($guest->phone) . '</td>';
            $html .= '<td class="text">' . htmlspecialchars($guest->purpose) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table></body></html>';

        $filename = "laporan-tamu-" . date('Y-m-d') . ".xls";

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }
}
