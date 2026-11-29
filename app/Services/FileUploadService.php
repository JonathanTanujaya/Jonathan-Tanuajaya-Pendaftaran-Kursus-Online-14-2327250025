<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileUploadService
{
    public function storePrivateProof(UploadedFile $file): string
    {
        return $file->store('payments', 'local');
    }

    public function streamPrivateProof(string $path): StreamedResponse
    {
        if (! Storage::disk('local')->exists($path)) {
            abort(404, 'Data tidak ditemukan.');
        }

        return Storage::disk('local')->response($path);
    }

    public function storePublicImage(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    public function delete(string $disk, ?string $path): void
    {
        if (filled($path) && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
