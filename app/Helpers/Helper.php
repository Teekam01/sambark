<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

/**
 * Generate a unique transaction ID with timestamp and milliseconds.
 */
function generateTransactionId(): string
{
    $micro = now()->format('u');
    $milliseconds = substr($micro, 0, 3);
    return 'TXN' . now()->format('YmdHis') . $milliseconds;
}


function uploadToS3(UploadedFile $file, string $folder = 'uploads'): string|false
{
    try {
        $extension = $file->getClientOriginalExtension() ?: 'bin';
        $fileName = uniqid('upload_', true) . '.' . $extension;
        $s3Path = $folder . '/' . $fileName;

        $put = Storage::disk('s3')->put($s3Path, file_get_contents($file));

        if (!$put) {
            Log::error('Failed to upload file to S3.', [
                'folder'   => $folder,
                'fileName' => $fileName,
                'disk'     => 's3',
            ]);
            return false;
        }

        return Storage::disk('s3')->url($s3Path);
    } catch (\Throwable $e) {
        Log::error('Exception during S3 file upload.', [
            'error'   => $e->getMessage(),
            'file'    => $file->getClientOriginalName(),
            'folder'  => $folder,
            'trace'   => $e->getTraceAsString(),
        ]);
        return false;
    }
}
