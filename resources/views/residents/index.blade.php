@extends('layouts.app')

@section('title', 'Data Warga')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Data Warga</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Warga</a></li>
                    <li class="breadcrumb-item active">Daftar Warga</li>
                </ol>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-4">
                        <div class="search-box me-2 mb-2 d-inline-block">
                            <div class="position-relative">
                                <input type="text" class="form-control" placeholder="Search...">
                                <i class="bx bx-search-alt search-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="text-sm-end">
                            <a href="{{ route('residents.create') }}" class="btn btn-success btn-rounded waves-effect waves-light mb-2 me-2"><i class="mdi mdi-plus me-1"></i> Tambah Warga</a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-nowrap table-check">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 20px;" class="align-middle">
                                    <div class="form-check font-size-16">
                                        <input class="form-check-input" type="checkbox" id="checkAll">
                                        <label class="form-check-label" for="checkAll"></label>
                                    </div>
                                </th>
                                <th class="align-middle">Nama</th>
                                <th class="align-middle">No KK</th>
                                <th class="align-middle">No Telepon</th>
                                <th class="align-middle">No Rumah</th>
                                <th class="align-middle">Status</th>
                                <th class="align-middle">Jml Keluarga</th>
                                <th class="align-middle">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($residents as $resident)
                            <tr>
                                <td>
                                    <div class="form-check font-size-16">
                                        <input class="form-check-input" type="checkbox" id="orderidcheck{{ $resident->id }}">
                                        <label class="form-check-label" for="orderidcheck{{ $resident->id }}"></label>
                                    </div>
                                </td>
                                <td><a href="javascript: void(0);" class="text-body fw-bold">{{ $resident->name }}</a> </td>
                                <td>{{ $resident->kk_number }}</td>
                                <td>{{ $resident->phone_number }}</td>
                                <td>{{ $resident->house_number }}</td>
                                <td>
                                    <span class="badge badge-pill badge-soft-{{ $resident->residence_status == 'milik' ? 'success' : 'warning' }} font-size-12">{{ ucfirst($resident->residence_status) }}</span>
                                </td>
                                <td>{{ $resident->family_members_count }}</td>
                                <td>
                                    <div class="d-flex gap-3">
                                        @if($resident->ktp_file)
                                            <a href="{{ route('residents.files.download', ['residentId' => $resident->id, 'fileType' => 'ktp']) }}" target="_blank" class="text-info" title="Lihat KTP"><i class="mdi mdi-card-account-details font-size-18"></i></a>
                                        @endif
                                        @if($resident->kk_file)
                                            <a href="{{ route('residents.files.download', ['residentId' => $resident->id, 'fileType' => 'kk']) }}" target="_blank" class="text-primary" title="Lihat KK"><i class="mdi mdi-file-document font-size-18"></i></a>
                                        @endif
                                        <a href="{{ route('residents.edit', $resident->id) }}" class="text-success"><i class="mdi mdi-pencil font-size-18"></i></a>
                                        <form action="{{ route('residents.destroy', $resident->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-danger border-0 bg-transparent p-0"><i class="mdi mdi-delete font-size-18"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection
