<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Upload gambar langsung ke folder public/images/<folder>,
 * sama seperti gambar menu bawaan, jadi tidak perlu `storage:link`
 * dan view lama tetap memakai asset('images/...').
 */
class UploadGambar
{
    public static function simpan(UploadedFile $file, string $folder): string
    {
        $nama = 'u_' . time() . '_' . Str::lower(Str::random(6)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/' . $folder), $nama);

        return $nama;
    }

    /** Hanya menghapus file hasil upload (prefix "u_"), gambar bawaan aman. */
    public static function hapus(?string $nama, string $folder): void
    {
        if (! $nama || ! str_starts_with($nama, 'u_')) {
            return;
        }

        $path = public_path('images/' . $folder . '/' . $nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
