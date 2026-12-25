<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResidentController extends Controller
{
    public function index()
    {
        $residents = Resident::with('familyMembers')->latest()->get();
        return view('residents.index', compact('residents'));
    }

    public function create()
    {
        return view('residents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kk_number' => 'required|string|max:255',
            'nik' => 'required|string|max:16|unique:residents,nik',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'house_number' => 'required|string|max:50',
            'residence_status' => 'required|in:milik,kontrak',
            'previous_address' => 'nullable|string',
            'religion' => 'nullable|string|max:50',
            'gender' => 'nullable|in:L,P',
            'occupation' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'family_members' => 'nullable|array',
            'family_members.*.name' => 'required|string',
            'family_members.*.relation' => 'required|string',
            'ktp_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kk_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $ktpPath = $this->uploadFile($request, 'ktp_file');
        $kkPath = $this->uploadFile($request, 'kk_file');

        DB::transaction(function () use ($request, $ktpPath, $kkPath) {
            $resident = Resident::create([
                'kk_number' => $request->kk_number,
                'nik' => $request->nik,
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'house_number' => $request->house_number,
                'family_members_count' => count($request->family_members ?? []),
                'residence_status' => $request->residence_status,
                'previous_address' => $request->previous_address,
                'religion' => $request->religion,
                'gender' => $request->gender,
                'occupation' => $request->occupation,
                'email' => $request->email,
                'ktp_file' => $ktpPath,
                'kk_file' => $kkPath,
            ]);

            if ($request->has('family_members')) {
                foreach ($request->family_members as $member) {
                    $resident->familyMembers()->create($member);
                }
            }
        });

        return redirect()->route('residents.index')->with('success', 'Resident created successfully.');
    }

    public function edit(Resident $resident)
    {
        $resident->load('familyMembers');
        return view('residents.edit', compact('resident'));
    }

    public function update(Request $request, Resident $resident)
    {
        $request->validate([
            'kk_number' => 'required|string|max:255',
            'nik' => 'required|string|max:16|unique:residents,nik,' . $resident->id,
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'house_number' => 'required|string|max:50',
            'residence_status' => 'required|in:milik,kontrak',
            'previous_address' => 'nullable|string',
            'religion' => 'nullable|string|max:50',
            'gender' => 'nullable|in:L,P',
            'occupation' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'family_members' => 'nullable|array',
            'family_members.*.name' => 'required|string',
            'family_members.*.relation' => 'required|string',
            'ktp_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kk_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $ktpPath = $this->uploadFile($request, 'ktp_file');
        $kkPath = $this->uploadFile($request, 'kk_file');

        DB::transaction(function () use ($request, $resident, $ktpPath, $kkPath) {
            $dataToUpdate = [
                'kk_number' => $request->kk_number,
                'nik' => $request->nik,
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'house_number' => $request->house_number,
                'family_members_count' => count($request->family_members ?? []),
                'residence_status' => $request->residence_status,
                'previous_address' => $request->previous_address,
                'religion' => $request->religion,
                'gender' => $request->gender,
                'occupation' => $request->occupation,
                'email' => $request->email,
            ];

            if ($ktpPath) {
                $dataToUpdate['ktp_file'] = $ktpPath;
            }
            if ($kkPath) {
                $dataToUpdate['kk_file'] = $kkPath;
            }

            $resident->update($dataToUpdate);

            // Sync family members: delete all and recreate (simple approach) or update existing
            // For simplicity, let's delete and recreate for now, or better, handle ID check
            // But to keep it simple as per request "CRUD by admin", I'll just delete and recreate
            $resident->familyMembers()->delete();

            if ($request->has('family_members')) {
                foreach ($request->family_members as $member) {
                    $resident->familyMembers()->create($member);
                }
            }
        });

        return redirect()->route('residents.index')->with('success', 'Resident updated successfully.');
    }

    public function destroy(Resident $resident)
    {
        $resident->delete();
        return redirect()->route('residents.index')->with('success', 'Resident deleted successfully.');
    }

    public function createSelfRegistration()
    {
        return view('public.register');
    }

    public function storeSelfRegistration(Request $request)
    {
        $request->validate([
            'kk_number' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'house_number' => 'required|string|max:50',
            'residence_status' => 'required|in:milik,kontrak',
            'previous_address' => 'nullable|string',
            'ktp_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kk_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $ktpPath = $this->uploadFile($request, 'ktp_file');
        $kkPath = $this->uploadFile($request, 'kk_file');

        Resident::create([
            'kk_number' => $request->kk_number,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'house_number' => $request->house_number,
            'family_members_count' => 0, // Initial count
            'residence_status' => $request->residence_status,
            'previous_address' => $request->previous_address,
            'ktp_file' => $ktpPath,
            'kk_file' => $kkPath,
        ]);

        return redirect()->route('public.register')->with('success', 'Data berhasil dikirim. Silahkan tunggu konfirmasi dari Admin.');
    }

    private function uploadFile(Request $request, $key)
    {
        if ($request->hasFile($key)) {
            // Determine subdirectory based on file type (ktp or kk)
            $subfolder = str_replace('_file', '', $key); // 'ktp_file' -> 'ktp', 'kk_file' -> 'kk'
            // Store in private documents disk with subdirectory
            return $request->file($key)->store($subfolder, 'private_documents');
        }
        return null;
    }
}
