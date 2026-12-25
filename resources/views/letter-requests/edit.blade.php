@extends('layouts.app')

@section('title', 'Edit Permintaan Surat')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Edit Permintaan Surat</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('letter-requests.index') }}">Permintaan Surat</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Edit Informasi Permintaan</h4>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('letter-requests.update', $letterRequest->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $letterRequest->name }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ktp_number" class="form-label">Nomor KTP (NIK)</label>
                                <input type="text" class="form-control" id="ktp_number" name="ktp_number" value="{{ $letterRequest->ktp_number }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ $letterRequest->email }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="letter_number" class="form-label">Nomor Surat</label>
                                <input type="text" class="form-control" id="letter_number" name="letter_number" value="{{ $letterRequest->letter_number }}" placeholder="Akan digenerate otomatis jika kosong">
                                <small class="text-muted">Biarkan kosong untuk auto-generate saat status Approved</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="purpose" class="form-label">Keperluan</label>
                        <textarea class="form-control" id="purpose" name="purpose" rows="3" required>{{ $letterRequest->purpose }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending" {{ $letterRequest->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $letterRequest->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $letterRequest->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('letter-requests.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
