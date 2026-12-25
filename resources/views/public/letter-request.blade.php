<!doctype html>
<html lang="en">

    <head>
        
        <meta charset="utf-8" />
        <title>Request Surat Pengantar | RT Data Management</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="RT Data Management System" name="description" />
        <meta content="Themesbrand" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

        <!-- Bootstrap Css -->
        <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />

    </head>

    <body>
        <div class="account-pages my-5 pt-sm-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card overflow-hidden">
                            <div class="bg-primary bg-soft">
                                <div class="row">
                                    <div class="col-7">
                                        <div class="text-primary p-4">
                                            <h5 class="text-primary">Request Surat Pengantar</h5>
                                            <p>Isi form untuk mengajukan surat pengantar.</p>
                                        </div>
                                    </div>
                                    <div class="col-5 align-self-end">
                                        <img src="{{ asset('assets/images/profile-img.png') }}" alt="" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-0"> 
                                <div>
                                    <a href="{{ url('/') }}">
                                        <div class="avatar-md profile-user-wid mb-4">
                                            <span class="avatar-title rounded-circle bg-light">
                                                <img src="{{ asset('assets/images/logo.svg') }}" alt="" class="rounded-circle" height="34">
                                            </span>
                                        </div>
                                    </a>
                                </div>
                                <div class="p-2">
                                    @if(session('success'))
                                        <div class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    <form class="needs-validation" action="{{ route('public.letter-request.store') }}" method="POST">
                                        @csrf
                
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                                        </div>
                
                                        <div class="mb-3">
                                            <label for="ktp_number" class="form-label">Nomor KTP (NIK)</label>
                                            <input type="text" class="form-control" id="ktp_number" name="ktp_number" value="{{ old('ktp_number') }}" placeholder="Masukkan NIK" required>
                                            <small class="text-muted">NIK harus sudah terdaftar sebagai warga</small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email">
                                            <small class="text-muted">Email akan otomatis terisi jika sudah terdaftar. Jika belum, silakan isi manual.</small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="purpose" class="form-label">Keperluan</label>
                                            <textarea class="form-control" id="purpose" name="purpose" rows="3" placeholder="Contoh: Pembuatan KTP Baru, SKCK, dll" required>{{ old('purpose') }}</textarea>
                                        </div>
                    
                                        <div class="mt-4 d-grid">
                                            <button class="btn btn-primary waves-effect waves-light" type="submit">Kirim Permintaan</button>
                                        </div>

                                        @if(session('error'))
                                            <div class="mt-3 text-center">
                                                <span class="badge bg-danger p-2" style="font-size: 0.9rem;">
                                                    <i class="mdi mdi-alert-circle-outline me-1"></i>
                                                    {{ session('error') }}
                                                </span>
                                            </div>
                                        @endif

                                        @if($errors->any())
                                            <div class="mt-3 text-center">
                                                @foreach($errors->all() as $error)
                                                    <span class="badge bg-warning text-dark p-2 mb-1 d-block" style="font-size: 0.9rem;">
                                                        <i class="mdi mdi-alert-outline me-1"></i>
                                                        {{ $error }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="mt-4 text-center">
                                            <p>Kembali ke <a href="{{ url('/') }}" class="fw-medium text-primary"> Beranda </a> </p>
                                        </div>
                
                                    </form>
                                </div>
            
                            </div>
                        </div>
                        <div class="mt-5 text-center">
                            
                            <div>
                                <p>© <script>document.write(new Date().getFullYear())</script> Skote. Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand</p>
                            </div>
                        </div>
            
                    </div>
                </div>
            </div>
        </div>

        <!-- JAVASCRIPT -->
        <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

        <!-- App js -->
        <script src="{{ asset('assets/js/app.js') }}"></script>

        <script>
            $(document).ready(function() {
                $('#ktp_number').on('blur', function() {
                    var nik = $(this).val();
                    if (nik.length >= 16) {
                        $.ajax({
                            url: '/api/check-nik',
                            type: 'GET',
                            data: { nik: nik },
                            success: function(response) {
                                if (response.status === 'success') {
                                    if (response.data.name) {
                                        $('#name').val(response.data.name);
                                    }
                                    if (response.data.email) {
                                        $('#email').val(response.data.email);
                                    }
                                }
                            },
                            error: function(xhr) {
                                // NIK not found or error, let user fill manually
                                console.log('NIK check failed or not found');
                            }
                        });
                    }
                });
            });
        </script>
    </body>
</html>
