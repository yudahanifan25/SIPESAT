<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat - <?= html_escape(strtoupper($surat['kategori'])) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #525659; /* Warna background ala PDF Viewer */
            font-family: 'Times New Roman', Times, serif; /* Font resmi surat menyurat */
        }
        
        /* Settingan Kertas A4 */
        .kertas-a4 {
            background: white;
            width: 210mm;
            min-height: 297mm;
            margin: 40px auto;
            padding: 20mm;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            position: relative;
        }

        /* Kop Surat */
        .kop-surat {
            border-bottom: 4px solid #000;
            padding-bottom: 10px;
            margin-bottom: 2px;
        }
        .kop-surat-inner {
            border-bottom: 1px solid #000;
            margin-bottom: 20px;
        }
        .teks-kop { text-align: center; line-height: 1.2; }
        .teks-kop h4 { font-size: 16pt; margin: 0; font-weight: bold; }
        .teks-kop h2 { font-size: 20pt; margin: 0; font-weight: bold; color: #000; }
        .teks-kop p { font-size: 10pt; margin: 0; }
        
        /* Konten Surat */
        .isi-surat { font-size: 12pt; line-height: 1.5; text-align: justify; }
        .tabel-identitas { width: 100%; margin: 20px 0; }
        .tabel-identitas td { padding: 5px; vertical-align: top; }
        .tabel-identitas td:first-child { width: 30%; }
        .tabel-identitas td:nth-child(2) { width: 5%; text-align: center; }

        /* Tanda Tangan */
        .ttd-area {
            float: right;
            width: 300px;
            text-align: left;
            margin-top: 40px;
        }
        .nama-ttd { font-weight: bold; text-decoration: underline; margin-top: 70px; margin-bottom: 0; }

        /* Tombol Mengambang (Hidden pas di-print) */
        .floating-action {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        /* Sembunyikan elemen ini saat di-print (Ctrl+P) */
        @media print {
            body { background: white; margin: 0; }
            .kertas-a4 { box-shadow: none; margin: 0; padding: 0; width: 100%; }
            .floating-action { display: none !important; }
            @page { margin: 20mm; }
        }
    </style>
</head>
<body>

    <div class="floating-action d-flex gap-2">
        <button onclick="window.close()" class="btn btn-danger shadow"><i class="bi bi-x-circle"></i> Tutup</button>
        <button onclick="window.print()" class="btn btn-primary shadow"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
    </div>

    <div class="kertas-a4">
        
        <div class="kop-surat">
            <div class="kop-surat-inner">
                <div class="row align-items-center">
                    <div class="col-2 text-center">
                        <img src="https://uniga.ac.id/wp-content/uploads/2017/08/logo-uniga.png" style="max-width: 100px;">
                    </div>
                    <div class="col-10 teks-kop">
                        <h4>YAYASAN UNIVERSITAS GARUT</h4>
                        <h2>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</h2>
                        <p>Jl. Jati No. 42B Tarogong Kaler, Garut 53152</p>
                        <p>Telp./Fax: (0262) 232773 | Email: fmipa@uniga.ac.id | Website: fmipa.uniga.ac.id</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="isi-surat">
            <table style="width: 100%; margin-bottom: 20px;">
                <tr>
                    <td style="width: 10%;">Nomor</td>
                    <td style="width: 3%;">:</td>
                    <td><?= isset($surat['nomor_surat']) && $surat['nomor_surat'] != '' ? html_escape($surat['nomor_surat']) : '(Menunggu Persetujuan)' ?></td>
                </tr>
                <tr>
                    <td style="width: 10%;">Lamp.</td>
                    <td style="width: 3%;">:</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>Hal</td>
                    <td>:</td>
                    <td><strong><?= html_escape(strtoupper($surat['kategori'])) ?></strong></td>
                </tr>
            </table>

            <p>Yth. Pimpinan/Instansi Terkait<br>di Tempat</p>
            <br>
            <p>Dekan Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA) Universitas Garut, dengan ini menerangkan bahwa:</p>

            <table class="tabel-identitas">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td><strong><?= html_escape($surat['nama_lengkap']) ?></strong></td>
                </tr>
                <tr>
                    <td>NPM / NIDN</td>
                    <td>:</td>
                    <td><?= isset($surat['username']) && !empty($surat['username']) ? html_escape($surat['username']) : '-' ?></td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td>:</td>
                    <td><?= isset($surat['prodi']) && !empty($surat['prodi']) ? html_escape($surat['prodi']) : 'FMIPA UNIGA' ?></td>
                </tr>
            </table>

            <p>
                Adalah benar sivitas akademika Fakultas Matematika dan Ilmu Pengetahuan Alam Universitas Garut yang saat ini berstatus <strong>AKTIF</strong> pada Tahun Academic berjalan.
            </p>
            
            <p>
                Keterangan/Keperluan Pengajuan:<br>
                <em>"<?= html_escape($surat['keterangan']) ?>"</em>
            </p>

            <p>Demikian surat keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

            <?php
                // 🔥 FIX CALIBRATION TIMING: Format Bulan Indonesia Baku untuk surat resmi universitas bray
                $bulan_indo = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $tgl_cetak = date('d') . ' ' . $bulan_indo[(int)date('m')] . ' ' . date('Y');
            ?>
            <div class="ttd-area">
                <p>Garut, <?= $tgl_cetak ?><br>Dekan FMIPA UNIGA,</p>
                <br>
                <p class="nama-ttd">dr. Siva Hamdani, MARS., M.Farm.</p>
                <p style="margin:0;">NUP. -</p>
            </div>
            
            <div style="clear: both;"></div>
        </div>

    </div>

</body>
</html>