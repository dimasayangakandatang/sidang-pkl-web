@extends('layouts.app')

@section('title', 'Permintaan Surat')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Permintaan Surat</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Surat</a></li>
                    <li class="breadcrumb-item active">Daftar Permintaan</li>
                </ol>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-nowrap table-check">
                        <thead class="table-light">
                            <tr>
                                <th class="align-middle">Tanggal</th>
                                <th class="align-middle">Nama</th>
                                <th class="align-middle">NIK</th>
                                <th class="align-middle">Keperluan</th>
                                <th class="align-middle">Status</th>
                                <th class="align-middle">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $request)
                            <tr>
                                <td>{{ $request->created_at->format('d M Y') }}</td>
                                <td>{{ $request->name }}</td>
                                <td>{{ $request->ktp_number }}</td>
                                <td>{{ $request->purpose }}</td>
                                <td>
                                    @if($request->status == 'pending')
                                        <span class="badge badge-pill badge-soft-warning font-size-12">Pending</span>
                                    @elseif($request->status == 'approved')
                                        <span class="badge badge-pill badge-soft-success font-size-12">Approved</span>
                                    @else
                                        <span class="badge badge-pill badge-soft-danger font-size-12">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-3">
                                        @if($request->status == 'pending')
                                        <form action="{{ route('letter-requests.update', $request->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                        <form action="{{ route('letter-requests.update', $request->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                        </form>
                                        @endif
                                        
                                        @if($request->status == 'approved')
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                Action <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('letter-requests.show', $request->id) }}" target="_blank">
                                                    <i class="mdi mdi-printer me-2"></i> Print PDF
                                                </a>
                                                <a class="dropdown-item" href="{{ route('letter-requests.print-image', $request->id) }}" target="_blank">
                                                    <i class="mdi mdi-image me-2"></i> Print Image
                                                </a>
                                                <a class="dropdown-item" href="{{ route('letter-requests.edit', $request->id) }}">
                                                    <i class="mdi mdi-pencil me-2"></i> Edit
                                                </a>
                                                <form action="{{ route('letter-requests.resend-email', $request->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="mdi mdi-email-sync me-2"></i> Resend Email
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        @endif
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
