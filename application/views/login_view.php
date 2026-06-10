<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - SIPESAT FMIPA UNIGA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/logo-fmipa.png'); ?>">
    
    <style>
        /* SEMUA STYLE ASLI 100% AMAN & TIDAK DIUBAH LAGI */
        body { background-color: #f1f5f9; min-height: 100dvh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', system-ui, sans-serif; overflow: hidden; padding: 1rem; position: relative; }
        .bg-shapes { position: fixed; top: 0; left: 0; width: 100vw; height: 100dvh; z-index: -1; overflow: hidden; background: radial-gradient(circle at 50% 0%, #ffffff 0%, #f1f5f9 100%); }
        .shape-blob { position: absolute; filter: blur(80px); opacity: 0.65; animation: float 12s infinite ease-in-out alternate; border-radius: 50%; }
        .shape-1 { width: 500px; height: 500px; background: rgba(59, 130, 246, 0.35); top: -150px; left: -150px; animation-delay: 0s; }
        .shape-2 { width: 600px; height: 600px; background: rgba(139, 92, 246, 0.25); bottom: -200px; right: -150px; animation-delay: 3s; }
        .shape-3 { width: 400px; height: 400px; background: rgba(16, 185, 129, 0.15); top: 50%; left: 50%; transform: translate(-50%, -50%); animation-delay: 5s; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1) rotate(0deg); } 100% { transform: translate(40px, 60px) scale(1.1) rotate(15deg); } }
        .bg-icons { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; pointer-events: none; }
        .floating-icon { position: absolute; color: #1e3a8a; opacity: 0.03; bottom: -150px; animation: floatUp 20s linear infinite; }
        @keyframes floatUp { 0% { transform: translateY(0) rotate(0deg); opacity: 0; } 10% { opacity: 0.03; } 90% { opacity: 0.03; } 100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; } }
        .icon-1 { left: 15%; font-size: 5rem; animation-duration: 25s; } .icon-2 { left: 30%; font-size: 6rem; animation-delay: 5s; animation-duration: 28s; } .icon-3 { left: 55%; font-size: 4rem; animation-delay: 2s; animation-duration: 22s; } .icon-4 { left: 75%; font-size: 7rem; animation-delay: 8s; animation-duration: 30s; } .icon-5 { left: 85%; font-size: 3rem; animation-delay: 0s; animation-duration: 18s; } .icon-6 { left: 45%; font-size: 5rem; animation-delay: 12s; animation-duration: 26s; }
        .container { position: relative; z-index: 5; width: 100%; max-width: 420px; padding: 0; }
        .card-login { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 1); border-radius: 28px; box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.12), inset 0 0 0 1px rgba(255, 255, 255, 0.6); padding: 2rem 1.75rem !important; position: relative; overflow: hidden; width: 100%; }
        .brand-logo-wrapper { background: linear-gradient(135deg, #ffffff, #f8fafc); width: 65px; height: 65px; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem auto; box-shadow: 0 8px 20px rgba(37, 99, 235, 0.12), inset 0 2px 4px rgba(255,255,255,1); border: 1px solid rgba(226, 232, 240, 0.9); }
        .text-academic { background: linear-gradient(135deg, #0f172a, #1d4ed8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900; font-size: 1.25rem; letter-spacing: -0.5px; }
        .badge-sso-compact { background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid rgba(16, 185, 129, 0.2); padding: 3px 10px; border-radius: 20px; font-size: 0.65rem; font-weight: 800; letter-spacing: 0.5px; display: inline-flex; align-items: center; margin-bottom: 0.75rem; }
        .btn-google-sso { background-color: #ffffff; color: #334155; border: 1px solid #cbd5e1; border-radius: 14px; font-weight: 700; padding: 0.7rem; transition: all 0.3s; box-shadow: 0 2px 4px rgba(0,0,0,0.02); font-size: 0.9rem; }
        .btn-google-sso:hover { background-color: #f8fafc; border-color: #94a3b8; transform: translateY(-2px); }
        .sso-icon-wrapper { margin-right: 10px; display: flex; align-items: center; }
        
        /* CSS INPUT KEMBALI NORMAL, BERSIH, DAN PRESISI */
        .input-group-custom { position: relative; margin-bottom: 1rem; }
        .input-group-custom i.left-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.1rem; z-index: 5; }
        .input-group-custom .form-control { background-color: rgba(248, 250, 252, 0.8); border: 2px solid #e2e8f0; border-radius: 12px; padding: 0.7rem 1rem 0.7rem 2.6rem; font-size: 0.9rem; font-weight: 600; color: #1e293b; transition: all 0.3s; }
        .input-group-custom .form-control:focus { background-color: #ffffff; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); }
        .eye-icon { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; cursor: pointer; font-size: 1.1rem; z-index: 5; }
        
        .btn-premium { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: #ffffff; font-weight: 800; letter-spacing: 1px; border: none; border-radius: 12px; padding: 0.75rem; font-size: 0.95rem; box-shadow: 0 6px 15px rgba(37, 99, 235, 0.25); transition: all 0.3s; }
        .btn-premium:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35); }
        .divider { display: flex; align-items: center; text-align: center; margin: 1.2rem 0; color: #94a3b8; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 2px solid #f1f5f9; }
        .divider:not(:empty)::before { margin-right: 1em; }
        .divider:not(:empty)::after { margin-left: 1em; }
        .footer-links a { color: #64748b; transition: 0.3s; padding: 4px 8px; border-radius: 8px; font-size: 0.75rem; }
        .footer-links a:hover { color: #1e3a8a; background: rgba(37, 99, 235, 0.08); }
        #splash-screen { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #ffffff; z-index: 99999; display: flex; flex-direction: column; align-items: center; justify-content: center; transition: opacity 0.6s ease; }
        .sync-text { color: #1e3a8a; letter-spacing: 1px; font-weight: 800; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0% { opacity: 0.5; } 50% { opacity: 1; } 100% { opacity: 0.5; } }
        
        /* 🛠️ COMPACT CHATBOX WRAPPER */
        #chatbot-wrapper { position: fixed; bottom: 20px; right: 20px; z-index: 9999; font-family: 'Segoe UI', system-ui, sans-serif; width: 55px; height: 55px; overflow: visible; }
        
        /* Efek Sonar Wave pada Tombol Utama AI */
        .pulse-ai { position: relative; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: aiGlow 2.5s infinite; }
        .pulse-ai::before { content: ''; position: absolute; width: 100%; height: 100%; background: inherit; border-radius: 50%; z-index: -1; opacity: 0.6; animation: sonarWave 2s infinite; }
        @keyframes aiGlow { 0% { transform: scale(1); } 50% { transform: scale(1.08); } 100% { transform: scale(1); } }
        @keyframes sonarWave { 0% { transform: scale(1); opacity: 0.6; } 100% { transform: scale(1.8); opacity: 0; } }

        /* Desain Tooltip Interaktif */
        #ai-tooltip { position: absolute; bottom: 8px; right: 70px; background: linear-gradient(135deg, #0f172a, #1e3a8a); color: white; padding: 12px 35px 12px 15px; border-radius: 18px 18px 0px 18px; font-size: 7.5pt; font-weight: 700; width: max-content; max-width: 240px; text-align: left; box-shadow: 0 15px 30px rgba(30, 58, 138, 0.4); border: 1px solid rgba(147, 197, 253, 0.4); line-height: 1.4; backdrop-filter: blur(4px); cursor: pointer; transition: all 0.3s; }
        #ai-tooltip:hover { transform: translateY(-3px); box-shadow: 0 18px 35px rgba(30, 58, 138, 0.5); border-color: #34d399; }
        #ai-tooltip::after { content: ''; position: absolute; bottom: 0; right: -8px; width: 0; height: 0; border-top: 10px solid transparent; border-left: 9px solid #1e3a8a; border-bottom: 0px solid transparent; }
        .tooltip-close { position: absolute; top: 6px; right: 8px; background: rgba(255,255,255,0.25); border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 12px; cursor: pointer; color: white; transition: 0.2s; z-index: 10; }
        .tooltip-close:hover { background: rgba(239, 68, 68, 0.8); transform: scale(1.1); }
        .tooltip-action-btn { background: #10b981; color: white; border: none; padding: 3px 8px; border-radius: 6px; font-size: 6.5pt; font-weight: 800; display: inline-flex; align-items: center; gap: 4px; margin-top: 6px; text-transform: uppercase; letter-spacing: 0.5px; transition: 0.2s; }
        
        #btn-chatbot-toggle { width: 55px; height: 55px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); color: white; border: 2px solid #ffffff; cursor: pointer; font-size: 24px; display: flex; align-items: center; justify-content: center; z-index: 2; transition: all 0.3s; }
        #chatbot-box { display: none; width: calc(100vw - 30px); max-width: 360px; height: 450px; background-color: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px); border-radius: 20px; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2); border: 1px solid rgba(226, 232, 240, 0.8); position: absolute; bottom: 70px; right: 0; overflow: hidden; flex-direction: column; transform-origin: bottom right; }
        
        /* STYLE MODAL PANDUAN PREMIUM HP */
        .modal-custom-panduan { border-radius: 24px !important; border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(20px); }
        .nav-pills-custom { display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 8px; padding-bottom: 8px; }
        .nav-pills-custom::-webkit-scrollbar { height: 0px; }
        .nav-pills-custom .nav-link { background: #f1f5f9; color: #475569; font-weight: 700; font-size: 0.8rem; border-radius: 12px; padding: 8px 16px; white-space: nowrap; transition: 0.2s; }
        .nav-pills-custom .nav-link.active { background: linear-gradient(135deg, #1e3a8a, #3b82f6) !important; color: white !important; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25); }
        
        .timeline-premium { position: relative; padding-left: 32px; margin-top: 10px; }
        .timeline-premium::before { content: ''; position: absolute; left: 11px; top: 4px; bottom: 4px; width: 2px; background: linear-gradient(to bottom, #3b82f6, #10b981); }
        .timeline-prem-item { position: relative; margin-bottom: 20px; }
        .timeline-prem-badge { position: absolute; left: -32px; top: 2px; width: 24px; height: 24px; background: white; border: 2px solid #3b82f6; color: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 800; box-shadow: 0 0 0 4px #dbeafe; z-index: 2; }
        .timeline-prem-item.success-state .timeline-prem-badge { border-color: #10b981; color: #10b981; box-shadow: 0 0 0 4px #d1fae5; }
        .timeline-prem-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 14px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }

        /* SWEETALERT OVERLAY HIGHER Z-INDEX */
        .swal2-container { z-index: 100000 !important; font-family: 'Segoe UI', system-ui, sans-serif !important; backdrop-filter: blur(5px); }
        .custom-swal-popup { border-radius: 24px !important; background: rgba(255, 255, 255, 0.95) !important; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important; border: 1px solid rgba(226, 232, 240, 0.8) !important; }
        
        /* ANIMASI MIC & AUDIO WAVEFORM */
        .voice-wrapper { display: flex; align-items: center; justify-content: center; position: relative; }
        #btn-voice-chat { background: #f1f5f9; color: #64748b; border: none; width: 38px; height: 38px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; position: relative; outline: none; }
        .btn-voice-hint-pulse { animation: voiceHintGlow 1.5s infinite alternate !important; background: rgba(59, 130, 246, 0.1) !important; color: #3b82f6 !important; }
        @keyframes voiceHintGlow { 0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); } 100% { transform: scale(1.15); box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); } }
        .btn-voice-active { background: linear-gradient(135deg, #ef4444, #b91c1c) !important; color: white !important; animation: voiceRecordingPulse 1s infinite alternate !important; }
        @keyframes voiceRecordingPulse { from { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.5); } to { transform: scale(1.08); box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); } }
        .audio-wave-container { display: none; align-items: center; gap: 3px; height: 14px; }
        .audio-wave-bar { width: 3px; height: 100%; background-color: white; border-radius: 2px; animation: bounceWave 0.5s ease-in-out infinite alternate; }
        .audio-wave-bar:nth-child(2) { animation-delay: 0.15s; }
        .audio-wave-bar:nth-child(3) { animation-delay: 0.3s; }
        @keyframes bounceWave { 0% { transform: scaleY(0.3); } 100% { transform: scaleY(1.2); } }
    </style>
</head>
<body>
    <div id="splash-screen">
        <div class="spinner-grow text-primary mb-4" style="width: 3.5rem; height: 3.5rem;"></div>
        <div style="width: 90%; max-width: 500px; text-align: center;">
            <h4 class="sync-text mb-3">AUTHENTICATING SYSTEM... <i class="bi bi-check-circle-fill text-success"></i></h4>
            <div class="progress" style="height: 6px; border-radius: 10px;"><div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" style="width: 100%;"></div></div>
            <h6 class="mt-3 text-muted">Success..Verifikasi MIRA Diamankan</h6>
        </div>
    </div>
    <div class="bg-shapes"><div class="shape-blob shape-1"></div><div class="shape-blob shape-2"></div><div class="shape-blob shape-3"></div></div>
    <div class="bg-icons"><i class="bi bi-capsule floating-icon icon-1"></i><i class="bi bi-hexagon floating-icon icon-2"></i><i class="bi bi-bandaid floating-icon icon-3"></i><i class="bi bi-heart-pulse floating-icon icon-4"></i><i class="bi bi-droplet floating-icon icon-5"></i><i class="bi bi-prescription2 floating-icon icon-6"></i></div>
    
    <div class="container">
        <div class="card-login animate__animated animate__fadeInUp">
            <div class="text-center mb-3">
                <div class="brand-logo-wrapper"><img src="<?php echo base_url('assets/img/logo-fmipa.png'); ?>" alt="Logo FMIPA" style="width: 42px;"></div>
                <h3 class="text-academic mb-0">SIPESAT</h3>
                <p class="text-muted fw-bold small mt-0 mb-0" style="letter-spacing: 0.5px; opacity: 0.7; font-size: 0.75rem;">Sistem Informasi Pelayanan Surat</p>
            </div>
            <div class="text-center mb-3">
                <div class="badge-sso-compact"><i class="bi bi-shield-check me-1"></i> Login via Google SSO Disarankan</div>
                <a href="<?php echo $google_login_url; ?>" class="btn-google-sso w-100 d-flex align-items-center justify-content-center text-decoration-none">
                    <div class="sso-icon-wrapper"><svg width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg></div>
                    Masuk dengan Google
                </a>
            </div>
            <div class="divider">Login Manual</div>
            <form action="<?php echo base_url('auth/proses_login'); ?>" method="POST" autocomplete="off">
                <?php if($this->session->flashdata('pesan')): ?>
                    <div class="mb-3 animate__animated animate__shakeX">
                        <?php echo $this->session->flashdata('pesan'); ?>
                    </div>
                <?php endif; ?>

                <div class="input-group-custom"><i class="bi bi-person-fill left-icon"></i><input type="text" name="username" class="form-control" placeholder="NPM / NIDN / Username" required></div>
                <div class="input-group-custom"><i class="bi bi-lock-fill left-icon"></i><input type="password" name="password" class="form-control" placeholder="Password Sistem" required><i class="bi bi-eye-slash-fill eye-icon" id="togglePassword"></i></div>
                
                <?php
                    $text_wa_lupa = "[SIPESAT-Lupa Password]\nAssalamualaikum Wr.Wb Pa Yuda\nsaya dengan {tuliskan nama}\ndengan npm {tuliskan npm} Lupa Password ke SIPESAT mohon bantuannya Pa, hatur nuhun.";
                    $url_wa_lupa = "https://wa.me/6282277773637?text=" . rawurlencode($text_wa_lupa);
                ?>
                <div class="mb-3 text-end"><a href="<?= $url_wa_lupa ?>" target="_blank" class="text-decoration-none small text-danger fw-bold"><i class="bi bi-key-fill"></i> Lupa Password?</a></div>
                
                <button type="submit" class="btn btn-premium w-100 mt-1"><i class="bi bi-box-arrow-in-right me-2"></i> MASUK SISTEM</button>
            </form>
            
            <div class="text-center mt-3 footer-links d-flex justify-content-center align-items-center flex-wrap gap-1">
                <a href="#" class="text-decoration-none fw-bold small" data-bs-toggle="modal" data-bs-target="#panduanModal"><i class="bi bi-journal-text me-1"></i> Panduan</a>
                <span class="text-muted opacity-25">|</span>
                <a href="<?php echo base_url('pelayanan'); ?>" class="text-decoration-none fw-bold small text-success"><i class="bi bi-display me-1"></i> Cetak Mandiri</a>
                <span class="text-muted opacity-25 d-none d-sm-inline">|</span>
                <a href="#" class="text-decoration-none fw-bold small text-info" data-bs-toggle="modal" data-bs-target="#modalTutorial"><i class="bi bi-play-circle-fill me-1"></i> Tutorial</a>
            </div>
            <div class="text-center pt-3 mt-2 text-muted fw-semibold" style="font-size:9px;">&copy; <?php echo date('Y'); ?> FMIPA UNIGA | Developed by <span class="text-primary fw-bold">YuHaSa-Dev</span></div>
        </div>
    </div>
    
    <div id="chatbot-wrapper">
        <div id="ai-tooltip" class="animate__animated animate__bounceIn" onclick="bukaChatOtomatis();">
            <div class="tooltip-close" onclick="event.stopPropagation(); tutupTooltipSelamanya(); return false;"><i class="bi bi-x"></i></div>
            <div>
                <i class="bi bi-bell-fill text-warning me-1 animate__animated animate__swing animate__infinite"></i> MIRA AI Telah Hadir - Yuk klik di sini dan mulai ngobrol dengan asisten pintar FMIPA!🤖
            </div>
            <button class="tooltip-action-btn">Mulai Ngobrol <i class="bi bi-arrow-right"></i></button>
        </div>
        <button id="btn-chatbot-toggle" class="pulse-ai"><i class="bi bi-robot"></i></button>
        <div id="chatbot-box" class="animate__animated">
            <div style="background: linear-gradient(135deg, #0f172a, #1e3a8a); color: white; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #10b981;">
                <div class="d-flex align-items-center gap-3"><div style="width:35px;height:35px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;"><i class="bi bi-robot"></i></div><div><div style="font-weight:800;font-size:10pt;">MIRA AI</div><div style="font-weight:600;font-size:7.5pt;color:#34d399;"><span style="width:6px;height:6px;background:#10b981;border-radius:50%;display:inline-block;"></span> Online 24/7</div></div></div>
                <div class="d-flex gap-2">
                    <button id="btn-clear-chat-trigger" type="button" style="background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);width:30px;height:30px;border-radius:8px;color:#ef4444;cursor:pointer;"><i class="bi bi-trash3-fill"></i></button>
                    <button id="btn-close-chat" style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.2);width:30px;height:30px;border-radius:8px;color:white;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
                </div>
            </div>
            <div id="chat-messages-area" style="flex:1;padding:18px 14px;overflow-y:auto;background:#f8fafc;font-size:9pt;">
                <div style="margin-bottom:12px;text-align:left;"><div style="background:#fff;color:#1e293b;padding:10px 14px;border-radius:4px 16px 16px 16px;display:inline-block;max-width:88%;box-shadow:0 4px 10px rgba(0,0,0,0.03);border:1px solid #e2e8f0;"><span id="greeting-text" style="font-weight:500;"></span></div></div>
                <div id="dynamic-chat-area"></div>
            </div>
            <div style="padding:12px 14px;background:#fff;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
                <div class="voice-wrapper">
                    <button id="btn-voice-chat" type="button" title="Gunakan Suara">
                        <i class="bi bi-mic-fill" id="icon-mic-static"></i>
                        <div class="audio-wave-container" id="icon-mic-wave">
                            <div class="audio-wave-bar"></div>
                            <div class="audio-wave-bar"></div>
                            <div class="audio-wave-bar"></div>
                        </div>
                    </button>
                </div>
                <input type="text" id="input-pesan-user" placeholder="Ketik pertanyaanmu..." style="flex:1;padding:10px 16px;border:1px solid #cbd5e1;border-radius:30px;outline:none;font-size:9pt;background:#f8fafc;transition: all 0.3s;">
                <button id="btn-kirim-chat" style="background:linear-gradient(135deg,#10b981,#059669);color:white;border:none;width:38px;height:38px;border-radius:50%;cursor:pointer;"><i class="bi bi-send-fill"></i></button>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modalTutorial" tabindex="-1" aria-hidden="true" style="z-index: 100050;">
        <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content bg-dark text-white rounded-4"><div class="modal-header border-0 pb-0"><h5 class="modal-title fw-bold"><i class="bi bi-play-circle-fill text-info me-2"></i>Tutorial SIPESAT</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body p-3"><div class="ratio ratio-16x9"><iframe src="https://www.youtube.com/embed/YOUR_VIDEO_ID" allowfullscreen></iframe></div></div></div></div>
    </div>

    <div class="modal fade" id="panduanModal" tabindex="-1" aria-hidden="true" style="z-index: 100050;">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-custom-panduan">
                <div class="modal-header border-0" style="background: linear-gradient(135deg, #0f172a, #1e3a8a); color: white; border-top-left-radius: 22px; border-top-right-radius: 22px; padding: 18px 20px;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><i class="bi bi-journal-text text-warning me-2"></i>Panduan SIPESAT</h5>
                        <small class="opacity-75" style="font-size: 7.5pt;">Alur Layanan Mandiri FMIPA UNIGA</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light p-3">
                    <ul class="nav nav-pills nav-pills-custom mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-akademik" data-bs-toggle="pill" data-bs-target="#content-akademik" type="button" role="tab">📜 Lewat Akun</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-penelitian" data-bs-toggle="pill" data-bs-target="#content-penelitian" type="button" role="tab">🖥️ Tanpa Login</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-wisuda" data-bs-toggle="pill" data-bs-target="#content-wisuda" type="button" role="tab">🔍 Periksa Surat</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="content-akademik" role="tabpanel">
                            <div class="timeline-premium">
                                <div class="timeline-prem-item">
                                    <div class="timeline-prem-badge">1</div>
                                    <div class="timeline-prem-card">
                                        <h6 class="fw-bold text-dark small mb-1">Masuk Aplikasi</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Gunakan akun Google resmi kampus (@uniga.ac.id) agar data terisi otomatis, atau ketik nomor identitas dan password Anda pada kolom manual.</p>
                                    </div>
                                </div>
                                <div class="timeline-prem-item">
                                    <div class="timeline-prem-badge">2</div>
                                    <div class="timeline-prem-card">
                                        <h6 class="fw-bold text-dark small mb-1">Pilih Surat & Isi Data</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Pilih jenis surat yang Anda butuhkan di halaman utama, lalu lengkapi pertanyaan formulir yang tampil sesuai keperluan Anda.</p>
                                    </div>
                                </div>
                                <div class="timeline-prem-item">
                                    <div class="timeline-prem-badge">3</div>
                                    <div class="timeline-prem-card">
                                        <h6 class="fw-bold text-dark small mb-1">Verifikasi Kamera Wajah</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Nyalakan kamera perangkat Anda, ikuti gerakan petunjuk (tengok kanan dan kedipkan mata) untuk mencocokkan wajah asli pemegang akun.</p>
                                    </div>
                                </div>
                                <div class="timeline-prem-item success-state">
                                    <div class="timeline-prem-badge"><i class="bi bi-check-lg"></i></div>
                                    <div class="timeline-prem-card" style="border-left: 3px solid #10b981;">
                                        <h6 class="fw-bold text-success small mb-1">Persetujuan & Notifikasi</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Permohonan diperiksa dan disetujui oleh Pimpinan FMIPA. Setelah pesan notifikasi masuk ke WhatsApp Anda, silakan masuk ke halaman Dashboard and menu Riwayat Pengajuan untuk mengunduh file surat resmi Anda.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="content-penelitian" role="tabpanel">
                            <div class="timeline-premium">
                                <div class="timeline-prem-item">
                                    <div class="timeline-prem-badge">1</div>
                                    <div class="timeline-prem-card">
                                        <h6 class="fw-bold text-dark small mb-1">Menu Cetak Mandiri</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Klik tombol 'Cetak Mandiri' di halaman bawah tanpa perlu login akun untuk menggunakan jalur cepat pelayanan.</p>
                                    </div>
                                </div>
                                <div class="timeline-prem-item">
                                    <div class="timeline-prem-badge">2</div>
                                    <div class="timeline-prem-card">
                                        <h6 class="fw-bold text-dark small mb-1">Isi Formulir & Ambil Tiket</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Isikan identitas lengkap Anda, unggah berkas syarat pendukung, lalu simpan file gambar QR Tiket yang muncul di layar setelah data terkirim.</p>
                                    </div>
                                </div>
                                <div class="timeline-prem-item success-state">
                                    <div class="timeline-prem-badge"><i class="bi bi-check-lg"></i></div>
                                    <div class="timeline-prem-card" style="border-left: 3px solid #10b981;">
                                        <h6 class="fw-bold text-success small mb-1">Cetak Instan di Loket</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Tunjukkan atau scan file gambar QR Tiket Anda ke alat pemindai laser di depan loket Tata Usaha (TU) kampus untuk mencetak dokumen fisik secara instan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="content-wisuda" role="tabpanel">
                            <div class="timeline-premium">
                                <div class="timeline-prem-item">
                                    <div class="timeline-prem-badge">1</div>
                                    <div class="timeline-prem-card">
                                        <h6 class="fw-bold text-dark small mb-1">Pindai Barcode Surat</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Pihak luar, instansi tempat magang, atau perusahaan dapat memindai barcode pengesahan di bagian bawah lembar surat menggunakan kamera HP umum.</p>
                                    </div>
                                </div>
                                <div class="timeline-prem-item success-state">
                                    <div class="timeline-prem-badge"><i class="bi bi-check-lg"></i></div>
                                    <div class="timeline-prem-card" style="border-left: 3px solid #10b981;">
                                        <h6 class="fw-bold text-success small mb-1">Bukti Keaslian Surat</h6>
                                        <p class="text-muted mb-0" style="font-size:8pt;">Halaman internet akan otomatis menampilkan bukti keaslian nomor surat, identitas mahasiswa, dan status keaktifan kuliah langsung dari pangkalan data resmi fakultas.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-white" style="border-bottom-left-radius: 22px; border-bottom-right-radius: 22px;">
                    <button type="button" class="btn btn-primary w-100 fw-bold py-2 shadow-sm animate__animated animate__pulse animate__infinite" style="border-radius: 12px; font-size: 9pt;" data-bs-dismiss="modal">Okay, Saya mengerti !</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('load', function() { setTimeout(function() { var ss = document.getElementById('splash-screen'); ss.style.opacity = '0'; setTimeout(function() { ss.style.display = 'none'; }, 600); }, 1000); });
        
        /* JS Toggle Password Asli yang Bersih dan Fungsional */
        document.getElementById('togglePassword').addEventListener('click', function() { 
            var pw = document.querySelector('input[name="password"]'); 
            pw.type = (pw.type === 'password') ? 'text' : 'password'; 
            this.classList.toggle('bi-eye-fill'); 
            this.classList.toggle('bi-eye-slash-fill'); 
            this.style.color = (pw.type === 'text') ? '#3b82f6' : '#94a3b8'; 
        });
    </script>
    <script>
        let radarLat = "", radarLon = "";
        function aktifkanRadarGPS() { if (navigator.geolocation) { navigator.geolocation.getCurrentPosition(function(p) { radarLat = p.coords.latitude; radarLon = p.coords.longitude; }, function(e) {}, { enableHighAccuracy: true, timeout: 10000 }); } }
        aktifkanRadarGPS();
        
        function bukaChatOtomatis() {
            const btnToggle = document.getElementById('btn-chatbot-toggle');
            if(btnToggle) btnToggle.click();
        }

        document.addEventListener("DOMContentLoaded", function() {
            const btnToggle = document.getElementById('btn-chatbot-toggle');
            const btnClose = document.getElementById('btn-close-chat');
            const btnKirim = document.getElementById('btn-kirim-chat');
            const btnClearChat = document.getElementById('btn-clear-chat-trigger');
            const chatBox = document.getElementById('chatbot-box');
            const aiTooltip = document.getElementById('ai-tooltip');
            const inputPesan = document.getElementById('input-pesan-user');
            const messagesArea = document.getElementById('chat-messages-area');
            const dynamicChatArea = document.getElementById('dynamic-chat-area');
            const btnVoice = document.getElementById('btn-voice-chat');
            const iconMicStatic = document.getElementById('icon-mic-static');
            const iconMicWave = document.getElementById('icon-mic-wave');
            
            let salamWaktu = "Sampurasun";
            const jam = new Date().getHours();
            if (jam >= 3 && jam < 11) salamWaktu = "Wilujeung Enjing";
            else if (jam >= 11 && jam < 15) salamWaktu = "Wilujeung Siang";
            else if (jam >= 15 && jam < 18) salamWaktu = "Wilujeung Sonten";
            else salamWaktu = "Wilujeung Wengi";

            const txtSapaan = `${salamWaktu}, Mifantist! 👋😊 \n\nMau cari informasi kampus, tanya seputar akademik, atau sekadar ngobrol santai? MIRA AI siap jadi teman diskusi dan asisten andalanmu. Yuk, mulai bertanya! 🚀✨`;
            const speedKetik = 25;
            let indexKetik = 0, hasTypedOnOpen = false;
            
            function jalankanEfekKetik() { 
                if (indexKetik < txtSapaan.length) { 
                    let tg = document.getElementById("greeting-text"); 
                    if (tg) { 
                        let karakterSekarang = txtSapaan.charAt(indexKetik);
                        if (karakterSekarang === '\n') {
                            tg.innerHTML += '<br>';
                        } else {
                            tg.innerHTML += karakterSekarang;
                        }
                        indexKetik++; 
                        setTimeout(jalankanEfekKetik, speedKetik); 
                        scrollChatToBottom(); 
                    } 
                } 
            }
            function scrollChatToBottom() { if (messagesArea) messagesArea.scrollTop = messagesArea.scrollHeight; }
            
            if (btnToggle && chatBox) {
                btnToggle.addEventListener('click', function() {
                    if (chatBox.style.display === 'none' || chatBox.style.display === '') {
                        chatBox.style.display = 'flex'; chatBox.classList.remove("animate__fadeOutDown"); chatBox.classList.add("animate__fadeInUp", "animate__faster");
                        if(aiTooltip) aiTooltip.style.display = 'none'; scrollChatToBottom();
                        if (!hasTypedOnOpen) { let tg = document.getElementById("greeting-text"); if (tg) tg.innerHTML = ''; jalankanEfekKetik(); hasTypedOnOpen = true; }
                        
                        if (btnVoice && !btnVoice.classList.contains('btn-voice-active')) {
                            btnVoice.classList.add('btn-voice-hint-pulse');
                            if(inputPesan) {
                                inputPesan.placeholder = "🎙️ Klik ikon Mic untuk bicara...";
                                inputPesan.style.background = "#fff";
                                inputPesan.style.borderColor = "#3b82f6";
                            }
                            setTimeout(() => { 
                                btnVoice.classList.remove('btn-voice-hint-pulse'); 
                                if(inputPesan && !btnVoice.classList.contains('btn-voice-active')) {
                                    inputPesan.placeholder = "Ketik pertanyaanmu...";
                                    inputPesan.style.background = "#f8fafc";
                                    inputPesan.style.borderColor = "#cbd5e1";
                                }
                            }, 4500);
                        }
                    } else { tutunKotakChat(); }
                });
            }
            if (btnClose) btnClose.addEventListener('click', tutunKotakChat);
            function tutunKotakChat() { chatBox.classList.remove("animate__fadeInUp"); chatBox.classList.add("animate__fadeOutDown"); setTimeout(() => { chatBox.style.display = 'none'; if(aiTooltip) aiTooltip.style.display = 'block'; }, 200); }
            
            function kirimPesanChatNative() {
                if (!inputPesan || !dynamicChatArea) return;
                var pesan = inputPesan.value.trim(); if (pesan === '') return;
                dynamicChatArea.insertAdjacentHTML('beforeend', `<div style="margin-bottom:12px;text-align:right;"><span style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);color:white;padding:10px 14px;border-radius:16px 16px 2px 16px;display:inline-block;max-width:85%;">${pesan}</span></div>`);
                inputPesan.value = ''; scrollChatToBottom();
                let loadingId = 'loading-' + Date.now();
                dynamicChatArea.insertAdjacentHTML('beforeend', `<div id="${loadingId}" style="margin-bottom:12px;text-align:left;"><span style="background:#fff;color:#64748b;padding:8px 14px;border-radius:4px 16px 16px 16px;display:inline-flex;align-items:center;gap:8px;border:1px solid #e2e8f0;"><span class="spinner-grow spinner-grow-sm text-primary"></span> Mengetik...</span></div>`);
                scrollChatToBottom();
                
                fetch("<?= base_url('chatbot/kirim_pesan') ?>", { method: "POST", headers: { "Content-Type": "application/x-www-form-urlencoded" }, body: new URLSearchParams({ pesan: pesan, latitude: radarLat, longitude: radarLon }) })
                .then(res => { if(!res.ok) throw new Error('Network error'); return res.json(); }).then(data => { var lb = document.getElementById(loadingId); if (lb) lb.remove(); dynamicChatArea.insertAdjacentHTML('beforeend', `<div style="margin-bottom:12px;text-align:left;"><span style="background:#fff;color:#1e293b;padding:10px 14px;border-radius:4px 16px 16px 16px;display:inline-block;max-width:90%;border:1px solid #e2e8f0;white-space:pre-line;">${data.reply}</span></div>`); scrollChatToBottom(); })
                .catch(err => { var lb = document.getElementById(loadingId); if (lb) lb.remove(); dynamicChatArea.insertAdjacentHTML('beforeend', `<div style="margin-bottom:12px;text-align:left;"><span style="background:#fef2f2;color:#991b1b;padding:10px 14px;border-radius:4px 16px 16px 16px;display:inline-block;border:1px solid #fecaca;"><i class="bi bi-exclamation-triangle-fill me-1"></i> Koneksi ke server terputus.</span></div>`); scrollChatToBottom(); });
            }
            if (btnKirim) btnKirim.addEventListener('click', kirimPesanChatNative);
            if (inputPesan) inputPesan.addEventListener('keypress', function(e) { if (e.key === 'Enter') { e.preventDefault(); kirimPesanChatNative(); } });
            
            if (btnClearChat) {
                btnClearChat.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'SIPESAT - Hapus Memori',
                        text: 'Mifantist yakin? Perintah ini membuat MIRA AI menghapus seluruh riwayat obrolan pra-login Anda dari memori browser seutuhnya!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Bersihkan!',
                        cancelButtonText: 'Batal',
                        customClass: { popup: 'custom-swal-popup' },
                        showClass: { popup: 'animate__animated animate__zoomIn animate__faster' },
                        hideClass: { popup: 'animate__animated animate__fadeOut animate__faster' }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (dynamicChatArea) dynamicChatArea.innerHTML = '';
                            Swal.fire({ title: 'MIRA AI: Cleared!', text: 'Seluruh histori obrolan Anda di platform SIPESAT telah terhapus.', icon: 'success', timer: 2000, showConfirmButton: false });
                        }
                    });
                });
            }

            /* SPEECH TO TEXT */
            if (btnVoice && inputPesan) {
                const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                if (SpeechRecognition) {
                    const recognition = new SpeechRecognition();
                    recognition.lang = 'id-ID';
                    recognition.interimResults = false;
                    recognition.maxAlternatives = 1;

                    btnVoice.addEventListener('click', function(e) {
                        e.stopPropagation();
                        btnVoice.classList.remove('btn-voice-hint-pulse');
                        if (btnVoice.classList.contains('btn-voice-active')) { recognition.stop(); } else { recognition.start(); }
                    });

                    recognition.onstart = function() {
                        btnVoice.classList.add('btn-voice-active');
                        if(iconMicStatic) iconMicStatic.style.display = 'none';
                        if(iconMicWave) iconMicWave.style.display = 'flex';
                        inputPesan.placeholder = "Mendengarkan suaramu...";
                    };

                    recognition.onspeechend = function() { recognition.stop(); };
                    recognition.onend = function() {
                        btnVoice.classList.remove('btn-voice-active');
                        if(iconMicStatic) iconMicStatic.style.display = 'inline-block';
                        if(iconMicWave) iconMicWave.style.display = 'none';
                        inputPesan.placeholder = "Ketik pertanyaanmu...";
                    };
                    recognition.onresult = function(event) {
                        const hasilSuara = event.results[0][0].transcript;
                        inputPesan.value = hasilSuara;
                        setTimeout(kirimPesanChatNative, 400);
                    };
                } else { btnVoice.style.display = 'none'; }
            }
        });
    </script>
    <script>
        window.tutupTooltipSelamanya = function() { var t = document.getElementById('ai-tooltip'); if (t) t.style.display = 'none'; localStorage.setItem('smartTooltipShown', 'true'); if (window._ttTimeout) clearTimeout(window._ttTimeout); };
        (function() { var t = document.getElementById('ai-tooltip'); if (!t) return; if (localStorage.getItem('smartTooltipShown')) { t.style.display = 'none'; } else { window._ttTimeout = setTimeout(function() { window.tutupTooltipSelamanya(); }, 15000); } })();
    </script>
</body>
</html>