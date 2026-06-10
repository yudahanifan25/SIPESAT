<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Memori AI - SMART MIPA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', system-ui, sans-serif;
            overflow-x: hidden;
        }

        /* HEADER PREMIUM LUXURIOUS */
        .header-premium {
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #4f46e5);
            background-size: 200% 200%;
            animation: gradientBG 8s ease infinite;
            padding: 40px 20px 60px 20px;
            color: white;
            border-bottom-left-radius: 35px;
            border-bottom-right-radius: 35px;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.25);
            position: relative;
        }
        @keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }

        /* GLASS CARD TABEL */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.04);
            margin-top: -30px;
            padding: 25px;
            position: relative;
            z-index: 2;
        }

        .main-content { transition: all 0.3s ease; }
        .ai-row { transition: all 0.25s ease-in-out; }
        .ai-row:hover { background-color: #f0fdf4 !important; transform: scale(1.005); }
        .badge-aktif { background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; font-weight: 800; }
        .badge-nonaktif { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; font-weight: 800; }
        
        .btn-tambah {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white; border: none; font-weight: bold; border-radius: 12px;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3); transition: 0.3s;
        }
        .btn-tambah:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4); color: white; }

        .telemetry-box {
            background: #ffffff; border: 1px solid rgba(30, 58, 138, 0.08); border-radius: 16px; padding: 15px 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); transition: all 0.3s;
        }

        /* CUSTOM FORMAL TABS */
        .nav-tabs-formal .nav-link {
            border: none; color: #64748b; font-weight: 600; padding: 12px 20px; border-radius: 10px; transition: 0.3s;
        }
        .nav-tabs-formal .nav-link.active {
            background: rgba(30, 58, 138, 0.08) !important; color: #1e3a8a !important; border: 1px solid rgba(30, 58, 138, 0.15) !important;
        }
    </style>
</head>
<body>

    <?php $this->load->view('admin_sidebar'); ?>

    <div class="main-content">
        <div class="header-premium">
            <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="animate__animated animate__fadeInLeft">
                    <h3 class="fw-bolder mb-1"><i class="bi bi-robot text-warning me-2"></i> Pangkalan Memori AI</h3>
                    <p class="text-white text-opacity-75 mb-0" style="font-size: 0.9rem;">Kelola basis pengetahuan RAG dan monitor riwayat audit obrolan mahasiswa.</p>
                </div>
                <div class="d-flex gap-2 animate__animated animate__zoomIn flex-wrap">
                    <button type="button" id="btn-clear-chat-trigger" class="btn px-4 py-2 d-flex align-items-center fw-bold text-white border-0" style="background: linear-gradient(135deg, #ea4335, #dc2626); border-radius: 12px; box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3); transition: 0.3s;" title="Kosongkan Semua Cache File Chatbot">
                        <i class="bi bi-trash3-fill me-2 fs-5"></i> Bersihkan Cache Sistem
                    </button>

                    <a href="<?= base_url('admin/cetak_rekap_ai') ?>" target="_blank" class="btn px-4 py-2 d-flex align-items-center fw-bold text-dark border-0" style="background: linear-gradient(135deg, #ffc107, #ff9800); border-radius: 12px; box-shadow: 0 4px 15px rgba(255, 152, 0, 0.3); transition: 0.3s;">
                        <i class="bi bi-file-earmark-pdf-fill me-2 fs-5 text-dark"></i> Cetak Database AI
                    </a>

                    <button class="btn btn-tambah px-4 py-2 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg me-2 fs-5"></i> Ajari AI Baru
                    </button>
                </div>
            </div>
        </div>

        <div class="container px-3 pb-5">
            
            <div class="row g-3 mb-4" style="margin-top: -45px; position: relative; z-index: 10;">
                <div class="col-md-6 col-12">
                    <div class="telemetry-box d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded-3 bg-primary bg-opacity-10 text-primary"><i class="bi bi-files fs-4"></i></div>
                            <div>
                                <span class="text-muted small d-block fw-semibold" style="font-size:0.75rem;">TOTAL BERKAS SAMPAH OBROLAN</span>
                                <h4 class="fw-bold text-dark m-0" id="telemetry-count">Loading...</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-12">
                    <div class="telemetry-box d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded-3 bg-info bg-opacity-10 text-info"><i class="bi bi-hdd-network fs-4"></i></div>
                            <div>
                                <span class="text-muted small d-block fw-semibold" style="font-size:0.75rem;">BEBAN UKURAN REKAM CACHE DISK</span>
                                <h4 class="fw-bold text-dark m-0" id="telemetry-size">Loading...</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card">
                <ul class="nav nav-tabs nav-tabs-formal border-0 mb-4 gap-2" id="aiTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="knowledge-tab" data-bs-toggle="tab" data-bs-target="#knowledge-content" type="button" role="tab"><i class="bi bi-database-fill me-2"></i>Basis Pengetahuan AI</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="audit-tab" data-bs-toggle="tab" data-bs-target="#audit-content" type="button" role="tab"><i class="bi bi-eye-fill text-danger me-2"></i>Intip Obrolan Mahasiswa <span class="badge bg-danger text-white rounded-circle ms-1 font-monospace" style="font-size:0.65rem;"><?= count($chat_logs) ?></span></button>
                    </li>
                </ul>

                <div class="tab-content" id="aiTabContent">
                    <div class="tab-pane fade show active" id="knowledge-content" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center rounded-start">No</th>
                                        <th width="20%">Topik Konteks</th>
                                        <th width="45%">Informasi / Jawaban Pakem</th>
                                        <th width="15%" class="text-center">Status</th>
                                        <th width="15%" class="text-center rounded-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($knowledge)): ?>
                                        <tr><td colspan="5" class="text-center py-5 text-muted">Memori AI masih kosong. Yuk ajari AI sekarang!</td></tr>
                                    <?php else: ?>
                                        <?php 
                                            $no = 1; 
                                            foreach($knowledge as $k): 
                                        ?>
                                        <tr class="ai-row">
                                            <td class="text-center fw-bold text-secondary"><?= $no++ ?></td>
                                            <td class="fw-bolder text-dark"><code><?= html_escape($k['topik'] ?? '') ?></code></td>
                                            <td class="text-secondary" style="font-size: 0.85rem; line-height: 1.5; white-space: pre-line;"><?= html_escape($k['informasi'] ?? '') ?></td>
                                            <td class="text-center">
                                                <span class="badge rounded-pill px-3 py-2 <?= $k['status'] == 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' ?>">
                                                    <?= $k['status'] == 'Aktif' ? 'Aktif' : 'Off' ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-outline-primary border-0 shadow-sm rounded-circle me-1" style="width: 35px; height: 35px;" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $k['id'] ?>"><i class="bi bi-pencil-square"></i></button>
                                                <a href="<?= base_url('admin/hapus_ai/'.$k['id']) ?>" class="btn btn-sm btn-outline-danger border-0 shadow-sm rounded-circle btn-hapus"><i class="bi bi-trash3-fill"></i></a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="audit-content" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="4%" class="text-center">No</th>
                                        <th width="24%">Identitas & Geolocation</th>
                                        <th width="16%">Hardware / Perangkat</th>
                                        <th width="23%">Pertanyaan Mahasiswa</th>
                                        <th width="23%">Respons Smart MIPA AI</th>
                                        <th width="10%" class="text-center">Aksi Siber</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($chat_logs)): ?>
                                        <tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-chat-dots fs-2 d-block mb-2 text-secondary"></i>Belum ada aktivitas obrolan siber dari mahasiswa hari ini.</td></tr>
                                    <?php else: $n_log=1; foreach($chat_logs as $log): ?>
                                        <tr>
                                            <td class="text-center fw-bold text-secondary"><?= $n_log++ ?></td>
                                            <td>
                                                <?php if(!empty($log['nama_lengkap'])): ?>
                                                    <span class="fw-bold text-dark d-block" style="font-size:0.9rem;"><i class="bi bi-person-fill text-primary"></i> <?= html_escape($log['nama_lengkap'] ?? '') ?></span>
                                                    <span class="text-muted small font-monospace">NPM: <?= html_escape($log['npm'] ?? '') ?></span>
                                                <?php else: ?>
                                                    <span class="fw-bold text-danger d-block" style="font-size:0.9rem;"><i class="bi bi-incognito"></i> Pengunjung Anonim</span>
                                                <?php endif; ?>
                                                
                                                <div class="mt-2 p-2 bg-light border rounded" style="font-size: 0.72rem;">
                                                    <span class="d-block font-monospace text-secondary"><i class="bi bi-globe"></i> <b>IP:</b> <?= html_escape($log['user_ip'] ?? '') ?></span>
                                                    <span class="d-block font-monospace text-dark mt-1"><i class="bi bi-geo-alt-fill text-danger"></i> <b>Lokasi:</b> <?= html_escape($log['lokasi_kota'] ?? 'Mendeteksi...') ?></span>
                                                    
                                                    <?php if(!empty($log['koordinat']) && $log['koordinat'] !== '0,0'): ?>
                                                        <div class="d-flex flex-column gap-1 mt-2">
                                                            <a href="https://earth.google.com/web/search/<?= html_escape($log['koordinat']) ?>" target="_blank" class="btn btn-sm btn-dark text-white w-100 py-1 fw-bold border-0 shadow-sm d-flex align-items-center justify-content-center gap-1" style="font-size:0.68rem; border-radius: 8px; background: linear-gradient(135deg, #0f172a, #334155); border: none;">
                                                                <i class="bi bi-satellite-fill text-info"></i> Pantau Via Satelit
                                                            </a>
                                                            <a href="https://maps.google.com/?q=<?= html_escape($log['koordinat']) ?>" target="_blank" class="btn btn-sm btn-success text-white w-100 py-1 fw-bold border-0 shadow-sm d-flex align-items-center justify-content-center gap-1" style="font-size:0.68rem; border-radius: 8px; background: linear-gradient(135deg, #10b981, #059669); border: none;">
                                                                <i class="bi bi-geo-alt-fill"></i> Pantau Via Gmaps
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <span class="d-block text-muted font-monospace mt-1" style="font-size: 0.65rem;"><i class="bi bi-clock"></i> <?= date('d/m H:i', strtotime($log['waktu_chat'])) ?> WIB</span>
                                            </td>
                                            <td>
                                                <span class="p-2 bg-light border rounded d-block font-monospace text-secondary" style="font-size: 0.7rem; word-break: break-all;">
                                                    <?= html_escape($log['user_agent'] ?? '') ?: 'Hidden Perangkat' ?>
                                                </span>
                                            </td>
                                            <td class="font-monospace text-dark" style="font-size: 0.8rem; background: rgba(0,0,0,0.01); vertical-align: top;"><?= html_escape($log['pesan_mahasiswa'] ?? '') ?></td>
                                            <td class="text-secondary" style="font-size: 0.82rem; line-height: 1.45; white-space: pre-line; vertical-align: top;"><?= html_escape($log['respon_ai'] ?? '') ?></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-danger fw-bold rounded-pill px-3 py-1 shadow-sm" style="font-size:0.7rem;" onclick="eksekusiKunciSiber('<?= html_escape($log['user_ip']) ?>')">
                                                    <i class="bi bi-shield-slash-fill"></i> BLOKIR
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php if(!empty($knowledge)): foreach($knowledge as $k): ?>
    <div class="modal fade" id="modalEdit<?= $k['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-light border-0 px-4 pt-4 pb-3">
                    <h5 class="modal-title fw-bolder text-dark"><i class="bi bi-cpu-fill text-primary me-2"></i>Edit Memori AI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('admin/update_ai') ?>" method="POST">
                    <input type="hidden" name="id" value="<?= $k['id'] ?>">
                    <div class="modal-body px-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Topik / Kata Kunci Utama</label>
                            <input type="text" name="topik" class="form-control rounded-3" value="<?= html_escape(trim($k['topik'] ?? '')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Informasi / Jawaban Pakem</label>
                            <textarea name="informasi" class="form-control rounded-3" rows="6" required><?= html_escape($k['informasi'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Status Sinkronisasi</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="Aktif" <?= $k['status'] == 'Aktif' ? 'selected' : '' ?>>🔥 Aktif</option>
                                <option value="Nonaktif" <?= $k['status'] == 'Nonaktif' ? 'selected' : '' ?>>💤 Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 pt-0 d-flex justify-content-between">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; endif; ?>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 px-4 pt-4 pb-3" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
                    <h5 class="modal-title fw-bolder"><i class="bi bi-stars text-warning me-2"></i>Ajari AI Informasi Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('admin/simpan_ai') ?>" method="POST">
                    <div class="modal-body px-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Topik Konteks</label>
                            <input type="text" name="topik" class="form-control rounded-3 bg-light" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Informasi / Jawaban Faktual</label>
                            <textarea name="informasi" class="form-control rounded-3 bg-light" rows="7" required></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold text-secondary small">Status Layanan</label>
                            <select name="status" class="form-select rounded-3 bg-light">
                                <option value="Aktif">🔥 Aktif</option>
                                <option value="Nonaktif">💤 Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 pt-0 d-flex justify-content-between">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-tambah px-4 fw-bold">Simpan ke Memori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        if (window.innerWidth >= 768) { document.querySelector('.main-content').style.marginLeft = '280px'; }
        
        function hitungTelemetriCache() {
            fetch('<?= base_url("chatbot/info_ukuran_cache") ?>')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('telemetry-count').innerText = data.total_files + " Berkas Dokumen";
                    document.getElementById('telemetry-size').innerText = data.total_size;
                });
        }
        window.addEventListener('load', hitungTelemetriCache);

        function eksekusiKunciSiber(ipTarget) {
            if(ipTarget === '::1' || ipTarget === '127.0.0.1') {
                Swal.fire({
                    title: 'Protokol Ditolak!',
                    text: 'Sistem memblokir tindakan pembekuan IP Localhost Server agar koneksi Anda tidak terputus dari Laragon.',
                    icon: 'error',
                    customClass: { popup: 'rounded-4' }
                });
                return;
            }

            Swal.fire({
                title: 'Bekukan Akses IP Perangkat?',
                text: "IP " + ipTarget + " akan dimasukkan ke daftar hitam siber. Perangkat tersebut tidak akan bisa mengirim pesan obrolan lagi selamanya.",
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', confirmButtonText: 'Ya, Blokir Akses!', cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    let formPayload = new FormData();
                    formPayload.append('ip_address', ipTarget);

                    // 🔥 FIX ROUTING PATH: Menembak lurus ke endpoint resmi Chatbot.php bray!
                    fetch('<?= base_url("chatbot/blokir_ip_action") ?>', { method: 'POST', body: formPayload })
                        .then(res => res.json()).then(data => {
                            if(data.status === 'success') {
                                Swal.fire({title: 'IP Dibekukan!', text: data.message, icon: 'success', customClass: { popup: 'rounded-4' }}).then(() => { location.reload(); });
                            } else {
                                Swal.fire({title: 'Gagal!', text: data.message, icon: 'error', customClass: { popup: 'rounded-4' }});
                            }
                        });
                }
            });
        }

        document.getElementById('btn-clear-chat-trigger').addEventListener('click', function (e) {
            e.preventDefault();
            Swal.fire({ title: 'Nuklir Semua Cache?', text: "Sesuai regulasi sistem: hapus bersih berkas rekam obrolan lokal?", icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', confirmButtonText: 'Ya, Sapu!', customClass: { popup: 'rounded-4' } })
                // 🔥 FIX ROUTING PATH 2: Menembak lurus ke endpoint resmi Chatbot.php bray!
                .then((result) => { if (result.isConfirmed) { fetch('<?= base_url("chatbot/clear_cache_user") ?>').then(res => res.json()).then(data => { Swal.fire({title: 'Cleared!', text: data.message, icon: 'success', customClass: { popup: 'rounded-4' }}).then(() => { hitungTelemetriCache(); }); }); } });
        });

        document.querySelectorAll('.btn-hapus').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault(); const url = this.getAttribute('href');
                Swal.fire({ title: 'Hapus Ingatan?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', confirmButtonText: 'Hapus!', customClass: { popup: 'rounded-4' } }).then((result) => { if (result.isConfirmed) { window.location.href = url; } });
            });
        });
    </script>
</body>
</html>