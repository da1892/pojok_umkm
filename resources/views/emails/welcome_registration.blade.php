@extends('emails.layouts.base')

@section('title', 'Selamat Datang - Pojok UMKM Wonogiri')
@section('eyebrow', 'Pendaftaran Akun Berhasil')
@section('heading', 'Selamat Datang di Pojok UMKM')

@section('content')
    <h2 style="margin: 0 0 10px 0; font-size: 18px; font-weight: 700; color: #0f172a;">
        Halo, {{ $user->name }}!
    </h2>
    <p style="margin: 0 0 22px 0; font-size: 14px; color: #475569; line-height: 1.65;">
        Terima kasih telah mendaftar dan bergabung bersama <strong>Pojok UMKM Kabupaten Wonogiri</strong>. Akun Anda kini telah aktif dan siap digunakan untuk mengakses layanan direktori, katalog produk lokal, serta pengelolaan profil usaha UMKM Anda.
    </p>

    <!-- Ringkasan Akun -->
    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; margin-bottom: 22px;">
        <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #64748b; margin-bottom: 12px;">
            Informasi Akun Anda
        </div>

        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size: 13.5px;">
            <tr>
                <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Nama Lengkap</td>
                <td style="padding: 6px 0; color: #0f172a; font-weight: 700;">{{ $user->name }}</td>
            </tr>
            <tr>
                <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Email Terdaftar</td>
                <td style="padding: 6px 0; color: #1e293b; font-weight: 600;">{{ $user->email }}</td>
            </tr>
            <tr>
                <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Waktu Daftar</td>
                <td style="padding: 6px 0; color: #1e293b; font-weight: 600;">
                    {{ ($user->created_at ?? now())->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                </td>
            </tr>
            <tr>
                <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Status Akun</td>
                <td style="padding: 6px 0; color: #1e293b;">
                    <span style="display: inline-block; background-color: #dcfce7; color: #166534; padding: 2px 10px; border-radius: 12px; font-size: 11.5px; font-weight: 700;">
                        Aktif
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Langkah Selanjutnya -->
    <div style="background-color: #fff5f5; border: 1px solid #fecaca; border-radius: 14px; padding: 16px 20px; margin-bottom: 26px;">
        <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #991b1b; margin-bottom: 8px;">
            Langkah Selanjutnya
        </div>
        <p style="margin: 0; font-size: 13px; color: #7f1d1d; line-height: 1.6;">
            Jika Anda memiliki usaha UMKM, silakan lengkapi formulir <strong>Buka Toko UMKM</strong> melalui tombol di bawah ini agar usaha dan produk Anda dapat diverifikasi dan tampil di katalog resmi Kabupaten Wonogiri.
        </p>
    </div>

    <!-- Tombol Call To Action Utama -->
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 22px;">
        <tr>
            <td align="center">
                <a href="{{ route('toko.create') }}" target="_blank" style="display: inline-block; background-color: #800000; background: linear-gradient(135deg, #800000 0%, #991b1b 100%); color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 700; padding: 14px 32px; border-radius: 50px; box-shadow: 0 4px 14px rgba(128, 0, 0, 0.25); letter-spacing: 0.3px;">
                    Kelola / Daftarkan Toko UMKM &rarr;
                </a>
            </td>
        </tr>
    </table>

    <p style="margin: 0; font-size: 12.5px; color: #64748b; line-height: 1.6; text-align: center;">
        Anda juga dapat menjelajahi katalog produk dan layanan konsultasi langsung di <a href="{{ route('home') }}" style="color: #800000; font-weight: 600; text-decoration: underline;">halaman utama Pojok UMKM</a>.
    </p>
@endsection
