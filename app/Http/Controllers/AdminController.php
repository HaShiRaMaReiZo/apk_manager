<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Apk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('developer.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $adminPassword = 'admin123';
        
        if ($request->password === $adminPassword) {
            $request->session()->put('admin_authenticated', true);
            return redirect()->route('developer.dashboard')
                ->with('success', 'Welcome to Developer Portal!');
        }

        return back()->withErrors(['password' => 'Invalid admin password.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_authenticated');
        return redirect()->route('landing')
            ->with('success', 'Logged out successfully.');
    }
    public function dashboard()
    {
        $totalApks = Apk::count();
        $activeApks = Apk::active()->count();
        $totalDownloads = Apk::sum('download_count');
        $recentApks = Apk::latest()->take(5)->get();
        
        $folders = Apk::selectRaw('folder, COUNT(*) as app_count')
            ->whereNotNull('folder')
            ->groupBy('folder')
            ->orderBy('app_count', 'desc')
            ->get();

        return view('developer.dashboard', compact('totalApks', 'activeApks', 'totalDownloads', 'recentApks', 'folders'));
    }

    public function index()
    {
        $apks = Apk::orderBy('created_at', 'desc')
            ->paginate(20);

        return view('developer.apks.index', compact('apks'));
    }

    public function create()
    {
        $folders = Apk::select('folder')
            ->distinct()
            ->whereNotNull('folder')
            ->orderBy('folder')
            ->pluck('folder');

        return view('developer.apks.create', compact('folders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'apk_file' => 'required|file|mimes:apk|max:102400',
            'app_name' => 'required|string|max:255',
            'package_name' => 'required|string|max:255',
            'version_name' => 'required|string|max:255',
            'version_code' => 'required|integer|min:1',
            'folder' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_notes' => 'nullable|string',
        ]);

        $file = $request->file('apk_file');
        
        $filename = Str::slug($request->app_name) . '_v' . $request->version_code . '_' . time() . '.apk';
        
        $folderPath = 'apks/' . Str::slug($request->folder);
        $filePath = $file->storeAs($folderPath, $filename, 'public');

        $existingApk = Apk::where('package_name', $request->package_name)
            ->where('version_code', $request->version_code)
            ->where('folder', $request->folder)
            ->first();

        if ($existingApk) {
            return back()->withErrors(['version_code' => 'This version already exists for this package in this folder.']);
        }

        // Mark all previous versions of the same package in the same folder as not latest
        Apk::where('package_name', $request->package_name)
            ->where('folder', $request->folder)
            ->update(['is_latest' => false]);

        // Create new APK record
        $apk = Apk::create([
            'app_name' => $request->app_name,
            'package_name' => $request->package_name,
            'version_name' => $request->version_name,
            'version_code' => $request->version_code,
            'folder' => $request->folder,
            'file_path' => $filePath,
            'file_name' => $filename,
            'file_size' => $file->getSize(),
            'description' => $request->description,
            'release_notes' => $request->release_notes,
            'is_active' => true,
            'is_latest' => true, // This will be the latest version
        ]);

        // Double-check: Ensure this is the only latest version for this package
        $latestCount = Apk::where('package_name', $request->package_name)
            ->where('folder', $request->folder)
            ->where('is_latest', true)
            ->count();

        if ($latestCount > 1) {
            // If somehow multiple latest versions exist, fix it
            Apk::where('package_name', $request->package_name)
                ->where('folder', $request->folder)
                ->where('id', '!=', $apk->id)
                ->update(['is_latest' => false]);
        }

        return redirect()->route('developer.apks.index')
            ->with('success', 'APK uploaded successfully!');
    }

    public function show(Apk $apk)
    {
        return view('developer.apks.show', compact('apk'));
    }

    public function toggleStatus(Apk $apk)
    {
        $apk->update(['is_active' => !$apk->is_active]);
        
        return back()->with('success', 'APK status updated successfully!');
    }

    public function destroy(Apk $apk)
    {
        Storage::disk('public')->delete($apk->file_path);
        
        $apk->delete();
        
        return redirect()->route('developer.apks.index')
            ->with('success', 'APK deleted successfully!');
    }

    public function showFolder($folder)
    {
        $apks = Apk::where('folder', $folder)
            ->active()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('developer.apks.folder', compact('apks', 'folder'));
    }

    public function setAsLatest(Apk $apk)
    {
        // Mark all other versions of the same package in the same folder as not latest
        Apk::where('package_name', $apk->package_name)
            ->where('folder', $apk->folder)
            ->where('id', '!=', $apk->id)
            ->update(['is_latest' => false]);

        // Set this APK as the latest version
        $apk->update(['is_latest' => true]);

        return back()->with('success', 'APK set as latest version successfully!');
    }
}
