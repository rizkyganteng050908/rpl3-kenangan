<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Photo;
use App\Models\LoginLog;
use App\Models\GuestMessage;
use App\Models\SchoolAccount;
use App\Models\Setting;

class AdminController extends Controller
{
    public function dashboard()
    {
        $photos = Photo::latest()->get();
        $logs = LoginLog::latest()->take(30)->get();
        $unreadCount = LoginLog::where('is_read', false)->count();
        $messages = GuestMessage::latest()->get();
        $schoolAccounts = SchoolAccount::latest()->get();
        $loginLogo = Setting::where('key', 'login_logo')->value('value');

        return view('admin.dashboard', compact('photos', 'logs', 'unreadCount', 'messages', 'schoolAccounts', 'loginLogo'));
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'caption' => 'nullable|string|max:120',
        ]);

        $count = 0;
        foreach ($request->file('photos') as $file) {
            $path = $file->store('photos', 'public');
            Photo::create([
                'image_path' => $path,
                'title' => $request->caption,
            ]);
            $count++;
        }

        return back()->with('success', $count . ' foto berhasil diupload sekaligus!');
    }

    public function deletePhoto(Photo $photo)
    {
        if ($photo->image_path) {
            Storage::disk('public')->delete($photo->image_path);
        }
        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus!');
    }

    public function markNotificationsRead()
    {
        LoginLog::where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function deleteLog(LoginLog $log)
    {
        $log->delete();
        return back()->with('success', 'Log login berhasil dihapus!');
    }

    public function clearLogs()
    {
        LoginLog::truncate();
        return back()->with('success', 'Semua log login berhasil dihapus!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $admin = auth()->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['password' => 'Password lama tidak sesuai!']);
        }

        $admin->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password admin berhasil diperbarui!');
    }

    public function storeSchoolAccount(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:50',
            'username' => 'required|string|max:40|unique:school_accounts,username',
            'password' => 'required|string|min:4',
        ]);

        SchoolAccount::create([
            'label' => $request->label,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Akun login sekolah berhasil ditambahkan!');
    }

    public function deleteSchoolAccount(SchoolAccount $schoolAccount)
    {
        $schoolAccount->delete();
        return back()->with('success', 'Akun login sekolah berhasil dihapus!');
    }

    public function updateLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $old = Setting::where('key', 'login_logo')->first();
        if ($old && $old->value) {
            Storage::disk('public')->delete($old->value);
        }

        $path = $request->file('logo')->store('logo', 'public');

        Setting::updateOrCreate(
            ['key' => 'login_logo'],
            ['value' => $path]
        );

        return back()->with('success', 'Logo halaman login berhasil diperbarui!');
    }

    public function deleteLogo()
    {
        $setting = Setting::where('key', 'login_logo')->first();
        if ($setting && $setting->value) {
            Storage::disk('public')->delete($setting->value);
            $setting->delete();
        }

        return back()->with('success', 'Logo dikembalikan ke default (R3).');
    }

    public function deleteMessage(GuestMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Pesan berhasil dihapus!');
    }
}