<?php

namespace App\Http\Controllers\Admin;

use App\Support\AdminRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Media Library: lihat, cari, upload banyak sekaligus, pakai ulang, dan hapus file di storage publik. */
class MediaController extends AdminController
{
    public const FOLDERS = [
        'media' => 'Umum',
        'gallery/items' => 'Galeri',
        'teachers' => 'Dosen',
        'blog/posts' => 'Berita',
        'research/topics' => 'Riset',
    ];

    public function index(Request $request)
    {
        $files = $this->files($request);
        $folders = $this->folderCounts();

        return view('admin.media.index', [
            'files' => $files,
            'folders' => $folders,
            'uploadFolders' => self::FOLDERS,
            'filters' => $request->only('q', 'folder', 'type', 'sort'),
            'totalBytes' => $files->sum('size'),
        ]);
    }

    /** Daftar JSON untuk jendela "Pilih dari Media Library" di form. */
    public function json(Request $request)
    {
        return response()->json($this->files($request)->take(300)->values());
    }

    public function store(Request $request)
    {
        $request->validate([
            'folder' => ['required', 'in:' . implode(',', array_keys(self::FOLDERS))],
            'files' => ['required', 'array', 'max:30'],
            'files.*' => ['file', 'max:' . self::MAX_KB, 'mimetypes:' . self::IMAGE_MIMES . ',application/pdf'],
        ]);

        $saved = [];
        foreach ($request->file('files') as $file) {
            $saved[] = $this->storeUpload($file, $request->folder);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => count($saved) . ' file berhasil diupload.',
                'redirect' => route('admin.media.index', ['folder' => $request->folder]),
                'paths' => $saved,
            ]);
        }

        return redirect()->route('admin.media.index')->with('success', count($saved) . ' file berhasil diupload.');
    }

    public function destroy(Request $request)
    {
        $path = (string) $request->input('path');
        abort_unless(Str::startsWith($path, 'storage/') && !Str::contains($path, '..'), 422);

        $usages = AdminRegistry::usages($path);
        if ($usages && !$request->boolean('force')) {
            $msg = 'File masih dipakai oleh: ' . collect($usages)->map(fn ($u) => $u['label'] . ' "' . $u['title'] . '"')->implode(', ');
            return $request->expectsJson()
                ? response()->json(['message' => $msg], 409)
                : back()->withErrors(['path' => $msg]);
        }

        Storage::disk('public')->delete(Str::after($path, 'storage/'));

        return $this->done($request, 'File ' . basename($path) . ' dihapus.');
    }

    private function files(Request $request)
    {
        $disk = Storage::disk('public');
        $usage = AdminRegistry::usageMap();
        $q = Str::lower((string) $request->input('q'));
        $folder = $request->input('folder');
        $type = $request->input('type');

        $files = collect($disk->allFiles($folder ?: null))
            ->reject(fn ($f) => Str::startsWith(basename($f), '.'))
            ->map(function ($f) use ($disk, $usage) {
                $abs = $disk->path($f);
                $ext = Str::lower(pathinfo($f, PATHINFO_EXTENSION));
                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);
                $dim = ($isImage && $ext !== 'svg') ? @getimagesize($abs) : null;
                $public = 'storage/' . $f;

                return [
                    'path' => $public,
                    'url' => asset($public),
                    'name' => basename($f),
                    'folder' => dirname($f),
                    'ext' => $ext,
                    'is_image' => $isImage,
                    'size' => $disk->size($f),
                    'width' => $dim[0] ?? null,
                    'height' => $dim[1] ?? null,
                    'modified' => $disk->lastModified($f),
                    'used_by' => array_values(array_unique($usage[$public] ?? [])),
                ];
            });

        if ($q !== '') {
            $files = $files->filter(fn ($f) => Str::contains(Str::lower($f['name']), $q));
        }
        if ($type === 'unused') {
            $files = $files->filter(fn ($f) => empty($f['used_by']));
        } elseif ($type === 'large') {
            $files = $files->filter(fn ($f) => $f['size'] > 800 * 1024);
        } elseif ($type === 'image') {
            $files = $files->filter(fn ($f) => $f['is_image']);
        }

        $sorted = match ($request->input('sort')) {
            'name' => $files->sortBy('name'),
            'size' => $files->sortByDesc('size'),
            default => $files->sortByDesc('modified'),
        };

        return $sorted->values();
    }

    private function folderCounts(): array
    {
        $disk = Storage::disk('public');
        $out = [];
        foreach (self::FOLDERS as $dir => $label) {
            $out[$dir] = ['label' => $label, 'count' => $disk->exists($dir) ? count($disk->allFiles($dir)) : 0];
        }
        return $out;
    }
}
