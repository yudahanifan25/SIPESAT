<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Executive Dashboard - SIPESAT FMIPA</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body { background-color: #f8fafc; color: #334155; font-family: 'Plus Jakarta Sans', sans-serif; padding-bottom: 80px; overflow-x: hidden; }

        .executive-header { background: linear-gradient(to right, #ffffff, #f8fafc); border-bottom: 1px solid #e2e8f0; padding: 20px 0; }
        .executive-badge { background: rgba(37, 99, 235, 0.08); color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 50rem; padding: 6px 16px; font-weight: 700; font-size: 0.75rem; }

        .card-exec { background: #ffffff; border-radius: 20px; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03); transition: all 0.3s; height: 100%; }
        .card-exec:hover { box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06); transform: translateY(-3px); }

        .icon-shape { width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 14px; font-size: 1.4rem; }
        .bg-gradient-primary { background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); color: #2563eb; }
        .bg-gradient-danger { background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); color: #dc2626; }
        .bg-gradient-warning { background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); color: #d97706; }
        .bg-gradient-success { background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); color: #16a34a; }

        /* TABS PREMIUM */
        .nav-pills .nav-link { border-radius: 12px; font-weight: 700; color: #64748b; padding: 10px 20px; font-size: 0.85rem; margin-right: 8px; border: 1px solid transparent; }
        .nav-pills .nav-link.active { background-color: #e0e7ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .nav-pills .nav-link:break:not(.active) { background-color: #f1f5f9; }

        .table-custom th { background-color: #f8fafc; color: #475569; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
        .table-custom td { vertical-align: middle; font-size: 0.85rem; color: #1e293b; border-bottom: 1px solid #f1f5f9; padding: 12px 10px; }
        
        .search-box { background-color: #f1f5f9; border: none; border-radius: 12px; padding: 12px 20px; font-size: 0.85rem; font-weight: 500; }
        .search-box:focus { box-shadow: 0 0 0 3px rgba(37,99,235,0.1); outline: none; background-color: #fff; border: 1px solid #2563eb; }
        .wa-badge { font-size: 0.6rem; padding: 3px 6px; border-radius: 4px; font-weight: bold; letter-spacing: 0.5px; }

        /* ========================================================================
            🧠 NEW ADAPTIVE WIDGET STYLE: ANIMASI GLOWING PULSE ROBOT AI
           ======================================================================== */
        .pulse-ai { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: aiGlow 2.5s infinite; }
        @keyframes aiGlow {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6); }
            70% { transform: scale(1.04); box-shadow: 0 0 0 15px rgba(16, 185, 129, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
        .tooltip-ai { animation: bounceTooltip 2s infinite ease-in-out; transition: opacity 0.2s ease; }
        @keyframes bounceTooltip {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        @media (max-width: 768px) {
            .nav-pills { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 5px; }
        }
        @media print {
            body { background: #fff; }
            .no-print, .executive-header, .search-box, #chatbot-wrapper, .nav-pills { display: none !important; }
            .card-exec { border: none; box-shadow: none; padding: 0 !important; }
            .table-custom { width: 100%; border-collapse: collapse; }
            .table-custom th, .table-custom td { border: 1px solid #000; padding: 8px; }
            .tab-pane { display: block !important; opacity: 1 !important; margin-bottom: 30px; }
        }
    </style>
</head>
<body>

    <div class="executive-header shadow-sm mb-4 animate__animated animate__fadeInDown">
        <div class="container-fluid px-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3 mb-3 mb-md-0">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px; font-size: 1.5rem;"><i class="bi bi-buildings-fill"></i></div>
                    <div class="text-start">
                        <h4 class="fw-extrabold text-dark mb-0">Command Center FMIPA</h4>
                        <p class="text-muted mb-0" style="font-size: 0.85rem; font-weight: 500;">Sistem Pengendalian Administrasi & Layanan Akademik</p>
                    </div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <button onclick="window.print()" class="btn btn-outline-primary fw-bold rounded-pill shadow-sm px-3 py-2 no-print" style="font-size: 0.8rem;"><i class="bi bi-printer-fill me-1"></i> Cetak Dokumen</button>
                    <span class="executive-badge d-inline-flex align-items-center shadow-sm"><i class="bi bi-patch-check-fill text-primary me-2 fs-6"></i> dr. Siva Hamdani, MARS., M.Farm.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-3 px-md-4">
        
        <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
            <div class="col-6 col-lg-3">
                <div class="card-exec p-3 d-flex flex-row align-items-center gap-3">
                    <div class="icon-shape bg-gradient-primary"><i class="bi bi-mortarboard-fill"></i></div>
                    <div>
                        <h3 class="fw-extrabold text-dark mb-0"><?= $total_pengajuan ?></h3>
                        <span class="text-muted fw-bold" style="font-size: 0.7rem;">TOTAL SURAT MHS</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card-exec p-3 d-flex flex-row align-items-center gap-3">
                    <div class="icon-shape bg-gradient-danger"><i class="bi bi-envelope-arrow-down-fill"></i></div>
                    <div>
                        <h3 class="fw-extrabold text-dark mb-0"><?= $total_eoffice_masuk ?></h3>
                        <span class="text-muted fw-bold" style="font-size: 0.7rem;">SURAT MASUK (E-OFFICE)</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card-exec p-3 d-flex flex-row align-items-center gap-3">
                    <div class="icon-shape bg-gradient-success"><i class="bi bi-envelope-paper-fill"></i></div>
                    <div>
                        <h3 class="fw-extrabold text-dark mb-0"><?= $total_eoffice_keluar ?></h3>
                        <span class="text-muted fw-bold" style="font-size: 0.7rem;">SURAT KELUAR (E-OFFICE)</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card-exec p-3 d-flex flex-row align-items-center gap-3" style="background: linear-gradient(135deg, #fff, #eff6ff);">
                    <div class="icon-shape bg-primary text-white"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <h3 class="fw-extrabold text-primary mb-0"><?= $ajuan_hari_ini ?></h3>
                        <span class="text-primary fw-bold" style="font-size: 0.7rem;">AJUAN HARI INI</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
            <div class="col-12 col-lg-4">
                <div class="card-exec p-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Demografi Mahasiswa Aktif</h6>
                    <div class="row text-center g-2 mb-3">
                        <div class="col-4"><div class="p-2 border rounded-3 bg-light"><h5 class="fw-bold text-dark mb-0"><?= $mhs_farmasi ?></h5><small class="text-muted fw-bold" style="font-size: 0.65rem;">FARMASI</small></div></div>
                        <div class="col-4"><div class="p-2 border rounded-3 bg-light"><h5 class="fw-bold text-dark mb-0"><?= $mhs_kimia ?></h5><small class="text-muted fw-bold" style="font-size: 0.65rem;">KIMIA</small></div></div>
                        <div class="col-4"><div class="p-2 border rounded-3 bg-light"><h5 class="fw-bold text-dark mb-0"><?= $mhs_apoteker ?></h5><small class="text-muted fw-bold" style="font-size: 0.65rem;">APOTEKER</small></div></div>
                    </div>
                    <div style="max-height: 120px; overflow-y: auto;" class="pe-2">
                        <small class="fw-bold text-muted d-block mb-2">STAFF PELAYANAN:</small>
                        <?php if(!empty($list_staff)): foreach($list_staff as $staff): ?>
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-1">
                                <span class="text-dark fw-semibold" style="font-size:0.75rem;"><i class="bi bi-person-fill text-success me-1"></i><?= html_escape($staff['nama_lengkap']) ?></span>
                                <span class="badge bg-light text-secondary border" style="font-size:0.6rem;"><?= html_escape($staff['prodi'] ?: 'Umum') ?></span>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card-exec p-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-bar-chart-fill text-warning me-2"></i>Layanan Paling Sering Diajukan</h6>
                    <div style="max-height: 200px; overflow-y: auto;" class="pe-2">
                        <?php if(!empty($statistik_kategori)): foreach($statistik_kategori as $kat): 
                            $persen = ($total_pengajuan > 0) ? round(($kat['jumlah'] / $total_pengajuan) * 100) : 0;
                        ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1" style="font-size: 0.75rem;">
                                    <span class="fw-bold text-secondary"><?= html_escape(strtoupper(str_replace('_', ' ', $kat['kategori']))) ?></span>
                                    <span class="text-primary fw-bold"><?= $kat['jumlah'] ?> (<?= $persen ?>%)</span>
                                </div>
                                <div class="progress" style="height: 6px;"><div class="progress-bar bg-primary" style="width: <?= $persen ?>%;"></div></div>
                            </div>
                        <?php endforeach; else: ?>
                            <p class="text-muted small">Data kategori kosong.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card-exec p-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-trophy-fill text-warning me-2"></i>Klasemen Kecepatan TU</h6>
                    <div class="d-flex flex-column gap-2" style="max-height: 200px; overflow-y: auto;">
                        <?php if(!empty($leaderboard)): $no = 1; foreach($leaderboard as $row): 
                            $waktu_tampil = ($row['avg_menit'] >= 60) ? round($row['avg_menit']/60, 1) . ' Jam' : round($row['avg_menit']) . ' Mnt';
                        ?>
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 border <?= ($no==1) ? 'bg-warning bg-opacity-10 border-warning' : 'bg-light' ?>">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="badge bg-dark rounded-circle"><?= $no ?></div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.8rem;"><?= html_escape($row['nama_staff']) ?></h6>
                                        <small class="text-muted" style="font-size:0.65rem;">Menyelesaikan <?= $row['total_surat'] ?> berkas</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold text-dark d-block" style="font-size:0.85rem;"><?= $waktu_tampil ?></span>
                                </div>
                            </div>
                        <?php $no++; endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-exec p-4 mb-5 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center border-bottom pb-3 mb-4">
                <ul class="nav nav-pills mb-3 mb-lg-0 no-print" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-mahasiswa" type="button"><i class="bi bi-mortarboard-fill me-1"></i> Pengajuan Mahasiswa</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-surat-masuk" type="button"><i class="bi bi-box-arrow-in-right me-1"></i> Surat Masuk (Eksternal)</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-surat-keluar" type="button"><i class="bi bi-box-arrow-right me-1"></i> Surat Keluar (Fakultas)</button>
                    </li>
                </ul>
                <div class="no-print" style="min-width: 250px;">
                    <input type="text" id="searchInput" class="search-box form-control w-100" placeholder="🔍 Cari Data di Tabel..." onkeyup="filterTable()">
                </div>
            </div>

            <div class="tab-content" id="pills-tabContent">
                
                <div class="tab-pane fade show active" id="tab-mahasiswa" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle main-table">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No.</th>
                                    <th width="15%">Tanggal Masuk</th>
                                    <th width="20%">Pemohon / Prodi</th>
                                    <th width="25%">Layanan & No. Surat</th>
                                    <th width="20%">Status & Staff</th>
                                    <th width="15%" class="text-center no-print">Dossier</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($semua_pengajuan)): $nomor = 1; foreach($semua_pengajuan as $row): 
                                    $bg_status = ($row['status'] == 'selesai') ? 'bg-success' : (($row['status'] == 'menunggu') ? 'bg-danger' : 'bg-warning text-dark');
                                    $wa_badge = ($row['wa_terkirim'] == 1) ? '<span class="wa-badge bg-success text-white"><i class="bi bi-whatsapp"></i> Terkirim</span>' : '';
                                ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $nomor++ ?></td>
                                        <td>
                                            <span class="fw-bold text-dark d-block"><?= date('d M Y', strtotime($row['tanggal_pengajuan'])) ?></span>
                                            <small class="text-muted"><?= date('H:i', strtotime($row['tanggal_pengajuan'])) ?> WIB</small>
                                        </td>
                                        <td>
                                            <h6 class="fw-bold text-primary mb-0" style="font-size: 0.85rem;"><?= html_escape($row['nama_pemohon'] ?: 'User Terhapus') ?></h6>
                                            <small class="text-muted fw-semibold d-block">NPM: <?= html_escape($row['username'] ?: '-') ?> | <?= html_escape($row['prodi_pemohon'] ?: 'Umum') ?></small>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-dark d-block" style="font-size: 0.8rem;"><?= html_escape(strtoupper(str_replace('_', ' ', $row['kategori']))) ?></span>
                                            <small class="text-secondary fw-semibold font-monospace" style="font-size: 0.7rem;"><i class="bi bi-hash"></i> <?= html_escape($row['nomor_surat'] ?: 'Menunggu Penomoran') ?></small>
                                        </td>
                                        <td>
                                            <span class="badge <?= $bg_status ?> px-2 py-1 mb-1 shadow-sm" style="font-size: 0.65rem;"><?= strtoupper($row['status']) ?></span> <?= $wa_badge ?>
                                            <small class="d-block text-muted" style="font-size: 0.7rem;"><i class="bi bi-person-fill text-secondary me-1"></i> <?= html_escape($row['diproses_oleh'] ?: 'Belum dipegang') ?></small>
                                        </td>
                                        <td class="text-center no-print">
                                            <button type="button" class="btn_buka_detail btn btn-sm btn-light border fw-bold text-primary shadow-sm rounded-pill px-3" 
                                                data-tipe="mahasiswa"
                                                data-nama="<?= html_escape($row['nama_pemohon'] ?: 'Unknown') ?>"
                                                data-npm="<?= html_escape($row['username'] ?: '-') ?>"
                                                data-kategori="<?= html_escape(strtoupper(str_replace('_', ' ', $row['kategori']))) ?>"
                                                data-keterangan="<?= html_escape($row['keterangan'] ?: '-') ?>"
                                                data-selfie="<?= $row['foto_selfie'] ? base_url('assets/uploads/selfie/'.$row['foto_selfie']) : '' ?>"
                                                data-awal="<?= $row['file_dokumen'] ? base_url('assets/uploads/dokumen/'.$row['file_dokumen']) : ($row['file_template_custom'] ? base_url('assets/uploads/custom/'.$row['file_template_custom']) : '') ?>"
                                                data-akhir="<?= $row['file_hasil_final'] ? base_url('assets/uploads/dokumen/'.$row['file_hasil_final']) : '' ?>"
                                                data-catatan="<?= html_escape($row['catatan'] ?: 'Tidak ada catatan admin.') ?>"
                                                onclick="lihatDetail(this)">
                                                <i class="bi bi-folder2-open me-1"></i> Buka
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan mahasiswa.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-surat-masuk" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle main-table">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No.</th>
                                    <th width="15%">Tgl Surat</th>
                                    <th width="25%">Asal Instansi / Pengirim</th>
                                    <th width="25%">Perihal & Nomor</th>
                                    <th width="15%">Pencatat</th>
                                    <th width="15%" class="text-center no-print">Arsip</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($semua_eoffice)): $nomor = 1; foreach($semua_eoffice as $eo): if($eo['kategori_arsip'] == 'Surat Masuk'): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $nomor++ ?></td>
                                        <td>
                                            <span class="fw-bold text-dark d-block"><?= date('d M Y', strtotime($eo['tanggal_surat'])) ?></span>
                                            <small class="text-muted">Masuk ke sistem: <?= date('d/m/Y', strtotime($eo['created_at'])) ?></small>
                                        </td>
                                        <td><h6 class="fw-bold text-primary mb-0" style="font-size: 0.85rem;"><?= html_escape($eo['asal_tujuan']) ?></h6></td>
                                        <td>
                                            <span class="fw-bold text-dark d-block" style="font-size: 0.8rem;"><?= html_escape($eo['perihal']) ?></span>
                                            <small class="text-secondary fw-semibold font-monospace" style="font-size: 0.7rem;"><i class="bi bi-hash"></i> <?= html_escape($eo['nomor_surat']) ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border px-2 py-1"><i class="bi bi-person-fill text-primary"></i> <?= html_escape($eo['nama_admin'] ?: 'Sistem') ?></span></td>
                                        <td class="text-center no-print">
                                            <button type="button" class="btn btn-sm btn-danger border fw-bold shadow-sm rounded-pill px-3" 
                                                data-tipe="eoffice"
                                                data-perihal="<?= html_escape($eo['perihal']) ?>"
                                                data-asal="<?= html_escape($eo['asal_tujuan']) ?>"
                                                data-file="<?= $eo['file_lampiran'] ? base_url('assets/uploads/arsip/'.$eo['file_lampiran']) : '' ?>"
                                                onclick="lihatDetail(this)">
                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Tinjau
                                            </button>
                                        </td>
                                    </tr>
                                <?php endif; endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-surat-keluar" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle main-table">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No.</th>
                                    <th width="15%">Tgl Surat</th>
                                    <th width="25%">Tujuan Instansi / Penerima</th>
                                    <th width="25%">Perihal & Nomor</th>
                                    <th width="15%">Pembuat</th>
                                    <th width="15%" class="text-center no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($semua_eoffice)): $nomor = 1; foreach($semua_eoffice as $eo): if($eo['kategori_arsip'] == 'Surat Keluar'): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $nomor++ ?></td>
                                        <td>
                                            <span class="fw-bold text-dark d-block"><?= date('d M Y', strtotime($eo['tanggal_surat'])) ?></span>
                                            <small class="text-muted">Keluar sistem: <?= date('d/m/Y', strtotime($eo['created_at'])) ?></small>
                                        </td>
                                        <td><h6 class="fw-bold text-success mb-0" style="font-size: 0.85rem;"><?= html_escape($eo['asal_tujuan']) ?></h6></td>
                                        <td>
                                            <span class="fw-bold text-dark d-block" style="font-size: 0.8rem;"><?= html_escape($eo['perihal']) ?></span>
                                            <small class="text-secondary fw-semibold font-monospace" style="font-size: 0.7rem;"><i class="bi bi-hash"></i> <?= html_escape($eo['nomor_surat']) ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border px-2 py-1"><i class="bi bi-person-fill text-success"></i> <?= html_escape($eo['nama_admin'] ?: 'Sistem') ?></span></td>
                                        <td class="text-center no-print">
                                            <a href="<?= base_url('admin/cetak_eoffice/'.$eo['id']) ?>" target="_blank" class="btn btn-sm btn-primary border fw-bold shadow-sm rounded-pill px-3">
                                                <i class="bi bi-printer-fill me-1"></i> Cetak
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div id="chatbot-wrapper" class="no-print" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999; font-family: 'Plus Jakarta Sans', system-ui, sans-serif;">
        
        <div class="tooltip-ai" style="position: absolute; bottom: 75px; right: 0; background: linear-gradient(135deg, #0f172a, #1e3a8a); color: white; padding: 12px 16px; border-radius: 20px 20px 4px 20px; font-size: 8.5pt; font-weight: bold; width: 210px; white-space: normal; text-align: center; box-shadow: 0 6px 25px rgba(30, 58, 138, 0.4); border: 2px solid #93c5fd; z-index: 10; line-height: 1.45;">
            <i class="bi bi-bell-fill text-warning me-1 animate__animated animate__swing animate__infinite" style="display: inline-block;"></i> SMART MIPA AI Telah Hadir - Siap mendampingi pemantauan Anda, Pimpinan! 🤖
            <div style="position: absolute; bottom: -8px; right: 20px; width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-top: 8px solid #1e3a8a;"></div>
        </div>

        <button id="btn-chatbot-toggle" class="pulse-ai" style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); color: white; border: 2px solid white; cursor: pointer; box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4); font-size: 24px; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; position: relative;">
            <i class="bi bi-robot"></i>
        </button>

        <div id="chatbot-box" class="animate__animated animate__fadeInUp animate__faster" style="display: none; width: 340px; height: 480px; background-color: #ffffff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); border: 1px solid #e2e8f0; position: absolute; bottom: 75px; right: 0; overflow: hidden; flex-direction: column;">
            
            <div style="background: linear-gradient(135deg, #0f172a, #1e3a8a); color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #10b981;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 35px; height: 35px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1e3a8a; font-size: 1.2rem;">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div>
                        <div style="font-weight: 800; font-size: 10pt; letter-spacing: 0.5px;">SMART MIPA AI</div>
                        <div style="font-weight: normal; font-size: 8pt; color: #93c5fd;"><i class="bi bi-circle-fill text-success" style="font-size: 6px;"></i> Online 24/7 (Mode Eksekutif)</div>
                    </div>
                </div>
                <button id="btn-close-chat" style="background: rgba(255,255,255,0.2); border: none; width: 28px; height: 28px; border-radius: 50%; color: white; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center; transition: 0.3s;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div id="chat-messages-area" style="flex: 1; padding: 20px 15px; overflow-y: auto; background-color: #f8fafc; font-size: 9.5pt; line-height: 1.5;">
                <div style="margin-bottom: 15px; text-align: left;">
                    <span style="background-color: #ffffff; color: #1e293b; padding: 12px 15px; border-radius: 2px 15px 15px 15px; display: inline-block; max-width: 85%; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                        <span id="greeting-text"></span>
                    </span>
                </div>
            </div>

            <div style="padding: 15px; background-color: #ffffff; border-top: 1px solid #e2e8f0; display: flex; gap: 8px;">
                <input type="text" id="input-pesan-user" placeholder="Ketik instruksi di sini..." style="flex: 1; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 25px; outline: none; font-size: 9.5pt; background: #f1f5f9; transition: 0.3s;" autocomplete="off">
                <button id="btn-kirim-chat" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3); transition: 0.3s;">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        function filterTable() {
            let input = document.getElementById("searchInput").value.toUpperCase();
            let activePane = document.querySelector('.tab-pane.active');
            if(!activePane) return;
            let tr = activePane.querySelectorAll("tbody tr");
            for (let i = 0; i < tr.length; i++) {
                tr[i].style.display = "none"; 
                let tds = tr[i].getElementsByTagName("td");
                for (let j = 0; j < tds.length; j++) {
                    if (tds[j] && tds[j].textContent.toUpperCase().indexOf(input) > -1) { tr[i].style.display = ""; break; }
                }
            }
        }

        function lihatDetail(el) {
            let tipe = el.getAttribute('data-tipe');
            if(tipe === 'mahasiswa') {
                let nama = el.getAttribute('data-nama'); let npm = el.getAttribute('data-npm'); let kategori = el.getAttribute('data-kategori');
                let ket = el.getAttribute('data-keterangan'); let urlSelfie = el.getAttribute('data-selfie'); let urlAwal = el.getAttribute('data-awal');
                let urlAkhir = el.getAttribute('data-akhir'); let catatan = el.getAttribute('data-catatan');
                let namaFileAwal = urlAwal ? urlAwal.split('/').pop() : ''; let namaFileAkhir = urlAkhir ? urlAkhir.split('/').pop() : '';
                let imgSelfie = urlSelfie ? `<img src='${urlSelfie}' class='img-fluid rounded-3 border border-3 border-primary shadow-sm mb-2' style='max-height: 150px; object-fit: cover;'>` : `<div class='p-3 bg-light text-muted border rounded-3 mb-2 text-center' style='font-size:0.75rem;'><i class='bi bi-camera-video-off fs-4 d-block mb-1'></i>Tanpa KYC</div>`;
                Swal.fire({
                    title: `<h5 class='fw-extrabold text-primary border-bottom pb-2 mb-0 text-start'><i class='bi bi-folder-check me-2'></i>Dossier Pemohon</h5>`,
                    html: `
                        <div class='text-start mt-3' style='font-size: 0.85rem;'>
                            <div class='row g-3 mb-3'>
                                <div class='col-4 text-center'>${imgSelfie}</div>
                                <div class='col-8'>
                                    <div class='p-2 bg-light rounded-3 border h-100'>
                                        <p class='mb-1 fw-bold text-dark'>${nama}</p><p class='mb-1 text-primary fw-bold'>NPM: ${npm}</p><hr class='my-1'><p class='mb-0 text-dark fw-bold' style='font-size:0.75rem;'>${kategori}</p>
                                    </div>
                                </div>
                            </div>
                            <div class='p-2 bg-light border rounded-3 mb-3'>
                                <strong class='text-dark d-block mb-1'><i class='bi bi-chat-left-text-fill text-warning me-1'></i> Keperluan:</strong><span class='text-muted' style='font-style: italic;'>${ket}</span>
                            </div>
                            <p class='fw-bold text-dark mb-1'><i class='bi bi-paperclip text-info me-1'></i> Berkas Masuk:</p>
                            <div class='p-2 border rounded-3 bg-white mb-3 text-break' style='font-size: 0.75rem;'>
                                ${urlAwal ? `<a href='${urlAwal}' target='_blank' class='text-decoration-none text-primary fw-bold'><i class='bi bi-box-arrow-up-right me-1'></i>${namaFileAwal}</a>` : '<span class="text-muted">Tidak ada lampiran.</span>'}
                            </div>
                            <p class='fw-bold text-dark mb-1'><i class='bi bi-file-earmark-pdf-fill text-danger me-1'></i> Surat Final (TTE):</p>
                            <div class='p-2 border border-danger border-opacity-25 rounded-3 bg-danger bg-opacity-10 mb-3 text-break' style='font-size: 0.75rem;'>
                                ${urlAkhir ? `<a href='${urlAkhir}' target='_blank' class='text-decoration-none text-danger fw-bold'><i class='bi bi-download me-1'></i>${namaFileAkhir}</a>` : '<span class="text-danger fw-semibold">Surat belum diterbitkan.</span>'}
                            </div>
                        </div>
                    `,
                    width: '600px', showCloseButton: true, showConfirmButton: false, customClass: { popup: 'rounded-4 shadow-lg border-0' }
                });
            } else if (tipe === 'eoffice') {
                let perihal = el.getAttribute('data-perihal'); let asal = el.getAttribute('data-asal'); let urlFile = el.getAttribute('data-file');
                Swal.fire({
                    title: `<h5 class='fw-extrabold text-danger border-bottom pb-2 mb-0 text-start'><i class='bi bi-envelope-open-fill me-2'></i>Arsip Surat Masuk</h5>`,
                    html: `
                        <div class='text-start mt-3' style='font-size: 0.85rem;'>
                            <div class='p-3 bg-light rounded-3 border mb-3'>
                                <p class='mb-1 text-muted'>Asal Instansi/Pengirim:</p><h6 class='fw-bold text-dark mb-3'>${asal}</h6>
                                <p class='mb-1 text-muted'>Perihal:</p><p class='mb-0 fw-bold text-dark'>${perihal}</p>
                            </div>
                            <p class='fw-bold text-dark mb-1'><i class='bi bi-file-earmark-pdf-fill text-danger me-1'></i> Lampiran Surat:</p>
                            <div class='p-3 border rounded-3 bg-white text-break text-center'>
                                ${urlFile ? `<a href='${urlFile}' target='_blank' class='btn btn-danger fw-bold rounded-pill px-4'><i class='bi bi-eye-fill me-2'></i>Lihat Dokumen PDF</a>` : '<span class="text-muted">File fisik tidak diunggah.</span>'}
                            </div>
                        </div>
                    `,
                    width: '500px', showCloseButton: true, showConfirmButton: false, customClass: { popup: 'rounded-4 shadow-lg border-0' }
                });
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            const txt = "Sampurasun, Bapak/Ibu Dekan! 👋 Saya SMART MIPA AI. Ada laporan data fakultas yang ingin dianalisis hari ini? Sini, saya siap bantu! 🚀✨";
            const txtArray = [...txt]; 
            const speed = 35; 
            let idx = 0;
            let hasTyped = false;

            function typeWriter() {
                if (idx < txtArray.length) {
                    let targetElement = document.getElementById("greeting-text");
                    if (targetElement) {
                        targetElement.innerHTML += txtArray[idx];
                        idx++;
                        setTimeout(typeWriter, speed);
                    }
                }
            }

            const btnToggle = document.getElementById('btn-chatbot-toggle');
            const btnClose = document.getElementById('btn-close-chat');
            const btnKirim = document.getElementById('btn-kirim-chat');
            const chatBox = document.getElementById('chatbot-box');
            const tooltipAi = document.querySelector('.tooltip-ai');
            const inputPesan = document.getElementById('input-pesan-user');
            const messagesArea = document.getElementById('chat-messages-area');

            if (inputPesan) {
                inputPesan.addEventListener('focus', function() { this.style.borderColor = '#3b82f6'; this.style.backgroundColor = '#ffffff'; });
                inputPesan.addEventListener('blur', function() { this.style.borderColor = '#cbd5e1'; this.style.backgroundColor = '#f1f5f9'; });
            }

            if (btnToggle && chatBox && tooltipAi) {
                btnToggle.addEventListener('click', function() {
                    if (chatBox.style.display === 'none' || chatBox.style.display === '') {
                        chatBox.style.display = 'flex';
                        tooltipAi.style.display = 'none'; 
                        this.innerHTML = '<i class="bi bi-x-lg"></i>';
                        this.style.transform = 'rotate(90deg)';
                        scrollChatToBottom();
                        if (!hasTyped) { typeWriter(); hasTyped = true; }
                    } else {
                        chatBox.style.display = 'none';
                        tooltipAi.style.display = 'block'; 
                        this.innerHTML = '<i class="bi bi-robot"></i>';
                        this.style.transform = 'rotate(0deg)';
                    }
                });
            }

            if (btnClose && chatBox && tooltipAi && btnToggle) {
                btnClose.addEventListener('click', function() {
                    chatBox.style.display = 'none';
                    tooltipAi.style.display = 'block';
                    btnToggle.innerHTML = '<i class="bi bi-robot"></i>';
                    btnToggle.style.transform = 'rotate(0deg)';
                });
            }

            function kirimPesanChatNative() {
                if (!inputPesan || !messagesArea) return;
                var pesan = inputPesan.value.trim();
                if (pesan === '') return;

                messagesArea.insertAdjacentHTML('beforeend', `
                    <div style="margin-bottom: 15px; text-align: right; animation: fadeIn 0.3s ease;">
                        <span style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; padding: 10px 15px; border-radius: 15px 15px 2px 15px; display: inline-block; max-width: 85%; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.2); text-align: left;">
                            ${pesan}
                        </span>
                    </div>
                `);
                inputPesan.value = '';
                scrollChatToBottom();

                let loadingId = 'loading-' + Date.now();
                messagesArea.insertAdjacentHTML('beforeend', `
                    <div id="${loadingId}" style="margin-bottom: 15px; text-align: left; animation: fadeIn 0.3s ease;">
                        <span style="background-color: #ffffff; color: #64748b; padding: 10px 15px; border-radius: 2px 15px 15px 15px; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #e2e8f0;">
                            <span class="spinner-grow spinner-grow-sm text-primary" role="status" style="width: 1rem; height: 1rem;"></span> Berpikir...
                        </span>
                    </div>
                `);
                scrollChatToBottom();

                fetch("<?= base_url('chatbot/kirim_pesan') ?>", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: new URLSearchParams({ pesan: pesan })
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById(loadingId).remove();
                    messagesArea.insertAdjacentHTML('beforeend', `
                        <div style="margin-bottom: 15px; text-align: left; animation: fadeIn 0.3s ease;">
                            <span style="background-color: #ffffff; color: #1e293b; padding: 12px 15px; border-radius: 2px 15px 15px 15px; display: inline-block; max-width: 90%; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; white-space: pre-line;">
                                ${data.reply}
                            </span>
                        </div>
                    `);
                    scrollChatToBottom();
                })
                .catch(error => {
                    document.getElementById(loadingId).remove();
                    messagesArea.insertAdjacentHTML('beforeend', `
                        <div style="margin-bottom: 15px; text-align: left;">
                            <span style="background-color: #fef2f2; color: #991b1b; padding: 10px 15px; border-radius: 2px 15px 15px 15px; display: inline-block; border: 1px solid #fecaca;">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> Koneksi ke satelit terputus. Mohon periksa jaringan Anda.
                            </span>
                        </div>
                    `);
                    scrollChatToBottom();
                });
            }

            if (btnKirim) btnKirim.addEventListener('click', kirimPesanChatNative);
            if (inputPesan) {
                inputPesan.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter' || e.keyCode === 13) {
                        e.preventDefault();
                        kirimPesanChatNative();
                    }
                });
            }

            function scrollChatToBottom() {
                if (messagesArea) { messagesArea.scrollTop = messagesArea.scrollHeight; }
            }
        });
    </script>
</body>
</html>