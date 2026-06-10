<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Ubah Password - SIPESAT FMIPA</title>
    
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
            🌟 MINI AVATAR (SESSION DATA)
           ======================================================================== */
        .mini-avatar {
            width: 50px; height: 50px; border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.8);
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .avatar-placeholder {
            width: 50px; height: 50px; border-radius: 50%;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.8);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: white;
        }

        /* ========================================================================
            💎 GLASSMORPHISM FORM CARD
           ======================================================================== */
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
            margin-top: -40px; 
            position: relative;
            z-index: 5;
            padding: 30px 20px;
        }

        /* INPUT STYLING DENGAN MATA (EYE TOGGLE) */
        .form-label { font-size: 0.75rem; font-weight: 800; color: #475569; letter-spacing: 0.5px; margin-bottom: 8px; }
        
        .input-group { border-radius: 15px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.02); }
        .form-control {
            border: 2px solid #e2e8f0;
            padding: 12px 18px;
            background-color: #f8fafc;
            font-weight: 600;
            color: #334155;
            transition: 0.3s ease;
        }
        .input-group:focus-within .form-control,
        .input-group:focus-within .input-group-text {
            border-color: var(--bs-primary);
            background-color: #ffffff;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        /* TOGGLE MATA (PASSWORD) */
        .toggle-pw-btn {
            cursor: pointer;
            background-color: #f8fafc;
            border: 2px solid #e2e8f0;
            transition: 0.3s ease;
        }
        .toggle-pw-btn:hover i { color: var(--bs-primary) !important; }
        
        /* TOMBOL LUPA PASSWORD GOYANG (WIGGLE) */
        .btn-lupa {
            font-size: 0.75rem;
            color: #ef4444;
            text-decoration: none;
            font-weight: 800;
            background: #fef2f2;
            padding: 5px 12px;
            border-radius: 20px;
            border: 1px solid #fecaca;
            transition: 0.3s;
            display: inline-block;
            animation: wiggling 2.5s infinite; 
        }
        .btn-lupa:hover { background: #ef4444; color: white; animation: none; transform: scale(1.05); }

        @keyframes wiggling {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(0deg); }
            10% { transform: rotate(-5deg); }
            20% { transform: rotate(5deg); }
            30% { transform: rotate(-5deg); }
            40% { transform: rotate(5deg); }
            50% { transform: rotate(0deg); }
        }

        /* BUTTON SUBMIT PREMIUM */
        .btn-simpan { 
            background: linear-gradient(135deg, #1e3a8a, #3b82f6); 
            color: white; 
            border-radius: 16px; 
            font-weight: 800; 
            letter-spacing: 1px; 
            border: none; 
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }
        .btn-simpan:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(37, 99, 235, 0.4); color: white; }
    </style>
</head>
<body>

    <div class="header-premium animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center">
                <a href="<?php echo base_url('profil'); ?>" class="btn-back">
                    <i class="bi bi-arrow-left-short"></i>
                </a>
                <div>
                    <h4 class="mb-0 fw-bolder" style="text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Ubah Password</h4>
                    <span class="opacity-75 small fw-semibold" style="letter-spacing: 0.5px;">Ganti kata sandi lokal Anda</span>
                </div>
            </div>
            
            <?php $sess_foto = $this->session->userdata('foto_profil'); ?>
            <div>
                <?php if(!empty($sess_foto)): ?>
                    <img src="<?php echo html_escape($sess_foto); ?>" alt="Profil" class="mini-avatar" referrerpolicy="no-referrer">
                <?php else: ?>
                    <div class="avatar-placeholder"><i class="bi bi-person-fill"></i></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container px-3">
        <form action="<?php echo base_url('profil/proses_ubah_password'); ?>" method="POST">
            
            <div class="form-card animate__animated animate__fadeInUp">
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <label class="form-label mb-0">PASSWORD SAAT INI</label>
                        
                        <?php 
                            // 🔥 FIX SECURITY LAYER: Bersihkan strings data session mhs/dosen dari bahaya siber
                            $nama_wa = html_escape($this->session->userdata('nama_lengkap'));
                            $npm_wa = !empty($this->session->userdata('npm')) ? html_escape($this->session->userdata('npm')) : html_escape($this->session->userdata('username'));
                            
                            $pesan_wa = "[SIPESAT-UbahPassword] Assalamualaikum Pa Yuda, Saya dengan:\nNama : $nama_wa\nNPM : $npm_wa\n\nLupa Password lama saya, izin minta bantuannya untuk reset. Terimakasih.";
                            $link_wa = "https://wa.me/6282277773637?text=" . rawurlencode($pesan_wa);
                        ?>
                        <a href="<?= $link_wa ?>" target="_blank" class="btn-lupa shadow-sm">
                            <i class="bi bi-question-circle-fill me-1"></i> Lupa Password lama?
                        </a>
                    </div>
                    
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 border-2"><i class="bi bi-unlock-fill text-secondary"></i></span>
                        <input type="password" name="password_lama" class="form-control border-start-0 border-end-0 ps-0" placeholder="Masukkan password lama Anda" required style="border-radius: 0;">
                        <span class="input-group-text border-start-0 border-2 toggle-pw-btn">
                            <i class="bi bi-eye-slash-fill text-muted"></i>
                        </span>
                    </div>
                </div>

                <hr class="my-4 border-secondary opacity-25">

                <div class="mb-4">
                    <label class="form-label text-primary">PASSWORD BARU</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 border-2"><i class="bi bi-key-fill text-primary"></i></span>
                        <input type="password" name="password_baru" class="form-control border-start-0 border-end-0 ps-0" placeholder="Minimal 6 karakter" required minlength="6" style="border-radius: 0;">
                        <span class="input-group-text bg-white border-start-0 border-2 toggle-pw-btn">
                            <i class="bi bi-eye-slash-fill text-muted"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label text-success">KONFIRMASI PASSWORD BARU</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 border-2"><i class="bi bi-shield-lock-fill text-success"></i></span>
                        <input type="password" name="konfirmasi_password" class="form-control border-start-0 border-end-0 ps-0" placeholder="Ulangi password baru Anda" required minlength="6" style="border-radius: 0;">
                        <span class="input-group-text bg-white border-start-0 border-2 toggle-pw-btn">
                            <i class="bi bi-eye-slash-fill text-muted"></i>
                        </span>
                    </div>
                </div>

            </div>

            <div class="mt-4 mb-5 px-1 animate__animated animate__fadeInUp animate__delay-1s">
                <button type="submit" class="btn btn-simpan w-100 py-3 fs-5 shadow">
                    <i class="bi bi-check2-circle me-2"></i> UPDATE PASSWORD
                </button>
            </div>
            
        </form>
    </div>

    <?php $this->load->view('nav_bawah'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const toggleBtns = document.querySelectorAll('.toggle-pw-btn');
            
            toggleBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('input');
                    const icon = this.querySelector('i');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bi-eye-slash-fill', 'text-muted');
                        icon.classList.add('bi-eye-fill', 'text-primary'); 
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bi-eye-fill', 'text-primary');
                        icon.classList.add('bi-eye-slash-fill', 'text-muted'); 
                    }
                });
            });
        });
    </script>

    <?php if($this->session->flashdata('notif_gagal')): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: 'Gagal! ❌',
                    // 🔥 FIX SECURITY PROTECTION: Amankan text strings alert dengan filter html_escape bray
                    text: '<?php echo html_escape($this->session->flashdata('notif_gagal')); ?>',
                    icon: 'error',
                    confirmButtonColor: '#ea4335',
                    customClass: { popup: 'rounded-4 border-0 shadow-lg' }
                });
            });
        </script>
    <?php endif; ?>

</body>
</html>