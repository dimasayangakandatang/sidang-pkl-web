<!doctype html>
<html lang="en">

    <head>
        
        <meta charset="utf-8" />
        <title>Registrasi Warga Baru | RT Data Management</title>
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
                                            <h5 class="text-primary">Registrasi Warga Baru</h5>
                                            <p>Silahkan isi data diri Anda untuk mendaftar.</p>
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

                                    <form class="needs-validation" action="{{ route('public.register.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                                        </div>
                
                                        <div class="mb-3">
                                            <label for="kk_number" class="form-label">Nomor KK</label>
                                            <input type="text" class="form-control" id="kk_number" name="kk_number" placeholder="Masukkan nomor KK" required>
                                        </div>
                
                                        <div class="mb-3">
                                            <label for="phone_number" class="form-label">Nomor Telepon</label>
                                            <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="Masukkan nomor telepon aktif" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="house_number" class="form-label">Nomor Rumah</label>
                                            <input type="text" class="form-control" id="house_number" name="house_number" placeholder="Masukkan nomor rumah" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="residence_status" class="form-label">Status Tempat Tinggal</label>
                                            <select class="form-select" id="residence_status" name="residence_status" required>
                                                <option value="milik">Milik Sendiri</option>
                                                <option value="kontrak">Kontrak</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="previous_address" class="form-label">Alamat Asal / Domisili Sebelumnya</label>
                                            <textarea class="form-control" id="previous_address" name="previous_address" rows="3" placeholder="Masukkan alamat asal"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="ktp_file" class="form-label">Upload KTP</label>
                                            <input type="file" class="form-control" id="ktp_file" name="ktp_file" accept="image/*,application/pdf">
                                        </div>

                                        <div class="mb-3">
                                            <label for="kk_file" class="form-label">Upload KK</label>
                                            <input type="file" class="form-control" id="kk_file" name="kk_file" accept="image/*,application/pdf">
                                        </div>
                    
                                        <div class="mt-4 d-grid">
                                            <button class="btn btn-primary waves-effect waves-light" type="submit">Daftar</button>
                                        </div>

                                        <div class="mt-4 text-center">
                                            <p>Sudah terdaftar? <a href="{{ route('login') }}" class="fw-medium text-primary"> Login </a> </p>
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
    </body>
</html>
