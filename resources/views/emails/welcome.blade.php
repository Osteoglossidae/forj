<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Forj!</title>
</head>
<body style="margin: 0; padding: 0; background-color: #0f1318; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; color: #e5e7eb;">

    <!-- Wrapper Table -->
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #0f1318; padding: 40px 15px;">
        <tr>
            <td align="center">

                <!-- Main Container Card -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 560px; background-color: #1a1f26; border-radius: 16px; border: 1px solid #2b333e; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
                    
                    <!-- HEADER: Logo & Slogan Forj -->
                    <tr>
                        <td align="center" style="padding: 35px 20px 20px 20px; border-bottom: 1px solid #242c37;">
                            <h1 style="margin: 0; font-size: 30px; font-weight: 900; letter-spacing: 2px; color: #7480FF; text-transform: uppercase;">
                                FORJ
                            </h1>
                            <p style="margin: 6px 0 0 0; font-size: 11px; font-weight: 700; letter-spacing: 3px; color: #6b7280; text-transform: uppercase;">
                                THE PURSUIT OF STRENGTH
                            </p>
                        </td>
                    </tr>

                    <!-- CONTENT BODY -->
                    <tr>
                        <td style="padding: 35px 35px 30px 35px;">
                            
                            <!-- Judul Sambutan -->
                            <h2 style="margin: 0 0 16px 0; font-size: 22px; font-weight: 900; color: #ffffff;">
                                Selamat Datang, {{ $user->name ?? 'Lifter' }}!
                            </h2>

                            <p style="margin: 0 0 24px 0; font-size: 15px; line-height: 1.6; color: #9ca3af;">
                                Akunmu sudah resmi aktif di <strong>Forj</strong>. Mulai hari ini, setiap kilo beban yang kamu angkat dan setiap tetes keringat di gym memiliki tempat pencatatan resmi.
                            </p>

                            <!-- Kotak Fitur yang Bisa Dilakukan -->
                            <div style="background-color: #13171c; padding: 20px; border-radius: 12px; border: 1px solid #242c37; margin-bottom: 30px;">
                                <h3 style="margin: 0 0 14px 0; font-size: 14px; font-weight: 800; color: #7480FF; text-transform: uppercase; letter-spacing: 1px;">
                                    Apa yang bisa kamu lakukan di Forj?
                                </h3>

                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td style="padding: 8px 0; font-size: 14px; color: #d1d5db; vertical-align: top;">
                                            🏋️ <strong>Catat Personal Record (PR):</strong> Masukkan beban & repetisi terbaikmu. Estimasi 1RM otomatis terhitung.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; font-size: 14px; color: #d1d5db; vertical-align: top;">
                                            🏆 <strong>Papan Peringkat (Leaderboard):</strong> Bersaing secara sehat dengan user lain berdasarkan kekuatan absolut maupun rasio berat badan.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; font-size: 14px; color: #d1d5db; vertical-align: top;">
                                            📊 <strong>Athlete Dashboard:</strong> Pantau grafik progres kekuatan dan fluktuasi berat badanmu dari waktu ke waktu.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; font-size: 14px; color: #d1d5db; vertical-align: top;">
                                            📸 <strong>Private Progress Gallery:</strong> Abadikan perubahan fisikmu secara privat.
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Tombol Aksi Utama (CTA Button #7480FF) -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 25px 0 10px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $dashboardUrl ?? url('/') }}" target="_blank" style="display: inline-block; padding: 14px 36px; font-size: 15px; font-weight: 800; color: #ffffff; text-decoration: none; border-radius: 10px; background-color: #7480FF; letter-spacing: 0.5px; box-shadow: 0 4px 14px rgba(116, 128, 255, 0.4);">
                                            Mulai Catat PR Pertamamu →
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Penutup -->
                            <p style