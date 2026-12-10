<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemberitahuan Penerimaan PMB - {{ $registration->registration_code }}</title>
    <style>
        @page { margin: 2cm; }
        body {
            font-family: 'Helvetica', sans-serif;
            color: #14231B;
            line-height: 1.55;
            margin: 0;
            padding: 0;
            font-size: 12.5px;
        }
        .header {
            border-bottom: 2px solid #006837;
            padding-bottom: 12px;
            margin-bottom: 24px;
            overflow: hidden;
        }
        .logo-box { float: left; width: 64px; }
        .logo { width: 54px; height: auto; }
        .header-text { float: left; padding-left: 14px; }
        .institution-name {
            font-size: 19px;
            font-weight: bold;
            color: #006837;
            margin: 0;
            text-transform: uppercase;
        }
        .header-subtitle { font-size: 11px; font-weight: bold; margin: 3px 0 0 0; color: #3C4A43; }
        .header-contact { font-size: 10px; color: #52635B; margin: 2px 0 0 0; }
        .title-box { text-align: center; margin-bottom: 22px; }
        .title { font-size: 16px; font-weight: bold; margin: 0; text-transform: uppercase; }
        .subtitle { font-size: 11px; color: #52635B; margin-top: 4px; }
        .data-table {
            width: 100%;
            margin: 16px 0;
            background-color: #F4F8F6;
            border: 1px solid #DCE7E1;
            padding: 12px 14px;
        }
        .data-table td { padding: 4px 6px; vertical-align: top; }
        .label { font-weight: bold; color: #52635B; width: 155px; }
        .value { font-weight: bold; color: #14231B; }
        .highlight { color: #006837; font-size: 14px; }
        .prodi-box {
            background-color: #EEF7F2;
            border: 1px solid #006837;
            padding: 10px 14px;
            text-align: center;
            font-weight: bold;
            font-size: 13.5px;
            margin: 16px 0;
            text-transform: uppercase;
            color: #004D28;
        }
        .signature-box { margin-top: 32px; float: right; width: 220px; text-align: left; }
        .signature-date { font-size: 11.5px; margin: 0 0 4px 0; color: #52635B; }
        .signature-title { font-size: 12px; margin: 0 0 28px 0; }
        .signature-name { font-size: 13px; font-weight: bold; margin: 0; color: #14231B; }
        .signature-org { font-size: 11px; color: #52635B; margin: 2px 0 0 0; }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #E5E7EB;
            padding-top: 8px;
            text-align: center;
            font-size: 9.5px;
            color: #6B7280;
        }
        .clear { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-box">
            <img src="{{ public_path('assets/logo-bulat.png') }}" class="logo" alt="Logo MATLA">
        </div>
        <div class="header-text">
            <h1 class="institution-name">Matla Islamic Academy</h1>
            <p class="header-subtitle">Penerimaan Mahasiswa Baru (PMB)</p>
            <p class="header-contact">Website: https://matla.id</p>
        </div>
        <div class="clear"></div>
    </div>

    <div class="title-box">
        <h2 class="title">Pemberitahuan Penerimaan Mahasiswa Baru</h2>
        <p class="subtitle">Nomor Registrasi: {{ $registration->registration_code }}</p>
    </div>

    <p>Assalamualaikum warahmatullahi wabarakatuh,</p>
    <p>Alhamdulillah, kami informasikan bahwa pendaftar berikut ini telah diverifikasi dan dinyatakan <strong>DITERIMA</strong> sebagai Mahasiswa Baru Matla Islamic Academy:</p>

    <table class="data-table">
        <tr>
            <td class="label">Nomor Registrasi</td>
            <td>:</td>
            <td class="value highlight">{{ $registration->registration_code }}</td>
        </tr>
        <tr>
            <td class="label">Nama Lengkap</td>
            <td>:</td>
            <td class="value">{{ $registration->full_name }}</td>
        </tr>
        <tr>
            <td class="label">Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td class="value">{{ $registration->birth_place }}, {{ \Carbon\Carbon::parse($registration->birth_date)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Email</td>
            <td>:</td>
            <td class="value">{{ $registration->email }}</td>
        </tr>
    </table>

    <div class="prodi-box">
        Program Studi: {{ $registration->study_program }}
    </div>

    <p>Informasi teknis mengenai perkuliahan dan jadwal kelas disampaikan melalui grup WhatsApp resmi program studi serta email terdaftar Anda. Jazakumullahu khairan atas perhatian dan kerjasamanya.</p>
    <p>Wassalamualaikum warahmatullahi wabarakatuh.</p>

    <div class="signature-box">
        <p class="signature-date">{{ now()->translatedFormat('d F Y') }}</p>
        <p class="signature-title">Hormat kami,</p>
        <p class="signature-name">Admin PMB Matla</p>
        <p class="signature-org">Matla Islamic Academy</p>
    </div>
    <div class="clear"></div>

    <div class="footer">
        Dokumen pemberitahuan elektronik resmi PMB Matla Islamic Academy (https://matla.id)
    </div>
</body>
</html>
