<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pelayanan Drive-Thru - SIPESAT FMIPA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --bg-main: #f1f5f9; 
            --panel-bg: #ffffff;
            --border-color: #cbd5e1;
            --primary-academic: #1e3a8a; 
            --accent-success: #0f766e; 
            --accent-warning: #b45309; 
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body {
            background-color: var(--bg-main);
            background-image: 
                radial-gradient(at 0% 0%, rgba(30, 58, 138, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(15, 118, 110, 0.05) 0px, transparent 50%);
            color: var(--text-dark);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .main-wrapper { margin-left: 280px; min-height: 100vh; padding: 30px; transition: 0.3s; }
        @media (max-width: 992px) { .main-wrapper { margin-left: 0; padding: 15px; padding-top: 80px; } }

        .academic-card {
            background: var(--panel-bg); border-radius: 20px; border: 1px solid rgba(30, 58, 138, 0.12);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); transition: all 0.3s ease; overflow: hidden;
        }

        .sensor-container {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 16px; height: 200px;
            position: relative; overflow: hidden; border: 2px solid var(--primary-academic);
        }
        .laser-beam {
            height: 3px; background: linear-gradient(90deg, transparent, #38bdf8, transparent); width: 100%;
            position: absolute; box-shadow: 0 0 15px #38bdf8; animation: executeScan 2.5s infinite ease-in-out;
        }
        @keyframes executeScan { 0%, 100% { top: 8%; opacity: 0.5; } 50% { top: 92%; opacity: 1; } }
        .grid-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: linear-gradient(rgba(56, 189, 248, 0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(56, 189, 248, 0.03) 1px, transparent 1px); background-size: 20px 20px; }

        .academic-receipt { background: #ffffff; border: 2px dashed var(--border-color); border-radius: 16px; position: relative; }
        .academic-receipt::before, .academic-receipt::after { content: ''; position: absolute; top: -11px; width: 20px; height: 20px; background: var(--bg-main); border-radius: 50%; }
        .academic-receipt::before { left: -11px; border-right: 1px solid rgba(0,0,0,0.05); }
        .academic-receipt::after { right: -11px; border-left: 1px solid rgba(0,0,0,0.05); }
        
        .widget-box { background: #ffffff; border: 1px solid rgba(0, 0, 0, 0.06); border-radius: 14px; padding: 12px 16px; }
        .marquee-container { background: #ffffff; border-bottom: 1px solid rgba(30, 58, 138, 0.1); color: var(--primary-academic); font-size: 0.8rem; font-weight: 500; }
        
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body>

    <div class="marquee-container py-1 px-3 d-flex align-items-center">
        <i class="bi bi-megaphone-fill me-2 small"></i>
        <marquee scrollamount="4">Pemberitahuan Kiosk: Hubungkan Scanner QR USB fisik Anda. Pastikan kursor siaga mengunci otomatis (Auto-Focus Permanent Active).</marquee>
    </div>

    <?php $this->load->view('admin_sidebar'); ?>

    <?php 
        $ci =& get_instance();
        $today = date('Y-m-d');
        $c_total = $ci->db->like('tanggal_pengajuan', $today)->where('kategori', 'cetak_mandiri')->count_all_results('pengajuan');
        $c_sukses = $ci->db->like('tanggal_pengajuan', $today)->where('kategori', 'cetak_mandiri')->where('hardcopy_diambil', 1)->count_all_results('pengajuan');
        $c_tunggu = $ci->db->like('tanggal_pengajuan', $today)->where('kategori', 'cetak_mandiri')->where('hardcopy_diambil', 0)->count_all_results('pengajuan');
    ?>

    <div class="main-wrapper">
        <div class="container-fluid p-0">
            
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3 animate__animated animate__fadeIn">
                <div class="d-flex align-items-center">
                    <div class="p-3 rounded-4 shadow-sm me-3 fs-3 d-flex align-items-center text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                        <i class="bi bi-qr-code-scan"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;">Anjungan Pelayanan Drive-Thru</h3>
                        <p class="m-0 small text-muted font-monospace"><i class="bi bi-shield-check text-success me-1"></i> Mode Pemindai Laser & Pemantau Berkas Mahasiswa</p>
                    </div>
                </div>
                <button class="btn btn-sm btn-primary border rounded-3 fw-bold px-3 text-white" data-bs-toggle="modal" data-bs-target="#settingPrinterModal">
                    <i class="bi bi-gear-fill me-1"></i> Set IP Printer
                </button>
            </div>

            <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
                <div class="col-md-3 col-6">
                    <div class="widget-box d-flex align-items-center justify-content-between">
                        <div><span class="text-muted small d-block">Antrean Kiosk Hari Ini</span><h4 class="fw-bold m-0 mt-1 text-dark"><?= str_pad($c_total, 2, '0', STR_PAD_LEFT) ?></h4></div>
                        <div class="p-2 bg-light rounded-3"><i class="bi bi-folder2-open text-primary fs-4"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="widget-box d-flex align-items-center justify-content-between">
                        <div><span class="text-muted small d-block">Pencetakan Sukses</span><h4 class="fw-bold m-0 mt-1 text-success"><?= str_pad($c_sukses, 2, '0', STR_PAD_LEFT) ?></h4></div>
                        <div class="p-2 bg-success-subtle rounded-3"><i class="bi bi-printer text-success fs-4"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="widget-box d-flex align-items-center justify-content-between">
                        <div><span class="text-muted small d-block">Belum Cetak (Standby)</span><h4 class="fw-bold m-0 mt-1 text-warning"><?= str_pad($c_tunggu, 2, '0', STR_PAD_LEFT) ?></h4></div>
                        <div class="p-2 bg-warning-subtle rounded-3"><i class="bi bi-layer-backward text-warning fs-4"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="widget-box d-flex align-items-center justify-content-between">
                        <div><span class="text-muted small d-block">Kecepatan Transmisi</span><h4 class="fw-bold m-0 mt-1 text-info font-monospace" id="latency-counter">0 <span style="font-size:0.8rem">ms</span></h4></div>
                        <div class="p-2 bg-info-subtle rounded-3"><i class="bi bi-speedometer2 text-info fs-4"></i></div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                
                <div class="col-xl-5 col-lg-6 animate__animated animate__fadeInLeft">
                    <div class="academic-card p-4 h-100 d-flex flex-column gap-4">
                        <div>
                            <h6 class="fw-bold mb-3 d-flex align-items-center text-dark" style="font-size: 0.95rem;">
                                <i class="bi bi-cpu text-primary me-2 animate__animated animate__pulse animate__infinite"></i> 
                                Sektor Hub Antrean Laser Pemindai
                            </h6>
                            
                            <div class="sensor-container d-flex flex-column align-items-center justify-content-center text-center p-3">
                                <div class="grid-overlay"></div>
                                <div class="laser-beam"></div>
                                <div class="position-relative z-1 mb-2">
                                    <span class="spinner-grow text-info position-absolute top-50 start-50 translate-middle" style="width: 5rem; height: 5rem; opacity: 0.1;"></span>
                                    <i class="bi bi-qr-code text-info fs-1"></i>
                                </div>
                                <h6 class="text-white fw-bold m-0 z-1 tracking-wider" style="font-size: 0.85rem;" id="sensor-status">LASER SCANNER READY (SIAGA)</h6>
                                <p class="text-muted small m-0 z-1 px-4 mt-1" style="font-size: 0.7rem; color: #94a3b8 !important;">Dekatkan QR Code mahasiswa ke alat pemindai fisik USB loket bray.</p>
                            </div>

                            <form id="loketForm" onsubmit="prosesScanner(event)" autocomplete="off">
                                <input type="text" id="hiddenQrInput" placeholder="Laser core catching active..." style="position: absolute; opacity: 0; left: -9999px;">
                            </form>

                            <div class="mt-3">
                                <label class="form-label small fw-bold text-muted"><i class="bi bi-printer-fill text-primary"></i> Alokasi Saluran Printer Target:</label>
                                <select class="form-select form-select-sm rounded-3 fw-bold text-dark border shadow-sm" id="targetPrinterSelect" style="height: 38px; font-size:0.85rem;">
                                    <?php foreach($printers as $row): ?>
                                        <option value="<?= $row['id'] ?>" data-ip="<?= $row['ip_address'] ?>" data-port="<?= $row['port'] ?>">🖨️ <?= html_escape($row['nama_printer']) ?> (<?= html_escape($row['ip_address']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-2 text-dark" style="font-size: 0.85rem;"><i class="bi bi-display-fill text-primary me-1"></i> Monitor Struk Verifikasi Terkini:</h6>
                            <div id="instruction-zone" class="text-center py-5 border rounded-3 bg-light" style="border-style: dashed !important;">
                                <i class="bi bi-envelope-paper text-muted opacity-25" style="font-size: 3rem;"></i>
                                <h6 class="fw-bold text-secondary mt-2 small">Belum Ada Aktivitas Scan</h6>
                            </div>
                            <div id="result-zone" class="status-box p-3 border academic-receipt animate__animated animate__zoomIn text-dark" style="display: none; font-size:0.85rem;"></div>
                        </div>
                        
                        <button onclick="paksaFocus()" class="btn btn-sm btn-outline-primary w-100 rounded-pill fw-bold py-2" style="font-size:0.8rem;"><i class="bi bi-lock-fill me-1"></i> Kunci Focus Sinyal USB Scanner</button>
                    </div>
                </div>

                <div class="col-xl-7 col-lg-6 d-flex flex-column gap-3 animate__animated animate__fadeInRight">
                    
                    <div class="academic-card p-4 flex-grow-1 d-flex flex-column" style="max-height: 380px;">
                        <h6 class="fw-bold text-dark mb-2 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-list-stars text-primary me-1"></i> Live Rekap Dokumen Antrean Kiosk (Hari Ini)</span>
                            <span class="badge bg-primary rounded-pill" style="font-size:0.7rem;">Realtime SQL</span>
                        </h6>
                        
                        <div class="table-responsive custom-scroll flex-grow-1 overflow-y-auto mt-2">
                            <?php 
                                $this->db->select('pengajuan.*, users.nama_lengkap, users.username as npm');
                                $this->db->from('pengajuan')->join('users', 'users.id = pengajuan.user_id')->where('kategori', 'cetak_mandiri')->like('tanggal_pengajuan', $today)->order_by('tanggal_pengajuan', 'DESC');
                                $live_kiosk = $this->db->get()->result_array();
                            ?>
                            <table class="table table-sm table-hover align-middle border-top mb-0" style="font-size:0.8rem;">
                                <thead class="table-light text-secondary position-sticky top-0 z-2">
                                    <tr>
                                        <th>Mahasiswa</th>
                                        <th class="text-center">File Berkas</th>
                                        <th class="text-center">QR Tiket Admin</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($live_kiosk)): ?>
                                        <tr><td colspan="4" class="text-center text-muted py-4 small font-monospace">[ Belum ada file PDF masuk hari ini bray ]</td></tr>
                                    <?php else: foreach($live_kiosk as $lk): ?>
                                        <tr>
                                            <td>
                                                <strong class="text-dark d-block"><?= html_escape($lk['nama_lengkap']) ?></strong>
                                                <small class="text-muted font-monospace"><?= html_escape($lk['npm']) ?></small>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" onclick="proyeksikanFileKeIframe('<?= html_escape($lk['file_hasil_final']) ?>')" class="btn btn-xs btn-outline-danger px-2 py-0.5 rounded-pill fw-bold" style="font-size:0.7rem;">
                                                    <i class="bi bi-file-pdf-fill"></i> Lihat PDF
                                                </button>
                                            </td>
                                            <td class="text-center">
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=50x50&data=<?= md5($lk['id']) ?>" class="border rounded p-0.5 shadow-sm" style="width: 32px; height:32px;" title="MD5 Token: <?= md5($lk['id']) ?>">
                                            </td>
                                            <td class="text-center">
                                                <?php if($lk['hardcopy_diambil'] == 1): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2">Selesai Cetak</span>
                                                <?php else: ?>
                                                    <button type="button" onclick="directTriggerCetakAntrean('<?= md5($lk['id']) ?>')" class="btn btn-xs btn-success px-2 py-0.5 rounded-pill fw-bold text-white" style="font-size:0.7rem; background:#0f766e; border:none;">
                                                        <i class="bi bi-printer-fill"></i> Print Direct
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="academic-card p-4" style="max-height: 180px;">
                        <span class="text-secondary d-block mb-2 fw-bold tracking-wide" style="font-size: 0.7rem;"><i class="bi bi-clock-history"></i> LOG REALTIME JEBRETAN LASER KIOSK (ANTI-RESET F5):</span>
                        <div id="session-logs-wrapper" class="d-flex flex-column gap-1 custom-scroll overflow-y-auto" style="max-height:100px;">
                            <div class="text-muted small font-monospace" style="font-size: 0.75rem;">[Belum ada riwayat pemindaian]</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 animate__animated animate__fadeInUp" id="kiosk-frame-monitor" style="display:none;">
                <div class="col-12">
                    <div class="academic-card p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark m-0"><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i> Kiosk Viewport: Proyeksi Berkas PDF Asli Mahasiswa</h6>
                            <button type="button" class="btn-close" onclick="document.getElementById('kiosk-frame-monitor').style.display='none';"></button>
                        </div>
                        <div class="ratio ratio-21x9 border rounded-3 overflow-hidden shadow-sm" style="min-height:450px;">
                            <iframe id="kiosk-pdf-iframe" src="" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="settingPrinterModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-shadow modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom bg-light px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark" style="font-size:1rem;"><i class="bi bi-sliders text-primary me-2"></i> Pengaturan Jaringan Printer Lokal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="printerConfigForm" onsubmit="updateIpDatabase(event)">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Pilih Profil Slot Printer:</label>
                            <select id="modalSelectPrinter" class="form-select text-dark font-monospace" onchange="sinkronFormModal()">
                                <?php foreach($printers as $row): ?>
                                    <option value="<?= $row['id'] ?>" data-ip="<?= html_escape($row['ip_address']) ?>" data-port="<?= html_escape($row['port']) ?>"><?= html_escape($row['nama_printer']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-8">
                                <div class="col-8">
                                <label class="form-label small fw-bold text-secondary">Alamat IP Printer (Static IP):</label>
                                <input type="text" id="modalIpInput" class="form-control font-monospace text-dark fw-bold" required placeholder="Contoh: 192.168.1.150">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-bold text-secondary">Nomor Port:</label>
                                <input type="text" id="modalPortInput" class="form-control font-monospace text-dark text-center" required value="9100">
                            </div>
                        </div>
                        <div class="mt-4 d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-light border px-3 rounded-pill text-secondary fw-semibold" data-bs-dismiss="modal">Batalkan</button>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Simpan Konfigurasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const inputHidden = document.getElementById('hiddenQrInput');
        const instructionZone = document.getElementById('instruction-zone');
        const resultZone = document.getElementById('result-zone');
        const sensorStatus = document.getElementById('sensor-status');
        const printerSelect = document.getElementById('targetPrinterSelect');
        const configModalElement = document.getElementById('settingPrinterModal');
        
        document.addEventListener('click', (e) => { 
            // 🔥 FIX SECURITY EXCEPTION LOGIC: Validasi eksistensi DOM element modal sebelum memanggil method .contains() biar gak crash bray bray!
            if (printerSelect && (printerSelect === e.target || printerSelect.contains(e.target))) { return; }
            if (configModalElement && (configModalElement === e.target || configModalElement.contains(e.target))) { return; }
            if (e.target.closest('table') || e.target.closest('button') || e.target.closest('.modal')) { return; }
            if (inputHidden) { inputHidden.focus(); }
        });

        document.addEventListener("DOMContentLoaded", function() {
            if (inputHidden) { inputHidden.focus(); }
            sinkronFormModal();
            renderSessionLogsMemory(); // Ambil biner log terpatri dari LocalStorage bray!

            const urlParams = new URLSearchParams(window.location.search);
            const autoQr = urlParams.get('auto_qr');

            if(autoQr && inputHidden) {
                setTimeout(() => {
                    inputHidden.value = autoQr;
                    prosesScanner({ preventDefault: function() {} });
                    window.history.replaceState({}, document.title, window.location.pathname);
                }, 800);
            }
        });
        
        function paksaFocus() { 
            if (inputHidden) { inputHidden.focus(); }
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Sinyal pemindai berhasil dikalibrasi!', showConfirmButton: false, timer: 1500 }); 
        }

        function proyeksikanFileKeIframe(fileName) {
            if(!fileName) return;
            document.getElementById('kiosk-frame-monitor').style.display = 'block';
            document.getElementById('kiosk-pdf-iframe').src = `<?= base_url('assets/uploads/dokumen/') ?>` + fileName;
            document.getElementById('kiosk-frame-monitor').scrollIntoView({ behavior: 'smooth' });
        }

        function directTriggerCetakAntrean(md5Token) {
            if(!md5Token || !inputHidden) return;
            inputHidden.value = md5Token;
            prosesScanner({ preventDefault: function() {} });
        }

        function sinkronFormModal() {
            const select = document.getElementById('modalSelectPrinter');
            if(!select) return;
            const selectedOpt = select.options[select.selectedIndex];
            if(selectedOpt) {
                document.getElementById('modalIpInput').value = selectedOpt.getAttribute('data-ip');
                document.getElementById('modalPortInput').value = selectedOpt.getAttribute('data-port');
            }
        }

        function updateIpDatabase(e) {
            e.preventDefault();
            const id = document.getElementById('modalSelectPrinter').value;
            const ip = document.getElementById('modalIpInput').value.trim();
            const port = document.getElementById('modalPortInput').value.trim();

            let postData = new FormData();
            postData.append('id_printer', id);
            postData.append('ip_address', ip);
            postData.append('port', port);

            fetch('<?= base_url("akademik/simpan_konfigurasi_printer") ?>', { method: 'POST', body: postData })
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, confirmButtonColor: '#1e3a8a' }).then(() => { window.location.reload(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: res.message, confirmButtonColor: '#ef4444' });
                }
            })
            .catch(() => { Swal.fire({ icon: 'error', title: 'Gagal Sistem!', text: 'Terjadi kegagalan transmisi ke server pangkalan data.' }); });
        }

        function playDigitalTone(type = 'success') {
            try {
                let audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                let osc = audioCtx.createOscillator(); let gainNode = audioCtx.createGain();
                osc.connect(gainNode); gainNode.connect(audioCtx.destination);
                if (type === 'success') {
                    osc.type = "sine"; osc.frequency.value = 1200; gainNode.gain.setValueAtTime(0.08, audioCtx.currentTime);
                    osc.start(); osc.stop(audioCtx.currentTime + 0.08);
                } else {
                    osc.type = "sine"; osc.frequency.value = 440; gainNode.gain.setValueAtTime(0.08, audioCtx.currentTime);
                    osc.start(); osc.stop(audioCtx.currentTime + 0.2);
                }
            } catch(e) {}
        }

        function pushSessionLog(status, npm, kategori) {
            const now = new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit', second:'2-digit'});
            let statusText = status === 'success' ? 'SUKSES_CETAK' : 'CADANGAN_MANUAL';
            let badgeClass = status === 'success' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle';

            let logHtml = `
                <div class="d-flex justify-content-between align-items-center p-2 rounded mb-1 border animate__animated animate__fadeInDown" style="background: #f8fafc; font-size:0.75rem;">
                    <div>
                        <span class="text-primary font-monospace">[${now}]</span> <span class="text-dark fw-bold font-monospace">${npm}</span> - <span class="text-secondary">${kategori.substring(0, 18)}...</span>
                    </div>
                    <span class="badge ${badgeClass}" style="font-size:0.6rem;">${statusText}</span>
                </div>
            `;

            let currentLogs = JSON.parse(localStorage.getItem('kiosk_session_logs')) || [];
            if(currentLogs.length >= 4) currentLogs.pop();
            currentLogs.unshift(logHtml);
            localStorage.setItem('kiosk_session_logs', JSON.stringify(currentLogs));
            renderSessionLogsMemory();
        }

        function renderSessionLogsMemory() {
            const wrapper = document.getElementById('session-logs-wrapper');
            let currentLogs = JSON.parse(localStorage.getItem('kiosk_session_logs')) || [];
            if(currentLogs.length > 0 && wrapper) { wrapper.innerHTML = currentLogs.join(''); }
        }

        function prosesScanner(e) {
            if(e && e.preventDefault) e.preventDefault();
            let codeValue = inputHidden.value.trim();
            if (!codeValue) return;

            let startTime = performance.now();
            playDigitalTone('success');

            sensorStatus.innerText = "PROSES TRANSMISI DATA...";
            sensorStatus.className = "text-warning fw-bold m-0 z-1 tracking-wider";

            instructionZone.style.display = 'none';
            resultZone.style.display = 'block';
            resultZone.className = "p-3 text-center border rounded-3 bg-light text-secondary";
            resultZone.innerHTML = `
                <div class="spinner-border text-primary mb-2" style="width: 1.5rem; height: 1.5rem;" role="status"></div>
                <div class="fw-bold text-dark small font-monospace" style="font-size:8pt">CONNECTING: Raw Socket Port 9100...</div>
            `;

            let formData = new FormData();
            formData.append('qr_code', codeValue);
            const selectedPrinter = printerSelect.value;
            formData.append('target_printer', selectedPrinter);

            fetch('<?= base_url("akademik/scan_barcode_loket") ?>', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                inputHidden.value = ''; 
                let endTime = performance.now();
                let latency = Math.round(endTime - startTime);
                document.getElementById('latency-counter').innerHTML = `${latency} <span style="font-size:0.8rem">ms</span>`;

                sensorStatus.innerText = "LASER SCANNER READY (SIAGA)";
                sensorStatus.className = "text-white fw-bold m-0 z-1 tracking-wider";
                
                if (data.status === 'success') {
                    pushSessionLog('success', data.npm, data.kategori);

                    resultZone.className = "p-3 academic-receipt border border-success text-dark pulse-success shadow-sm";
                    resultZone.style.background = "#f0fdf4";
                    resultZone.innerHTML = `
                        <h6 class="fw-bold text-success mb-2 text-center tracking-wide" style="font-size:9pt;"><i class="bi bi-check-circle-fill me-1"></i> TRANSMISI BERHASIL</h6>
                        <table class="table table-sm table-borderless mb-0 text-dark" style="font-size: 0.8rem; line-height:1.3">
                            <tr><td width="35%" class="text-secondary">Nama Lengkap</td><td>: <b class="text-dark">${data.nama}</b></td></tr>
                            <tr><td class="text-secondary">NPM / Prodi</td><td>: <span class="font-monospace fw-bold text-primary">${data.npm}</span> / ${data.prodi}</td></tr>
                            <tr><td class="text-secondary">File Ledger</td><td>: <code class="text-danger fw-bold font-monospace">${data.nomor_surat}</code></td></tr>
                        </table>
                    `;

                    if(data.nomor_surat) {
                        document.getElementById('kiosk-frame-monitor').style.display = 'block';
                        document.getElementById('kiosk-pdf-iframe').src = `<?= base_url('assets/uploads/dokumen/') ?>` + data.nomor_surat;
                    }

                    setTimeout(() => { window.location.reload(); }, 3500);

                } else if (data.status === 'failsafe') {
                    pushSessionLog('failsafe', data.npm, data.kategori);
                    playDigitalTone('warning');

                    resultZone.className = "p-3 academic-receipt border border-warning text-dark shadow-sm";
                    resultZone.style.background = "#fffbeb";
                    resultZone.innerHTML = `
                        <h6 class="fw-bold text-warning mb-1 text-center" style="font-size:9pt;"><i class="bi bi-exclamation-triangle-fill me-1"></i> FALLBACK MANUAL ACTIVE</h6>
                        <p class="text-muted text-center mb-2" style="font-size:7.5pt;">Printer offline bray, silakan serahkan berkas fisik di:</p>
                        <div class="p-2 border border-warning text-warning fw-bolder text-center rounded-3 mb-2 bg-warning bg-opacity-10" style="font-size: 9.5pt;">
                            <i class="bi bi-archive-fill me-1"></i> Laci Utama A-1
                        </div>
                        <table class="table table-sm table-borderless mb-0 text-dark" style="font-size: 0.78rem;">
                            <tr><td width="35%" class="text-secondary">Mahasiswa</td><td>: <b>${data.nama}</b> (${data.npm})</td></tr>
                        </table>
                    `;
                    setTimeout(() => { window.location.reload(); }, 5000);
                } else {
                    playDigitalTone('warning');
                    resultZone.className = "p-3 border border-danger text-danger text-center rounded-4 shadow-sm";
                    resultZone.style.background = "#fef2f2";
                    resultZone.innerHTML = `<i class="bi bi-exclamation-octagon-fill fs-3 d-block mb-1"></i> <div class="fw-bold small" style="font-size:8.5pt">${data.message}</div>`;
                }
            })
            .catch(() => {
                inputHidden.value = ''; sensorStatus.innerText = "LASER SCANNER READY (SIAGA)"; sensorStatus.className = "text-white fw-bold m-0 z-1 tracking-wider"; playDigitalTone('warning');
                resultZone.className = "p-3 border border-danger text-danger text-center rounded-4"; resultZone.style.background = "#fef2f2";
                resultZone.innerHTML = `<span class="fw-bold small" style="font-size:8.5pt">🚨 CONNECTION LAN TIMEOUT</span>`;
            });
        }
    </script>
</body>
</html>