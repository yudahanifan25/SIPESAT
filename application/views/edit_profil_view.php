<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Edit Profil - SIPESAT FMIPA</title>
    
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

        /* SECTION TITLE ELEGAN */
        .form-section-title {
            font-size: 0.8rem;
            font-weight: 800;
            color: #475569;
            letter-spacing: 1px;
            margin-bottom: 20px;
            margin-top: 10px;
            padding-left: 12px;
            border-left: 4px solid var(--bs-primary);
            text-transform: uppercase;
        }

        /* INPUT STYLING */
        .form-label { font-size: 0.75rem; font-weight: 700; color: #64748b; letter-spacing: 0.5px; margin-bottom: 8px; }
        .form-control, .form-select {
            border-radius: 15px;
            border: 2px solid #e2e8f0;
            padding: 12px 18px;
            background-color: #f8fafc;
            font-weight: 600;
            color: #334155;
            transition: 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .form-control:read-only { background-color: #f1f5f9; color: #94a3b8; cursor: not-allowed; }

        /* BUTTON SUBMIT PREMIUM */
        .btn-premium { 
            background: linear-gradient(135deg, #1e3a8a, #3b82f6); 
            color: white; 
            border-radius: 16px; 
            font-weight: 800; 
            letter-spacing: 1px; 
            border: none; 
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }
        .btn-premium:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(37, 99, 235, 0.4); color: white; }
    </style>
</head>
<body>

    <?php $this->load->view('admin_sidebar'); ?>

    <div class="main-content">
        <div class="header-premium align-items-center justify-content-between position-relative animate__animated animate__fadeInDown">
            <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
                <div class="d-flex align-items-center">
                    <a href="<?php echo base_url('profil'); ?>" class="btn-back">
                        <i class="bi bi-arrow-left-short"></i>
                    </a>
                    <div>
                        <h4 class="mb-0 fw-bolder" style="text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Edit Profil</h4>
                        <span class="opacity-75 small fw-semibold" style="letter-spacing: 0.5px;">Perbarui data identitas Anda</span>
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
            <form action="<?php echo base_url('profil/update_profil'); ?>" method="POST">
                
                <div class="form-card animate__animated animate__fadeInUp">
                    
                    <?php $role = $this->session->userdata('role'); ?>

                    <div class="form-section-title mt-0">DATA PRIBADI & AKADEMIK</div>
                    
                    <div class="mb-3">
                        <label class="form-label">NAMA LENGKAP <?php echo ($role == 'dosen') ? '<span class="text-primary">(Beserta Gelar)</span>' : ''; ?></label>
                        <input type="text" name="nama_lengkap" class="form-control shadow-sm" value="<?php echo html_escape($user['nama_lengkap']); ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">EMAIL <span class="text-primary fw-normal">(Akun SSO / Pemulihan)</span></label>
                        <div class="input-group shadow-sm" style="border-radius: 15px; overflow:hidden;">
                            <span class="input-group-text bg-white border-end-0 text-danger border-2"><i class="bi bi-google"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0 fw-bold text-dark" value="<?php echo html_escape($user['email']); ?>" placeholder="Contoh: nama@uniga.ac.id" required>
                        </div>
                        <small class="text-muted fw-semibold d-block mt-1" style="font-size: 0.65rem;"><i class="bi bi-info-circle-fill me-1 text-primary"></i>Pastikan email aktif untuk keperluan login SSO dan pemulihan akun.</small>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-<?php echo ($role == 'mahasiswa') ? '6' : '12'; ?>">
                            <?php 
                                // LOGIKA LABEL ASLI DIKALIBRASI SINKRON
                                if ($role == 'dosen') {
                                    $label_id = 'NIDN / NIP';
                                    $placeholder = 'Masukkan NIDN...';
                                    // 🔥 FIX SECURITY CONFIG: Tambahkan readonly required ganda biar dosen gak bisa memalsukan NIDN
                                    $readonly = 'readonly required';
                                    $bg = 'bg-light';
                                } elseif ($role == 'mahasiswa') {
                                    $label_id = 'NPM';
                                    $placeholder = 'Contoh: 240411...';
                                    $readonly = 'readonly';
                                    $bg = 'bg-light';
                                } else {
                                    $label_id = 'USERNAME AKTIF';
                                    $placeholder = '';
                                    $readonly = 'readonly';
                                    $bg = 'bg-light';
                                }
                                
                                $nilai_identitas = !empty($user['npm']) ? $user['npm'] : $user['username'];
                            ?>
                            <label class="form-label"><?php echo $label_id; ?></label>
                            <input type="text" name="npm" class="form-control shadow-sm <?php echo $bg; ?>" value="<?php echo html_escape($nilai_identitas); ?>" placeholder="<?php echo $placeholder; ?>" <?php echo $readonly; ?>>
                            
                            <?php if($role == 'mahasiswa'): ?>
                                <small class="text-danger fw-bold d-block mt-1" style="font-size: 0.65rem;"><i class="bi bi-info-circle-fill me-1"></i>Hubungi admin untuk ubah NPM</small>
                            <?php endif; ?>
                        </div>

                        <?php if($role == 'mahasiswa'): ?>
                        <div class="col-6">
                            <label class="form-label">ANGKATAN</label>
                            <input type="number" name="angkatan" class="form-control shadow-sm" value="<?php echo html_escape($user['angkatan']); ?>" placeholder="Contoh: 2024" required>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if($role == 'mahasiswa' || $role == 'dosen'): ?>
                    <div class="row mb-4">
                        <div class="col-<?php echo ($role == 'mahasiswa') ? '6' : '12'; ?>">
                            <label class="form-label">PROGRAM STUDI <?php echo ($role == 'dosen') ? '<span class="text-primary">(Homebase)</span>' : ''; ?></label>
                            
                            <select name="prodi" class="form-select shadow-sm <?php echo ($role == 'mahasiswa') ? 'bg-light' : ''; ?>" <?php echo ($role == 'mahasiswa') ? 'style="pointer-events: none;"' : 'required'; ?>>
                                <option value="" <?php echo empty($user['prodi']) ? 'selected' : ''; ?> disabled>Pilih Program Studi...</option>
                                <option value="S1 Farmasi" <?php echo ($user['prodi'] == 'S1 Farmasi') ? 'selected' : ''; ?>>S1 Farmasi</option>
                                <option value="S1 Kimia" <?php echo ($user['prodi'] == 'S1 Kimia') ? 'selected' : ''; ?>>S1 Kimia</option>
                                <option value="Profesi Apoteker" <?php echo ($user['prodi'] == 'Profesi Apoteker') ? 'selected' : ''; ?>>Profesi Apoteker</option>
                            </select>
                            
                            <?php if($role == 'mahasiswa'): ?>
                                <input type="hidden" name="prodi" value="<?php echo html_escape($user['prodi']); ?>">
                            <?php endif; ?>
                        </div>
                        
                        <?php if($role == 'mahasiswa'): ?>
                        <div class="col-6">
                            <label class="form-label">SEMESTER</label>
                            <input type="number" name="semester" class="form-control shadow-sm" value="<?php echo isset($user['semester']) ? html_escape($user['semester']) : ''; ?>" placeholder="Contoh: 6" required>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="mb-2">
                        <label class="form-label">NOMOR WHATSAPP</label>
                        <div class="input-group shadow-sm" style="border-radius: 15px; overflow:hidden;">
                            <span class="input-group-text bg-white border-end-0 text-success border-2 fw-bold"><i class="bi bi-whatsapp"></i></span>
                            <input type="text" name="no_wa" class="form-control border-start-0 ps-0 text-dark fw-bold" value="<?php echo html_escape($user['no_wa']); ?>" placeholder="Contoh: 081234567890">
                        </div>
                        <small class="text-muted fw-semibold d-block mt-1" style="font-size: 0.65rem;">Pastikan aktif untuk menerima file PDF surat.</small>
                    </div>

                    <div class="form-section-title mt-4">DATA DOMISILI & LAHIR</div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">TEMPAT LAHIR</label>
                            <input type="text" name="tempat_lahir" class="form-control shadow-sm" value="<?php echo html_escape($user['tempat_lahir']); ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">TANGGAL LAHIR</label>
                            <input type="date" name="tanggal_lahir" class="form-control shadow-sm" value="<?php echo html_escape($user['tanggal_lahir']); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <label class="form-label">ALAMAT LENGKAP</label>
                        <textarea name="alamat" class="form-control shadow-sm" rows="3" placeholder="Tuliskan alamat lengkap secara detail..."><?php echo html_escape($user['alamat']); ?></textarea>
                    </div>

                    <?php if($role == 'mahasiswa'): ?>
                    <div class="form-section-title mt-4">DATA KELUARGA</div>
                    <div class="mb-3">
                        <label class="form-label">NAMA AYAH</label>
                        <div class="input-group shadow-sm" style="border-radius: 15px; overflow:hidden;">
                            <span class="input-group-text bg-white border-end-0 text-secondary border-2"><i class="bi bi-person-standing"></i></span>
                            <input type="text" name="nama_ayah" class="form-control border-start-0 ps-0" value="<?php echo html_escape($user['nama_ayah']); ?>" placeholder="Sesuai Kartu Keluarga">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">NAMA IBU</label>
                        <div class="input-group shadow-sm" style="border-radius: 15px; overflow:hidden;">
                            <span class="input-group-text bg-white border-end-0 text-secondary border-2"><i class="bi bi-person-standing-dress"></i></span>
                            <input type="text" name="nama_ibu" class="form-control border-start-0 ps-0" value="<?php echo html_escape($user['nama_ibu']); ?>" placeholder="Sesuai Kartu Keluarga">
                        </div>
                    </div>
                    <?php endif; ?>

                </div>

                <div class="mt-4 mb-5 px-1 animate__animated animate__fadeInUp animate__delay-1s">
                    <button type="submit" class="btn btn-premium w-100 py-3 fs-5 shadow">
                        <i class="bi bi-save2-fill me-2"></i> SIMPAN PERUBAHAN
                    </button>
                </div>
                
            </form>
        </div>
    </div>

    <?php $this->load->view('nav_bawah'); ?>

</body>
</html>