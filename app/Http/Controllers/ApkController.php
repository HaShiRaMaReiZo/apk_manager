<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Apk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApkController extends Controller
{
    /**
     * Display a listing of APK files
     */
    public function index()
    {
        $apks = Apk::active()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('apks.index', compact('apks'));
    }

    /**
     * Show the form for creating a new APK
     */
    public function create()
    {
        return view('apks.create');
    }

    /**
     * Store a newly uploaded APK file
     */
    public function store(Request $request)
    {
        $request->validate([
            'apk_file' => 'required|file|mimes:apk|max:102400', // Max 100MB
            'app_name' => 'required|string|max:255',
            'package_name' => 'required|string|max:255',
            'version_name' => 'required|string|max:255',
            'version_code' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'release_notes' => 'nullable|string',
        ]);

        $file = $request->file('apk_file');
        
        // Generate unique filename
        $filename = Str::slug($request->app_name) . '_v' . $request->version_code . '_' . time() . '.apk';
        
        // Store file in public disk
        $filePath = $file->storeAs('apks', $filename, 'public');

        // Check if this is a new version of existing app
        $existingApk = Apk::where('package_name', $request->package_name)
            ->where('version_code', $request->version_code)
            ->first();

        if ($existingApk) {
            return back()->withErrors(['version_code' => 'This version already exists for this package.']);
        }

        // Mark previous versions as not latest
        Apk::where('package_name', $request->package_name)
            ->update(['is_latest' => false]);

        // Create new APK record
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

    /**
     * Display the specified APK
     */
    public function show(Apk $apk)
    {
        return view('apks.show', compact('apk'));
    }

    /**
     * Download the APK file
     */
    public function download(Apk $apk)
    {
        if (!$apk->is_active) {
            abort(404, 'APK not available');
        }

        $filePath = storage_path('app/public/' . $apk->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        // Increment download count
        $apk->incrementDownloadCount();

        return response()->download($filePath, $apk->file_name);
    }

    /**
     * Get download link for sharing
     */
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

    /**
     * Get latest version of an app
     */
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

    /**
     * Toggle APK active status
     */
    public function toggleStatus(Apk $apk)
    {
        $apk->update(['is_active' => !$apk->is_active]);
        
        return back()->with('success', 'APK status updated successfully!');
    }

    /**
     * Delete APK
     */
    public function destroy(Apk $apk)
    {
        // Delete file from storage
        Storage::disk('public')->delete($apk->file_path);
        
        // Delete record
        $apk->delete();
        
        return redirect()->route('apks.index')
            ->with('success', 'APK deleted successfully!');
    }
}
