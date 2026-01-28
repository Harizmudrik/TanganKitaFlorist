<!DOCTYPE html>
<html>

<head>
    <title>Bukti Pendaftaran</title>
    <style>
        body {
            font-family: sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .content {
            margin: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .label {
            font-weight: bold;
            width: 150px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>TanganKita Florist</h1>
        <h3>Bukti Pendaftaran Anggota</h3>
    </div>

    <div class="content">
        <p>Terima kasih telah mendaftar di TanganKita Florist. Berikut adalah data diri Anda:</p>

        <table class="table">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td>{{ $user->email }}</td>
            </tr>
            <tr>
                <td class="label">No. WhatsApp</td>
                <td>{{ $user->phone }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td>{{ $user->address ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Provinsi</td>
                <td>{{ $user->province->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Kota/Kabupaten</td>
                <td>{{ $user->regency->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Agama</td>
                <td>{{ $user->religion->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Daftar</td>
                <td>{{ $user->created_at->format('d F Y H:i') }}</td>
            </tr>
        </table>

        <p style="margin-top: 50px; text-align: right;">
            Dicetak pada: {{ date('d F Y') }}
        </p>
    </div>
</body>

</html>