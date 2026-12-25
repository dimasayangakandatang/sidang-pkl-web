@extends('layouts.app')

@section('title', 'Tambah Warga')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Tambah Warga</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('residents.index') }}">Warga</a></li>
                    <li class="breadcrumb-item active">Tambah Warga</li>
                </ol>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Informasi Warga</h4>

                <form action="{{ route('residents.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="text" class="form-control" id="nik" name="nik" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kk_number" class="form-label">Nomor KK</label>
                                <input type="text" class="form-control" id="kk_number" name="kk_number" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone_number" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="house_number" class="form-label">Nomor Rumah</label>
                                <input type="text" class="form-control" id="house_number" name="house_number" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="residence_status" class="form-label">Status Tempat Tinggal</label>
                                <select class="form-select" id="residence_status" name="residence_status" required>
                                    <option value="milik">Milik Sendiri</option>
                                    <option value="kontrak">Kontrak</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="previous_address" class="form-label">Alamat Asal / Domisili Sebelumnya</label>
                                <textarea class="form-control" id="previous_address" name="previous_address" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="religion" class="form-label">Agama</label>
                                <select class="form-select" id="religion" name="religion">
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="gender" name="gender">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="occupation" class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control" id="occupation" name="occupation" placeholder="Contoh: Wiraswasta, PNS, Karyawan Swasta">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ktp_file" class="form-label">Upload KTP</label>
                                <input type="file" class="form-control" id="ktp_file" name="ktp_file" accept="image/*,application/pdf">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kk_file" class="form-label">Upload KK</label>
                                <input type="file" class="form-control" id="kk_file" name="kk_file" accept="image/*,application/pdf">
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h4 class="card-title mb-4">Anggota Keluarga</h4>
                    
                    <div id="family-members-container">
                        <div class="row family-member-row mb-3">
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="family_members[0][name]" placeholder="Nama Anggota Keluarga" required>
                            </div>
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="family_members[0][relation]" placeholder="Hubungan Keluarga" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-member" disabled>Hapus</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-secondary mb-3" id="add-member">Tambah Anggota Keluarga</button>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary w-md">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let memberIndex = 1;
        $('#add-member').click(function() {
            let html = `
                <div class="row family-member-row mb-3">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="family_members[${memberIndex}][name]" placeholder="Nama Anggota Keluarga" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="family_members[${memberIndex}][relation]" placeholder="Hubungan Keluarga" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-member">Hapus</button>
                    </div>
                </div>
            `;
            $('#family-members-container').append(html);
            memberIndex++;
        });

        $(document).on('click', '.remove-member', function() {
            $(this).closest('.family-member-row').remove();
        });
    });
</script>
@endpush
