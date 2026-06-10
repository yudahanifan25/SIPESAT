<?php
// ========================================================================
// 🔥 ENGINE TANGGAL INDONESIA (VERSI COMPACT / SINGKAT)
// ========================================================================
if (!function_exists('format_tgl_indo')) {
    function format_tgl_indo($tanggal) {
        if (empty($tanggal) || $tanggal == '0000-00-00' || $tanggal == '0000-00-00 00:00:00') {
            return '-';
        }
        $bulan_indo = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $timestamp = strtotime($tanggal);
        $hari  = date('d', $timestamp);
        $bulan = $bulan_indo[(int)date('m', $timestamp)];
        $tahun = date('Y', $timestamp);
        
        return $hari . ' ' . $bulan . ' ' . $tahun; 
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi SIPESAT - Ultimate Edition</title>
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 10pt; 
            color: #000;
            line-height: 1.3;
        }

        /* ========================================================================
           🏛️ OFFICIAL KOP SURAT FMIPA
           ======================================================================== */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #000; 
            margin-bottom: 10px;
            padding-bottom: 5px;
        }
        .kop-text {
            text-align: center;
            vertical-align: middle;
            padding-right: 12%; 
        }
        .kop-main-title { font-size: 13pt; font-weight: bold; margin: 0; letter-spacing: 1px; }
        .kop-sub-title { font-size: 15pt; font-weight: bold; margin: 2px 0; letter-spacing: 0.5px; }
        .kop-address { font-size: 9pt; font-style: italic; }

        /* ========================================================================
            📊 DOCUMENT METADATA
           ======================================================================== */
        .report-title { text-align: center; font-size: 11pt; font-weight: bold; text-transform: uppercase; margin-top: 5px; margin-bottom: 3px; }
        .report-period { text-align: center; font-size: 10pt; margin-bottom: 15px; }
        .text-bold { font-weight: bold; }

        /* ========================================================================
            📊 MICRO-DATA MATRIX TABLE (KHUSUS RIBUAN DATA BIAR IRIT KERTAS)
           ======================================================================== */
        .matrix-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt; 
        }
        .matrix-table th {
            background-color: #f1f5f9;
            border: 1px solid #000;
            padding: 6px 3px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            vertical-align: middle;
        }
        .matrix-table td {
            border: 1px solid #000;
            padding: 5px 3px; 
            text-align: center;
            vertical-align: top; 
        }
        .text-left { text-align: left !important; padding-left: 5px !important; }
        
        /* Pewarnaan Indikator Validasi */
        .cek-hijau { color: #059669; font-weight: bold; font-family: sans-serif; }
        .cek-merah { color: #dc2626; font-weight: bold; font-family: sans-serif; }
        .info-block { font-size: 7.5pt; color: #444; line-height: 1.4; }

        /* ========================================================================
            🖋️ OFFICIAL SIGNATURE BLOCK (DEKAN)
           ======================================================================== */
        .signature-table { width: 100%; margin-top: 25px; border: none; page-break-inside: avoid; }
        .signature-table td { border: none; padding: 0; vertical-align: top; }
    </style>
</head>
<body>

    <table class="kop-table">
        <tr>
            <td style="width: 12%; text-align: center; vertical-align: middle;">
                <img src="<?= base_url('assets/img/fmipa.png') ?>" width="75">
            </td>
            <td class="kop-text">
                <div class="kop-main-title">UNIVERSITAS GARUT</div>
                <div class="kop-sub-title">FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</div>
                <div class="kop-address">Jl. Jati No. 42B Tarogong Kaler, Garut | Email: fmipa@uniga.ac.id | Web: fmipa.uniga.ac.id</div>
            </td>
        </tr>
    </table>

    <div class="report-title">Laporan Rekapitulasi Pelayanan Surat Akademik</div>
    <div class="report-period">
        Periode: <span class="text-bold"><?= format_tgl_indo(html_escape($tgl_awal)) ?></span> s/d <span class="text-bold"><?= format_tgl_indo(html_escape($tgl_akhir)) ?></span>
    </div>

    <table class="matrix-table">
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 16%;">Nomor Surat</th>
                <th style="width: 16%;">Nama Pengaju</th>
                <th style="width: 13%;">Kategori</th>
                <th style="width: 12%;">Kelengkapan Berkas</th>
                <th style="width: 14%;">Waktu Layanan</th>
                <th style="width: 11%;">Distribusi WA</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 7%;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            foreach($rekap as $p): 
                // -------------------------------------------------------------
                // 🔥 FIX PERFORMANCE OPTIMIZATION: Gunakan UNIX Timestamp strtotime 
                // Jauh lebih ringan and anti-RTO RAM server meskipun me-load ribuan data akreditasi bray!
                // -------------------------------------------------------------
                if (!empty($p['tanggal_selesai'])) {
                    $selisih_detik = strtotime($p['tanggal_selesai']) - strtotime($p['tanggal_pengajuan']);
                    $hitung_hari = ceil($selisih_detik / (60 * 60 * 24));
                    $durasi_teks = ($hitung_hari <= 0) ? "1 Hari" : $hitung_hari . " Hari";
                } else {
                    $durasi_teks = "Proses";
                }

                // -------------------------------------------------------------
                // B. LOGIKA KELENGKAPAN BERKAS (KTM & SELFIE LIVENESS)
                // -------------------------------------------------------------
                $icon_doc = !empty($p['file_dokumen']) ? '<span class="cek-hijau">✔ Valid</span>' : '<span class="cek-merah">✘ Kosong</span>';
                $icon_selfie = !empty($p['foto_selfie']) ? '<span class="cek-hijau">✔ Valid</span>' : '<span class="cek-merah">✘ Kosong</span>';

                // -------------------------------------------------------------
                // C. LOGIKA DISTRIBUSI WHATSAPP
                // -------------------------------------------------------------
                if (isset($p['wa_terkirim']) && $p['wa_terkirim'] == 1) {
                    $wa_status = '<span class="cek-hijau">✔ Terkirim</span><br><span class="info-block">Tgl: '.format_tgl_indo($p['tanggal_selesai']).'</span>';
                } else {
                    $wa_status = '<span class="cek-merah">✘ Belum</span>';
                }
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td class="text-left"><?= !empty($p['nomor_surat']) ? html_escape($p['nomor_surat']) : '-' ?></td>
                
                <td class="text-left text-bold">
                    <?= !empty($p['nama_lengkap']) ? html_escape(stripslashes($p['nama_lengkap'])) : 'Mahasiswa' ?>
                </td>
                
                <td><?= html_escape(ucwords(str_replace('_', ' ', $p['kategori']))) ?></td>
                
                <td class="text-left">
                    <div class="info-block">
                        Dokumen: <?= $icon_doc ?><br>
                        Selfie: <?= $icon_selfie ?>
                    </div>
                </td>
                
                <td class="text-left">
                    <div class="info-block">
                        Masuk: <?= format_tgl_indo($p['tanggal_pengajuan']) ?><br>
                        Selesai: <?= !empty($p['tanggal_selesai']) ? format_tgl_indo($p['tanggal_selesai']) : '-' ?><br>
                        Durasi Layanan: <strong><?= ($p['status'] == 'selesai') ? $durasi_teks : '-'; ?></strong>
                    </div>
                </td>
                
                <td><?= $wa_status ?></td>
                
                <td class="text-bold"><?= html_escape(ucfirst($p['status'])) ?></td>
                
                <td>
                    <span class="info-block">
                        <?= !empty($p['diproses_oleh']) ? html_escape($p['diproses_oleh']) : '-' ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if(empty($rekap)): ?>
            <tr>
                <td colspan="9" style="padding: 20px; font-style: italic; color: #444; background-color: #f9f9f9;">
                    Tidak ditemukan data rekapitulasi pengajuan pelayanan surat untuk periode tanggal yang dipilih.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="signature-table">
        <tr>
            <td style="width: 65%;"></td>
            <td style="width: 35%; text-align: center;">
                Garut, <?= format_tgl_indo(date('Y-m-d')) ?><br>
                <strong>Dekan FMIPA UNIGA,</strong><br><br><br><br><br><br>
                <strong><u>dr. Siva Hamdani, MARS., M.Farm.</u></strong>
            </td>
        </tr>
    </table>

</body>
</html>