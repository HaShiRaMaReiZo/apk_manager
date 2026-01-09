<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Apk;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        try {
            $folders = Apk::selectRaw('folder, COUNT(*) as app_count')
                ->active()
                ->whereNotNull('folder')
                ->groupBy('folder')
                ->orderBy('folder')
                ->get();

            return view('client.index', compact('folders'));
        } catch (\Exception $e) {
            $folders = collect();
            return view('client.index', compact('folders'));
        }
    }

    public function showFolder($folder)
    {
        $apks = Apk::where('folder', $folder)
            ->active()
            ->latest()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        if ($apks->isEmpty()) {
            return redirect()->route('client.index')
                ->with('error', 'No apps found in this folder.');
        }

        return view('client.folder', compact('apks', 'folder'));
    }

    public function show(Apk $apk)
    {
        if (!$apk->is_active) {
            abort(404, 'APK not available');
        }

        return view('client.show', compact('apk'));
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

    public function search(Request $request)
    {
        $query = $request->get('q');
        $folder = $request->get('folder');

        $apks = Apk::active()
            ->when($query, function ($q) use ($query) {
                return $q->where('app_name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })
            ->when($folder, function ($q) use ($folder) {
                return $q->where('folder', $folder);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $folders = Apk::select('folder')
            ->active()
            ->distinct()
            ->orderBy('folder')
            ->pluck('folder');

        return view('client.search', compact('apks', 'query', 'folder', 'folders'));
    }
}
