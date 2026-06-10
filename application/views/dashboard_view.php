<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard - SIPESAT FMIPA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* BASE & TYPOGRAPHY */
        body {
            background-color: #f1f5f9; 
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding-bottom: 110px; 
            overflow-x: hidden;
        }

        /* ========================================================================
            🌌 HEADER PREMIUM (LIVE GRADIENT & GLASS PATTERN)
           ======================================================================== */
        .header-premium {
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #3b82f6);
            background-size: 200% 200%;
            animation: gradientBG 8s ease infinite;
            border-bottom-left-radius: 45px;
            border-bottom-right-radius: 45px;
            padding: 45px 20px 70px 20px;
            color: white;
            text-align: center;
            box-shadow: 0 15px 35px rgba(37, 99, 235, 0.3);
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
            content: ''; position: absolute; width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            top: -50px; left: -50px; border-radius: 50%; pointer-events: none;
        }
        .header-premium::after {
            content: "\F3DD"; font-family: "bootstrap-icons"; position: absolute; right: -20px; top: -10px;
            font-size: 14rem; opacity: 0.04; transform: rotate(-15deg); pointer-events: none;
        }

        /* ========================================================================
            🌟 AVATAR GLOWING EFFECTS
           ======================================================================== */
        .avatar-center {
            width: 105px;
            height: 105px;
            margin: 0 auto 15px auto;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 4px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            animation: glowAvatar 3s infinite alternate;
        }
        .avatar-center img { 
            width: 100%; height: 100%; 
            object-fit: cover; 
            border-radius: 50%; 
        }
        @keyframes glowAvatar {
            0% { box-shadow: 0 0 15px rgba(255, 255, 255, 0.2), 0 0 0 8px rgba(255, 255, 255, 0.05); }
            100% { box-shadow: 0 0 25px rgba(255, 255, 255, 0.5), 0 0 0 15px rgba(255, 255, 255, 0.01); }
        }

        /* ========================================================================
            💎 GLASSMORPHISM STAT CARD
           ======================================================================== */
        .stat-card {
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            border-radius: 24px; 
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06); 
            margin-top: -45px; 
            padding: 25px 20px; 
            position: relative; 
            z-index: 5;
            transition: 0.3s ease;
        }

        .icon-box { 
            width: 55px; height: 55px; 
            border-radius: 18px; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 1.6rem; 
            transition: 0.3s;
        }
        .stat-col:hover .icon-box { transform: scale(1.1) translateY(-3px); }

        .stat-divider { position: relative; }
        .stat-divider::after {
            content: ''; position: absolute; right: 0; top: 15%; height: 70%; width: 1px;
            background: linear-gradient(to bottom, rgba(226,232,240,0), rgba(226,232,240,1), rgba(226,232,240,0));
        }

        .btn-lihat-semua {
            background: rgba(37, 99, 235, 0.1);
            color: var(--bs-primary);
            padding: 5px 12px;
            border-radius: 20px;
            transition: 0.3s;
        }
        .btn-lihat-semua:hover { background: var(--bs-primary); color: white; }

        /* ========================================================================
            📢 NOTIFICATION BANNER
           ======================================================================== */
        .promo-card {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 1px solid #bbf7d0;
            border-radius: 20px;
            transition: 0.3s;
        }
        .promo-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(22, 163, 74, 0.15); }

        /* ========================================================================
            🚀 QUICK ACTION (MENU PINTAS)
           ======================================================================== */
        .quick-action-card {
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
            transition: 0.3s;
            position: relative;
            z-index: 20; 
            touch-action: manipulation;
        }
        .quick-action-card:hover {
            transform: translateY(-5px);
            border-color: #93c5fd;
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.15);
        }
        .quick-icon {
            width: 60px; height: 60px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            margin-right: 15px;
            box-shadow: 0 8px 15px rgba(37, 99, 235, 0.3);
        }

        /* ========================================================================
            🚪 QUICK LOGOUT CAPSULE
           ======================================================================== */
        .btn-quick-logout {
            position: absolute; top: 25px; right: 25px; color: #ffffff;
            font-size: 0.75rem; font-weight: 700; text-decoration: none; transition: 0.3s;
            background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(5px);
            padding: 8px 16px; border-radius: 30px;
            display: flex; align-items: center; gap: 6px; 
            border: 1px solid rgba(255, 255, 255, 0.3); z-index: 10;
        }
        .btn-quick-logout:hover { 
            color: #dc2626; background: #ffffff; border-color: #ffffff; 
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); transform: scale(1.05); 
        }

        /* ========================================================================
            ⏰ BANNER JAM OPERASIONAL
           ======================================================================== */
        .banner-operasional {
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
        }
        .banner-operasional:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(0,0,0,0.08); }
        .border-kiri-buka { border-left: 5px solid #10b981 !important; }
        .border-kiri-tutup { border-left: 5px solid #ef4444 !important; }
        
        .pulse-buka { display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #10b981; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: pulse-green 2s infinite; }
        .pulse-tutup { display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #ef4444; box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); animation: pulse-red 2s infinite; }
        
        @keyframes pulse-green { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }
        @keyframes pulse-red { 0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); } 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }

        .kiosk-upload-box {
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 30px 20px;
            background-color: #f8fafc;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .kiosk-upload-box:hover {
            border-color: #1e3a8a;
            background-color: #eff6ff;
            transform: translateY(-2px);
        }

        /* Panduan & Tutorial Offcanvas CSS */
        .offcanvas-bottom { border-top-left-radius: 28px; border-top-right-radius: 28px; height: 75dvh !important; }
        .timeline { position: relative; padding-left: 30px; margin-top: 15px; }
        .timeline::before { content: ''; position: absolute; left: 11px; top: 0; bottom: 0; width: 3px; background: #e2e8f0; border-radius: 3px; }
        .timeline-item { position: relative; margin-bottom: 15px; }
        .timeline-item::before { position: absolute; left: -27px; top: 5px; width: 15px; height: 15px; background: #3b82f6; border-radius: 50%; box-shadow: 0 0 0 4px #dbeafe; }
        .timeline-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 12px 15px; transition: 0.3s; }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="header-premium">
            
            <button onclick="konfirmasiLogout('<?php echo base_url('auth/logout'); ?>')" class="btn btn-link p-0 text-decoration-none btn-quick-logout animate__animated animate__fadeInDown">
                <i class="bi bi-box-arrow-right fs-6"></i>
                <span>Keluar</span>
            </button>

            <div class="avatar-center animate__animated animate__zoomIn">
                <?php if(isset($foto_profil) && $foto_profil != ''): ?>
                    <img src="<?php echo html_escape($foto_profil); ?>" alt="Profile" referrerpolicy="no-referrer">
                <?php else: ?>
                    <i class="bi bi-person-fill text-white" style="font-size: 4rem;"></i>
                <?php endif; ?>
            </div>

            <div class="animate__animated animate__fadeInUp">
                <?php 
                    $ci =& get_instance();
                    $user_id = $ci->session->userdata('user_id');
                    $user_db = $ci->db->get_where('users', ['id' => $user_id])->row_array();
                    $role = $user_db['role'];

                    if ($role == 'dosen') {
                        $sapaan = "Yth. " . $nama_lengkap . " 👋";
                    } else {
                        $sapaan = "Halo, " . $nama_lengkap . " 👋";
                    }
                ?>
                <h4 class="mb-2 fw-bolder text-white" style="font-size: 1.35rem; line-height: 1.4; text-shadow: 0 2px 4px rgba(0,0,0,0.2);"><?php echo html_escape($sapaan); ?></h4>
                
                <?php 
                    if ($role == 'mahasiswa') {
                        $prodi = !empty($user_db['prodi']) ? strtoupper($user_db['prodi']) : 'PRODI BELUM DISET';
                        $badge_text = "MAHASISWA (" . $prodi . ")";
                        $badge_icon = 'bi-mortarboard-fill';
                    } elseif ($role == 'admin') {
                        $badge_text = 'ADMIN AKADEMIK';
                        $badge_icon = 'bi-shield-lock-fill';
                    } elseif ($role == 'dosen') {
                        $badge_text = 'DOSEN FMIPA';
                        $badge_icon = 'bi-person-workspace';
                    } elseif ($role == 'staff') {
                        $badge_text = 'STAFF AKADEMIK';
                        $badge_icon = 'bi-person-badge-fill';
                    } else {
                        $badge_text = 'SIVITAS AKADEMIKA';
                        $badge_icon = 'bi-check-circle-fill';
                    }
                ?>
                <div class="mt-2">
                    <span class="badge bg-white text-primary rounded-pill px-4 py-2 shadow-sm" style="font-size: 0.75rem; font-weight: 800; letter-spacing: 0.5px; border: 2px solid rgba(255,255,255,0.8);">
                        <i class="bi <?php echo $badge_icon; ?> me-1"></i> <?php echo html_escape($badge_text); ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="container px-3">
            
            <div class="stat-card mb-4 animate__animated animate__fadeInUp">
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h6 class="fw-bolder text-dark mb-0" style="font-size: 1rem;"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Status Dokumen</h6>
                    <a href="<?php echo base_url('riwayat'); ?>" class="btn-lihat-semua text-decoration-none small fw-bold" style="font-size: 0.75rem;">
                        Lihat Semua <i class="bi bi-chevron-right ms-1"></i>
                    </a>
                </div>
                
                <div class="row text-center g-0">
                    <div class="col-4 stat-col stat-divider">
                        <div class="icon-box bg-warning bg-opacity-10 text-warning mx-auto mb-2 shadow-sm"><i class="bi bi-hourglass-split"></i></div>
                        <h4 class="fw-bolder mb-0 text-dark"><?php echo intval($total_menunggu); ?></h4>
                        <small class="text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">MENUNGGU</small>
                    </div>
                    <div class="col-4 stat-col stat-divider">
                        <div class="icon-box bg-info bg-opacity-10 text-info mx-auto mb-2 shadow-sm"><i class="bi bi-arrow-repeat"></i></div>
                        <h4 class="fw-bolder mb-0 text-dark"><?php echo intval($total_diproses); ?></h4>
                        <small class="text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">DIPROSES</small>
                    </div>
                    <div class="col-4 stat-col">
                        <div class="icon-box bg-success bg-opacity-10 text-success mx-auto mb-2 shadow-sm"><i class="bi bi-check-circle-fill"></i></div>
                        <h4 class="fw-bolder mb-0 text-dark"><?php echo intval($total_selesai); ?></h4>
                        <small class="text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">SELESAI</small>
                    </div>
                </div>
            </div>

            <?php 
                date_default_timezone_set('Asia/Jakarta');
                $setting_jam = $ci->db->get('setting_pelayanan')->row_array();
                $jam_sekarang = date('H:i:s');
                $hari_ini = date('N'); 
                
                $hari_aktif_arr = explode(',', $setting_jam['hari_buka']);
                $is_buka = false;
                
                if (in_array($hari_ini, $hari_aktif_arr) && $jam_sekarang >= $setting_jam['jam_buka'] && $jam_sekarang <= $setting_jam['jam_tutup']) {
                    $is_buka = true;
                }
                
                $status_text  = $is_buka ? 'SISTEM BUKA' : 'SISTEM TUTUP';
                $status_color = $is_buka ? 'success' : 'danger';
                $border_class = $is_buka ? 'border-kiri-buka' : 'border-kiri-tutup';
                $pulse_class  = $is_buka ? 'pulse-buka' : 'pulse-tutup';
                $icon_class   = $is_buka ? 'bi-door-open-fill' : 'bi-door-closed-fill';
                
                $hari_map = [1=>'Senin', 2=>'Selasa', 3=>'Rabu', 4=>'Kamis', 5=>'Jumat', 6=>'Sabtu', 7=>'Minggu'];
                $hari_awal = count($hari_aktif_arr) > 0 ? $hari_map[min($hari_aktif_arr)] : '';
                $hari_akhir = count($hari_aktif_arr) > 0 ? $hari_map[max($hari_aktif_arr)] : '';
                $teks_hari = ($hari_awal && $hari_akhir && $hari_awal != $hari_akhir) ? "$hari_awal - $hari_akhir" : "Sesuai Jadwal";
            ?>
            
            <div class="banner-operasional <?= $border_class ?> p-3 mb-4 animate__animated animate__fadeInUp">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center">
                        <i class="bi <?= $icon_class ?> text-<?= $status_color ?> fs-4 me-2"></i>
                        <h6 class="fw-bolder text-dark mb-0" style="font-size: 0.9rem;">Status Layanan</h6>
                    </div>
                    <span class="badge bg-<?= $status_color ?> bg-opacity-10 text-<?= $status_color ?> border border-<?= $status_color ?> rounded-pill px-3 py-1 shadow-sm d-flex align-items-center gap-2" style="font-size: 0.7rem; font-weight: 800;">
                        <span class="<?= $pulse_class ?>"></span> <?= $status_text ?>
                    </span>
                </div>
                
                <div class="d-flex justify-content-between bg-light rounded-3 p-2 border mt-3">
                    <div class="text-center w-50 border-end">
                        <small class="text-muted d-block fw-bold" style="font-size: 0.65rem;"><i class="bi bi-calendar-check me-1"></i>HARI AKTIF</small>
                        <span class="fw-bolder text-dark"><?= html_escape($teks_hari) ?></span>
                    </div>
                    <div class="text-center w-50">
                        <small class="text-muted d-block fw-bold" style="font-size: 0.65rem;"><i class="bi bi-clock-fill me-1"></i>JAM LAYANAN</small>
                        <span class="fw-bolder text-dark font-monospace" style="font-size: 0.85rem;">
                            <?= date('H:i', strtotime($setting_jam['jam_buka'])) ?> - <?= date('H:i', strtotime($setting_jam['jam_tutup'])) ?> WIB
                        </span>
                    </div>
                </div>
            </div>

            <h6 class="fw-bolder text-secondary mb-3 ms-2 opacity-75 animate__animated animate__fadeInUp" style="font-size: 0.8rem; letter-spacing: 1px;">
                <i class="bi bi-lightning-charge-fill me-1 text-warning"></i> PILIHAN METODE PELAYANAN
            </h6>

            <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
                <div class="col-md-6 col-12">
                    <a href="<?php echo base_url('pengajuan'); ?>" class="quick-action-card h-100" style="display: flex;">
                        <div class="quick-icon" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); border:none;">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bolder text-dark mb-1">Buat Permohonan Dokumen</h6>
                            <p class="text-secondary small mb-0 fw-medium">Jalur reguler menggunakan sistem verifikasi biometrik wajah.</p>
                        </div>
                        <i class="bi bi-chevron-right text-muted ms-auto opacity-50 fs-5"></i>
                    </a>
                </div>

                <div class="col-md-6 col-12">
                    <div class="quick-action-card h-100" style="cursor: pointer; display: flex;" data-bs-toggle="modal" data-bs-target="#kioskMandiriModal">
                        <div class="quick-icon" style="background: linear-gradient(135deg, #0f766e, #10b981); box-shadow: 0 8px 15px rgba(16, 185, 129, 0.3);">
                            <i class="bi bi-printer-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bolder text-dark mb-1">Cetak Mandiri Jaringan</h6>
                            <p class="text-secondary small mb-0 fw-medium">Koneksi langsung ke printer tanpa perlu mengisi form panjang.</p>
                        </div>
                        <i class="bi bi-chevron-right text-muted ms-auto opacity-50 fs-5"></i>
                    </div>
                </div>
            </div>

            <div class="card promo-card shadow-sm mb-4 animate__animated animate__fadeInUp">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-circle p-2 shadow-sm me-3 flex-shrink-0">
                            <i class="bi bi-whatsapp text-success fs-3 d-flex"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bolder text-success mb-1" style="font-size: 0.9rem;">Notifikasi WhatsApp Aktif</h6>
                            <p class="mb-2 text-success text-opacity-75 fw-semibold" style="font-size: 0.75rem; line-height: 1.4;">
                                PDF Surat Resmi akan langsung dikirim ke WhatsApp Anda. Pastikan Nomor WA nya Aktif ya
                            </p>
                            
                            <div class="d-flex align-items-center justify-content-between bg-white bg-opacity-75 rounded-pill p-1 ps-3 border border-success border-opacity-25 shadow-sm">
                                <span class="text-dark fw-bolder font-monospace" style="font-size: 0.8rem;">
                                    <?php if(!empty($user_db['no_wa'])): ?>
                                        <i class="bi bi-telephone-outbound-fill text-success me-1"></i> <?php echo html_escape($user_db['no_wa']); ?>
                                    <?php else: ?>
                                        <i class="bi bi-exclamation-circle-fill text-danger me-1"></i> <span class="text-danger">Belum diisi!</span>
                                    <?php endif; ?>
                                </span>
                                <a href="<?php echo base_url('profil/edit'); ?>" class="btn btn-sm btn-success rounded-pill fw-bold shadow-sm" style="font-size: 0.65rem; padding: 4px 12px;">
                                    <i class="bi bi-pencil-square me-1"></i>Cek / Ubah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KIOSK MODAL -->
    <div class="modal fade" id="kioskMandiriModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true" style="z-index: 100050;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg bg-white overflow-hidden">
                <div class="modal-header border-bottom px-4 py-3 text-white" style="background: linear-gradient(135deg, #0f172a, #1e3a8a); border:none;">
                    <h5 class="modal-title fw-bold" style="font-size:10.5pt; letter-spacing:0.5px;"><i class="bi bi-printer-fill text-warning me-2 animate__animated animate__pulse animate__infinite" style="display:inline-block;"></i> Cloud Print Kiosk Mandiri Jaringan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btnCloseModalMandiri"></button>
                </div>
                <form id="formCetakDirect">
                    <div class="modal-body p-4 bg-white">
                        <div class="alert alert-info bg-primary bg-opacity-10 text-primary border-0 small py-2.5 mb-4 rounded-3 d-flex gap-2">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <div style="line-height:1.45; font-size:8.5pt;">Fitur ini digunakan jika Anda telah memiliki berkas dokumen PDF resmi yang tervalidasi and ingin dialirkan langsung menuju baki luaran mesin cetak di Ruang Akademik FMIPA.</div>
                        </div>
                        <div class="mb-2 text-start">
                            <label class="form-label small fw-bold text-secondary text-uppercase" style="font-size:7.5pt; letter-spacing:0.5px;">Pilih Berkas PDF Dokumen:</label>
                            <div class="kiosk-upload-box mb-1" id="kioskTriggerBox">
                                <div id="kiosk-upload-content">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger mb-2 d-inline-block" style="font-size: 2.8rem;"></i>
                                    <h6 class="fw-bold text-dark small mb-1" id="label-kiosk-file">Ketuk untuk unggah dokumen .PDF</h6>
                                    <p class="text-muted mb-0" style="font-size:0.7rem;">Maksimal ukuran file dokumen 5 Megabytes</p>
                                </div>
                            </div>
                            <input type="file" id="file_cetak_mandiri" name="file_cetak_mandiri" class="d-none" accept=".pdf" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light p-3 d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-light border px-4 rounded-pill text-secondary fw-bold shadow-sm" data-bs-dismiss="modal" id="btnBatalDirect" style="font-size:8.5pt;">Batalkan</button>
                        <button type="submit" id="btnSubmitDirect" class="btn btn-sm btn-primary px-4 rounded-pill fw-bold shadow-sm" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); border:none; font-size:8.5pt;">Alirkan Dokumen ke Printer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- VIDEO TUTORIAL MODAL -->
    <div class="modal fade" id="modalTutorial" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark text-white rounded-4 border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-play-circle-fill text-info me-2"></i>Tutorial SIPESAT</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/YOUR_VIDEO_ID" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PANDUAN OFFCANVAS -->
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="panduanOffcanvas">
        <div class="offcanvas-header bg-light border-bottom px-4">
            <h5 class="offcanvas-title fw-bolder text-primary"><i class="bi bi-journal-text me-2"></i>Panduan Pelayanan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body small px-4">
            <div class="timeline">
                <div class="timeline-item"><div class="timeline-card shadow-sm"><h6 class="fw-bold mb-1 text-dark">1. Login ke Sistem</h6><p class="mb-0 text-secondary">Gunakan NPM / NIDN atau opsi cepat GOOGLE SSO.</p></div></div>
                <div class="timeline-item"><div class="timeline-card shadow-sm"><h6 class="fw-bold mb-1 text-dark">2. Pilih Kategori Surat</h6><p class="mb-0 text-secondary">Masuk ke menu pengajuan, lalu pilih jenis surat yang dibutuhkan.</p></div></div>
                <div class="timeline-item"><div class="timeline-card shadow-sm"><h6 class="fw-bold mb-1 text-dark">3. Upload Syarat</h6><p class="mb-0 text-secondary">Isi form dan unggah foto KTM / Selfie Anda untuk proses KYC.</p></div></div>
                <div class="timeline-item"><div class="timeline-card shadow-sm"><h6 class="fw-bold mb-1 text-success">4. Selesai! 🎉</h6><p class="mb-0 text-secondary">Tunggu verifikasi, PDF surat resmi akan dikirim otomatis ke WhatsApp Anda.</p></div></div>
            </div>
            <button type="button" class="btn btn-primary w-100 mt-4 fw-bold py-3 shadow-sm" style="border-radius: 16px;" data-bs-dismiss="offcanvas">SAYA MENGERTI</button>
        </div>
    </div>

    <!-- LOAD GLOBAL NAV BAWAH + MIRA AI INTERACTIVE SCRIPT -->
    <?php $this->load->view('nav_bawah'); ?>
</body>
</html>