<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pengantar - {{ $letterRequest->name }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 3px double black;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2, .header h3, .header p {
            margin: 0;
        }
        .content {
            margin-bottom: 50px;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }
        .signature {
            text-align: center;
            width: 200px;
        }
        .signature p {
            margin-bottom: 60px;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print" style="margin-bottom: 20px; text-align: right;">
            <button onclick="window.print()">Cetak Surat</button>
        </div>

        <div class="header">
            <h3>RUKUN TETANGGA (RT) 001 / RW 002</h3>
            <h2>KELURAHAN CONTOH</h2>
            <p>KECAMATAN CONTOH, KOTA CONTOH</p>
            <p style="font-size: 12px; font-weight: normal;">Alamat: Jl. Contoh No. 123, Kota Contoh</p>
        </div>

        <div class="content">
            <h3 style="text-align: center; text-decoration: underline; margin-bottom: 5px;">SURAT PENGANTAR</h3>
            <p style="text-align: center; margin-top: 0;">Nomor: {{ $letterRequest->letter_number ?? '.../RT.04/.../...' }}</p>

            <p style="margin-top: 30px;">Yang bertanda tangan di bawah ini Ketua RT 001 RW 002 Kelurahan Contoh, Kecamatan Contoh, Kota Contoh, menerangkan bahwa:</p>

            <table style="width: 100%; margin-left: 20px;">
                <tr>
                    <td style="width: 180px;">Nama Lengkap</td>
                    <td>: {{ $letterRequest->resident ? $letterRequest->resident->name : $letterRequest->name }}</td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: {{ $letterRequest->resident ? ($letterRequest->resident->gender == 'L' ? 'Laki-laki' : 'Perempuan') : '-' }}</td>
                </tr>
                <tr>
                    <td>Tempat/Tgl. Lahir</td>
                    <td>: - </td> <!-- Data belum tersedia di database -->
                </tr>
                <tr>
                    <td>Bangsa/Agama</td>
                    <td>: Indonesia / {{ $letterRequest->resident ? $letterRequest->resident->religion : '-' }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan</td>
                    <td>: {{ $letterRequest->resident ? $letterRequest->resident->occupation : '-' }}</td>
                </tr>
                <tr>
                    <td>No. KTP / NIK</td>
                    <td>: {{ $letterRequest->resident ? $letterRequest->resident->nik : $letterRequest->ktp_number }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: {{ $letterRequest->resident ? 'Jl. Contoh No. ' . $letterRequest->resident->house_number : '-' }}</td>
                </tr>
                <tr>
                    <td>Keperluan</td>
                    <td>: {{ $letterRequest->purpose }}</td>
                </tr>
            </table>

            <p>Orang tersebut diatas adalah benar-benar warga kami yang berdomisili di lingkungan RT 001 RW 002 Kelurahan Contoh.</p>
            <p>Demikian surat pengantar ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
        </div>

        <div class="footer">
            <div class="signature">
                <p>Mengetahui,</p>
                <p>Ketua RW 002</p>
                <br><br><br>
                <p>( ........................... )</p>
            </div>
            <div class="signature">
                <p>Kota Contoh, {{ date('d F Y', strtotime($letterRequest->updated_at)) }}</p>
                <p>Ketua RT 001</p>
                <br><br><br>
                <p>( ........................... )</p>
            </div>
        </div>
    </div>
</body>
</html>
