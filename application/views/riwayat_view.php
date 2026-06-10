<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Riwayat Pengajuan - SIPESAT FMIPA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body {
            background-color: #f1f5f9; 
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding-bottom: 100px;
            overflow-x: hidden;
        }
        
        /* ========================================================================
            🌌 HEADER PREMIUM (LIVE GRADIENT & GLASS PATTERN)
           ======================================================================== */
        .header-premium {
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #3b82f6);
            background-size: 200% 200%;
            animation: gradientBG 8s ease infinite;
            color: white;
            padding: 35px 20px 40px 20px; 
            border-bottom-left-radius: 40px; 
            border-bottom-right-radius: 40px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3); 
            position: relative; 
            overflow: hidden;
            z-index: 1;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .header-premium::before {
            content: ''; position: absolute; width: 250px; height: 250px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            top: -40px; right: -40px; border-radius: 50%; pointer-events: none;
        }
        .header-premium::after {
            content: "\F1F8"; 
            font-family: "bootstrap-icons"; 
            position: absolute; 
            right: -20px; 
            top: 0px;
            font-size: 9rem; 
            opacity: 0.05; 
            transform: rotate(-15deg); 
            pointer-events: none;
        }

        .btn-back {
            color: white;
            font-size: 2rem;
            text-decoration: none;
            margin-right: 15px;
            z-index: 2;
            transition: 0.3s;
        }
        .btn-back:hover { transform: translateX(-5px); }
        
        /* ========================================================================
            🔍 SEARCH & FILTER BAR
           ======================================================================== */
        .search-wrapper { position: relative; margin-top: -30px; z-index: 5; padding: 0 15px; }
        .search-wrapper i {
            position: absolute;
            left: 35px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.2rem;
        }
        .search-input {
            padding-left: 55px;
            border-radius: 20px;
            border: none;
            height: 55px;
            font-size: 1rem;
            font-weight: 500;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        .search-input:focus { box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2); outline: none; }

        /* Filter Pills Styling */
        .filter-container {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 15px 15px 5px 15px;
            scrollbar-width: none; 
        }
        .filter-container::-webkit-scrollbar { display: none; }
        
        .btn-filter {
            border: 2px solid #e2e8f0;
            background: #ffffff;
            color: #64748b;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 700;
            white-space: nowrap;
            transition: 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        .btn-filter.active {
            background-color: var(--bs-primary) !important;
            color: #ffffff !important;
            border-color: var(--bs-primary) !important;
            box-shadow: 0 8px 15px rgba(13, 110, 253, 0.3) !important;
        }
        .btn-filter:focus { outline: none !important; }

        /* ========================================================================
            💳 HISTORY CARDS (GLASSMORPHISM)
           ======================================================================== */
        .history-card {
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            transition: 0.3s;
            margin: 0 15px 15px 15px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            overflow: hidden;
            position: relative;
        }
        .history-card:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(0,0,0,0.08); }
        
        .card-accent-line {
            position: absolute; left: 0; top: 0; bottom: 0; width: 5px;
        }

        .badge-status {
            font-size: 0.7rem;
            padding: 6px 14px;
            border-radius: 30px;
            font-weight: 800;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .req-id-box {
            background: #f1f5f9;
            padding: 5px 10px;
            border-radius: 10px;
            font-family: monospace;
            font-size: 0.75rem;
            color: #475569;
            font-weight: 700;
            border: 1px dashed #cbd5e1;
        }

        .btn-download-pdf {
            background: linear-gradient(135deg, #e11d48, #be123c) !important; 
            border: none !important;
            color: white !important;
            box-shadow: 0 6px 15px rgba(225, 29, 72, 0.3) !important;
            transition: 0.3s;
        }
        .btn-download-pdf:hover {
            box-shadow: 0 8px 20px rgba(225, 29, 72, 0.5) !important;
            transform: scale(1.05);
        }
        
        .icon-bounce {
            display: inline-block;
            animation: pulse-icon 1.5s infinite alternate;
        }
        @keyframes pulse-icon {
            0% { transform: translateY(0px) scale(1); }
            100% { transform: translateY(-3px) scale(1.1); color: #fecdd3; }
        }
    </style>
</head>
<body>

    <div class="header-premium mb-4 animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center position-relative" style="z-index: 2;">
            <a href="<?php echo base_url('dashboard'); ?>" class="btn-back">
                <i class="bi bi-arrow-left-short"></i>
            </a>
            <div>
                <h4 class="mb-0 fw-bolder" style="text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Riwayat Pengajuan</h4>
                <span class="opacity-75 small fw-semibold" style="letter-spacing: 0.5px;">Pantau progres dokumen pelayananmu</span>
            </div>
        </div>
    </div>

    <div class="container-fluid p-0">
        
        <?php if(empty($riwayat)): ?>
            <div class="text-center py-5 mt-4 px-4 animate__animated animate__fadeIn">
                <div class="bg-white rounded-circle shadow-sm d-inline-flex p-4 mb-4">
                    <i class="bi bi-inbox text-primary opacity-50" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-bolder mt-2 text-dark">Belum Ada Riwayat</h4>
                <p class="text-muted small fw-semibold px-3">Sepertinya kamu belum pernah melakukan pengajuan surat apapun. Yuk, buat sekarang!</p>
                <a href="<?php echo base_url('pengajuan'); ?>" class="btn btn-primary rounded-pill px-5 py-2 mt-2 fw-bold shadow">
                    <i class="bi bi-plus-circle me-1"></i> Buat Pengajuan
                </a>
            </div>
        <?php else: ?>
            
            <div class="search-wrapper mb-2 animate__animated animate__fadeInUp">
                <i class="bi bi-search"></i>
                <input type="text" id="search-surat" class="form-control form-control-lg search-input" placeholder="Cari nama surat atau ID...">
            </div>

            <div class="filter-container animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <button class="btn-filter active" data-filter="all">Semua Data</button>
                <button class="btn-filter" data-filter="menunggu">⏳ Menunggu</button>
                <button class="btn-filter" data-filter="diproses">🔄 Diproses</button>
                <button class="btn-filter" data-filter="selesai">✅ Selesai</button>
            </div>

            <div id="list-surat-wrapper" class="mt-2">
                <?php $delay = 0.2; foreach($riwayat as $r): ?>
                    
                    <?php 
                        if($r['kategori'] == 'cetak_mandiri') {
                            $accent_color = '#0f766e'; 
                            $nama_surat = "Cetak Mandiri Mahasiswa (.PDF)";
                            
                            if($r['status'] == 'menunggu') {
                                $badge_class = 'bg-info bg-opacity-10 text-info border border-info border-opacity-25';
                                $icon = 'bi-qr-code';
                            } else {
                                $badge_class = 'bg-success bg-opacity-10 text-success border border-success border-opacity-25';
                                $icon = 'bi-printer-fill';
                            }
                        } else {
                            $nama_surat = ucwords(str_replace('_', ' ', $r['kategori']));
                            if($r['status'] == 'menunggu') {
                                $badge_class = 'bg-warning bg-opacity-25 text-dark border border-warning';
                                $accent_color = '#f59e0b';
                                $icon = 'bi-hourglass-split';
                            } elseif($r['status'] == 'diproses') {
                                $badge_class = 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25';
                                $accent_color = '#3b82f6';
                                $icon = 'bi-arrow-repeat';
                            } else {
                                $badge_class = 'bg-success bg-opacity-10 text-success border border-success border-opacity-25';
                                $accent_color = '#10b981';
                                $icon = 'bi-check-circle-fill';
                            }
                        }

                        $tanggal = date('d M Y, H:i', strtotime($r['tanggal_pengajuan']));
                    ?>

                    <div class="history-card item-surat animate__animated animate__fadeInUp" style="animation-delay: <?php echo $delay; ?>s;" data-status="<?php echo html_escape($r['status']); ?>">
                        <div class="card-accent-line" style="background-color: <?php echo $accent_color; ?>;"></div>
                        
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="fw-bolder mb-1 text-dark nama-surat" style="font-size: 1rem;"><?php echo html_escape($nama_surat); ?></h6>
                                    <small class="text-secondary fw-semibold"><i class="bi bi-calendar2-event-fill text-muted me-1"></i> <?php echo html_escape($tanggal); ?> WIB</small>
                                </div>
                                <span class="badge <?php echo $badge_class; ?> badge-status">
                                    <i class="bi <?php echo $icon; ?> me-1"></i> <?php echo html_escape(strtoupper($r['status'])); ?>
                                </span>
                            </div>
                            
                            <p class="text-secondary small fw-medium mb-3 mt-1 text-truncate ket-surat" style="max-width: 100%;">
                                <i class="bi bi-chat-left-text-fill text-muted me-1"></i> <?php echo html_escape($r['keterangan']); ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center border-top border-light border-2 pt-3 mt-2">
                                <div class="req-id-box">
                                    ID: SIPESAT#<?php echo str_pad(html_escape($r['id']), 4, '0', STR_PAD_LEFT); ?>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <?php if($r['kategori'] == 'cetak_mandiri' && $r['status'] == 'menunggu'): ?>
                                        <button type="button" onclick="bukaBrankasQRTiket('<?php echo md5($r['id']); ?>', '<?php echo str_pad($r['id'], 4, '0', STR_PAD_LEFT); ?>')" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold shadow-sm" style="font-size: 0.75rem; background: linear-gradient(135deg, #0f766e, #10b981); border:none;">
                                            <i class="bi bi-qr-code-scan me-1"></i> Lihat QR Tiket
                                        </button>
                                    <?php elseif($r['status'] == 'selesai'): ?>
                                        <?php if(!empty($r['file_hasil_final'])): ?>
                                            <a href="<?= base_url('assets/uploads/dokumen/'.html_escape($r['file_hasil_final'])); ?>" 
                                               class="btn btn-sm btn-download-pdf rounded-pill px-4 fw-bold shadow-sm" 
                                               style="font-size: 0.75rem;" 
                                               target="_blank">
                                                <i class="bi bi-file-earmark-pdf-fill fs-6 me-1 icon-bounce"></i> Unduh PDF
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 fw-bold shadow-sm" style="font-size: 0.7rem;" disabled>
                                                <i class="bi bi-hourglass-split me-1"></i> Menunggu Upload Admin
                                            </button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <button class="btn btn-sm bg-light rounded-pill px-3 fw-bold text-muted border" style="font-size: 0.75rem;" disabled>
                                            <i class="bi bi-shield-lock-fill me-1"></i> Proses Validasi
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php $delay += 0.1; endforeach; ?>
            </div>

            <div class="empty-search-message text-center py-5 d-none animate__animated animate__fadeIn" id="empty-search-message">
                <div class="bg-white rounded-circle shadow-sm d-inline-flex p-3 mb-3">
                    <i class="bi bi-search text-secondary opacity-50" style="font-size: 2rem;"></i>
                </div>
                <h6 class="fw-bolder mt-2 text-dark">Data Tidak Ditemukan</h6>
                <p class="text-muted small fw-semibold">Coba gunakan kata kunci pencarian yang lain.</p>
            </div>

        <?php endif; ?>

    </div>

    <div class="modal fade" id="modalKioskQrPreview" data-bs-backdrop="static" tabindex="-1" aria-hidden="true" style="z-index: 100060;">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden text-center bg-white">
                <div class="modal-header border-0 px-4 pt-4 pb-0 d-flex justify-content-end bg-white">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-0 bg-white">
                    <div class="p-3 bg-white d-inline-block rounded-4 shadow-sm border mb-3">
                        <img id="modal-qr-injector" src="" alt="QR Tiket" class="img-fluid" style="width:160px; height:160px;">
                    </div>
                    <div class="font-monospace fw-bold text-primary mb-1" id="modal-ticket-title" style="font-size:10.5pt;">TIKET ID: SIPESAT-0000</div>
                    <p class="text-muted mx-1 mb-3" style="font-size: 7.5pt; line-height:1.45;">Scan gambar di atas ke piranti laser loket TU untuk mencetak biner file PDF Anda secara instan Mifantist!.</p>
                    
                    <button type="button" id="btn-download-riwayat-qr" class="btn btn-sm btn-dark w-100 rounded-pill fw-bold py-2 shadow-sm" style="font-size:8.5pt;">
                        <i class="bi bi-download me-1"></i> Unduh File Gambar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view('nav_bawah'); ?>

    <script>
        function bukaBrankasQRTiket(md5Payload, readableId) {
            const modalElement = document.getElementById('modalKioskQrPreview');
            const qrImg = document.getElementById('modal-qr-injector');
            const titleText = document.getElementById('modal-ticket-title');
            const btnDownload = document.getElementById('btn-download-riwayat-qr');

            if(modalElement && qrImg) {
                const sourceUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${md5Payload}`;
                qrImg.src = sourceUrl;
                titleText.innerText = `TIKET ID: SIPESAT-${readableId}`;

                btnDownload.onclick = function(e) {
                    e.preventDefault(); 
                    
                    fetch(sourceUrl)
                        .then(response => response.blob())
                        .then(blob => {
                            const urlBlob = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = urlBlob;
                            a.download = `TIKET_SIPESAT_${readableId}.png`;
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                            window.URL.revokeObjectURL(urlBlob);
                        })
                        .catch(() => {
                            Swal.fire({ icon: 'error', title: 'Unduh Gagal', text: 'Gagal memproses biner canvas gambar QR.', confirmButtonColor: '#ef4444' });
                        });
                };

                const instanceModal = new bootstrap.Modal(modalElement);
                instanceModal.show();
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById('search-surat');
            const filterButtons = document.querySelectorAll('.btn-filter');
            const cards = document.querySelectorAll('.item-surat');
            const emptyMessage = document.getElementById('empty-search-message');

            let currentFilter = 'all';
            let currentSearchTerm = '';

            function saringData() {
                let adaDataNongol = false;

                cards.forEach(card => {
                    const statusSurat = card.getAttribute('data-status');
                    const namaSurat = card.querySelector('.nama-surat').textContent.toLowerCase();
                    const ketSurat = card.querySelector('.ket-surat').textContent.toLowerCase();

                    const matchStatus = (currentFilter === 'all' || statusSurat === currentFilter);
                    const matchSearch = (namaSurat.includes(currentSearchTerm) || ketSurat.includes(currentSearchTerm));

                    if (matchStatus && matchSearch) {
                        card.style.display = 'block';
                        adaDataNongol = true;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (adaDataNongol) {
                    if (emptyMessage) emptyMessage.classList.add('d-none');
                } else {
                    if (emptyMessage) emptyMessage.classList.remove('d-none');
                }
            }

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    currentFilter = this.getAttribute('data-filter');
                    saringData();
                });
            });

            if(searchInput) {
                searchInput.addEventListener('input', function() {
                    currentSearchTerm = this.value.toLowerCase();
                    saringData();
                });
            }
        });
    </script>
</body>
</html>