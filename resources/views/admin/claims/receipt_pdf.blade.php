<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Serah Terima Barang - CampusFind</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #0d6efd; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 8px 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f8f9fa; width: 32%; }
        .qr-box { text-align: center; margin-top: 25px; padding: 15px; border: 1px dashed #666; }
        .footer { margin-top: 30px; font-size: 11px; color: #666; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>CAMPUSFIND</h2>
        <div>Bukti Serah Terima Barang Hilang & Temuan</div>
    </div>

    <table>
        <tr>
            <th>Kode Verifikasi (Token)</th>
            <td><strong>{{ $token }}</strong></td>
        </tr>
        <tr>
            <th>Nama Barang</th>
            <td>{{ $claim->item->title ?? '-' }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $claim->item->category->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Lokasi Kejadian</th>
            <td>{{ $claim->item->location ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nama Pengambil / Pengaju</th>
            <td>{{ $claim->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>NIM</th>
            <td>{{ $claim->user->nim ?? '-' }}</td>
        </tr>
        <tr>
            <th>No. WhatsApp</th>
            <td>{{ $claim->user->no_wa ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status Klaim</th>
            <td><strong>{{ strtoupper($claim->status) }}</strong></td>
        </tr>
    </table>

    <div class="qr-box">
        <p style="margin-top: 0;"><strong>QR Code Verifikasi Serah Terima</strong></p>
        <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR Code">
        <p style="margin-bottom: 0; font-size: 11px;">Tunjukkan dokumen ini kepada petugas/pelapor saat pengambilan barang.</p>
    </div>

    <div class="footer">
        Dicetak otomatis oleh sistem CampusFind pada {{ now()->format('d M Y H:i') }} WIB
    </div>
</body>
</html>
