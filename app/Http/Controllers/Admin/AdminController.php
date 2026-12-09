<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminRegistry;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Basis semua controller admin.
 *
 * Konvensi field upload (lihat komponen <x-admin.upload>), untuk field bernama "image":
 *   image           file baru (sudah dioptimasi di browser sesuai pengaturan admin)
 *   image_library   path yang dipilih dari Media Library (storage/...)
 *   image_filename  nama file kustom (opsional, untuk SEO)
 *   image_remove    "1" bila gambar saat ini ingin dihapus
 */
abstract class AdminController extends Controller
{
    public const IMAGE_MIMES = 'image/jpeg,image/png,image/webp,image/gif,image/svg+xml';
    public const MAX_KB = 10240;

    /** Aturan validasi standar untuk satu field upload gambar. */
    protected function imageRules(string $field, bool $required = false): array
    {
        return [
            $field => [$required ? 'required_without:' . $field . '_library' : 'nullable', 'file', 'max:' . self::MAX_KB, 'mimetypes:' . self::IMAGE_MIMES],
            $field . '_library' => ['nullable', 'string', 'max:500'],
            $field . '_filename' => ['nullable', 'string', 'max:120'],
            $field . '_remove' => ['nullable', 'boolean'],
        ];
    }

    /** Tentukan path gambar baru berdasarkan input (upload / library / hapus / tetap). */
    protected function resolveImage(Request $request, string $field, string $dir, ?string $current = null): ?string
    {
        $path = $current;

        if ($request->boolean($field . '_remove')) {
            $path = null;
        }

        if ($request->hasFile($field)) {
            return $this->storeUpload($request->file($field), $dir, $request->input($field . '_filename'));
        }

        $library = $request->input($field . '_library');
        if ($library && $this->isValidLibraryPath($library)) {
            return $library;
        }

        return $path;
    }

    protected function storeUpload(UploadedFile $file, string $dir, ?string $customName = null): string
    {
        $base = Str::slug($customName ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
        $base = Str::limit($base, 80, '');
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        $name = $base . '-' . Str::lower(Str::random(5)) . '.' . $ext;

        return 'storage/' . $file->storeAs($dir, $name, 'public');
    }

    protected function isValidLibraryPath(string $path): bool
    {
        return Str::startsWith($path, 'storage/')
            && !Str::contains($path, '..')
            && Storage::disk('public')->exists(Str::after($path, 'storage/'));
    }

    /** Hapus file lama yang sudah tidak dipakai oleh data mana pun. */
    protected function cleanupFiles(array $paths): void
    {
        foreach (array_unique(array_filter($paths)) as $path) {
            if (Str::startsWith($path, 'storage/') && count(AdminRegistry::usages($path)) === 0) {
                Storage::disk('public')->delete(Str::after($path, 'storage/'));
            }
        }
    }

    /** Respon sukses: JSON untuk submit via AJAX (progress bar), redirect untuk form biasa. */
    protected function done(Request $request, string $message, ?string $redirect = null)
    {
        AdminRegistry::flushFrontendCache();
        $redirect = $redirect ?: url()->previous();

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'redirect' => $redirect]);
        }

        return redirect($redirect)->with('success', $message);
    }

    protected function slugFrom(?string $slug, string $fallback): string
    {
        return Str::slug($slug ?: $fallback) ?: Str::lower(Str::random(8));
    }
}
