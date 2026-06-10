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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* BASE & TYPOGRAPHY */
        :root { 
            --dark-space: #0f172a; 
            --accent-gold: #f59e0b; 
            --primary-blue: #2563eb; 
            --bg-body: #f8fafc;
        }
        body { background: var(--bg-body); font-family: 'Segoe UI', system-ui, sans-serif; color: #334155; overflow-x: hidden; width: 100vw; }
        .sidebar-space { margin-left: 280px; padding: 30px; transition: 0.3s; overflow-x: hidden; }
        
        /* THE GLASSMORPHISM & SHADOWS */
        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            width: 100%;
        }
        .glass-panel:hover { transform: translateY(-3px); box-shadow: 0 20px 30px -5px rgba(0,0,0,0.1); }
        
        /* KPI CARDS */
        .kpi-card { border-radius: 20px; overflow: hidden; position: relative; color: white; border: none; }
        .kpi-bg-1 { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
        .kpi-bg-2 { background: linear-gradient(135deg, #047857, #10b981); }
        .kpi-bg-3 { background: linear-gradient(135deg, #b45309, #f59e0b); }
        .kpi-icon { position: absolute; right: -10px; bottom: -20px; font-size: 6rem; opacity: 0.15; transform: rotate(-15deg); }
        .kpi-value { font-size: 2.8rem; font-weight: 800; letter-spacing: -1px; line-height: 1.2; word-wrap: break-word; }
        
        /* CHART FIX SIZING */
        .chart-donut-container { position: relative; height: 250px; width: 100%; display: flex; justify-content: center; }
        .chart-line-container { position: relative; height: 300px; width: 100%; }
        
        /* UTILITIES */
        .pulse-dot { display: inline-block; width: 10px; height: 10px; background-color: #10b981; border-radius: 50%; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: pulse 2s infinite; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }
        
        /* DATATABLES CUSTOM */
        div.dataTables_wrapper div.dataTables_filter input { border-radius: 20px; border: 1px solid #cbd5e1; padding: 6px 15px; }
        .table-hover tbody tr:hover { background-color: #f1f5f9; cursor: pointer; }

        /* 🔥 KLASEMEN LEADERBOARD PREMIUM BADGES */
        .badge-rank { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; border-radius: 50%; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .rank-1 { background: linear-gradient(135deg, #ffd700, #bfa100); color: #fff; text-shadow: 0 1px 2px rgba(0,0,0,0.3); }
        .rank-2 { background: linear-gradient(135deg, #e2e8f0, #94a3b8); color: #334155; }
        .rank-3 { background: linear-gradient(135deg, #b45309, #78350f); color: #fff; }
        .rank-etc { background: #f1f5f9; color: #64748b; box-shadow: none; border: 1px solid #cbd5e1; }
        
        @media (max-width: 992px) { 
            .sidebar-space { margin-left: 0 !important; padding: 15px !important; width: 100vw !important; overflow-x: hidden; } 
            .sidebar-space { margin-left: 0 !important; padding: 15px !important; width: 100vw !important; overflow-x: hidden; } 
            h2.fw-bolder { font-size: 1.5rem !important; }
            .kpi-value { font-size: 2.2rem !important; }
            .kpi-card { padding: 20px !important; }
            .glass-panel { padding: 15px !important; border-radius: 15px; }
            .chart-donut-container { height: 200px !important; }
            .chart-line-container { height: 220px !important; }
            .form-control-lg, .btn-lg { font-size: 1rem; padding: 10px; }
            div.dataTables_wrapper div.dataTables_filter { text-align: left !important; margin-top: 10px; margin-bottom: 10px; }
            div.dataTables_wrapper div.dataTables_filter input { width: 100% !important; margin-left: 0 !important; display: block; box-sizing: border-box; }
            div.dataTables_wrapper div.dataTables_length, div.dataTables_wrapper div.dataTables_info { text-align: left !important; font-size: 0.85rem; }
            div.dataTables_wrapper div.dataTables_paginate { margin-top: 15px !important; display: flex; justify-content: center; }
        }

        @media print {
            .no-print, .sidebar, .navbar, .btn, .dataTables_filter, .dataTables_paginate { display: none !important; }
            .sidebar-space { margin: 0 !important; padding: 0 !important; }
            .glass-panel { box-shadow: none !important; border: 1px solid #000 !important; padding: 0 !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <?php $this->load->view('admin_sidebar'); ?>
    </div>

    <main class="sidebar-space">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 animate__animated animate__fadeInDown">
            <div>
                <h2 class="fw-bolder text-dark mb-1">
                    <i class="bi bi-display me-2 text-primary"></i>Executive Dashboard
                </h2>
                <div class="d-flex align-items-center text-muted fw-semibold">
                    <span class="pulse-dot me-2"></span> 
                    Quick Realtime Akreditasi FMIPA
                    <span class="mx-2">|</span>
                    <i class="bi bi-clock me-1"></i> <span id="realtime-clock"></span>
                </div>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2 no-print">
                <button onclick="window.location.reload()" class="btn btn-light border fw-bold shadow-sm rounded-pill px-4">
                    <i class="bi bi-arrow-clockwise me-1"></i> Sync Data
                </button>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-xl-4 col-md-6 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="kpi-card kpi-bg-1 p-4 shadow-lg h-100">
                    <i class="bi bi-lightning-charge-fill kpi-icon"></i>
                    <p class="text-uppercase small fw-bold mb-1 opacity-75">Avg. Lead Time Pelayanan</p>
                    <div class="kpi-value"><?= round($avg_lead_time, 1) ?> <span class="fs-4 fw-normal">Hari</span></div>
                    <div class="mt-3 small opacity-75"><i class="bi bi-check-circle-fill me-1"></i> Standar Operasional Tercapai</div>
                </div>
            </div>
            
            <div class="col-xl-4 col-md-6 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="kpi-card kpi-bg-2 p-4 shadow-lg h-100">
                    <i class="bi bi-file-earmark-check-fill kpi-icon"></i>
                    <p class="text-uppercase small fw-bold mb-1 opacity-75">Total Volume Dokumen</p>
                    <div class="kpi-value"><?= number_format($total_surat ?? 0, 0, ',', '.') ?> <span class="fs-4 fw-normal">Surat</span></div>
                    <div class="mt-3 small opacity-75"><i class="bi bi-graph-up-arrow me-1"></i> Data Tersinkronisasi Real-Time</div>
                </div>
            </div>
            
            <div class="col-xl-4 col-md-12 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="kpi-card kpi-bg-3 p-4 shadow-lg h-100">
                    <i class="bi bi-award-fill kpi-icon"></i>
                    <p class="text-uppercase small fw-bold mb-1 opacity-75">Top Performer Staff</p>
                    <div class="kpi-value" style="font-size: 2rem;">
                        <?= !empty($performa_staf) ? $performa_staf[0]['diproses_oleh'] : 'Belum Ada' ?>
                    </div>
                    <div class="mt-3 small opacity-75">
                        <i class="bi bi-trophy-fill me-1"></i> Menyelesaikan <?= !empty($performa_staf) ? $performa_staf[0]['total'] : 0 ?> Dokumen
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.35s;">
            <div class="col-12">
                <div class="glass-panel">
                    <h5 class="fw-bolder mb-3 text-dark"><i class="bi bi-trophy-fill text-warning me-2"></i>Klasemen Efisiensi & Produktivitas Staf TU</h5>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="min-width: 600px;">
                            <thead class="table-dark" style="background:#0f172a;">
                                <tr>
                                    <th class="text-center" style="width: 80px;">Rank</th>
                                    <th>Nama Petugas Pelayanan</th>
                                    <th class="text-center" style="width: 200px;">Volume Kontribusi</th>
                                    <th>Apresiasi Kinerja</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    if(empty($performa_staf)): 
                                ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Sistem belum mencatat rekor penyelesaian berkas dinas bray.</td>
                                    </tr>
                                <?php 
                                    else:
                                        $rank = 1;
                                        foreach($performa_staf as $staf):
                                            if($rank == 1) { $badge_cls = 'rank-1'; $note = '🏆 Tercepat & Teladan Utama'; }
                                            elseif($rank == 2) { $badge_cls = 'rank-2'; $note = '🥈 Sangat Berdedikasi'; }
                                            elseif($rank == 3) { $badge_cls = 'rank-3'; $note = '🥉 Kontributor Tangguh'; }
                                            else { $badge_cls = 'rank-etc'; $note = '⚙️ Pelayan Administrasi'; }
                                ?>
                                    <tr class="border-bottom">
                                        <td class="text-center">
                                            <span class="badge-rank <?= $badge_cls ?>"><?= $rank++ ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark fs-6"><?= $staf['diproses_oleh'] ?></div>
                                            <small class="text-muted font-monospace" style="font-size:7.5pt;">ID Petugas: Verified-TU/<?= md5($staf['diproses_oleh']) ? substr(md5($staf['diproses_oleh']),0,6) : '00' ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary font-monospace fw-bold px-3 py-1.5 rounded-pill">
                                                <?= $staf['total'] ?> Berkas Gol
                                            </span>
                                        </td>
                                        <td>
                                            <span class="small fw-semibold text-secondary"><?= $note ?></span>
                                        </td>
                                    </tr>
                                <?php 
                                        endforeach;
                                    endif; 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-lg-8 animate__animated animate__fadeInLeft" style="animation-delay: 0.4s;">
                <div class="glass-panel h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bolder mb-0">📈 Trend Produktivitas Bulanan</h5>
                        <span class="badge bg-primary rounded-pill px-3">Tahun <?= date('Y') ?></span>
                    </div>
                    <div class="chart-line-container">
                        <canvas id="chartTrend"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 animate__animated animate__fadeInRight" style="animation-delay: 0.5s;">
                <div class="glass-panel h-100">
                    <h5 class="fw-bolder mb-4">📊 Distribusi Status Surat</h5>
                    <div class="chart-donut-container mb-4">
                        <canvas id="chartStatus"></canvas>
                    </div>
                    
                    <h6 class="fw-bold mt-4 mb-3 border-bottom pb-2">Kategori Terpopuler</h6>
                    <?php 
                    $top_kategori = array_slice($statistik_kategori, 0, 3);
                    foreach($top_kategori as $k): 
                        $persen = ($total_surat > 0) ? round(($k['total'] / $total_surat) * 100) : 0;
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small fw-bold mb-1">
                            <span><?= ucwords(str_replace('_', ' ', $k['kategori'])) ?></span>
                            <span class="text-primary"><?= $k['total'] ?> (<?= $persen ?>%)</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: <?= $persen ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5 animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">
            <div class="col-xl-3 no-print">
                <div class="glass-panel h-100 bg-white border-primary border-2">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-3">
                            <i class="bi bi-file-earmark-pdf-fill fs-2"></i>
                        </div>
                        <h5 class="fw-bold">Generate Laporan Resmi</h5>
                        <p class="text-muted small">Cetak rekapitulasi data format PDF yang sesuai dengan standar akreditasi fakultas.</p>
                    </div>
                    
                    <form action="<?= base_url('admin/cetak_laporan_akreditasi') ?>" method="POST" target="_blank">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Dari Tanggal</label>
                            <input type="date" name="tgl_awal" class="form-control form-control-lg bg-light" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Sampai Tanggal</label>
                            <input type="date" name="tgl_akhir" class="form-control form-control-lg bg-light" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow">
                            <i class="bi bi-cloud-arrow-down-fill me-2"></i> Ekspor PDF Sekarang
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-xl-9">
                <div class="glass-panel h-100">
                    <h5 class="fw-bolder mb-4"><i class="bi bi-table me-2 text-primary"></i>Live Record & Audit Berkas</h5>
                    <div class="table-responsive">
                        <table id="tabelEnterprise" class="table table-hover align-middle border-top" style="width: 100%;">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No.</th>
                                    <th>Tgl Masuk</th>
                                    <th>Nama Pengaju</th>
                                    <th>Kategori</th>
                                    <th>Status Live</th>
                                    <th class="text-center">Audit Berkas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach($pengajuan_terbaru as $p): ?>
                                <tr>
                                    <td class="fw-bold text-muted text-center"><?= $no++ ?></td>
                                    <td class="small"><?= date('d M Y, H:i', strtotime($p['tanggal_pengajuan'])) ?></td>
                                    <td class="fw-semibold text-dark"><?= !empty($p['nama_lengkap']) ? $p['nama_lengkap'] : 'Mahasiswa' ?></td>
                                    <td><?= ucwords(str_replace('_', ' ', $p['kategori'])) ?></td>
                                    <td>
                                        <?php 
                                            $color = 'warning';
                                            if($p['status'] == 'selesai') $color = 'success';
                                            if($p['status'] == 'diproses') $color = 'info';
                                            if($p['status'] == 'ditolak') $color = 'danger';
                                        ?>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> border border-<?= $color ?> rounded-pill px-3">
                                                <?= ucfirst($p['status']) ?>
                                            </span>
                                            <?php if(isset($p['wa_terkirim']) && $p['wa_terkirim'] == 1): ?>
                                                <small class="text-success fw-bold" style="font-size: 0.7rem;"><i class="bi bi-check2-all"></i> WA Terkirim</small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary shadow-sm fw-bold btn-trigger-berkas text-nowrap"
                                                data-nama="<?= !empty($p['nama_lengkap']) ? $p['nama_lengkap'] : '-' ?>"
                                                data-selfie="<?= !empty($p['foto_selfie']) ? base_url('assets/uploads/selfie/'.$p['foto_selfie']) : '' ?>"
                                                data-dokumen="<?= !empty($p['file_dokumen']) ? base_url('assets/uploads/dokumen/'.$p['file_dokumen']) : '' ?>"
                                                data-waktuwa="<?= (isset($p['wa_terkirim']) && $p['wa_terkirim'] == 1 && !empty($p['tanggal_selesai'])) ? date('d F Y, H:i', strtotime($p['tanggal_selesai'])) : 'Belum Terkirim' ?>"
                                                title="Buka Berkas Digital">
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
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
          <div class="modal-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
            <h5 class="modal-title fw-bold"><i class="bi bi-shield-check me-2"></i>Audit Berkas Digital: <span id="berkas_nama"></span></h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body p-4 bg-light">
              <div class="row g-4 text-center">
                  <div class="col-md-6">
                      <h6 class="fw-bold text-primary mb-3"><i class="bi bi-camera-fill me-2"></i>Bukti Liveness (Selfie KTM)</h6>
                      <div class="bg-white p-2 rounded-3 border shadow-sm" style="min-height: 250px; display: flex; align-items: center; justify-content: center;">
                          <img id="img_selfie" src="" class="img-fluid rounded" style="max-height: 300px; object-fit: contain; display: none;">
                          <span id="no_selfie" class="text-muted small fw-bold" style="display: none;"><i class="bi bi-x-circle text-danger me-1"></i> Berkas Tidak Dilampirkan</span>
                      </div>
                  </div>
                  <div class="col-md-6">
                      <h6 class="fw-bold text-secondary mb-3"><i class="bi bi-file-earmark-person me-2"></i>Dokumen Pengajuan</h6>
                      <div class="bg-white p-2 rounded-3 border shadow-sm" style="min-height: 250px; display: flex; flex-direction:column; align-items: center; justify-content: center;">
                          <img id="img_dokumen" src="" class="img-fluid rounded mb-2" style="max-height: 250px; object-fit: contain; display: none;">
                          <a id="btn_download_dokumen" href="" target="_blank" class="btn btn-sm btn-primary mt-2 fw-bold" style="display: none;"><i class="bi bi-file-pdf-fill me-1"></i> Buka File PDF Dokumen</a>
                          <span id="no_dokumen" class="text-muted small fw-bold" style="display: none;"><i class="bi bi-x-circle text-danger me-1"></i> Berkas Tidak Dilampirkan</span>
                      </div>
                  </div>
              </div>

              <div class="mt-4 p-3 bg-success bg-opacity-10 border border-success rounded-3 text-start shadow-sm">
                  <h6 class="fw-bold text-success mb-1"><i class="bi bi-whatsapp me-2"></i>Log Distribusi WhatsApp (WA API)</h6>
                  <p class="mb-0 small text-dark">Status Pengiriman Notifikasi & File Resmi: <strong id="wa_status_text"></strong></p>
              </div>

          </div>
          <div class="modal-footer bg-white border-top shadow-sm" style="border-radius: 0 0 15px 15px;">
              <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Tutup</button>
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
                    "search": "",
                    "searchPlaceholder": "Cari data pengajuan...",
                    "info": "Menampilkan _START_ s/d _END_ dari _TOTAL_ Record",
                    "paginate": { "previous": "Prev", "next": "Next" }
                },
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

        $('#tabelEnterprise tbody').on('click', '.btn-trigger-berkas', function() {
            const nama = $(this).data('nama'); 
            const selfie = $(this).data('selfie'); 
            const dokumen = $(this).data('dokumen');
            const waktuwa = $(this).data('waktuwa');

            $('#berkas_nama').text(nama);
            $('#img_selfie, #no_selfie, #img_dokumen, #no_dokumen, #btn_download_dokumen').hide();
            
            if (selfie !== '') { 
                $('#img_selfie').attr('src', selfie).show(); 
            } else { 
                $('#no_selfie').show(); 
            }
            
            if (dokumen !== '') {
                if (dokumen.toLowerCase().endsWith('.pdf')) { 
                    $('#btn_download_dokumen').attr('href', dokumen).show(); 
                } else { 
                    $('#img_dokumen').attr('src', dokumen).show(); 
                }
            } else { 
                $('#no_dokumen').show(); 
            }

            if(waktuwa !== 'Belum Terkirim') {
                $('#wa_status_text').html('<span class="text-success">✔ Berhasil dikirim ke mahasiswa pada ' + waktuwa + ' WIB</span>');
            } else {
                $('#wa_status_text').html('<span class="text-danger">✘ Belum dikirim / Status tidak selesai</span>');
            }

            $('#modalCekBerkas').modal('show');
        });

        // 1. DOUGHNUT CHART
        const ctxStatus = document.getElementById('chartStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: [<?php foreach($status_chart as $s) echo "'".ucfirst($s['status'])."',"; ?>],
                datasets: [{
                    data: [<?php foreach($status_chart as $s) echo $s['total'].","; ?>],
                    backgroundColor: ['#f59e0b', '#3b82f6', '#10b981', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, 
                cutout: '75%', 
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } }
            }
        });

        // 2. LINE CHART
        const ctxTrend = document.getElementById('chartTrend').getContext('2d');
        let gradientBlue = ctxTrend.createLinearGradient(0, 0, 0, 400);
        gradientBlue.addColorStop(0, 'rgba(37, 99, 235, 0.4)');
        gradientBlue.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: [<?php foreach($trend_bulanan as $t) echo "'".$t['bulan']."',"; ?>],
                datasets: [{
                    label: ' Total Surat Masuk',
                    data: [<?php foreach($trend_bulanan as $t) echo $t['total'].","; ?>],
                    borderColor: '#2563eb',
                    backgroundColor: gradientBlue,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: 0.4 
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5], color: '#e2e8f0' } },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } } 
            }
        });
    </script>
</body>
</html>