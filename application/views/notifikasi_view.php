<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Notifikasi - SIPESAT FMIPA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body { 
            background-color: #f1f5f9; 
            padding-bottom: 100px; 
            font-family: 'Segoe UI', system-ui, sans-serif;
            overflow-x: hidden;
        }

        /* ========================================================================
            🌌 HEADER PREMIUM (LIVE GRADIENT & GLASS PATTERN)
           ======================================================================== */
        .notif-header {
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

        .notif-header::before {
            content: ''; position: absolute; width: 250px; height: 250px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            top: -40px; right: -40px; border-radius: 50%; pointer-events: none;
        }
        .notif-header::after { 
            content: "\F1F8"; 
            font-family: "bootstrap-icons"; 
            position: absolute; 
            right: -20px; 
            top: -10px;
            font-size: 9rem; 
            opacity: 0.05; 
            transform: rotate(-15deg); 
            pointer-events: none;
        }

        /* TOMBOL TANDAI DIBACA */
        .btn-baca-semua { 
            font-size: 0.75rem; 
            font-weight: 800; 
            color: #ffffff; 
            background: rgba(255,255,255,0.15); 
            border-radius: 30px; 
            padding: 8px 16px; 
            border: 1px solid rgba(255,255,255,0.3); 
            backdrop-filter: blur(5px);
            transition: 0.3s;
            white-space: nowrap;
        }
        .btn-baca-semua:hover {
            background: #ffffff;
            color: var(--bs-primary);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transform: translateY(-2px);
        }

        /* ========================================================================
            💳 NOTIF CARDS (GLASSMORPHISM)
           ======================================================================== */
        .notif-card { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.8); 
            border-radius: 20px; 
            margin-bottom: 15px; 
            box-shadow: 0 6px 15px rgba(0,0,0,0.03); 
            transition: 0.3s; 
            position: relative; 
            overflow: hidden; 
        }
        .notif-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }

        /* INDIKATOR BARU (Garis Kiri Biru) */
        .notif-card.baru::before {
            content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 6px;
            background: linear-gradient(to bottom, #3b82f6, #60a5fa); 
            border-top-left-radius: 20px; border-bottom-left-radius: 20px;
        }

        .icon-bulat { 
            width: 55px; height: 55px; 
            border-radius: 50%; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 1.5rem; 
            flex-shrink: 0; 
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .pulse-dot { display: inline-block; width: 8px; height: 8px; background-color: #f59e0b; border-radius: 50%; box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); animation: pulse 2s infinite; margin-right: 5px; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); } 70% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); } 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); } }
    </style>
</head>
<body>
    
    <div class="notif-header animate__animated animate__fadeInDown">
        <div class="d-flex justify-content-between align-items-center position-relative" style="z-index: 2;">
            <div>
                <h4 class="mb-1 fw-bolder" style="text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Pusat Notifikasi</h4>
                <div class="d-flex align-items-center opacity-75 small fw-semibold" style="letter-spacing: 0.5px;">
                    <span class="pulse-dot"></span> Pantau status pengajuanmu
                </div>
            </div>
            <button onclick="tandaiSemuaDibaca()" class="btn-baca-semua"><i class="bi bi-check2-all me-1"></i> Tandai Dibaca</button>
        </div>
    </div>

    <div class="container px-3 py-4" style="margin-top: -15px;">
        
        <?php if(empty($notif)): ?>
            <div class="text-center py-5 mt-4 animate__animated animate__zoomIn">
                <div class="bg-white rounded-circle shadow-sm d-inline-flex p-4 mb-4">
                    <i class="bi bi-bell-slash text-primary opacity-50" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-bolder text-dark mt-2">Layar Masih Bersih!</h4>
                <p class="text-muted small fw-semibold px-4">Belum ada aktivitas surat menyurat sejauh ini. Notifikasi akan muncul jika ada update status dokumen.</p>
            </div>
        <?php else: ?>
            
            <h6 class="fw-bolder text-secondary mb-3 ms-2 text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><i class="bi bi-activity me-1"></i> AKTIVITAS TERBARU</h6>
            
            <?php $delay = 0.1; foreach($notif as $n): ?>
                <?php 
                    // 🔥 FIX SECURITY LAYER: Sanitasi parsial data biner database sebelum di-render ke browser bray
                    $clean_id = html_escape($n['id']);
                    $clean_kategori = html_escape(ucwords(str_replace('_', ' ', $n['kategori'])));
                    $req_id = "SipesatFMIPA-#" . str_pad($clean_id, 4, '0', STR_PAD_LEFT);
                    
                    $waktu = date('d M Y • H:i', strtotime($n['tanggal_pengajuan']));
                    
                    if($n['status'] == 'menunggu') {
                        $pesan = "Ajuan dokumen <b class='text-dark'>{$req_id} ({$clean_kategori})</b> berhasil terkirim. Mohon tunggu verifikasi admin FMIPA.";
                        $bg_icon = "bg-warning bg-opacity-25 text-warning-emphasis border border-warning border-opacity-25";
                        $icon = "bi-send-check-fill";
                    } elseif($n['status'] == 'diproses') {
                        $pesan = "Dokumen <b class='text-dark'>{$req_id} ({$clean_kategori})</b> sedang <b class='text-primary'>Diproses</b> oleh tata usaha. Harap bersabar ya!";
                        $bg_icon = "bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25";
                        $icon = "bi-gear-wide-connected text-primary animate__animated animate__rotateIn animate__infinite animate__slower";
                    } else {
                        $pesan = "Yey! Dokumen <b class='text-dark'>{$req_id} ({$clean_kategori})</b> telah <b class='text-success'>Selesai</b>. Silakan unduh file PDF di menu riwayat bray.";
                        $bg_icon = "bg-success bg-opacity-10 text-success border border-success border-opacity-25";
                        $icon = "bi-patch-check-fill animate__animated animate__pulse animate__infinite";
                    }
                ?>
                
                <div class="card notif-card animate__animated animate__fadeInUp <?php echo ($n['is_read_user'] == 0) ? 'baru' : ''; ?>" style="animation-delay: <?= $delay ?>s;">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="icon-bulat <?php echo $bg_icon; ?> me-3 shadow-sm">
                            <i class="bi <?php echo $icon; ?>"></i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-1 text-secondary fw-medium" style="font-size: 0.85rem; line-height: 1.5;"><?php echo $pesan; ?></p>
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <small class="text-muted fw-bold" style="font-size: 0.7rem;"><i class="bi bi-clock-fill text-black-50 me-1"></i> <?php echo $waktu; ?> WIB</small>
                                
                                <?php if($n['is_read_user'] == 0): ?>
                                    <span class="badge bg-primary rounded-pill" style="font-size: 0.6rem;">Baru</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php $delay += 0.1; endforeach; ?>
            
        <?php endif; ?>
    </div>

    <?php $this->load->view('nav_bawah'); ?>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function tandaiSemuaDibaca() {
            fetch("<?php echo base_url('notifikasi/tandai_dibaca'); ?>")
            .then(response => response.json())
            .then(data => {
                if(data.status === 'sukses') {
                    Swal.fire({
                        title: 'Beres! ✨',
                        text: 'Semua notifikasi telah ditandai dibaca.',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                        customClass: { popup: 'rounded-4 border-0 shadow-lg' }
                    }).then(() => {
                        window.location.reload(); 
                    });
                }
            });
        }
    </script>
</body>
</html>