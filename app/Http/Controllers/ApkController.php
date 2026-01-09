<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Apk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApkController extends Controller
{
    public function index()
    {
        $apks = Apk::active()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('apks.index', compact('apks'));
    }

    public function create()
    {
        return view('apks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'apk_file' => 'required|file|mimes:apk|max:102400',
            'app_name' => 'required|string|max:255',
            'package_name' => 'required|string|max:255',
            'version_name' => 'required|string|max:255',
            'version_code' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'release_notes' => 'nullable|string',
        ]);

        $file = $request->file('apk_file');
        
        $filename = Str::slug($request->app_name) . '_v' . $request->version_code . '_' . time() . '.apk';
        
        $filePath = $file->storeAs('apks', $filename, 'public');

        $existingApk = Apk::where('package_name', $request->package_name)
            ->where('version_code', $request->version_code)
            ->first();

        if ($existingApk) {
            return back()->withErrors(['version_code' => 'This version already exists for this package.']);
        }

        Apk::where('package_name', $request->package_name)
            ->update(['is_latest' => false]);

        $apk = Apk::create([
            'app_name' => $request->app_name,
            'package_name' => $request->package_name,
            'version_name' => $request->version_name,
            'version_code' => $request->version_code,
            'file_path' => $filePath,
            'file_name' => $filename,
            'file_size' => $file->getSize(),
            'description' => $request->description,
            'release_notes' => $request->release_notes,
            'is_latest' => true,
        ]);

        return redirect()->route('apk.show', $apk)
            ->with('success', 'APK uploaded successfully!');
    }

    public function show(Apk $apk)
    {
        return view('apks.show', compact('apk'));
    }

    public function download(Apk $apk)
    {
        if (!$apk->is_active) {
            abort(404, 'APK not available');
        }

        $filePath = storage_path('app/public/' . $apk->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        $apk->incrementDownloadCount();

        return response()->download($filePath, $apk->file_name);
    }

    public function getDownloadLink(Apk $apk)
    {
        if (!$apk->is_active) {
            return response()->json(['error' => 'APK not available'], 404);
        }

        return response()->json([
            'download_url' => $apk->download_url,
            'app_name' => $apk->app_name,
            'version_name' => $apk->version_name,
            'file_size' => $apk->file_size_human,
            'download_count' => $apk->download_count
        ]);
    }

    public function getLatestVersion(Request $request)
    {
        $packageName = $request->get('package_name');
        
        if (!$packageName) {
            return response()->json(['error' => 'Package name is required'], 400);
        }

        $apk = Apk::where('package_name', $packageName)
            ->latest()
            ->active()
            ->first();

        if (!$apk) {
            return response()->json(['error' => 'No version found'], 404);
        }

        return response()->json([
            'version_name' => $apk->version_name,
            'version_code' => $apk->version_code,
            'download_url' => $apk->download_url,
            'release_notes' => $apk->release_notes,
            'file_size' => $apk->file_size_human
        ]);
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
        
        return redirect()->route('apks.index')
            ->with('success', 'APK deleted successfully!');
    }
}
