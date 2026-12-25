<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileDownloadController extends Controller
{
    public function download(Request $request, $residentId, $fileType)
    {
        // Find the resident
        $resident = Resident::findOrFail($residentId);

        // Authorization check
        $user = $request->user();
        if (!$resident->canBeAccessedBy($user)) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        // Validate file type
        if (!in_array($fileType, ['ktp', 'kk'])) {
            abort(404, 'Tipe file tidak valid.');
        }

        // Get the file path
        $fileField = $fileType . '_file';
        $filePath = $resident->$fileField;

        if (!$filePath) {
            abort(404, 'File tidak ditemukan.');
        }

        // Check if file exists in storage
        if (!Storage::disk('private_documents')->exists($filePath)) {
            abort(404, 'File tidak ditemukan di storage.');
        }

        // Get file contents
        $file = Storage::disk('private_documents')->get($filePath);
        $mimeType = Storage::disk('private_documents')->mimeType($filePath);

        // Return file as response
        return response($file, 200)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . basename($filePath) . '"');
    }
}
