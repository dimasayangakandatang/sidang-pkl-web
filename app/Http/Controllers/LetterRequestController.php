<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewLetterRequestNotification;
use App\Notifications\LetterApprovedNotification;

class LetterRequestController extends Controller
{
    public function create()
    {
        return view('public.letter-request');
    }

    public function store(Request $request)
    {
        // Validate input: NIK must exist, email optional (filled from resident if available)
        $request->validate([
            'name' => 'required|string|max:255',
            'ktp_number' => 'required|string|max:255|exists:residents,nik',
            'email' => 'nullable|email|max:255',
            'purpose' => 'required|string',
        ]);

        // Find resident by NIK
        $resident = Resident::where('nik', $request->ktp_number)->first();
        if (!$resident) {
            return back()->withInput()->with('error', 'NIK tidak terdaftar sebagai warga.');
        }

        // Determine email: use resident email if present, otherwise use manual input
        $email = $resident->email ?? $request->email;
        if (empty($email)) {
            return back()->withInput()->with('error', 'Email belum terdaftar. Silakan isi email secara manual.');
        }

        $letterRequest = LetterRequest::create([
            'resident_id' => $resident->id,
            'name' => $request->name,
            'ktp_number' => $request->ktp_number,
            'email' => $email,
            'purpose' => $request->purpose,
            'status' => 'pending',
        ]);

        // Send notification to admin
        $admins = User::whereHas('roles', function($q) {
            $q->where('slug', 'admin');
        })->get();

        if ($admins->count() > 0) {
            Notification::send($admins, new NewLetterRequestNotification($letterRequest));
        }

        return redirect()->route('public.letter-request')->with('success', 'Permintaan surat berhasil dikirim. Silahkan hubungi RT untuk konfirmasi.');
    }

    public function index()
    {
        $requests = LetterRequest::latest()->get();
        return view('letter-requests.index', compact('requests'));
    }

    public function show(LetterRequest $letterRequest)
    {
        return view('letter-requests.show', compact('letterRequest'));
    }

    public function edit(LetterRequest $letterRequest)
    {
        return view('letter-requests.edit', compact('letterRequest'));
    }

    public function update(Request $request, LetterRequest $letterRequest)
    {
        // If it's just a status update from index page
        if ($request->has('status') && count($request->all()) <= 3) { // _token, _method, status
            $request->validate([
                'status' => 'required|in:pending,approved,rejected',
            ]);

            $oldStatus = $letterRequest->status;
            $letterRequest->update(['status' => $request->status]);

            // Generate letter number when approved for the first time
            if ($request->status === 'approved' && $oldStatus !== 'approved' && !$letterRequest->letter_number) {
                $letterRequest->generateLetterNumber();

                // Send notification to requester
                if ($letterRequest->email) {
                    Notification::route('mail', $letterRequest->email)
                        ->notify(new LetterApprovedNotification($letterRequest));
                }
            }

            return redirect()->route('letter-requests.index')->with('success', 'Status permintaan surat diperbarui.');
        }

        // Full update from edit form
        $request->validate([
            'name' => 'required|string|max:255',
            'ktp_number' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'purpose' => 'required|string',
            'letter_number' => 'nullable|string|max:255',
        ]);

        $letterRequest->update($request->all());

        return redirect()->route('letter-requests.index')->with('success', 'Data permintaan surat berhasil diperbarui.');
    }

    public function resendEmail(LetterRequest $letterRequest)
    {
        if ($letterRequest->status !== 'approved') {
            return back()->with('error', 'Hanya surat yang sudah disetujui yang dapat dikirim ulang.');
        }

        if (!$letterRequest->email) {
            return back()->with('error', 'Email pemohon tidak tersedia.');
        }

        Notification::route('mail', $letterRequest->email)
            ->notify(new LetterApprovedNotification($letterRequest));

        return back()->with('success', 'Email notifikasi berhasil dikirim ulang.');
    }

    public function printImage(LetterRequest $letterRequest)
    {
        if ($letterRequest->status !== 'approved') {
            return back()->with('error', 'Hanya surat yang sudah disetujui yang dapat dicetak.');
        }

        // Path to template image
        $templatePath = public_path('surat-pengantar.png');

        if (!file_exists($templatePath)) {
            return back()->with('error', 'Template surat tidak ditemukan.');
        }

        // Create image instance
        $img = \Intervention\Image\Facades\Image::make($templatePath);

        // Define font settings
        $fontPath = public_path('assets/fonts/Roboto-Regular.ttf'); // Ensure this exists or use default
        $fontSize = 24;
        $color = '#000000';

        // Helper to add text
        $addText = function($image, $text, $x, $y) use ($fontPath, $fontSize, $color) {
            $image->text($text, $x, $y, function($font) use ($fontPath, $fontSize, $color) {
                // $font->file($fontPath); // Use if custom font available
                $font->size($fontSize);
                $font->color($color);
                $font->align('left');
                $font->valign('top');
            });
        };

        // Map data to coordinates (Adjust these coordinates based on actual template)
        // Format: [Text, X, Y]
        $data = [
            [$letterRequest->letter_number, 400, 200], // Nomor Surat
            [$letterRequest->name, 400, 350],          // Nama
            [$letterRequest->ktp_number, 400, 400],    // NIK
            [$letterRequest->resident ? $letterRequest->resident->gender : '-', 400, 450], // Jenis Kelamin
            [$letterRequest->resident ? $letterRequest->resident->religion : '-', 400, 500], // Agama
            [$letterRequest->resident ? $letterRequest->resident->occupation : '-', 400, 550], // Pekerjaan
            [$letterRequest->resident ? $letterRequest->resident->house_number : '-', 400, 600], // Alamat (No Rumah)
            [$letterRequest->purpose, 400, 650],       // Keperluan
            [date('d-m-Y', strtotime($letterRequest->updated_at)), 900, 800], // Tanggal Surat (Approved date)
        ];

        foreach ($data as $item) {
            $addText($img, $item[0], $item[1], $item[2]);
        }

        // Encode image to base64
        $base64 = (string) $img->encode('data-url');
        // Remove the "data:image/png;base64," part if needed, but dompdf handles data URIs
        // Actually, for the view I prepared, I used {{ $image }} inside src="data:image/png;base64,{{ $image }}"
        // So I should pass just the base64 string without the prefix, OR update the view.
        // Let's pass the full data URI and update the view to just use {{ $image }} in src.
        // Wait, Intervention's encode('data-url') returns the full string.

        // Let's use raw base64
        $base64Image = base64_encode($img->encode('png'));

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('letter-requests.pdf-image', ['image' => $base64Image]);

        // Set paper size to A4 or custom matches the image aspect ratio
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('surat-pengantar-' . $letterRequest->letter_number . '.pdf');
    }
}
