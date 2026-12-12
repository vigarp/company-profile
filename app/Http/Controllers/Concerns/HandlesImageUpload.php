<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    /**
     * Simpan gambar ke public/images/uploads dan kembalikan path publiknya.
     */
    protected function storeImage(UploadedFile $file): string
    {
        $directory = public_path('images/uploads');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $name = 'upload-'.time().'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $name);

        return '/images/uploads/'.$name;
    }

    /**
     * Hapus gambar hasil upload. Gambar bawaan seeder (/images/services/...) tidak ikut dihapus.
     */
    protected function deleteImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/images/uploads/upload-')) {
            return;
        }

        $fullPath = public_path(ltrim($path, '/'));

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
