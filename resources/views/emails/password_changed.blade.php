@extends('emails.layouts.base')

@section('title', 'Pemberitahuan Perubahan Kata Sandi - Pojok UMKM Wonogiri')
@section('eyebrow', 'Keamanan Akun')
@section('heading', 'Kata Sandi Diperbarui')

@section('content')
    <h2 style="margin: 0 0 10px 0; font-size: 18px; font-weight: 700; color: #0f172a;">
        Halo, {{ $user->name }}!
    </h2>
    <p style="margin: 0 0 22px 0; font-size: 14px; color: #475569; line-height: 1.65;">
        @if($byAdmin)
            Kata sandi untuk akun <strong>Pojok UMKM Kabupaten Wonogiri</strong> Anda baru saja diperbarui oleh <strong>Administrator</strong>. Demi keamanan akun, kami tidak mencantumkan kata sandi baru Anda di dalam email ini.
        @else
            Kata sandi untuk akun <strong>Pojok UMKM Kabupaten Wonogiri</strong> Anda baru saja berhasil diperbarui. Demi keamanan akun, kami tidak mencantumkan kata sandi baru Anda di dalam email ini.
        @endif
    </p>

    <!-- Ringkasan Perubahan -->
    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; margin-bottom: 22px;">
        <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #64748b; margin-bottom: 12px;">
            Detail Aktivitas
        </div>

        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size: 13.5px;">
            <tr>
                <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Email Akun</td>
                <td style="padding: 6px 0; color: #0f172a; font-weight: 700;">{{ $user->email }}</td>
            </tr>
            <tr>
                <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Waktu Perubahan</td>
                <td style="padding: 6px 0; color: #1e293b; font-weight: 600;">
                    {{ $changedAt->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                </td>
            </tr>
            @if($byAdmin)
                <tr>
                    <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Diperbarui Oleh</td>
                    <td style="padding: 6px 0; color: #1e293b; font-weight: 600;">Administrator Pojok UMKM</td>
                </tr>
            @elseif($ipAddress)
                <tr>
                    <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Alamat IP</td>
                    <td style="padding: 6px 0; color: #1e293b; font-family: 'SF Mono', Consolas, Monaco, monospace; font-size: 12.5px;">{{ $ipAddress }}</td>
                </tr>
            @endif
            <tr>
                <td width="38%" style="padding: 6px 0; color: #64748b; font-weight: 500;">Status</td>
                <td style="padding: 6px 0; color: #1e293b;">
                    <span style="display: inline-block; background-color: #dcfce7; color: #166534; padding: 2px 10px; border-radius: 12px; font-size: 11.5px; font-weight: 700;">
                        Berhasil Diperbarui
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Peringatan Keamanan -->
    <div style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 14px; padding: 16px 20px; margin-bottom: 26px;">
        <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #92400e; margin-bottom: 8px;">
            Bukan Anda yang Mengubah?
        </div>
        <p style="margin: 0; font-size: 13px; color: #78350f; line-height: 1.6;">
            @if($byAdmin)
                Jika Anda tidak pernah meminta pembaruan kata sandi ini, silakan hubungi tim Helpdesk Dinas KUKM dan Perdagangan Kabupaten Wonogiri atau ajukan atur ulang kata sandi mandiri melalui halaman Lupa Kata Sandi.
            @else
                Jika Anda merasa <strong>tidak pernah meminta atau melakukan</strong> perubahan kata sandi ini, segera atur ulang kata sandi Anda melalui menu Lupa Kata Sandi atau hubungi tim Helpdesk Dinas KUKM dan Perdagangan Kabupaten Wonogiri.
            @endif
        </p>
    </div>

    <!-- Tombol Call To Action Utama -->
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 22px;">
        <tr>
            <td align="center">
                <a href="{{ route('login') }}" target="_blank" style="display: inline-block; background-color: #800000; background: linear-gradient(135deg, #800000 0%, #991b1b 100%); color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 700; padding: 14px 32px; border-radius: 50px; box-shadow: 0 4px 14px rgba(128, 0, 0, 0.25); letter-spacing: 0.3px;">
                    Masuk ke Akun Sekarang &rarr;
                </a>
            </td>
        </tr>
    </table>

    <p style="margin: 0; font-size: 12.5px; color: #64748b; line-height: 1.6; text-align: center;">
        Butuh mengatur ulang kata sandi kembali? Kunjungi halaman <a href="{{ route('password.request') }}" style="color: #800000; font-weight: 600; text-decoration: underline;">Lupa Kata Sandi</a> atau <a href="{{ route('konsultasi') }}" style="color: #800000; font-weight: 600; text-decoration: underline;">Konsultasi Online</a>.
    </p>
@endsection
