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
     * Ensure the current authenticated user is authorized to access post media.
     */
    protected function ensureMediaAccess(): void
    {
        if (!Auth::check() || !(checkUserPermission('add_post') || checkUserPermission('manage_own_posts') || checkUserPermission('manage_all_posts'))) {
            abort(403, 'Unauthorized media access.');
        }
    }

    /**
     * Get list of media images with optional search, scoped by ownership for authors.
     */
    public function index(Request $request): JsonResponse
    {
        $this->ensureMediaAccess();

        $query = MediaImage::query()->orderBy('id', 'desc');

        if (!checkUserPermission('manage_all_posts')) {
            $query->where('user_id', Auth::id());
        }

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
        $this->ensureMediaAccess();

        $request->validate([
            'files' => 'nullable|array',
            'files.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $uploaded = [];
        $uploadDir = public_path('uploads/images');
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        $files = [];
        if ($request->hasFile('files')) {
            $files = $request->file('files');
        } elseif ($request->hasFile('file')) {
            $files = [$request->file('file')];
        }

        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $origName = Str::limit(strip_tags(basename($file->getClientOriginalName())), 180, '');
                $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');
                $filename = 'img_' . Str::uuid() . '.' . $ext;
                $size = round($file->getSize() / 1024, 1) . ' KB';

                $file->move($uploadDir, $filename);
                $relPath = 'uploads/images/' . $filename;

                $media = MediaImage::create([
                    'user_id' => Auth::id(),
                    'file_name' => $origName ?: $filename,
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

    /**
     * Delete a media image, enforcing ownership for non-admin/non-moderator authors.
     */
    public function destroy(MediaImage $media): JsonResponse
    {
        $this->ensureMediaAccess();

        if (!checkUserPermission('manage_all_posts') && (int) $media->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized. You can only delete your own media files.');
        }

        $relativePath = ltrim(str_replace('\\', '/', (string) $media->file_path), '/');
        if (str_starts_with($relativePath, 'uploads/images/')) {
            $fullPath = public_path($relativePath);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media deleted successfully.',
        ]);
    }
}

