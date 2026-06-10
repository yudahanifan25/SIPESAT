<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPESAT Enterprise | Pusat Kendali Dokumen</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { 
            --primary-blue: #2563eb; 
            --bg-body: #f8fafc;
            --glass-bg: rgba(255, 255, 255, 0.95);
        }
        body { background: var(--bg-body); font-family: 'Segoe UI', system-ui, sans-serif; color: #334155; overflow-x: hidden; width: 100vw; }
        
        .sidebar-space { margin-left: 280px; padding: 30px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); min-height: 100vh; display: flex; flex-direction: column; position: relative; z-index: 1; }
        footer { padding: 20px; text-align: center; font-size: 0.85rem; color: #64748b; margin-top: auto; }
        
        .glass-card { 
            background: var(--glass-bg); 
            backdrop-filter: blur(10px); 
            border: 1px solid rgba(226, 232, 240, 0.8); 
            border-radius: 20px; 
            padding: 20px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); 
        }

        .stat-card { border-radius: 20px; overflow: hidden; position: relative; color: white; border: none; cursor: pointer; transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }
        
        .kpi-warning { background: linear-gradient(135deg, #d97706, #f59e0b); }
        .kpi-info { background: linear-gradient(135deg, #0284c7, #38bdf8); }
        .kpi-success { background: linear-gradient(135deg, #047857, #10b981); }
        .kpi-icon { position: absolute; right: -15px; bottom: -10px; font-size: 6rem; opacity: 0.15; transform: rotate(-15deg); }
        
        .filter-select { border-radius: 15px; height: 45px; border: 2px solid #e2e8f0; background-color: #f8fafc; font-weight: 600; color: #475569; }
        div.dataTables_wrapper div.dataTables_filter input { border-radius: 20px; border: 2px solid #cbd5e1; padding: 4px 15px; }
        
        .table-slim th { padding: 12px 10px; font-size: 0.85rem; white-space: nowrap; background-color: #f1f5f9; }
        .table-slim td { padding: 12px 10px; font-size: 0.85rem; vertical-align: middle; }
        .text-nowrap-strict { white-space: nowrap !important; }
        .text-compact { font-size: 0.8rem; line-height: 1.3; }

        .kontrol-action-wrapper {
            display: flex;
            align-items: center;
            justify-content: flex-start !important;
            gap: 6px;
            width: 100%;
            min-width: 320px;
        }

        .btn-micro { 
            border-radius: 20px; 
            padding: 5px 14px; 
            font-size: 0.72rem; 
            font-weight: 700; 
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            height: 32px;
            white-space: nowrap;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
            border: none;
            transition: all 0.2s ease;
        }
        .btn-micro:hover { transform: translateY(-1px); box-shadow: 0 4px 8px rgba(0,0,0,0.08); }

        .modal-content { border-radius: 25px; border: none; overflow: hidden; }
        .btn-pill { border-radius: 30px; padding: 0.5rem 1.2rem; font-weight: 700; }
        .pulse-dot { display: inline-block; width: 10px; height: 10px; background-color: #10b981; border-radius: 50%; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: pulse 2s infinite; }
        .btn-custom-word { background: #f59e0b; color: white; border-radius: 20px; padding: 8px 15px; font-weight: bold; border: none; }

        @media (max-width: 991.98px) {
            .sidebar-space { padding: 15px; width: 100vw; margin-left:0 !important; }
            .table-slim thead { display: none !important; }
            
            .table-slim tbody tr { 
                display: block !important; 
                margin-bottom: 20px !important; 
                border: 1px solid #e2e8f0 !important; 
                border-radius: 22px !important; 
                background: #ffffff !important;
                padding: 16px !important;
                box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05) !important;
            }
            
            .table-slim tbody tr td { 
                display: flex !important; 
                justify-content: space-between !important; 
                align-items: center !important;
                padding: 10px 6px !important; 
                border: none !important;
                border-bottom: 1px dashed #f1f5f9 !important;
                text-align: right !important;
                width: 100% !important;
                min-height: 45px;
            }
            
            .table-slim tbody tr td:last-child { 
                border-bottom: none !important; 
                padding-top: 18px !important;
                justify-content: center !important;
            }

            .table-slim tbody tr td::before {
                content: attr(data-label);
                font-weight: 700 !important;
                color: #94a3b8 !important;
                text-align: left !important;
                font-size: 0.75rem !important;
                text-uppercase: true;
                letter-spacing: 0.5px;
            }
            
            .kontrol-action-wrapper {
                justify-content: center !important;
                flex-wrap: wrap !important;
                gap: 8px !important;
                min-width: 100% !important;
            }
            .btn-micro { height: 35px !important; padding: 6px 16px !important; font-size: 0.78rem !important; border-radius: 25px !important; }
        }
    </style>
</head>
<body>

<?php $this->load->view('admin_sidebar'); ?>

<main class="sidebar-space">
    
    <div class="alert alert-primary bg-primary bg-opacity-10 text-primary border-0 p-3 mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px; flex-shrink:0;">
                <i class="bi bi-book-half fs-5"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold">Standard Operating Procedure (SOP) Pelayanan Dokumen</h6>
                <span class="small opacity-75">Panduan teknis resmi operasional persuratan bagi Staff Administrasi Akademik dan Tata Usaha FMIPA.</span>
            </div>
        </div>
        <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
            <i class="bi bi-eye-fill me-1"></i> Buka Detail SOP
        </button>
    </div>

    <?php 
        $s_role  = $this->session->userdata('role');
        $s_nama  = $this->session->userdata('nama_lengkap');
        $s_prodi = $this->session->userdata('prodi');
        
        if ($s_role == 'admin') {
            $wilayah_kerja = 'Seluruh Program Studi (Super Admin)';
            $badge_style   = 'linear-gradient(135deg, #ef4444, #b91c1c)'; 
        } elseif ($s_role == 'staff_dosen') {
            $wilayah_kerja = 'Pusat Layanan Dosen FMIPA';
            $badge_style   = 'linear-gradient(135deg, #f59e0b, #d97706)'; 
        } else {
            if (strpos(strtolower($s_prodi), 's1') !== false) {
                $wilayah_kerja = 'Layanan Mahasiswa - S1 Farmasi & S1 Kimia';
                $badge_style   = 'linear-gradient(135deg, #2563eb, #1d4ed8)';
            } elseif (strpos(strtolower($s_prodi), 'profesi') !== false || strpos(strtolower($s_prodi), 'apoteker') !== false) {
                $wilayah_kerja = 'Layanan Mahasiswa - Program Profesi Apoteker';
                $badge_style   = 'linear-gradient(135deg, #10b981, #059669)';
            } else {
                $wilayah_kerja = 'Layanan Mahasiswa - ' . (!empty($s_prodi) ? $s_prodi : 'Semua Prodi');
                $badge_style   = 'linear-gradient(135deg, #64748b, #475569)'; 
            }
        }
    ?>

    <div class="glass-card mb-4 animate__animated animate__fadeInDown d-flex flex-column flex-md-row align-items-center justify-content-between gap-3"
         style="border-left:6px solid #2563eb;padding:15px 25px;border-radius:16px;">

        <div class="d-flex align-items-center gap-3 flex-grow-1">
            <img src="<?= !empty($this->session->userdata('foto_profil')) ? $this->session->userdata('foto_profil') : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' ?>"
                 class="rounded-circle border border-2 border-primary shadow-sm"
                 width="50" height="50" style="object-fit:cover;">

            <div>
                <h5 class="mb-1 fw-bold text-dark">
                    Selamat Bekerja, <?= $s_nama ?>! 👋
                </h5>
                <div class="d-flex flex-wrap align-items-center gap-2 small fw-semibold text-muted">
                    <span>Anda masuk sebagai petugas resmi:</span>
                    <span class="badge text-white px-2 py-1 rounded-pill shadow-sm" style="background:<?= $badge_style ?>;font-size:.75rem;letter-spacing:.3px;">
                        <i class="bi bi-shield-check me-1"></i><?= $wilayah_kerja ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="d-none d-md-flex align-items-center gap-3 border-start ps-4 ms-3 border-light-subtle" style="min-width:320px;flex-shrink:0;">
            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                <i class="bi bi-clock-history text-primary fs-5"></i>
            </div>
            <div>
                <div id="tanggal" class="small text-muted fw-semibold" style="white-space:nowrap;"></div>
                <div id="clock" class="fw-bold text-primary" style="font-size:1.1rem;letter-spacing:.5px;"></div>
            </div>
        </div>

        <div class="d-flex d-md-none align-items-center gap-2 text-primary small fw-semibold">
            <i class="bi bi-clock-history"></i><span id="clockMobile"></span>
        </div>
    </div>
        
    <div class="row g-4 mb-4">
        <?php 
            $stat = [
                ['title' => 'Menunggu', 'val' => 'Menunggu', 'count' => count(array_filter($pengajuan, fn($p)=>$p['status']=='menunggu')), 'bg' => 'kpi-warning', 'icon' => 'hourglass-split'],
                ['title' => 'Diproses', 'val' => 'Diproses', 'count' => count(array_filter($pengajuan, fn($p)=>$p['status']=='diproses')), 'bg' => 'kpi-info', 'icon' => 'arrow-repeat'],
                ['title' => 'Selesai', 'val' => 'Selesai', 'count' => count(array_filter($pengajuan, fn($p)=>$p['status']=='selesai')), 'bg' => 'kpi-success', 'icon' => 'check-circle-fill']
            ];
            foreach($stat as $s): 
        ?>
        <div class="col-md-4">
            <div class="stat-card <?= $s['bg'] ?> p-3 h-100 btn-filter-stat shadow-sm" data-val="<?= $s['val'] ?>">
                <i class="bi bi-<?= $s['icon'] ?> kpi-icon"></i>
                <h6 class="text-white opacity-75 fw-bold text-uppercase mb-1" style="font-size:0.75rem;"><?= $s['title'] ?></h6>
                <h2 class="fw-bolder display-5 mb-2"><?= $s['count'] ?></h2>
                <div class="text-white opacity-75 small fw-semibold border-top border-light border-opacity-25 pt-2 mt-2">
                    <i class="bi bi-hand-index-thumb me-1"></i> Klik disini untuk urutkan
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="glass-card">
        <div class="row mb-4 g-3 align-items-center">
            <div class="col-lg-4 col-md-6">
                <select id="filterKategori" class="form-select filter-select">
                    <option value="">📁 Semua Kategori Surat</option>
                    <option value="cetak_mandiri">🖨️ Cetak Mandiri Jaringan</option>
                    <?php if(!empty($kategori_list)): foreach($kategori_list as $kl): ?>
                        <option value="<?= strtolower($kl['kode_kategori'] ?? '') ?>">
                            📁 <?= $kl['nama_kategori'] ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
            </div>
            <div class="col-lg-4 col-md-6">
                <select id="filterStatus" class="form-select filter-select">
                    <option value="">🚦 Semua Status</option>
                    <option value="Menunggu">Menunggu</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>
            <div class="col-lg-4 col-md-12">
                <button id="resetFilter" class="btn btn-outline-danger w-100 fw-bold btn-pill border-2" style="height: 45px;">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filter Pencarian
                </button>
            </div>
        </div>

        <div class="table-responsive" style="border:none; overflow-x:auto;">
            <table id="tabelPengajuan" class="table table-hover align-middle table-slim w-100">
                <thead class="table-light text-secondary">
                    <tr>
                        <th class="text-center" width="3%">No</th>
                        <th width="12%">Nomor Surat</th>
                        <th width="20%">Nama Pengaju</th>
                        <th width="15%">Kategori</th>
                        <th width="15%">Tgl Pengajuan</th>
                        <th width="10%">Status</th>
                        <th class="text-start" width="25%">Aksi / Kontrol</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($pengajuan as $p): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted" data-label="No"><?= $no++ ?></td>
                        
                        <td class="text-nowrap-strict" data-label="Nomor Surat">
                            <span class="fw-bolder text-primary font-monospace" style="font-size: 0.8rem;"><?= !empty($p['nomor_surat']) ? $p['nomor_surat'] : '-' ?></span>
                        </td>
                        
                        <td class="text-compact" data-label="Nama Pengaju">
                            <strong class="text-dark d-block mb-0.5"><?= $p['nama_lengkap'] ?></strong>
                            <small class="text-muted fw-semibold font-monospace">
                                <?= !empty($p['username']) ? $p['username'] : '-' ?> 
                                <span class="text-primary fw-bold">(<?= !empty($p['prodi']) ? $p['prodi'] : 'Belum Diisi' ?>)</span>
                            </small>
                        </td>
                        
                        <td class="text-compact" data-label="Kategori">
                            <span class="fw-semibold text-secondary">
                                <?= $p['kategori'] == 'cetak_mandiri' ? 'Cetak Mandiri' : ucwords(str_replace('_', ' ', $p['kategori'])) ?>
                            </span>
                        </td>
                        
                        <td class="text-compact fw-semibold text-muted text-nowrap-strict" data-label="Tgl Ajuan">
                            <i class="bi bi-calendar-event me-1"></i><?= date('d M Y, H:i', strtotime($p['tanggal_pengajuan'])) ?>
                        </td>
                        
                        <td data-label="Status">
                            <?php 
                                if($p['status'] == 'selesai') { $color = 'success'; }
                                elseif($p['status'] == 'diproses') { $color = 'info'; }
                                elseif($p['status'] == 'ditolak') { $color = 'danger'; }
                                else { $color = 'warning'; }
                            ?>
                            <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> border border-<?= $color ?> rounded-pill px-2.5 py-1" style="font-size:0.7rem; font-weight:700;">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                        
                        <td data-label="Kontrol Sistem">
                            <div class="kontrol-action-wrapper">
                                <button type="button" 
                                    class="btn btn-info text-white btn-micro btn-trigger-berkas"
                                    data-nama="<?= !empty($p['nama_lengkap']) ? $p['nama_lengkap'] : '-' ?>"
                                    data-selfie="<?= !empty($p['foto_selfie']) ? base_url('assets/uploads/selfie/'.$p['foto_selfie']) : '' ?>"
                                    data-dokumen="<?= !empty($p['file_dokumen']) ? base_url('assets/uploads/dokumen/'.$p['file_dokumen']) : '' ?>"
                                    data-custom="<?= !empty($p['file_template_custom']) ? base_url('assets/uploads/custom/'.$p['file_template_custom']) : '' ?>"
                                    data-final="<?= !empty($p['file_hasil_final']) ? base_url('assets/uploads/dokumen/'.$p['file_hasil_final']) : '' ?>"
                                    data-laci="<?= !empty($p['posisi_laci']) ? $p['posisi_laci'] : 'Baki Antrean Kiosk' ?>" title="Cek Berkas & Preview">
                                    <i class="bi bi-person-bounding-box"></i> Berkas
                                </button>

                                <button type="button" class="btn btn-dark btn-micro" data-bs-toggle="modal" data-bs-target="#modalProses<?= $p['id'] ?>" title="Ubah Status & Detail">
                                    <i class="bi bi-pencil-square"></i> Status
                                </button>

                                <?php if($p['kategori'] == 'cetak_mandiri'): ?>
                                    <a href="<?= base_url('academic?auto_qr='.md5($p['id'])) ?>" class="btn btn-micro text-white" style="background: linear-gradient(135deg, #0f766e, #10b981);" title="Printer Loket Jaringan">
                                        <i class="bi bi-printer-fill"></i> Drive-Thru
                                    </a>
                                <?php else: ?>
                                    <button type="button" class="btn btn-danger btn-micro btn-trigger-cetak"
                                            data-id="<?= $p['id'] ?>" data-kategori="<?= ucwords(str_replace('_', ' ', $p['kategori'])) ?>"
                                            data-nomor="<?= !empty($p['nomor_surat']) ? $p['nomor_surat'] : '' ?>" data-nama="<?= !empty($p['nama_lengkap']) ? $p['nama_lengkap'] : '-' ?>"
                                            data-npm="<?= !empty($p['username']) ? $p['username'] : '-' ?>" data-prodi="<?= !empty($p['prodi']) ? $p['prodi'] : '-' ?>"
                                            data-ttl="<?= (!empty($p['tempat_lahir']) && !empty($p['tanggal_lahir'])) ? $p['tempat_lahir'] . ', ' . date('d F Y', strtotime($p['tanggal_lahir'])) : '-' ?>"
                                            data-semester="<?= $p['semester'] ?>" data-status="<?= $p['status'] ?>" title="Cetak Surat">
                                        <i class="bi bi-file-earmark-pdf-fill"></i> Cetak
                                    </button>
                                <?php endif; ?>

                                <?php if($p['status'] == 'selesai' && $p['kategori'] != 'cetak_mandiri'): ?>
                                    <button type="button" class="btn <?= ($p['wa_terkirim'] == 1) ? 'btn-outline-success bg-success bg-opacity-10' : 'btn-success text-white' ?> btn-micro btn-trigger-wa"
                                            data-id="<?= $p['id'] ?>" data-nama="<?= !empty($p['nama_lengkap']) ? $p['nama_lengkap'] : '-' ?>"
                                            data-nowa="<?= !empty($p['no_wa_mhs']) ? $p['no_wa_mhs'] : '' ?>">
                                        <i class="bi <?= ($p['wa_terkirim'] == 1) ? 'bi-arrow-counterclockwise' : 'bi-whatsapp' ?>"></i> 
                                        <?= ($p['wa_terkirim'] == 1) ? 'Kirim Ulang WA' : 'Kirim WA' ?>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-shaded me-2"></i>DOKUMEN SOP RESMI: PROSEDUR OPERASIONAL VERIFIKASI & VALIDASI PERSURATAN</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-5 bg-light" style="font-size:0.92rem; line-height:1.7; color:#1e293b; max-height: 75vh; overflow-y: auto;">
                <div class="mb-4 text-center border-bottom pb-3">
                    <h5 class="fw-bold mb-1">STANDAR OPERASIONAL PROSEDUR (SOP) LAYANAN INTEGRASI SIPESAT</h5>
                    <span class="text-muted small">FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM - UNIVERSITAS GARUT</span>
                </div>
                
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-check-circle-fill me-2"></i>BAGIAN I: PROSEDUR FILTERISASI DAN ASSIGNMENT ROLE WILAYAH KERJA</h6>
                <ol class="ps-3 mb-4">
                    <li>Sistem secara otomatis menyaring hak akses pengajuan berdasarkan identitas Program Studi dan Rumpun Jabatan Petugas yang terdaftar pada Sesi login.</li>
                    <li><strong>Staff Layanan Mahasiswa S1 (Kimia/Farmasi):</strong> Wajib berfokus memproses antrean dokumen rumpun Strata-1. Dilarang melakukan intervensi pada berkas Program Profesi Apoteker.</li>
                    <li><strong>Staff Layanan Mahasiswa Profesi:</strong> Wajib berfokus memvalidasi dokumen rumpun Program Profesi Apoteker secara mutlak.</li>
                </ol>

                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-check-circle-fill me-2"></i>BAGIAN II: TAHAPAN VERIFIKASI BIOMETRIK LIVENESS & PERSYARATAN BERKAS</h6>
                <ol class="ps-3 mb-4" start="4">
                    <li>Petugas wajib menekan tombol <strong>"Berkas"</strong> untuk membuka panel verifikasi enkripsi.</li>
                    <li>Lakukan validasi visual <strong>Liveness Selfie KTM</strong> Mahasiswa guna memastikan kesesuaian fisik pemohon (mencegah manipulasi/pemalsuan akun).</li>
                    <li>Periksa dokumen lampiran persyaratan. Jika dokumen berformat PDF, klik <strong>"Buka File PDF Syarat"</strong> untuk meninjau berkas pada tab baru.</li>
                </ol>

                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-check-circle-fill me-2"></i>BAGIAN III: EKSEKUSI STATUS, CATATAN EVALUASI, DAN LOGISTIK FISIK</h6>
                <ol class="ps-3 mb-4" start="7">
                    <li>Tekan tombol <strong>"Status"</strong> untuk membuka form penindakan dokumen. Sistem akan menampilkan rangkuman biodata mahasiswa secara otomatis.</li>
                    <li>Ubah status menjadi <strong>"Diproses"</strong> apabila berkas sedang berada dalam antrean penandatanganan manual/digital pimpinan fakultas.</li>
                    <li>Ubah status menjadi <strong>"Selesai (Disetujui)"</strong> jika validasi dokumen telah rampung. Sistem secara otomatis memicu fungsi penomoran surat otomatis (Auto-Numbering Terpadu).</li>
                    <li>Petugas <strong>wajib</strong> memilih lokasi penyimpanan fisik dokumen pada menu dropdown "Posisi Laci / Berangkas Fisik" demi menjaga manajemen logistik arsip loket drive-thru.</li>
                </ol>

                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-check-circle-fill me-2"></i>BAGIAN IV: PENERBITAN DIGITAL SIGNATURE (QR-CODE) & GATEWAY WHATSAPP API</h6>
                <ol class="ps-3 mb-4" start="11">
                    <li>Tekan tombol <strong>"Cetak"</strong> untuk meninjau lembar pratinjau. Pastikan nomor surat, nama, NPM, dan Program Studi bebas dari kesalahan ketik.</li>
                    <li>Klik <strong>"Generate PDF"</strong>. Mesin server akan melakukan kompilasi biner otomatis dan menyuntikkan Sertifikat Digital Validasi QR-Code Dekan terenkripsi MD5.</li>
                    <li>Tekan tombol <strong>"Kirim WA"</strong>. Sistem akan membuka modal transmisi fonnte API, menarik nomor kontak mahasiswa langsung dari database relasi, dan mengirimkan file PDF final secara langsung. Gunakan opsi <strong>"Kirim Ulang"</strong> jika mahasiswa membutuhkan duplikasi berkas.</li>
                </ol>
            </div>
            <div class="modal-footer bg-white p-3">
                <button type="button" class="btn btn-primary fw-bold rounded-pill px-4" data-bs-dismiss="modal">Saya Telah Membaca & Memahami SOP</button>
            </div>
        </div>
    </div>
</div>

<?php foreach($pengajuan as $p): ?>
<div class="modal fade" id="modalProses<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg">
            <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #1e293b, #334155); border:none;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Tindakan Pengajuan #<?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/update_status/'.$p['id']) ?>" method="POST">
                <div class="modal-body p-4 bg-white">
                    <h6 class="fw-bold text-secondary text-uppercase mb-3 small"><i class="bi bi-person-lines-fill text-primary me-1"></i> Ringkasan Profil Pengaju:</h6>
                    <div class="row g-2 mb-4 p-3 bg-light rounded-4 border">
                        <div class="col-md-6 small"><b>Nama Lengkap:</b> <span class="text-dark fw-semibold"><?= $p['nama_lengkap'] ?></span></div>
                        <div class="col-md-6 small"><b>NPM / Username:</b> <span class="text-dark fw-semibold font-monospace"><?= $p['username'] ?></span></div>
                        <div class="col-md-6 small"><b>Program Studi:</b> <span class="text-dark fw-semibold"><?= !empty($p['prodi']) ? $p['prodi'] : '-' ?></span></div>
                        <div class="col-md-6 small"><b>No. WA:</b> <span class="text-dark fw-semibold font-monospace"><?= !empty($p['no_wa_mhs']) ? $p['no_wa_mhs'] : '-' ?></span></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Status Dokumen</label>
                        <select name="status" class="form-select form-select-lg fw-bold text-dark border-2 border-primary">
                            <option value="menunggu" <?= $p['status']=='menunggu'?'selected':'' ?>>Menunggu</option>
                            <option value="diproses" <?= $p['status']=='diproses'?'selected':'' ?>>Diproses</option>
                            <option value="selesai" <?= $p['status']=='selesai'?'selected':'' ?>>Selesai (Disetujui)</option>
                            <option value="ditolak" <?= $p['status']=='ditolak'?'selected':'' ?>>Ditolak</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Posisi Laci / Berangkas Fisik:</label>
                        <select name="posisi_laci" class="form-select fw-semibold text-dark">
                            <?php if(!empty($laci_list)): foreach($laci_list as $laci_nama): ?>
                                <option value="<?= trim($laci_nama) ?>" <?= $p['posisi_laci']==trim($laci_nama)?'selected':'' ?>>📁 <?= trim($laci_nama) ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Catatan untuk Pengaju</label>
                        <textarea name="catatan" class="form-control" rows="3"><?= isset($p['catatan']) ? $p['catatan'] : '' ?></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 justify-content-between">
                    <a href="<?= base_url('admin/hapus_pengajuan_permanen/'.$p['id']) ?>" class="btn btn-outline-danger btn-pill fw-bold btn-sm btn-delete-secure shadow-sm">
                        <i class="bi bi-trash3-fill me-1"></i> Hapus Ajuan
                    </a>
                    <div>
                        <button type="button" class="btn btn-light fw-bold px-4 rounded-pill border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark fw-bold rounded-pill px-4 shadow-sm">Simpan Status</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="modal fade" id="modalCekBerkas" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #0284c7, #38bdf8);">
        <h5 class="modal-title fw-bold"><i class="bi bi-shield-check me-2"></i>Verifikasi Berkas & Preview Dokumen</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4 bg-light">
          <div class="alert alert-dark bg-dark text-white border-0 py-2.5 mb-4 rounded-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 shadow-sm">
              <div class="d-flex align-items-center gap-2" style="font-size:9pt; font-weight:600;">
                  <i class="bi bi-archive-fill text-warning fs-5 animate__animated animate__pulse animate__infinite"></i>
                  <span>Lokasi Penyimpanan Fisik: <span id="berkas_laci_text" class="text-warning font-monospace fw-bold">Mencari...</span></span>
              </div>
              <a id="btn_preview_final" href="" target="_blank" class="btn btn-warning btn-sm fw-bold text-dark rounded-pill shadow-sm" style="display:none; font-size: 8.5pt;">
                  <i class="bi bi-file-earmark-pdf-fill me-1"></i> Preview Hasil Surat Final (.pdf)
              </a>
          </div>

          <div class="row g-4 text-center">
              <div class="col-md-6">
                  <h6 class="fw-bold text-primary mb-3"><i class="bi bi-camera-fill me-2"></i>Liveness (Selfie KTM)</h6>
                  <div class="bg-white p-3 rounded-4 border shadow-sm d-flex align-items-center justify-content-center" style="min-height: 250px;">
                      <img id="img_selfie" src="" class="img-fluid rounded-3" style="max-height: 300px; object-fit: contain; display: none;">
                      <span id="no_selfie" class="text-muted small fw-bold" style="display: none;"><i class="bi bi-x-circle text-danger me-1"></i> Wajah tidak dilampirkan</span>
                  </div>
              </div>
              <div class="col-md-6">
                  <h6 class="fw-bold text-secondary mb-3"><i class="bi bi-file-earmark-person me-2"></i>Dokumen Persyaratan</h6>
                  <div class="bg-white p-3 rounded-4 border shadow-sm d-flex flex-column align-items-center justify-content-center" style="min-height: 250px;">
                      <img id="img_dokumen" src="" class="img-fluid rounded-3 mb-2" style="max-height: 250px; object-fit: contain; display: none;">
                      <a id="btn_download_dokumen" href="" target="_blank" class="btn btn-primary fw-bold rounded-pill shadow-sm" style="display: none;"><i class="bi bi-file-pdf-fill me-1"></i> Buka File PDF Syarat</a>
                      <span id="no_dokumen" class="text-muted small fw-bold" style="display: none;"><i class="bi bi-x-circle text-danger me-1"></i> Dokumen tidak dilampirkan</span>
                  </div>
              </div>
          </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalPreviewCetak" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <div class="modal-header bg-danger text-white px-4 py-3">
        <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-pdf-fill me-2"></i>Finalisasi & Print PDF</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="formCetakSurat" action="" method="POST">
          <div class="modal-body p-4 bg-white">
              <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-0 py-2 small fw-semibold mb-4 rounded-3 shadow-sm">
                  <i class="bi bi-info-circle-fill me-2"></i> Periksa atau edit data di bawah ini sebelum di-generate otomatis ke format .pdf murni.
              </div>
              <div id="warningStatusQR"></div>
              
              <div class="row g-3">
                  <div class="col-md-6">
                      <label class="form-label small fw-bold text-muted text-uppercase">Kategori Surat</label>
                      <input type="text" class="form-control bg-light fw-bold" id="m_kategori" readonly>
                  </div>
                  <div class="col-md-6">
                      <label class="form-label small fw-bold text-muted text-uppercase">Nomor Surat Resmi</label>
                      <input type="text" class="form-control border-danger fw-bold text-danger" name="nomor_surat" id="m_nomor" required>
                  </div>
                  <div class="col-12"><hr class="my-2 text-muted"></div>
                  <div class="col-md-6">
                      <label class="form-label small fw-bold text-muted text-uppercase">Nama Mahasiswa</label>
                      <input type="text" class="form-control fw-semibold" name="nama_lengkap" id="m_nama" required>
                  </div>
                  <div class="col-md-6">
                      <label class="form-label small fw-bold text-muted text-uppercase">NPM / Username</label>
                      <input type="text" class="form-control fw-semibold" name="npm" id="m_npm" required>
                  </div>
                  <div class="col-md-6">
                      <label class="form-label small fw-bold text-muted text-uppercase">Tempat, Tanggal Lahir</label>
                      <input type="text" class="form-control fw-semibold" name="ttl" id="m_ttl">
                  </div>
                  <div class="col-md-6">
                      <label class="form-label small fw-bold text-muted text-uppercase">Program Studi</label>
                      <input type="text" class="form-control fw-semibold" name="prodi" id="m_prodi">
                  </div>
              </div>
          </div>
          <div class="modal-footer bg-light px-4 py-3">
              <button type="button" class="btn btn-light fw-bold px-4 rounded-pill border" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-danger fw-bold px-4 rounded-pill shadow"><i class="bi bi-cloud-arrow-down-fill me-1"></i> Generate PDF</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalKirimWA" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg border-0" style="border-radius: 24px;">
      <div class="modal-header text-white px-4 py-3 border-0" style="background: linear-gradient(135deg, #111827, #1f2937);">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-whatsapp text-success fs-4 animate__animated animate__pulse animate__infinite"></i> 
            <span>Command Center Transmisi Dokumen WA Gateway</span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="formKirimWA" action="<?= base_url('admin/kirim_dokumen_wa') ?>" method="POST">
          <input type="hidden" name="id_pengajuan" id="wa_id">
          <div class="modal-body p-4 bg-white">
              <div class="p-3 mb-4 rounded-4 border bg-light d-flex align-items-start gap-3 shadow-sm">
                  <div class="p-2.5 rounded-3 bg-success bg-opacity-10 text-success">
                      <i class="bi bi-database-fill-check fs-4"></i>
                  </div>
                  <div>
                      <h6 class="fw-bold text-dark mb-1">Integrasi Database SIPESAT Berhasil</h6>
                      <p class="text-muted small mb-0">Nomor tujuan di bawah ini dipanggil secara otomatis melalui teknik <i>JOIN Query SQL</i> dari tabel relasi entitas <code>users</code> pangkalan data FMIPA Universitas Garut.</p>
                  </div>
              </div>

              <div class="row g-3">
                  <div class="col-md-6">
                      <label class="form-label small fw-bold text-secondary text-uppercase">Nama Mahasiswa / Penerima</label>
                      <div class="input-group">
                          <span class="input-group-text bg-light text-muted border-end-0" style="border-radius:12px 0 0 12px;"><i class="bi bi-person-fill"></i></span>
                          <input type="text" class="form-control bg-light fw-bold border-start-0" name="nama_mahasiswa" id="wa_nama" style="border-radius:0 12px 12px 0;" readonly>
                      </div>
                  </div>
                  <div class="col-md-6">
                      <label class="form-label small fw-bold text-secondary text-uppercase">Nomor WhatsApp Tujuan</label>
                      <div class="input-group shadow-sm" style="border-radius: 12px;">
                          <span class="input-group-text bg-success bg-opacity-10 text-success border-end-0" style="border-radius:12px 0 0 12px; font-weight:700;"><i class="bi bi-telephone-fill"></i></span>
                          <input type="text" class="form-control border-success border-2 text-dark font-monospace fw-bold border-start-0" name="no_wa" id="wa_nowa" style="border-radius:0 12px 12px 0; height: 48px;" required>
                      </div>
                  </div>
              </div>

              <div class="mt-4 p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-4 d-flex align-items-center gap-3">
                  <i class="bi bi-file-earmark-pdf-fill text-danger fs-1"></i>
                  <div class="small">
                      <span class="d-block fw-bold text-success-emphasis">Sistem Otomatisasi Biner Lampiran</span>
                      <span class="text-muted">Mesin Fonnte Gateway akan mengunggah file PDF resmi yang dikompilasi sebelumnya dari direktori <code>assets/uploads/dokumen/</code> secara langsung ke cloud WhatsApp.</span>
                  </div>
              </div>
          </div>
          <div class="modal-footer bg-light px-4 py-3 border-0">
              <button type="button" class="btn btn-light fw-bold px-4 rounded-pill border" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-success fw-bold px-4 rounded-pill shadow-sm"><i class="bi bi-send-fill me-1"></i> Kirim Wa Sekarang</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // --- TAMBAHAN DEKLARASI FUNGSI JAM REAL-TIME (TANPA MENGUBAH LOGIKA LAIN) ---
    function updateDateTime() {
        const sekarang = new Date();
        
        // Format Tanggal Indonesia (Contoh: Rabu, 10 Juni 2026)
        const opsiTanggal = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const stringTanggal = sekarang.toLocaleDateString('id-ID', opsiTanggal);
        
        // Format Jam 2 Digit (Contoh: 09:15:24)
        const jam = String(sekarang.getHours()).padStart(2, '0');
        const menit = String(sekarang.getMinutes()).padStart(2, '0');
        const detik = String(sekarang.getSeconds()).padStart(2, '0');
        const stringJam = `${jam}:${menit}:${detik}`;
        
        // Inject data ke elemen HTML target
        $('#tanggal').text(stringTanggal);
        $('#clock').text(stringJam);
        $('#clockMobile').text(stringJam);
    }
    // ----------------------------------------------------------------------------

    $(document).ready(function() {
        if (typeof updateDateTime === 'function') {
            updateDateTime();
            setInterval(updateDateTime, 1000);
        }

        var table = $('#tabelPengajuan').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data",
                "zeroRecords": "Tidak ditemukan data yang sesuai",
                "search": "Cari Cepat:",
                "paginate": { "next": "Maju", "previous": "Mundur" }
            },
            "order": [[4, "desc"]],
            "pageLength": 10
        });

        $('#filterKategori').on('change', function () { table.column(3).search(this.value).draw(); });
        $('#filterStatus').on('change', function () { table.column(5).search(this.value).draw(); });
        $('#resetFilter').on('click', function () {
            $('#filterKategori').val(''); $('#filterStatus').val('');
            table.search('').columns().search('').draw();
        });
        $('.btn-filter-stat').on('click', function() {
            let statVal = $(this).data('val');
            $('#filterStatus').val(statVal);
            table.column(5).search(statVal).draw();
        });

        // ACTION BINDING MODAL JAVASCRIPT
        $('#tabelPengajuan tbody').on('click', '.btn-trigger-berkas', function() {
            const btn = $(this);
            $('#berkas_nama').text(btn.data('nama')); 
            $('#img_selfie, #no_selfie, #img_dokumen, #no_dokumen, #btn_preview_final').hide();
            
            $('#berkas_laci_text').text(btn.attr('data-laci') ? btn.attr('data-laci') : 'Baki Antrean Kiosk');

            if (btn.attr('data-final') !== '' && btn.attr('data-final') !== undefined && btn.attr('data-final') !== null && btn.attr('data-final').includes('.pdf')) {
                $('#btn_preview_final').attr('href', btn.attr('data-final')).show();
            }

            if (btn.data('selfie') !== '') { $('#img_selfie').attr('src', btn.data('selfie')).show(); } else { $('#no_selfie').show(); }
            if (btn.data('dokumen') !== '') {
                if (btn.data('dokumen').toLowerCase().endsWith('.pdf')) { $('#btn_download_dokumen').attr('href', btn.data('dokumen')).show(); } 
                else { $('#img_dokumen').attr('src', btn.data('dokumen')).show(); }
            } else { $('#no_dokumen').show(); }

            $('#modalCekBerkas').modal('show');
        });

        $('#tabelPengajuan tbody').on('click', '.btn-trigger-cetak', function() {
            const status = $(this).data('status');
            $('#formCetakSurat').attr('action', '<?= base_url("admin/cetak_surat_otomatis/") ?>' + $(this).data('id'));
            $('#m_kategori').val($(this).data('kategori')); 
            $('#m_nomor').val($(this).data('nomor'));
            $('#m_nama').val($(this).data('nama')); 
            $('#m_npm').val($(this).data('npm')); 
            $('#m_ttl').val($(this).data('ttl'));
            
            if(status !== 'selesai') { 
                $('#warningStatusQR').html(`<div class="alert alert-warning py-1.5 small fw-bold mb-3 bg-warning-subtle"><i class="bi bi-exclamation-triangle-fill me-2"></i>Status masih ${status.toUpperCase()}, TTD QR Dinonaktifkan.</div>`); 
            } else { 
                $('#warningStatusQR').html(`<div class="alert alert-success py-1.5 small fw-bold mb-3 bg-success-subtle"><i class="bi bi-check-circle-fill me-2"></i>Valid: TTD QR Code Siap Dicetak.</div>`); 
            }
            $('#modalPreviewCetak').modal('show');
        });

        $('#tabelPengajuan tbody').on('click', '.btn-trigger-wa', function() {
            $('#wa_id').val($(this).data('id')); 
            $('#wa_nama').val($(this).data('nama')); 
            $('#wa_nowa').val($(this).data('nowa'));
            $('#modalKirimWA').modal('show');
        });

        $('#formKirimWA').on('submit', function(e) {
            e.preventDefault();
            let form = $(this);
            let btnSubmit = form.find('button[type="submit"]');
            let originalText = btnSubmit.html();
            
            btnSubmit.html('<i class="bi bi-hourglass-split"></i> Mengirim via Fonnte...');
            btnSubmit.addClass('disabled');

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function(res) {
                    if(res.status === 'success') {
                        $('#modalKirimWA').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Terkirim!', text: res.message, showConfirmButton: false, timer: 2000 })
                        .then(() => { location.reload(); });
                    } else {
                        btnSubmit.html(originalText).removeClass('disabled');
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: res.message });
                    }
                },
                error: function() {
                    btnSubmit.html(originalText).removeClass('disabled');
                    Swal.fire('System Error', 'Terjadi kesalahan saat memproses API Fonnte.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete-secure', function(e) {
            e.preventDefault();
            const targetUrl = $(this).attr('href');
            $('.modal').modal('hide'); 

            Swal.fire({
                title: '⚠️ Peringatan Kritis!',
                text: "Berkas pengajuan serta file biner fisik (.pdf/.docx) di server FMIPA akan dihapus permanen! Lanjutkan?",
                icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#ea4335', confirmButtonText: 'Ya, Hapus Permanen!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = targetUrl; }
            });
        });
    });
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    $('input[name="prodi"]').each(function() {
        let inputLama  = $(this);
        let idLama     = inputLama.attr('id');    
        let classLama  = inputLama.attr('class'); 
        let valLama    = inputLama.val();         
        let classBaru = classLama ? classLama.replace('form-control', 'form-select') : 'form-select';

        let dropdownBaru = `
            <select name="prodi" id="${idLama}" class="${classBaru} text-secondary" required onchange="changeSelectColor(this)">
                <option value="">⚠️ Data belum diisi</option>
                <option value="S1 - Farmasi" class="text-dark">S1 - Farmasi</option>
                <option value="S1 - Kimia" class="text-dark">S1 - Kimia</option>
                <option value="Profesi Apoteker" class="text-dark">Profesi Apoteker</option>
            </select>
        `;
        inputLama.replaceWith(dropdownBaru);

        if(valLama && valLama !== "null" && valLama !== "NULL" && valLama !== "" && valLama !== "-") {
            let cleanInbound = String(valLama).toLowerCase().replace(/[\s-]/g, '');
            let selectEle = $(`#${idLama}`);
            let matched = false;
            
            selectEle.find('option').each(function() {
                let cleanOption = $(this).val().toLowerCase().replace(/[\s-]/g, '');
                if(cleanOption === cleanInbound && $(this).val() !== "") {
                    selectEle.val($(this).val()).removeClass('text-secondary').addClass('text-dark');
                    matched = true;
                    return false;
                }
            });
            if(!matched) {
                selectEle.append(`<option value="${valLama}" class="temp-option text-dark" selected>${valLama}</option>`);
                selectEle.removeClass('text-secondary').addClass('text-dark');
            }
        }
    });
});

function changeSelectColor(element) {
    if ($(element).val() == "") { $(element).removeClass('text-dark').addClass('text-secondary'); } 
    else { $(element).removeClass('text-secondary').addClass('text-dark'); }
}
</script>

<?php if($this->session->flashdata('notif_sukses')): ?>
<script>
    $(document).ready(function() {
        Swal.fire({
            icon: 'success',
            title: 'OPERASI BERHASIL!',
            html: '<div class="text-success fw-bold" style="font-size: 10.5pt;"><?= html_escape($this->session->flashdata('notif_sukses')) ?></div>',
            showConfirmButton: true,
            confirmButtonColor: '#2563eb',
            customClass: { popup: 'rounded-4 shadow-lg border-0' }
        });
    });
</script>
<?php endif; ?>
</body>
</html>