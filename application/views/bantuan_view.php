<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Bantuan Admin - SIPESAT FMIPA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        /* TEMA CYBERPUNK / HIGH-TECH DARK MODE */
        body { 
            background-color: #0b1120; 
            background-image: 
                linear-gradient(rgba(59, 130, 246, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.08) 1px, transparent 1px);
            background-size: 25px 25px;
            padding-bottom: 110px; 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            color: white; 
            overflow-x: hidden;
        }

        .header-premium { 
            background: transparent; 
            padding: 30px 20px 10px; 
            position: relative;
            z-index: 10;
        }
        
        .btn-back { 
            color: white; 
            font-size: 2rem; 
            text-decoration: none; 
            margin-right: 15px; 
            transition: 0.3s;
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.8);
        }
        .btn-back:hover { transform: translateX(-5px); color: #60a5fa; }
        
        /* ========================================================================
            💻 FLEXING CARD DEWA (SPINNING NEON BORDER)
           ======================================================================== */
        .hacker-card-wrapper {
            position: relative;
            border-radius: 25px;
            padding: 2px; /* Ruang buat border neon muter */
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5), 0 0 20px rgba(37, 99, 235, 0.2);
        }
        
        /* Efek Cahaya Muter di Belakang */
        .hacker-card-wrapper::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%; width: 200%; height: 200%;
            background: conic-gradient(transparent, transparent, transparent, #3b82f6, #60a5fa, #3b82f6, transparent);
            animation: putar-neon 4s linear infinite;
            z-index: 1;
        }

        .hacker-card {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 23px; /* Lebih kecil 2px dari wrapper */
            padding: 40px 20px 30px; 
            text-align: center;
            position: relative; 
            z-index: 2; /* Di atas cahaya muter */
        }
        
        /* ========================================================================
            👑 AVATAR SULTAN (FLOATING & GLOWING)
           ======================================================================== */
        .avatar-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
            animation: float-avatar 4s ease-in-out infinite;
        }
        .avatar-glow {
            width: 120px; height: 120px; border-radius: 50%; 
            border: 4px solid #fbbf24; /* Emas */
            box-shadow: 0 0 25px rgba(245, 158, 11, 0.5), inset 0 0 15px rgba(245, 158, 11, 0.3); 
            object-fit: cover; 
            background: #ffffff; 
            padding: 3px;
        }
        
        /* ========================================================================
            👑 BADGE ELITE GOLD
           ======================================================================== */
        .badge-elite {
            background: linear-gradient(135deg, #d97706, #fcd34d, #d97706); 
            background-size: 200% auto;
            color: #451a03;
            font-weight: 900; 
            font-size: 0.75rem; 
            padding: 6px 20px; 
            border-radius: 30px;
            letter-spacing: 2px; 
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
            animation: gold-shine 3s linear infinite;
        }

        /* ========================================================================
            💬 TOMBOL WHATSAPP PULSE
           ======================================================================== */
        .btn-wa {
            background: linear-gradient(135deg, #10b981, #047857); 
            color: white; 
            border: 1px solid #34d399;
            border-radius: 16px; 
            padding: 16px; 
            font-weight: 800; 
            font-size: 1.05rem; 
            width: 100%;
            transition: 0.3s; 
            animation: pulse-green 2s infinite; 
            display: block; 
            text-decoration: none; 
            text-align: center;
            letter-spacing: 0.5px;
        }
        .btn-wa:hover { transform: translateY(-3px) scale(1.02); color: white; }
        
        /* TOMBOL SOSMED */
        .social-btn {
            background: rgba(255,255,255,0.05); 
            border: 1px solid rgba(255,255,255,0.1); 
            color: rgba(255,255,255,0.8);
            border-radius: 12px; 
            padding: 12px; 
            flex: 1; 
            text-align: center; 
            text-decoration: none; 
            transition: 0.3s;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .social-btn:hover { background: rgba(59, 130, 246, 0.1); color: #60a5fa; border-color: #3b82f6; box-shadow: 0 0 15px rgba(59, 130, 246, 0.3); }

        /* ANIMASI-ANIMASI DEWA */
        @keyframes putar-neon { 100% { transform: rotate(360deg); } }
        @keyframes float-avatar { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes gold-shine { to { background-position: 200% center; } }
        @keyframes pulse-green { 
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6); } 
            70% { box-shadow: 0 0 0 15px rgba(16, 185, 129, 0); } 
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } 
        }
    </style>
</head>
<body>

    <div class="header-premium animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center">
            <a href="<?php echo base_url('profil'); ?>" class="btn-back"><i class="bi bi-arrow-left-short"></i></a>
            <div>
                <h4 class="mb-0 fw-bolder text-white" style="text-shadow: 0 2px 5px rgba(59,130,246,0.5);">Pusat Bantuan</h4>
                <small class="text-info fw-semibold" style="letter-spacing: 0.5px;">Hubungi IT Support & Sistem Analis</small>
            </div>
        </div>
    </div>

    <div class="container px-4 py-4 animate__animated animate__zoomIn">
        
        <div class="hacker-card-wrapper">
            <div class="hacker-card">
                
                <div class="avatar-wrapper">
                    <img src="https://cdn-icons-png.flaticon.com/512/6062/6062646.png" alt="Programmer" class="avatar-glow">
                </div>
                
                <div class="mb-3">
                    <span class="badge-elite">LEAD DEVELOPER</span>
                </div>
                
                <h4 class="fw-bolder text-white mb-1" style="letter-spacing: 0.5px; text-shadow: 0 0 10px rgba(255,255,255,0.2);">Yuda Hanifan Sabil, S.Kom.</h4>
                <p class="text-info small mb-3 fw-bold"><i class="bi bi-cpu-fill me-1"></i> Staff IT FMIPA UNIGA</p>
                
                <div class="d-flex justify-content-center align-items-center gap-2 mb-4 opacity-75 small fw-medium px-2">
                    <i class="bi bi-mortarboard-fill text-warning"></i> <span>Lulusan S1 Sistem Informasi - UNIVERSITAS KOMPUTER INDONESIA</span>
                </div>

                <hr class="border-secondary opacity-25 mb-4">

                <?php
                    // 🔥 FIX SINKRONISASI INDEX & SANITASI DATA: Amankan data session dari crash bray
                    $nama = isset($user['nama_lengkap']) ? html_escape($user['nama_lengkap']) : 'Mahasiswa FMIPA';
                    $npm = (!empty($user['username'])) ? html_escape($user['username']) : '-';
                    
                    $teks = "Assalamu'alaikum.%0A%0APa Yuda,%0A%0APerkenalkan, saya dengan:%0A*Nama :* {$nama}%0A*NPM/NIDN :* {$npm}%0A%0ASaya memerlukan bantuan atau mengalami kendala pada sistem SIPESAT terkait: %0A_[...Tuliskan detail kendala Anda di sini...]_ %0A%0ATerima kasih.";
                    $link_wa = "https://wa.me/6282277773637?text=" . $teks;
                ?>

                <a href="<?php echo $link_wa; ?>" target="_blank" class="btn-wa mb-3">
                    <i class="bi bi-whatsapp me-2 fs-5 align-middle"></i> <span class="align-middle">Chat via WhatsApp</span>
                </a>

                <div class="d-flex gap-2 mt-4">
                    <a href="https://instagram.com/yudahanifan25" target="_blank" class="social-btn shadow-sm">
                        <i class="bi bi-instagram me-1 text-danger"></i> Instagram
                    </a>
                    <a href="https://smart.fmipauniga.ac.id" target="_blank" class="social-btn shadow-sm">
                        <i class="bi bi-globe me-1 text-primary"></i> Smart FMIPA
                    </a>
                </div>
                
            </div>
        </div>

    </div>

    <?php $this->load->view('nav_bawah'); ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>