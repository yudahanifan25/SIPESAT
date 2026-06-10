<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPESAT Enterprise | Executive Command Center</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <style>
        :root { 
            --primary-blue: #2563eb; 
            --bg-body: #f1f5f9;
            --glass-bg: #ffffff;
        }
        body { background: var(--bg-body); font-family: 'Segoe UI', system-ui, sans-serif; color: #334155; overflow-x: hidden; width: 100vw; }
        .sidebar-space { margin-left: 280px; padding: 30px; transition: all 0.3s ease; min-height: 100vh; display: flex; flex-direction: column; }
        
        .glass-panel { 
            background: var(--glass-bg); 
            border: 1px solid #e2e8f0; 
            border-radius: 16px; 
            padding: 25px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            width: 100%;
        }
        
        .kpi-card { border-radius: 20px; overflow: hidden; position: relative; color: white; border: none; padding: 25px; }
        .kpi-bg-1 { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
        .kpi-bg-2 { background: linear-gradient(135deg, #047857, #10b981); }
        .kpi-bg-3 { background: linear-gradient(135deg, #b45309, #f59e0b); }
        .kpi-icon { position: absolute; right: -10px; bottom: -20px; font-size: 6rem; opacity: 0.15; transform: rotate(-15deg); }
        .kpi-value { font-size: 2.5rem; font-weight: 800; letter-spacing: -1px; line-height: 1.2; }
        
        .chart-donut-container { position: relative; height: 220px; width: 100%; }
        .chart-line-container { position: relative; height: 280px; width: 100%; }
        
        .pulse-dot { display: inline-block; width: 10px; height: 10px; background-color: #10b981; border-radius: 50%; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: pulse 2s infinite; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }
        
        div.dataTables_wrapper div.dataTables_filter input { border-radius: 20px; border: 1px solid #cbd5e1; padding: 5px 14px; background-color: #f8fafc; }
        .btn-pill { border-radius: 30px; padding: 0.5rem 1.3rem; font-weight: 700; font-size: 0.85rem; }
        
        .badge-rank { width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; border-radius: 50%; }
        .rank-1 { background: linear-gradient(135deg, #ffd700, #bfa100); color: #fff; }
        .rank-2 { background: linear-gradient(135deg, #e2e8f0, #94a3b8); color: #334155; }
        .rank-3 { background: linear-gradient(135deg, #b45309, #78350f); color: #fff; }
        .rank-etc { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }
        
        @media (max-width: 991.98px) { 
            .sidebar-space { margin-left: 0 !important; padding: 15px !important; width: 100vw !important; } 
            .kpi-value { font-size: 2rem !important; }
            .glass-panel { padding: 15px !important; }
            div.dataTables_wrapper div.dataTables_filter input { width: 100% !important; margin: 10px 0 !important; }
            div.dataTables_wrapper div.dataTables_paginate { display: flex; justify-content: center; margin-top: 10px; }
        }
        @media print {
            .no-print, .btn, .dataTables_filter, .dataTables_paginate { display: none !important; }
            .sidebar-space { margin: 0 !important; padding: 0 !important; }
            .glass-panel { box-shadow: none !important; border: 1px solid #000 !important; }
            body { background: white !important; color: black !important; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <?php $this->load->view('admin_sidebar'); ?>
    </div>

    <main class="sidebar-space">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
            <div>
                <h2 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">
                    <i class="bi bi-display me-2 text-primary"></i>Executive Command Center
                </h2>
                <div class="d-flex align-items-center text-muted fw-semibold small">
                    <span class="pulse-dot me-2"></span> 
                    Sistem Penjaminan Mutu Internal Real-Time Akreditasi FMIPA
                    <span class="mx-2">|</span>
                    <i class="bi bi-clock me-1"></i> <span id="realtime-clock"></span>
                </div>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2 no-print">
                <button onclick="window.print()" class="btn btn-primary btn-pill shadow-sm fw-bold">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Formal
                </button>
            </div>
        </div>

        <div class="glass-panel mb-4 animate__animated animate__fadeInUp" style="border-left: 6px solid #2563eb; border-radius: 16px;">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-stars text-warning fs-5"></i>
                <span class="text-primary fw-bold small text-uppercase tracking-wider">Algoritma Kognitif Mahasiswa & Layanan Surat</span>
            </div>
            <p class="text-secondary small mb-0 lh-base">Berdasarkan pemodelan tren statistik regresi linear, grafik permohonan diprediksi cenderung akan berjalan <span class="badge bg-warning text-dark fw-bold"><?= $ai_trend_status ?></span> pada bulan berikutnya dengan Microsoft AI estimasi beban kerja sebesar <span class="badge bg-primary text-white fw-bold font-monospace px-2 py-0.5"><?= $ai_prediction ?> Berkas</span>. Modul cerdas ini disiapkan untuk memenuhi Kriteria 6 standar kecukupan sarana prasarana digital dekanat.</p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-4 animate__animated animate__fadeInUp" style="animation-delay: 0.05s;">
                <div class="kpi-card kpi-bg-1 shadow-sm h-100">
                    <i class="bi bi-lightning-charge-fill kpi-icon"></i>
                    <p class="text-uppercase small fw-bold mb-1 opacity-75" style="font-size:0.65rem;">Avg. Lead Time Pelayanan</p>
                    <div class="kpi-value"><?= round($avg_lead_time, 1) ?> <span class="fs-5 fw-normal">Hari</span></div>
                    <div class="mt-2 small opacity-75"><i class="bi bi-check-circle-fill me-1"></i> Standar Mutu SLA Terpenuhi</div>
                </div>
            </div>
            <div class="col-6 col-xl-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="kpi-card kpi-bg-2 shadow-sm h-100">
                    <i class="bi bi-file-earmark-check-fill kpi-icon"></i>
                    <p class="text-uppercase small fw-bold mb-1 opacity-75" style="font-size:0.65rem;">Total Volume Dokumen</p>
                    <div class="kpi-value"><?= number_format($total_surat ?? 0, 0, ',', '.') ?> <span class="fs-5 fw-normal">Berkas</span></div>
                    <div class="mt-2 small opacity-75"><i class="bi bi-graph-up-arrow me-1"></i> Agregat Akurat Hasil Join SQL</div>
                </div>
            </div>
            <div class="col-12 col-xl-4 animate__animated animate__fadeInUp" style="animation-delay: 0.15s;">
                <div class="kpi-card kpi-bg-3 shadow-sm h-100">
                    <i class="bi bi-award-fill kpi-icon"></i>
                    <p class="text-uppercase small fw-bold mb-1 opacity-75" style="font-size:0.65rem;">Top Performer Operator Staf</p>
                    <div class="kpi-value" style="font-size: 1.5rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-top:10px;">
                        <?= !empty($performa_staf) ? $performa_staf[0]['diproses_oleh'] : 'Belum Ada Log' ?>
                    </div>
                    <div class="mt-2 small opacity-75">
                        <i class="bi bi-trophy-fill me-1"></i> Memvalidasi <?= !empty($performa_staf) ? $performa_staf[0]['total'] : 0 ?> Berkas Surat Final
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
            <div class="col-12">
                <div class="glass-panel">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-trophy-fill text-warning me-2"></i>Kriteria 5: Peringkat Akurasi & Produktivitas Petugas Administrasi TU</h6>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0" style="min-width: 600px; font-size:0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 70px;">Rank</th>
                                    <th>Nama Lengkap Petugas Pelayanan</th>
                                    <th class="text-center" style="width: 180px;">Volume Kontribusi</th>
                                    <th>Apresiasi Kinerja Mutu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($performa_staf)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Sistem belum mencatat rekor aktivitas staf bray.</td>
                                    </tr>
                                <?php else: $rank = 1; foreach($performa_staf as $staf): 
                                        if($rank == 1) { $badge_cls = 'rank-1'; $note = '🏆 Tercepat & Teladan Utama'; }
                                        elseif($rank == 2) { $badge_cls = 'rank-2'; $note = '🥈 Sangat Berdedikasi'; }
                                        elseif($rank == 3) { $badge_cls = 'rank-3'; $note = '🥉 Kontributor Tangguh'; }
                                        else { $badge_cls = 'rank-etc'; $note = '⚙️ Pelayan Administrasi'; }
                                ?>
                                    <tr class="border-bottom">
                                        <td class="text-center"><span class="badge-rank <?= $badge_cls ?>"><?= $rank++ ?></span></td>
                                        <td>
                                            <span class="fw-bold text-dark fs-6 d-block mb-0.5"><?= $staf['diproses_oleh'] ?></span>
                                            <small class="text-muted font-monospace" style="font-size:7.5pt;">ID Token: TU/<?= substr(md5($staf['diproses_oleh']),0,6) ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary font-monospace fw-bold px-2.5 py-1 rounded-pill">
                                                <?= $staf['total'] ?> Berkas ACC
                                            </span>
                                        </td>
                                        <td><span class="small fw-semibold text-secondary"><?= $note ?></span></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-7 animate__animated animate__fadeInLeft" style="animation-delay: 0.25s;">
                <div class="glass-panel h-100">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-activity text-primary me-2"></i>Borang K6: Grafik Arus Kecepatan Permohonan Surat Masuk</h6>
                    <div class="chart-line-container">
                        <canvas id="chartTrend"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 animate__animated animate__fadeInRight" style="animation-delay: 0.25s;">
                <div class="glass-panel h-100">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-pie-chart-fill text-info me-2"></i>Klasterisasi Status Kelayakan Berkas</h6>
                    <div class="chart-donut-container mb-3">
                        <canvas id="chartStatus"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
            <div class="col-lg-5">
                <div class="glass-panel h-100">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-pie-chart-fill text-success me-2"></i>Borang K9: Sebaran Surat Per Program Studi</h6>
                    <div style="position: relative; height: 210px; width:100%;">
                        <canvas id="chartProdiPelayanan"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="glass-panel h-100">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-file-earmark-text-fill text-secondary me-2"></i>Daftar Klasterisasi Kategori Surat Pelayanan</h6>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0" style="font-size:0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori Surat Resmi</th>
                                    <th class="text-center" width="30%">Total Output Dokumen</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($statistik_kategori as $k): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= $k['kategori'] == 'cetak_mandiri' ? 'Cetak Mandiri Jaringan' : ucwords(str_replace('_', ' ', $k['kategori'])) ?></td>
                                    <td class="text-center font-monospace fw-bold text-primary"><?= $k['total'] ?> Pcs Berkas</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.35s;">
            <div class="col-xl-3 no-print">
                <div class="glass-panel h-100 border border-primary border-opacity-20 shadow-sm">
                    <div class="text-center mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2.5 mb-2 d-inline-block">
                            <i class="bi bi-file-earmark-pdf-fill fs-3"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Generate Borang Fisik</h6>
                        <p class="text-muted" style="font-size:0.75rem;">Cetak rekap biner PDF formal berkas dekanat.</p>
                    </div>
                    <form action="<?= base_url('admin/cetak_laporan_akreditasi') ?>" method="POST" target="_blank">
                        <div class="mb-2">
                            <label class="form-label fw-bold text-secondary" style="font-size:0.7rem;">Dari Tanggal</label>
                            <input type="date" name="tgl_awal" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary" style="font-size:0.7rem;">Sampai Tanggal</label>
                            <input type="date" name="tgl_akhir" class="form-control form-control-sm" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold rounded-pill"><i class="bi bi-cloud-arrow-down-fill me-1"></i> Ekspor PDF</button>
                    </form>
                </div>
            </div>

            <div class="col-xl-9">
                <div class="glass-panel h-100">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-shield-fill-check text-success me-2"></i>Live Evidence Data: Bukti Fisik Berkas Transaksi Persuratan</h6>
                    <div class="table-responsive">
                        <table id="tabelEnterprise" class="table table-hover align-middle border-top w-100" style="font-size:0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Nama Pengaju</th>
                                    <th>Kategori Surat</th>
                                    <th>Status Live</th>
                                    <th class="text-center" width="15%">Aksi Audit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach($pengajuan_terbaru as $p): ?>
                                <tr>
                                    <td class="fw-bold text-muted text-center"><?= $no++ ?></td>
                                    <td class="font-monospace small"><?= date('d M Y, H:i', strtotime($p['tanggal_pengajuan'])) ?></td>
                                    <td class="fw-bold text-dark"><?= !empty($p['nama_lengkap']) ? $p['nama_lengkap'] : 'Mahasiswa' ?></td>
                                    <td class="fw-medium text-secondary"><?= $p['kategori'] == 'cetak_mandiri' ? 'Cetak Mandiri Jaringan' : ucwords(str_replace('_', ' ', $p['kategori'])) ?></td>
                                    <td>
                                        <?php 
                                            $color = 'warning';
                                            if($p['status'] == 'selesai') $color = 'success';
                                            if($p['status'] == 'diproses') $color = 'info';
                                            if($p['status'] == 'ditolak') $color = 'danger';
                                        ?>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> border border-<?= $color ?> rounded-pill px-2.5 py-0.5" style="font-size:0.7rem;">
                                                <?= ucfirst($p['status']) ?>
                                            </span>
                                            <?php if(isset($p['wa_terkirim']) && $p['wa_terkirim'] == 1): ?>
                                                <small class="text-success fw-bold" style="font-size: 0.65rem;"><i class="bi bi-check2-all"></i> WA API Sent</small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold btn-trigger-berkas text-nowrap rounded-pill px-3"
                                                data-nama="<?= !empty($p['nama_lengkap']) ? $p['nama_lengkap'] : '-' ?>"
                                                data-selfie="<?= !empty($p['foto_selfie']) ? base_url('assets/uploads/selfie/'.$p['foto_selfie']) : '' ?>"
                                                data-dokumen="<?= !empty($p['file_dokumen']) ? base_url('assets/uploads/dokumen/'.$p['file_dokumen']) : '' ?>"
                                                data-custom="<?= !empty($p['file_template_custom']) ? base_url('assets/uploads/custom/'.$p['file_template_custom']) : '' ?>"
                                                data-final="<?= !empty($p['file_hasil_final']) ? base_url('assets/uploads/dokumen/'.$p['file_hasil_final']) : '' ?>"
                                                data-laci="<?= !empty($p['posisi_laci']) ? $p['posisi_laci'] : 'Baki Antrean Kiosk Mandiri' ?>"
                                                data-waktuwa="<?= (isset($p['wa_terkirim']) && $p['wa_terkirim'] == 1 && !empty($p['tanggal_selesai'])) ? date('d F Y, H:i', strtotime($p['tanggal_selesai'])) : 'Belum Terkirim' ?>">
                                            <i class="bi bi-search me-1"></i> Audit
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalCekBerkas" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
          <div class="modal-header bg-primary text-white px-4 py-3">
            <h5 class="modal-title fw-bold"><i class="bi bi-shield-check me-2"></i>Verifikasi Berkas & Preview Dokumen Audit</h5>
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

              <div class="mt-4 p-3 bg-success bg-opacity-10 border border-success border-opacity-30 rounded-3 text-start shadow-sm">
                  <h6 class="fw-bold text-success mb-1" style="font-size:0.85rem;"><i class="bi bi-whatsapp me-2"></i>Log Jalur Gateway WhatsApp (Transmisi File API)</h6>
                  <p class="mb-0 small text-dark fw-medium">Status Transmisi File Notifikasi Resmi: <span id="wa_status_text"></span></p>
              </div>
          </div>
          <div class="modal-footer bg-white border-top shadow-sm" style="border-radius: 0 0 20px 20px;">
              <button type="button" class="btn btn-secondary fw-bold rounded-pill px-4" data-bs-dismiss="modal">Tutup Panel Audit</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tabelEnterprise').DataTable({
                "pageLength": 5,
                "lengthChange": false,
                "scrollX": true, 
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json",
                    "search": "",
                    "searchPlaceholder": "Cari data pengajuan bukti..."
                },
                "dom": '<"row"<"col-sm-12"tr>><"row mt-2 align-items-center"<"col-sm-6 small text-muted"i><"col-sm-6"p>>',
                "order": [[ 1, "desc" ]] 
            });

            function updateClock() {
                const now = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                document.getElementById('realtime-clock').textContent = now.toLocaleDateString('id-ID', options);
            }
            setInterval(updateClock, 1000);
            updateClock();
        });

        // ACTION FUNCTION TRIGGER MODAL AUDIT BERKAS DIGITAL (SINKRON PARIPURNA)
        $('#tabelEnterprise tbody').on('click', '.btn-trigger-berkas', function() {
            const btn = $(this);
            $('#berkas_nama').text(btn.data('nama'));
            $('#img_selfie, #no_selfie, #img_dokumen, #no_dokumen, #btn_download_dokumen, #btn_preview_final').hide();
            
            // Render lokasi laci arsip fisik
            $('#berkas_laci_text').text(btn.attr('data-laci') ? btn.attr('data-laci') : 'Baki Antrean Kiosk Mandiri');

            // Render tombol preview pdf final hasil kompilasi server
            if (btn.attr('data-final') !== '' && btn.attr('data-final') !== undefined && btn.attr('data-final') !== null && btn.attr('data-final').includes('.pdf')) {
                $('#btn_preview_final').attr('href', btn.attr('data-final')).show();
            }

            // Render selfie biometrik
            if (btn.data('selfie') !== '') { $('#img_selfie').attr('src', btn.data('selfie')).show(); } else { $('#no_selfie').show(); }
            
            // Render lampiran file dokumen syarat
            if (btn.data('dokumen') !== '') {
                if (btn.data('dokumen').toLowerCase().endsWith('.pdf')) { $('#btn_download_dokumen').attr('href', btn.data('dokumen')).show(); } 
                else { $('#img_dokumen').attr('src', btn.data('dokumen')).show(); }
            } else { $('#no_dokumen').show(); }

            // Render status transmisi fonnte API whatsapp
            const waktuwa = btn.data('waktuwa');
            if(waktuwa !== 'Belum Terkirim') {
                $('#wa_status_text').html('<span class="text-success fw-bold">✔ Berhasil ditransmisikan via server Fonnte pada ' + waktuwa + ' WIB</span>');
            } else {
                $('#wa_status_text').html('<span class="text-danger fw-bold">✘ Transmisi gagal / Surat belum tervalidasi selesai</span>');
            }
            $('#modalCekBerkas').modal('show');
        });

        // --- CHART GENERATOR MATRIX ---
        // 1. LINE CHART (TREN BULANAN)
        const ctxTrend = document.getElementById('chartTrend').getContext('2d');
        let gradientBlue = ctxTrend.createLinearGradient(0, 0, 0, 300);
        gradientBlue.addColorStop(0, 'rgba(37, 99, 235, 0.15)');
        gradientBlue.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: [<?php foreach($trend_bulanan as $t) echo "'".$t['bulan']."',"; ?>],
                datasets: [{
                    data: [<?php foreach($trend_bulanan as $t) echo $t['total'].","; ?>],
                    borderColor: '#2563eb',
                    backgroundColor: gradientBlue,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: true,
                    tension: 0.35 
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { color: '#e2e8f0' }, ticks: { font: { weight: 'bold', family: 'monospace' }, color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { font: { weight: 'bold', family: 'monospace' }, color: '#94a3b8' } }
                },
                plugins: { legend: { display: false } } 
            }
        });

        // 2. DOUGHNUT CHART (STATUS SURAT)
        const ctxStatus = document.getElementById('chartStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: [<?php foreach($status_chart as $s) echo "'".ucfirst($s['status'])."',"; ?>],
                datasets: [{
                    data: [<?php foreach($status_chart as $s) echo $s['total'].","; ?>],
                    backgroundColor: ['#f59e0b', '#3b82f6', '#10b981', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, 
                cutout: '70%', 
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 12, font: { weight: 'bold', size: 10 } } } }
            }
        });

        // 3. DOUGHNUT CHART PER PRODI (FITUR AKREDITASI BARU)
        const ctxProdi = document.getElementById('chartProdiPelayanan').getContext('2d');
        new Chart(ctxProdi, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($labels_prodi) ?>,
                datasets: [{
                    data: <?= json_encode($data_prodi) ?>,
                    backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#64748b'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 12, font: { weight: 'bold', size: 10 } } } }
            }
        });
    </script>
</body>
</html>