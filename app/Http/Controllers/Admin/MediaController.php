<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Get list of media images with optional search.
     */
    public function index(Request $request): JsonResponse
    {
        $query = MediaImage::query()->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where('file_name', 'like', "%{$search}%");
        }

        $images = $query->limit(60)->get()->map(function ($img) {
            return [
                'id' => $img->id,
                'file_name' => $img->file_name,
                'file_path' => $img->file_path,
                'file_size' => $img->file_size,
                'url' => asset($img->file_path),
            ];
        });

        return response()->json([
            'success' => true,
            'images' => $images,
        ]);
    }

    /**
     * Upload one or multiple media images via AJAX.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'files' => 'nullable|array',
            'files.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $uploaded = [];
        $uploadDir = public_path('uploads/images');
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }

        $files = [];
        if ($request->hasFile('files')) {
            $files = $request->file('files');
        } elseif ($request->hasFile('file')) {
            $files = [$request->file('file')];
        }

        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $origName = $file->getClientOriginalName();
                $cleanName = Str::slug(pathinfo($origName, PATHINFO_FILENAME));
                $ext = $file->getClientOriginalExtension();
                $filename = 'img_' . uniqid() . '_' . $cleanName . '.' . $ext;
                $size = round($file->getSize() / 1024, 1) . ' KB';

                $file->move($uploadDir, $filename);
                $relPath = 'uploads/images/' . $filename;

                $media = MediaImage::create([
                    'user_id' => Auth::id() ?? 1,
                    'file_name' => $origName,
                    'file_path' => $relPath,
                    'file_size' => $size,
                ]);

                $uploaded[] = [
                    'id' => $media->id,
                    'file_name' => $media->file_name,
                    'file_path' => $media->file_path,
                    'file_size' => $media->file_size,
                    'url' => asset($media->file_path),
                ];
            }
        }

        return response()->json([
            'success' => count($uploaded) > 0,
            'uploaded' => $uploaded,
        ]);
    }
}

