<!doctype html>
<html>

<head>
    <meta charset="utf-8">
</head>

<body style="font-family: Arial, sans-serif; background:#f9fafb; padding:20px;">

    <div
        style="max-width:600px; margin:auto; background:white; padding:20px; border-radius:12px; border:1px solid #e5e7eb;">

        <h2 style="color:#111827;">Update Status Lamaran</h2>

        <p>Halo <b>{{ $lamaran->pelamar->name }}</b>,</p>

        <p>
            Lamaran kamu untuk posisi:
            <b>{{ $lamaran->lowongan->judul }}</b>
            di perusahaan:
            <b>{{ $lamaran->lowongan->perusahaan->nama_perusahaan }}</b>
            telah diperbarui.
        </p>

        <p>
            <b>Status terbaru:</b>
            <span style="color:#2563eb;">{{ strtoupper($lamaran->status) }}</span>
        </p>

        @if($lamaran->company_note)
        <p><b>Catatan perusahaan:</b></p>
        <p style="background:#f3f4f6; padding:12px; border-radius:10px;">
            {{ $lamaran->company_note }}
        </p>
        @endif

        <hr style="margin:20px 0;">

        <p style="font-size:12px; color:#6b7280;">
            Email ini dikirim otomatis oleh sistem JobFinder.
        </p>

    </div>

</body>

</html>