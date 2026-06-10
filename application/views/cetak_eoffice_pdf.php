<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keluar - <?= $surat['nomor_surat'] ?></title>
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 11pt; 
            color: #000;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }
        
        .meta-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .meta-table td { vertical-align: top; padding: 2px 0; }
        
        .tujuan-box { margin-bottom: 25px; line-height: 1.3; }
        
        .isi-surat { text-align: justify; line-height: 1.4; margin-bottom: 35px; }
        .isi-surat p { margin-top: 0; margin-bottom: 10px; }
        
        .ttd-table { width: 100%; margin-top: 25px; border-collapse: collapse; page-break-inside: avoid; }
        .ttd-table td { vertical-align: top; padding: 0; }
        
        /* Style Premium untuk Lencana Pengaman TTE Hash */
        .badge-tte-certified {
            font-family: sans-serif;
            font-size: 7.5pt;
            color: #047857;
            background-color: #f0fdf4;
            border: 1px dashed #10b981;
            padding: 6px 10px;
            margin-top: 5px;
            margin-bottom: 5px;
            width: 95%;
            line-height: 1.2;
        }

        .text-bold { font-weight: bold; }
        .text-underline { text-decoration: underline; }
    </style>
</head>
<body>

    <?php 
    if (!function_exists('format_tgl_indo')) {
        // Format Tanggal Resmi Indonesia
        function format_tgl_indo($tanggal) {
            if (empty($tanggal) || $tanggal == '0000-00-00') return '-';
            $bulan_indo = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $timestamp = strtotime($tanggal);
            return date('d', $timestamp) . ' ' . $bulan_indo[(int)date('m', $timestamp)] . ' ' . date('Y', $timestamp); 
        }
    }
    ?>

    <table class="meta-table">
        <tr>
            <td width="12%">Nomor</td>
            <td width="3%">:</td>
            <td width="45%"><?= $surat['nomor_surat'] ?></td>
            <td width="40%" style="text-align: right; font-weight: normal;">Garut, <?= format_tgl_indo($surat['tanggal_surat']) ?></td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td width="45%">-</td>
            <td></td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td width="45%"><span class="text-bold"><?= $surat['perihal'] ?></span></td>
            <td></td>
        </tr>
    </table>

    <div class="tujuan-box">
        Kepada Yth.<br>
        <span class="text-bold"><?= $surat['asal_tujuan'] ?></span><br>
        di Tempat
    </div>

    <div class="isi-surat">
        <p>Assalamu'alaikum wr. wb.</p>
        <p style="margin-bottom: 12px;">Dengan hormat,</p>
        
        <div style="text-align: justify; line-height: 1.4;">
            <?= nl2br($surat['isi_surat']) ?>
        </div>
        
        <p style="margin-top: 15px;">Wassalamu'alaikum wr. wb.</p>
    </div>

    <table class="ttd-table">
        <tr>
            <td width="55%"></td>
            <td width="45%">
                <p style="margin: 0; padding-bottom: 2px;">Dekan Fakultas MIPA,</p>
                
                <div class="badge-tte-certified">
                    🔒 <strong>Certified by FMIPA Universitas Garut</strong><br>
                    Signature Status : <span style="color:#10b981; font-weight:bold;">Valid & Secured</span><br>
                    Doc ID Hash : <span style="font-family:monospace; color:#334155;"><?= substr($digital_hash_seal, 0, 32) ?>...</span>
                </div>
                <br>
                
                <p style="margin: 0;"><span class="text-bold text-underline">dr. Siva Hamdani, MARS., M.Farm.</span><br>
                NIP. 197607112005012001</p>
            </td>
        </tr>
    </table>

</body>
</html>