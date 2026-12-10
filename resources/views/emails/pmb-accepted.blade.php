Assalamualaikum warahmatullahi wabarakatuh,

Kepada Yth. {!! $registration->full_name !!},

Alhamdulillah, kami informasikan bahwa pendaftaran Anda pada Penerimaan Mahasiswa Baru (PMB) Matla Islamic Academy telah diverifikasi dan dinyatakan DITERIMA.

Rincian Pendaftaran:
- Nomor Registrasi : {!! $registration->registration_code !!}
- Nama Lengkap     : {!! $registration->full_name !!}
- Program Studi    : {!! $registration->study_program !!}
- Status           : Diterima
@if($initialPassword)

Akun Portal Mahasiswa Anda telah aktif dan dapat digunakan untuk login di {!! url('/login') !!}:
- Email    : {!! $registration->email !!}
- Password : {!! $initialPassword !!}
(Segera ubah password Anda setelah berhasil login.)
@endif
@if($waGroupUrl)

Informasi selanjutnya mengenai jadwal perkuliahan dan teknis kelas disampaikan melalui {!! $waGroupLabel ?: 'Grup WhatsApp Resmi' !!}:
{!! $waGroupUrl !!}
@else

Informasi selanjutnya mengenai jadwal perkuliahan dan teknis kelas akan disampaikan melalui grup WhatsApp resmi sesuai program studi pilihan Anda.
@endif

Jazakumullahu khairan atas perhatian dan kerjasamanya.

Wassalamualaikum warahmatullahi wabarakatuh,

Hormat kami,
Admin PMB Matla
Matla Islamic Academy
{!! url('/') !!}
