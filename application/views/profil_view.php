<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Profil - SIPESAT FMIPA</title>
    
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
            🌌 HEADER PREMIUM (LIVE GRADIENT & GLASS PATTERN)
           ======================================================================== */
        .profil-header { 
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #3b82f6);
            background-size: 200% 200%;
            animation: gradientBG 8s ease infinite;
            padding: 50px 20px 40px; 
            text-align: center; 
            border-bottom-left-radius: 40px; 
            border-bottom-right-radius: 40px; 
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3); 
            color: white; 
            position: relative; 
            overflow: hidden;
            z-index: 1;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Watermark Background Profil */
        .profil-header::before {
            content: ''; position: absolute; width: 250px; height: 250px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            top: -40px; right: -40px; border-radius: 50%; pointer-events: none;
        }
        .profil-header::after {
            content: "\F4D7"; font-family: "bootstrap-icons"; position: absolute; right: -20px; top: -10px;
            font-size: 12rem; opacity: 0.05; transform: rotate(-15deg); pointer-events: none;
        }

        /* ========================================================================
            🌟 AVATAR GLOWING EFFECTS
           ======================================================================== */
        .avatar-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
            z-index: 2;
        }
        .avatar-lg { 
            width: 110px; 
            height: 110px; 
            border-radius: 50%; 
            border: 4px solid rgba(255, 255, 255, 0.85); 
            object-fit: cover; 
            background: rgba(255,255,255,0.1);
            animation: glowAvatar 3s infinite alternate;
        }
        @keyframes glowAvatar {
            0% { box-shadow: 0 0 15px rgba(255, 255, 255, 0.2), 0 0 0 8px rgba(255, 255, 255, 0.05); }
            100% { box-shadow: 0 0 25px rgba(255, 255, 255, 0.5), 0 0 0 15px rgba(255, 255, 255, 0.01); }
        }
        
        /* Teks Profil Putih Mutlak */
        .profil-header h4 { color: #ffffff !important; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .profil-header .text-muted { color: rgba(255,255,255,0.8) !important; font-weight: 500; letter-spacing: 0.5px; }
        .role-badge { 
            background: rgba(255,255,255,0.15) !important; 
            border: 1px solid rgba(255,255,255,0.4) !important; 
            color: #ffffff !important;
            backdrop-filter: blur(5px);
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* ========================================================================
            💎 GLASSMORPHISM MENU LIST
           ======================================================================== */
        .menu-list { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            border-radius: 20px; 
            overflow: hidden; 
            box-shadow: 0 8px 20px rgba(0,0,0,0.04); 
            border: 1px solid rgba(255,255,255,0.8);
        }
        .menu-item { 
            display: flex; align-items: center; justify-content: space-between; 
            padding: 18px 22px; color: #334155; text-decoration: none; 
            border-bottom: 1px solid #f1f5f9; transition: 0.3s ease; 
        }
        .menu-item:hover { 
            background: #f8fafc; 
            transform: translateX(6px); 
            color: var(--bs-primary);
        }
        .menu-item:last-child { border-bottom: none; }
        
        .menu-icon { 
            width: 40px; height: 40px; border-radius: 12px; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 1.2rem; margin-right: 15px; transition: 0.3s;
        }
        .menu-item:hover .menu-icon { transform: scale(1.1) rotate(5deg); }

        /* ========================================================================
            🚪 LOGOUT BUTTON PREMIUM
           ======================================================================== */
        .btn-logout { 
            background: linear-gradient(135deg, #fee2e2, #fecaca); 
            color: #dc2626; 
            border: 1px solid #fca5a5; 
            border-radius: 20px; 
            padding: 18px; 
            width: 100%; 
            font-weight: 800; 
            font-size: 1.05rem; 
            transition: 0.3s; 
            box-shadow: 0 6px 15px rgba(220, 38, 38, 0.1);
        }
        .btn-logout:hover { 
            background: linear-gradient(135deg, #ef4444, #dc2626); 
            color: #ffffff; 
            border-color: #dc2626;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(220, 38, 38, 0.3);
        }
    </style>
</head>
<body>

    <div class="profil-header animate__animated animate__fadeInDown">
        <div class="avatar-wrapper">
            <?php if(isset($foto_profil) && $foto_profil != ''): ?>
                <img src="<?php echo html_escape($foto_profil); ?>" alt="Profil" class="avatar-lg" referrerpolicy="no-referrer">
            <?php else: ?>
                <div class="avatar-lg mx-auto d-flex align-items-center justify-content-center text-white" style="font-size: 3.5rem;">
                    <i class="bi bi-person-fill"></i>
                </div>
            <?php endif; ?>
        </div>
        
        <h4 class="fw-bolder mb-1 animate__animated animate__fadeInUp"><?php echo html_escape($nama_lengkap); ?></h4>
        <p class="text-muted small mb-3 animate__animated animate__fadeInUp animate__delay-1s"><?php echo html_escape($email); ?></p>
        
        <div class="animate__animated animate__zoomIn animate__delay-1s">
            <span class="badge role-badge rounded-pill px-4 py-2 shadow-sm">
                <i class="bi bi-shield-check me-1"></i> <?php echo html_escape($role); ?>
            </span>
        </div>
    </div>

    <div class="container px-3 py-4">
        
        <h6 class="fw-bolder text-secondary mb-3 ms-2 opacity-75 animate__animated animate__fadeInUp animate__delay-1s" style="font-size: 0.8rem; letter-spacing: 1px;">
            <i class="bi bi-gear-fill me-1"></i> PENGATURAN AKUN
        </h6>
        
        <div class="menu-list mb-4 animate__animated animate__fadeInUp animate__delay-1s">
            <a href="<?php echo base_url('profil/edit'); ?>" class="menu-item">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-primary bg-opacity-10 text-primary shadow-sm"><i class="bi bi-person-lines-fill"></i></div>
                    <span class="fw-bold">Edit Profil</span>
                </div>
                <i class="bi bi-chevron-right text-muted opacity-50"></i>
            </a>
            
            <a href="<?php echo base_url('profil/ubah_password'); ?>" class="menu-item">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-warning bg-opacity-10 text-warning shadow-sm"><i class="bi bi-key-fill"></i></div>
                    <span class="fw-bold">Keamanan & Password</span>
                </div>
                <i class="bi bi-chevron-right text-muted opacity-50"></i>
            </a>
        </div>

        <h6 class="fw-bolder text-secondary mb-3 ms-2 opacity-75 animate__animated animate__fadeInUp animate__delay-2s" style="font-size: 0.8rem; letter-spacing: 1px;">
            <i class="bi bi-info-circle-fill me-1"></i> BANTUAN & LAINNYA
        </h6>
        
        <div class="menu-list mb-5 animate__animated animate__fadeInUp animate__delay-2s">
            <a href="<?php echo base_url('profil/bantuan'); ?>" class="menu-item">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-success bg-opacity-10 text-success shadow-sm"><i class="bi bi-whatsapp"></i></div>
                    <span class="fw-bold">Hubungi Admin FMIPA</span>
                </div>
                <i class="bi bi-chevron-right text-muted opacity-50"></i>
            </a>
            
            <a href="<?php echo base_url('profil/tentang'); ?>" class="menu-item">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-info bg-opacity-10 text-info shadow-sm"><i class="bi bi-rocket-takeoff-fill"></i></div>
                    <span class="fw-bold">Tentang SIPESAT</span>
                </div>
                <i class="bi bi-chevron-right text-muted opacity-50"></i>
            </a>
        </div>

        <div class="animate__animated animate__fadeInUp animate__delay-3s px-2">
            <button onclick="konfirmasiLogout('<?php echo base_url('auth/logout'); ?>')" class="btn-logout">
                <i class="bi bi-box-arrow-right fs-5 me-2 align-middle"></i> <span class="align-middle">Keluar dari SIPESAT</span>
            </button>
        </div>

    </div>

    <?php $this->load->view('nav_bawah'); ?>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <?php if($this->session->flashdata('notif_sukses')): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: 'Berhasil! 🎉',
                    // 🔥 FIX SECURITY LAYER: Amankan parameter strings flashdata dengan html_escape
                    text: '<?php echo html_escape($this->session->flashdata('notif_sukses')); ?>',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 2000,
                    customClass: { popup: 'rounded-4 border-0 shadow-lg' }
                });
            });
        </script>
    <?php endif; ?>

</body>
</html>