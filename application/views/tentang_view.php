<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Tentang Aplikasi - SIPESAT FMIPA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body { 
            background-color: #f1f5f9; 
            padding-bottom: 110px; 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            overflow-x: hidden;
        }

        /* ========================================================================
            🌌 HEADER PREMIUM ANIMATED
           ======================================================================== */
        .header-premium {
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #3b82f6);
            background-size: 200% 200%;
            animation: gradientBG 8s ease infinite;
            color: white;
            padding: 30px 20px 60px 20px; 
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
            content: "\F4D7"; font-family: "bootstrap-icons"; position: absolute; right: -10px; top: -10px;
            font-size: 10rem; opacity: 0.05; transform: rotate(-15deg); pointer-events: none;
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
            🚀 APP CARD (HERO SECTION)
           ======================================================================== */
        .app-card { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 24px; 
            padding: 35px 20px; 
            text-align: center; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.06); 
            margin-top: -40px; 
            position: relative;
            z-index: 5;
        }
        .app-icon-wrapper {
            width: 80px; height: 80px; 
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(37, 99, 235, 0.2)); 
            border: 2px solid rgba(59, 130, 246, 0.3);
            border-radius: 22px; 
            display: flex; align-items: center; justify-content: center; 
            margin: 0 auto 20px; 
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.15);
            animation: float-icon 3s ease-in-out infinite;
        }
        .app-icon { font-size: 2.8rem; color: var(--bs-primary); }
        
        .version-tag { 
            font-family: 'Courier New', Courier, monospace; 
            background: linear-gradient(135deg, #0f172a, #1e3a8a); 
            color: #34d399; 
            padding: 6px 20px; 
            border-radius: 20px; 
            font-size: 0.75rem; 
            font-weight: 800; 
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
            animation: pulse-border 2s infinite;
        }

        /* ========================================================================
            📋 SECTION & FEATURE CARDS
           ======================================================================== */
        .section-title { 
            font-size: 0.8rem; 
            font-weight: 800; 
            color: #475569; 
            letter-spacing: 1px; 
            margin-bottom: 15px; 
            margin-top: 30px; 
            text-transform: uppercase; 
            padding-left: 12px;
            border-left: 4px solid var(--bs-primary);
        }
        
        .feature-card { 
            background: #ffffff; 
            border-radius: 18px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
            padding: 16px 20px; 
            margin-bottom: 12px; 
            display: flex; 
            align-items: flex-start;
            border: 1px solid rgba(255,255,255,0.8);
            transition: 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.1);
            border-color: rgba(37, 99, 235, 0.2);
        }

        .icon-box {
            width: 40px; height: 40px; 
            border-radius: 12px; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 1.2rem; 
            margin-right: 15px; 
            flex-shrink: 0;
        }

        /* Teks Gradient Developer */
        .text-gradient {
            background: linear-gradient(135deg, #2563eb, #db2777);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
        }

        /* KEYFRAMES */
        @keyframes float-icon { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        @keyframes pulse-border { 0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.4); } 70% { box-shadow: 0 0 0 6px rgba(52, 211, 153, 0); } 100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); } }
    </style>
</head>
<body>

    <div class="header-premium animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center position-relative" style="z-index: 2;">
            <a href="<?php echo base_url('profil'); ?>" class="btn-back">
                <i class="bi bi-arrow-left-short"></i>
            </a>
            <div>
                <h4 class="mb-0 fw-bolder" style="text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Tentang Aplikasi</h4>
                <span class="opacity-75 small fw-semibold" style="letter-spacing: 0.5px;">Spesifikasi & Kapabilitas SIPESAT v2.0</span>
            </div>
        </div>
    </div>

    <div class="container px-3">
        
        <div class="app-card mb-4 animate__animated animate__zoomIn">
            <div class="app-icon-wrapper">
                <i class="bi bi-rocket-takeoff-fill app-icon"></i>
            </div>
            <h4 class="fw-bolder text-dark mb-1" style="letter-spacing: 0.5px;">SIPESAT ENTERPRISE</h4>
            <p class="text-secondary small fw-medium mb-4">Sistem Informasi Pelayanan Surat Akademik Terpadu</p>
            <span class="version-tag"><i class="bi bi-cpu-fill me-1"></i> Versi 2.0.0 - Stable Production</span>
        </div>

        <div class="section-title animate__animated animate__fadeInUp border-primary">Arsitektur & Kapabilitas Sistem</div>
        
        <div class="feature-card animate__animated animate__fadeInUp">
            <div class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-robot"></i>
            </div>
            <div>
                <h6 class="fw-bolder mb-1 text-dark" style="font-size: 0.9rem;">SMART MIPA AI (RAG Engine)</h6>
                <p class="text-secondary small fw-medium mb-0" style="line-height: 1.4;">Asisten virtual kognitif 24/7 berbasis basis pengetahuan lokal fakultas untuk merespons kendala and regulasi secara instan.</p>
            </div>
        </div>

        <div class="feature-card animate__animated animate__fadeInUp">
            <div class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div>
                <h6 class="fw-bolder mb-1 text-dark" style="font-size: 0.9rem;">Biometrik Face Recognition KYC</h6>
                <p class="text-secondary small fw-medium mb-0" style="line-height: 1.4;">Sistem liveness verification anti-spoofing menggunakan kamera perangkat untuk validasi identitas pengaju secara riil.</p>
            </div>
        </div>
        
        <div class="feature-card animate__animated animate__fadeInUp">
            <div class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-qr-code-scan"></i>
            </div>
            <div>
                <h6 class="fw-bolder mb-1 text-dark" style="font-size: 0.9rem;">Stasiun Kiosk & Drive-Thru Loket</h6>
                <p class="text-secondary small fw-medium mb-0" style="line-height: 1.4;">Integrasi biner hardware laser pemindai USB loket dengan transmisi port printer raw socket 9100 untuk cetak tanpa antre.</p>
            </div>
        </div>

        <div class="feature-card animate__animated animate__fadeInUp">
            <div class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-magic"></i>
            </div>
            <div>
                <h6 class="fw-bolder mb-1 text-dark" style="font-size: 0.9rem;">Siber Wizard Form Builder</h6>
                <p class="text-secondary small fw-medium mb-0" style="line-height: 1.4;">Generator form kustom berbasis pemisah string koma untuk suplai otomatis tag data variabel lembar kerja Microsoft Word.</p>
            </div>
        </div>

        <div class="feature-card animate__animated animate__fadeInUp">
            <div class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-whatsapp"></i>
            </div>
            <div>
                <h6 class="fw-bolder mb-1 text-dark" style="font-size: 0.9rem;">Fonnte WA Gateway Routing</h6>
                <p class="text-secondary small fw-medium mb-0" style="line-height: 1.4;">Pipa otomatis pengirim rekap berkas PDF hasil finalisasi langsung menuju nomor WhatsApp personal mahasiswa.</p>
            </div>
        </div>

        <div class="feature-card animate__animated animate__fadeInUp">
            <div class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-file-earmark-bar-graph"></i>
            </div>
            <div>
                <h6 class="fw-bolder mb-1 text-dark" style="font-size: 0.9rem;">Borang Laporan Akreditasi Satu Klik</h6>
                <p class="text-secondary small fw-medium mb-0" style="line-height: 1.4;">Mesin penarik rekapitulasi data demografi, durasi performa TU, and grafik statistik untuk instan borang akreditasi prodi.</p>
            </div>
        </div>

        <div class="text-center mt-5 mb-3 animate__animated animate__fadeIn" style="animation-delay: 1.0s;">
            <h6 class="fw-bolder text-dark mb-1" style="font-size: 0.85rem; letter-spacing: 0.5px;">© <?php echo date("Y"); ?> FMIPA Universitas Garut</h6>
            <p class="text-secondary mb-0 fw-medium" style="font-size: 0.75rem;">System Security Architecture by <span class="text-gradient">YuHaSa-Dev</span></p>
        </div>
        
    </div>

    <?php $this->load->view('nav_bawah'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>