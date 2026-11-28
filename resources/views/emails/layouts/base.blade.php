<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pojok UMKM Wonogiri')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; -webkit-font-smoothing: antialiased; color: #1e293b; line-height: 1.6;">

    <!-- Outer Container -->
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f8fafc; padding: 40px 15px;">
        <tr>
            <td align="center">

                <!-- Main Email Card (Max 580px) -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 580px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0;">

                    <!-- Top Accent Banner -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #800000 0%, #991b1b 50%, #b91c1c 100%); padding: 36px 30px 32px 30px; text-align: center; color: #ffffff;">

                            <!-- Logo Kabupaten Wonogiri -->
                            @if(file_exists(public_path('images/logo-wonogiri.png')))
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin: 0 auto 14px auto;">
                                    <tr>
                                        <td align="center">
                                            @if(isset($message))
                                                <img src="{{ $message->embed(public_path('images/logo-wonogiri.png')) }}" alt="Logo Wonogiri" width="60" height="auto" style="display: block; max-width: 60px; height: auto; border: 0; outline: none; text-decoration: none;">
                                            @else
                                                <img src="{{ asset('images/logo-wonogiri.png') }}" alt="Logo Wonogiri" width="60" height="auto" style="display: block; max-width: 60px; height: auto; border: 0; outline: none; text-decoration: none;">
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #fecaca; margin-bottom: 4px;">
                                @yield('eyebrow')
                            </div>
                            <h1 style="margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.3px; color: #ffffff;">
                                @yield('heading', 'Pojok UMKM Wonogiri')
                            </h1>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 32px 24px 32px;">
                            @yield('content')
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px 32px; text-align: center; border-top: 1px solid #f1f5f9;">
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 2px;">
                                Pojok UMKM Wonogiri
                            </div>
                            <div style="font-size: 11.5px; color: #64748b; margin-bottom: 12px;">
                                Dinas KUKM dan Perdagangan Kabupaten Wonogiri
                            </div>
                            <div style="font-size: 11px; color: #94a3b8; line-height: 1.5;">
                                Email ini dibuat secara otomatis oleh sistem. Harap tidak membalas email ini secara langsung.
                            </div>
                        </td>
                    </tr>

                </table>
                <!-- End Main Card -->

            </td>
        </tr>
    </table>

</body>
</html>
