<?php 
    $segment = $this->uri->segment(1); 
    
    // Hitung surat yang BELUM DIBACA sama user (is_read_user = 0)
    $ci =& get_instance();
    $user_id = $ci->session->userdata('user_id');
    $total_notif = $ci->db->get_where('pengajuan', ['user_id' => $user_id, 'is_read_user' => 0])->num_rows();
?>
<style>
    /* ========================================================================
       🚨 SWEETALERT2 Z-INDEX OVERRIDE
       ======================================================================== */
    .swal2-container { 
        z-index: 100000 !important; 
        font-family: 'Segoe UI', system-ui, sans-serif !important; 
        backdrop-filter: blur(5px); 
    }
    .custom-swal-popup { 
        border-radius: 24px !important; 
        background: rgba(255, 255, 255, 0.95) !important; 
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important; 
        border: 1px solid rgba(226, 232, 240, 0.8) !important; 
    }

    /* ========================================================================
       💎 GLASSMORPHISM BOTTOM NAVIGATION (LOGIKA ASLI DIJAGA KETAT)
       ======================================================================== */
    .bottom-nav {
        position: fixed; bottom: 0; left: 0; width: 100%; 
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(20px);
        box-shadow: 0 -10px 30px rgba(0,0,0,0.06); 
        border-top: 1px solid rgba(255, 255, 255, 0.8);
        display: flex; justify-content: space-around;
        align-items: center; 
        padding: 12px 0; 
        padding-bottom: calc(12px + env(safe-area-inset-bottom));
        z-index: 1050; 
        border-top-left-radius: 35px; 
        border-top-right-radius: 35px;
    }

    .nav-item {
        text-align: center; color: #94a3b8; text-decoration: none; font-size: 0.75rem;
        display: flex; flex-direction: column; align-items: center; 
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        width: 20%; position: relative;
        font-weight: 600;
    }
    
    .nav-item i { font-size: 1.45rem; margin-bottom: 2px; transition: 0.3s; }
    
    /* EFEK ACTIVE (MENU SAAT INI) */
    .nav-item.active { color: var(--bs-primary); font-weight: 800; }
    .nav-item.active i { 
        color: var(--bs-primary); 
        transform: translateY(-4px) scale(1.15); 
        text-shadow: 0 6px 12px rgba(37, 99, 235, 0.4);
    }
    
    /* Titik Kecil di bawah Menu Aktif */
    .nav-item.active::after {
        content: ''; position: absolute; bottom: -10px; width: 5px; height: 5px; 
        background: var(--bs-primary); border-radius: 50%; 
        box-shadow: 0 0 8px var(--bs-primary);
        animation: fadeInDot 0.3s ease-in;
    }
    @keyframes fadeInDot { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }

    /* ========================================================================
       🚀 FLOATING ACTION BUTTON (TENGAH)
       ======================================================================== */
    .nav-item-center { position: relative; top: -30px; width: 20%; display: flex; justify-content: center; }
    .btn-center {
        background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; width: 62px; height: 62px;
        border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 2rem;
        border: 5px solid #ffffff; transition: 0.3s;
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
        animation: pulse-biru 2.5s infinite;
        z-index: 2;
    }
    .btn-center:hover { 
        transform: scale(1.05) translateY(-3px); 
        color: white; 
        box-shadow: 0 12px 25px rgba(37, 99, 235, 0.5); 
    }
    
    .fab-label {
        position: absolute; top: -38px; background: rgba(15, 23, 42, 0.85); color: white; font-size: 0.65rem;
        padding: 5px 14px; border-radius: 12px; font-weight: 800; white-space: nowrap; pointer-events: none;
        backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.1);
        animation: ngambang 3s infinite ease-in-out;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }
    .fab-label::after {
        content: ''; position: absolute; bottom: -5px; left: 50%; transform: translateX(-50%);
        border-width: 5px 6px 0; border-style: solid; border-color: rgba(15, 23, 42, 0.85) transparent transparent transparent;
    }

    /* ========================================================================
       🔔 BADGE NOTIFIKASI & ANIMASI LONCENG
       ======================================================================== */
    .badge-notif {
        position: absolute; top: -4px; right: 12px; 
        background: linear-gradient(135deg, #ef4444, #dc2626); color: white;
        border-radius: 50%; padding: 3px 6px; font-size: 0.65rem; font-weight: 900;
        border: 2px solid #ffffff; line-height: 1; z-index: 10;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
    }
    .bell-ring i { animation: goyang-lonceng 2.5s infinite; transform-origin: top center; display: inline-block; color: #f59e0b; }

    @keyframes pulse-biru {
        0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.5); }
        70% { box-shadow: 0 0 0 15px rgba(37, 99, 235, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
    }
    @keyframes ngambang { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    @keyframes goyang-lonceng {
        0%, 100% { transform: rotate(0); }
        10%, 30%, 50% { transform: rotate(15deg); }
        20%, 40% { transform: rotate(-15deg); }
        60% { transform: rotate(0); }
    }

    /* ========================================================================
       🤖 COMPACT CHATBOX WRAPPER MIRA AI (MELAYANG GLOBAL DI SEMUA HALAMAN)
       ======================================================================== */
    #chatbot-wrapper { position: fixed; bottom: 90px; right: 20px; z-index: 9999; font-family: 'Segoe UI', system-ui, sans-serif; width: 55px; height: 55px; overflow: visible; }
    .pulse-ai { position: relative; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: aiGlow 2.5s infinite; }
    .pulse-ai::before { content: ''; position: absolute; width: 100%; height: 100%; background: inherit; border-radius: 50%; z-index: -1; opacity: 0.6; animation: sonarWave 2s infinite; }
    @keyframes aiGlow { 0% { transform: scale(1); } 50% { transform: scale(1.08); } 100% { transform: scale(1); } }
    @keyframes sonarWave { 0% { transform: scale(1); opacity: 0.6; } 100% { transform: scale(1.8); opacity: 0; } }

    #ai-tooltip { position: absolute; bottom: 8px; right: 70px; background: linear-gradient(135deg, #0f172a, #1e3a8a); color: white; padding: 12px 35px 12px 15px; border-radius: 18px 18px 0px 18px; font-size: 7.5pt; font-weight: 700; width: max-content; max-width: 240px; text-align: left; box-shadow: 0 15px 30px rgba(30, 58, 138, 0.4); border: 1px solid rgba(147, 197, 253, 0.4); line-height: 1.4; backdrop-filter: blur(4px); cursor: pointer; transition: all 0.3s; transform-origin: bottom right; }
    #ai-tooltip:hover { transform: translateY(-3px); box-shadow: 0 18px 35px rgba(30, 58, 138, 0.5); border-color: #34d399; }
    #ai-tooltip::after { content: ''; position: absolute; bottom: 0; right: -8px; width: 0; height: 0; border-top: 10px solid transparent; border-left: 9px solid #1e3a8a; border-bottom: 0px solid transparent; }
    .tooltip-close { position: absolute; top: 6px; right: 8px; background: rgba(255,255,255,0.25); border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 12px; cursor: pointer; color: white; transition: 0.2s; z-index: 10; }
    .tooltip-close:hover { background: rgba(239, 68, 68, 0.8); transform: scale(1.1); }
    .tooltip-action-btn { background: #10b981; color: white; border: none; padding: 3px 8px; border-radius: 6px; font-size: 6.5pt; font-weight: 800; display: inline-flex; align-items: center; gap: 4px; margin-top: 6px; text-transform: uppercase; letter-spacing: 0.5px; transition: 0.2s; }
    
    #btn-chatbot-toggle { width: 55px; height: 55px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); color: white; border: 2px solid #ffffff; cursor: pointer; font-size: 24px; display: flex; align-items: center; justify-content: center; z-index: 2; transition: all 0.3s; }
    #chatbot-box { display: none; width: calc(100vw - 30px); max-width: 360px; height: 450px; background-color: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px); border-radius: 20px; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2); border: 1px solid rgba(226, 232, 240, 0.8); position: absolute; bottom: 70px; right: 0; overflow: hidden; flex-direction: column; transform-origin: bottom right; }
    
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

<div class="bottom-nav">
    <a href="<?php echo base_url('dashboard'); ?>" class="nav-item <?php echo ($segment == 'dashboard' || $segment == '') ? 'active' : ''; ?>">
        <i class="bi bi-house-door-fill"></i><span>Beranda</span>
    </a>
    <a href="<?php echo base_url('riwayat'); ?>" class="nav-item <?php echo ($segment == 'riwayat') ? 'active' : ''; ?>">
        <i class="bi bi-clock-history"></i><span>Riwayat</span>
    </a>
    <div class="nav-item-center">
        <div class="fab-label">Buat Surat</div>
        <a href="<?php echo base_url('pengajuan'); ?>" class="btn-center text-decoration-none">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>
    <a href="<?php echo base_url('notifikasi'); ?>" class="nav-item <?php echo ($segment == 'notifikasi') ? 'active' : ''; ?> <?php echo ($total_notif > 0) ? 'bell-ring' : ''; ?>">
        <?php if($total_notif > 0): ?>
            <span class="badge-notif"><?php echo $total_notif; ?></span>
        <?php endif; ?>
        <i class="bi bi-bell-fill"></i><span>Notif</span>
    </a>
    <a href="<?php echo base_url('profil'); ?>" class="nav-item <?php echo ($segment == 'profil') ? 'active' : ''; ?>">
        <i class="bi bi-person-fill"></i><span>Profil</span>
    </a>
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
            <div class="d-flex align-items-center gap-3">
                <div style="width:35px;height:35px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;"><i class="bi bi-robot"></i></div>
                <div>
                    <div style="font-weight:800;font-size:10pt;">MIRA AI</div>
                    <div style="font-weight:600;font-size:7.5pt;color:#34d399;"><span style="width:6px;height:6px;background:#10b981;border-radius:50%;display:inline-block;"></span> Online 24/7</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button id="btn-clear-chat-trigger" type="button" style="background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);width:30px;height:30px;border-radius:8px;color:#ef4444;cursor:pointer;"><i class="bi bi-trash3-fill"></i></button>
                <button id="btn-close-chat" style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.2);width:30px;height:30px;border-radius:8px;color:white;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
            </div>
        </div>
        <div id="chat-messages-area" style="flex:1;padding:18px 14px;overflow-y:auto;background:#f8fafc;font-size:9pt;">
            <div style="margin-bottom:12px;text-align:left;">
                <div style="background:#fff;color:#1e293b;padding:10px 14px;border-radius:4px 16px 16px 16px;display:inline-block;max-width:88%;box-shadow:0 4px 10px rgba(0,0,0,0.03);border:1px solid #e2e8f0;"><span id="greeting-text"></span></div>
            </div>
            <div id="dynamic-chat-area"></div>
        </div>
        <div style="padding:12px 14px;background:#fff;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <div class="voice-wrapper">
                <button id="btn-voice-chat" type="button" title="Gunakan Suara">
                    <i class="bi bi-mic-fill" id="icon-mic-static"></i>
                    <div class="audio-wave-container" id="icon-mic-wave"><div class="audio-wave-bar"></div><div class="audio-wave-bar"></div><div class="audio-wave-bar"></div></div>
                </button>
            </div>
            <input type="text" id="input-pesan-user" placeholder="Ketik pertanyaanmu..." style="flex:1;padding:10px 16px;border:1px solid #cbd5e1;border-radius:30px;outline:none;font-size:9pt;background:#f8fafc;transition: all 0.3s;">
            <button id="btn-kirim-chat" style="background:linear-gradient(135deg,#10b981,#059669);color:white;border:none;width:38px;height:38px;border-radius:50%;cursor:pointer;"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>
</div>

<!-- CENTRALIZED SCRIPT ENGINE (ANTI-CRASH) -->
<script>
    // 🔥 AMAN TERKENDALI: LOGIKA LOGOUT DINASIONALISASI DI LEVEL CORE
    function konfirmasiLogout(logoutUrl) {
        Swal.fire({
            title: 'SIPESAT - Logout',
            text: "Mifantist yakin ingin keluar? Sesi akademik Anda di SIPESAT akan disudahi oleh MIRA AI demi keamanan akun.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'custom-swal-popup' },
            showClass: { popup: 'animate__animated animate__zoomIn animate__faster' },
            hideClass: { popup: 'animate__animated animate__fadeOut animate__faster' }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = logoutUrl;
            }
        });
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
        
        // KIOSK DATA DETECTOR
        const fileInputKiosk = document.getElementById('file_cetak_mandiri');
        const boxKiosk = document.getElementById('kioskTriggerBox');
        const contentKiosk = document.getElementById('kiosk-upload-content');
        const directForm = document.getElementById('formCetakDirect');

        if (boxKiosk && fileInputKiosk) {
            boxKiosk.addEventListener('click', function() { fileInputKiosk.click(); });
        }
        if(fileInputKiosk && contentKiosk) {
            fileInputKiosk.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    const namaFile = this.files[0].name;
                    if (!namaFile.toLowerCase().endsWith('.pdf')) {
                        Swal.fire({ icon: 'error', title: 'Format Salah!', text: 'Sistem menolak dokumen. Hanya file berekstensi .pdf asli yang diizinkan!', confirmButtonColor: '#ef4444' });
                        fileInputKiosk.value = ''; return;
                    }
                    contentKiosk.innerHTML = `<i class="bi bi-file-earmark-check-fill text-success mb-2 d-inline-block animate__animated animate__bounceIn" style="font-size: 2.8rem;"></i><h6 class="fw-bold text-success small mb-1">Dokumen PDF Terkunci!</h6><p class="text-secondary small mb-0 font-monospace" style="font-size:0.75rem">${namaFile}</p>`;
                    boxKiosk.style.borderColor = '#10b981'; boxKiosk.style.backgroundColor = '#f0fdf4';
                }
            });
        }
        if (directForm && fileInputKiosk) {
            directForm.addEventListener('submit', function(event) {
                event.preventDefault(); 
                const fileUpload = fileInputKiosk.files[0]; if (!fileUpload) return;
                const btnSubmit = document.getElementById('btnSubmitDirect');
                btnSubmit.disabled = true; btnSubmit.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Transmisi...`;
                fetch('<?= base_url("dashboard/cetak_mandiri_langsung") ?>', { method: 'POST', body: new FormData(directForm) })
                .then(res => res.json()).then(hasil => {
                    btnSubmit.disabled = false; btnSubmit.innerHTML = `Alirkan Dokumen ke Printer`;
                    const instanceModal = bootstrap.Modal.getInstance(document.getElementById('kioskMandiriModal'));
                    if (instanceModal) instanceModal.hide();
                    if (hasil.status === 'success') {
                        Swal.fire({ icon: 'success', title: 'Transmisi Sukses! 🎉', html: `<div class="text-center my-3"><img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${hasil.md5_id}" style="width: 170px;"><div class="font-monospace fw-bold text-dark mt-3">TIKET ID: SIPESAT-${hasil.readable_id}</div></div>`, confirmButtonColor: '#1e3a8a' });
                        directForm.reset();
                    } else { Swal.fire({ icon: 'error', title: 'Gagal!', text: hasil.message, confirmButtonColor: '#ef4444' }); }
                }).catch(() => { btnSubmit.disabled = false; btnSubmit.innerHTML = `Alirkan Dokumen ke Printer`; });
            });
        }

        if (!btnToggle || !chatBox) return;

        let salamWaktu = "Sampurasun";
        const jam = new Date().getHours();
        if (jam >= 3 && jam < 11) salamWaktu = "Wilujeung Enjing";
        else if (jam >= 11 && jam < 15) salamWaktu = "Wilujeung Siang";
        else if (jam >= 15 && jam < 18) salamWaktu = "Wilujeung Sonten";
        else salamWaktu = "Wilujeung Wengi";

        const currentUserId = "<?php echo $this->session->userdata('user_id') ?: 'guest'; ?>";
        const currentUserName = "<?php echo html_escape($this->session->userdata('nama_lengkap') ?: 'Tamu'); ?>"; 
        const userFirstName = currentUserName.split(' ')[0];

        const txtSapaan = `${salamWaktu}, ${userFirstName}! 👋 Ada yang bisa MIRA AI bantu seputar administrasi surat di SIPESAT FMIPA? Sini, cerita aja! 😊✨`;
        const speedKetik = 25;
        let indexKetik = 0, hasTypedOnOpen = false;
        
        const savedOpenState = localStorage.getItem('chatbot_open_state_' + currentUserId);
        const savedHtmlHistory = localStorage.getItem('chatbot_html_history_' + currentUserId);

        if (savedHtmlHistory && dynamicChatArea) {
            dynamicChatArea.innerHTML = savedHtmlHistory;
            let tg = document.getElementById("greeting-text");
            if (tg) tg.innerHTML = txtSapaan;
        }
        if (savedOpenState === 'open') {
            chatBox.style.display = 'flex';
            if(aiTooltip) aiTooltip.style.display = 'none';
            scrollChatToBottom();
        }

        function jalankanEfekKetik() { 
            if (indexKetik < txtSapaan.length) { 
                let tg = document.getElementById("greeting-text"); 
                if (tg) { 
                    let karakterSekarang = txtSapaan.charAt(indexKetik);
                    tg.innerHTML += (karakterSekarang === '\n') ? '<br>' : karakterSekarang;
                    indexKetik++; setTimeout(jalankanEfekKetik, speedKetik); scrollChatToBottom(); 
                } 
            } 
        }
        function scrollChatToBottom() { if (messagesArea) messagesArea.scrollTop = messagesArea.scrollHeight; }
        function saveChatHistory() { if (dynamicChatArea) { localStorage.setItem('chatbot_html_history_' + currentUserId, dynamicChatArea.innerHTML); } }
        
        btnToggle.addEventListener('click', function() {
            if (chatBox.style.display === 'none' || chatBox.style.display === '') {
                chatBox.style.display = 'flex'; chatBox.classList.remove("animate__fadeOutDown"); chatBox.classList.add("animate__fadeInUp", "animate__faster");
                if(aiTooltip) aiTooltip.style.display = 'none'; scrollChatToBottom();
                localStorage.setItem('chatbot_open_state_' + currentUserId, 'open');
                if (!hasTypedOnOpen) { 
                    let tg = document.getElementById("greeting-text"); 
                    if (tg) { tg.innerHTML = savedHtmlHistory ? txtSapaan : ''; if(!savedHtmlHistory) jalankanEfekKetik(); }
                    hasTypedOnOpen = true; 
                }
                if (btnVoice && !btnVoice.classList.contains('btn-voice-active')) {
                    btnVoice.classList.add('btn-voice-hint-pulse');
                    if(inputPesan) { inputPesan.placeholder = "🎙️ Klik ikon Mic untuk bicara..."; }
                    setTimeout(() => { btnVoice.classList.remove('btn-voice-hint-pulse'); if(inputPesan) inputPesan.placeholder = "Ketik pertanyaanmu..."; }, 4500);
                }
            } else { tutunKotakChat(); }
        });

        if (btnClose) btnClose.addEventListener('click', tutunKotakChat);
        function tutunKotakChat() { 
            chatBox.classList.remove("animate__fadeInUp"); chatBox.classList.add("animate__fadeOutDown"); 
            localStorage.setItem('chatbot_open_state_' + currentUserId, 'close');
            setTimeout(() => { chatBox.style.display = 'none'; if(aiTooltip) aiTooltip.style.display = 'block'; }, 200); 
        }
        
        function kirimPesanChatNative() {
            if (!inputPesan || !dynamicChatArea) return;
            var pesan = inputPesan.value.trim(); if (pesan === '') return;
            dynamicChatArea.insertAdjacentHTML('beforeend', `<div style="margin-bottom:12px;text-align:right;"><span style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);color:white;padding:10px 14px;border-radius:16px 16px 2px 16px;display:inline-block;max-width:85%;">${pesan}</span></div>`);
            inputPesan.value = ''; scrollChatToBottom(); saveChatHistory();
            let loadingId = 'loading-' + Date.now();
            dynamicChatArea.insertAdjacentHTML('beforeend', `<div id="${loadingId}" style="margin-bottom:12px;text-align:left;"><span style="background:#fff;color:#64748b;padding:8px 14px;border-radius:4px 16px 16px 16px;display:inline-flex;align-items:center;gap:8px;border:1px solid #e2e8f0;"><span class="spinner-grow spinner-grow-sm text-primary"></span> Mengetik...</span></div>`);
            scrollChatToBottom();
            
            fetch("<?= base_url('chatbot/kirim_pesan') ?>", { method: "POST", headers: { "Content-Type": "application/x-www-form-urlencoded" }, body: new URLSearchParams({ pesan: pesan, user_name: currentUserName }) })
            .then(res => res.json()).then(data => { var lb = document.getElementById(loadingId); if (lb) lb.remove(); dynamicChatArea.insertAdjacentHTML('beforeend', `<div style="margin-bottom:12px;text-align:left;"><span style="background:#fff;color:#1e293b;padding:10px 14px;border-radius:4px 16px 16px 16px;display:inline-block;max-width:90%;border:1px solid #e2e8f0;white-space:pre-line;">${data.reply}</span></div>`); scrollChatToBottom(); saveChatHistory(); })
            .catch(() => { var lb = document.getElementById(loadingId); if (lb) lb.remove(); });
        }
        if (btnKirim) btnKirim.addEventListener('click', kirimPesanChatNative);
        if (inputPesan) inputPesan.addEventListener('keypress', function(e) { if (e.key === 'Enter') { e.preventDefault(); kirimPesanChatNative(); } });
        
        // 🔥 CONFIRM CLEAR CHAT CUSTOM SIPESAT & MIRA AI
        if (btnClearChat) {
            btnClearChat.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({ 
                    title: 'SIPESAT - Hapus Memori', 
                    text: 'Mifantist yakin? Perintah ini membuat MIRA AI menghapus seluruh riwayat obrolan dari memori browser seutuhnya!', 
                    icon: 'warning', 
                    showCancelButton: true, 
                    confirmButtonColor: '#dc2626', 
                    cancelButtonColor: '#64748b', 
                    confirmButtonText: 'Ya, Bersihkan!', 
                    cancelButtonText: 'Batal', 
                    customClass: { popup: 'custom-swal-popup' } 
                }).then((result) => {
                    if (result.isConfirmed) {
                        localStorage.removeItem('chatbot_html_history_' + currentUserId);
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
                const recognition = new SpeechRecognition(); recognition.lang = 'id-ID';
                btnVoice.addEventListener('click', function(e) { e.stopPropagation(); if (btnVoice.classList.contains('btn-voice-active')) { recognition.stop(); } else { recognition.start(); } });
                recognition.onstart = function() { btnVoice.classList.add('btn-voice-active'); if(iconMicStatic) iconMicStatic.style.display = 'none'; if(iconMicWave) iconMicWave.style.display = 'flex'; };
                recognition.onend = function() { btnVoice.classList.remove('btn-voice-active'); if(iconMicStatic) iconMicStatic.style.display = 'inline-block'; if(iconMicWave) iconMicWave.style.display = 'none'; };
                recognition.onresult = function(event) { inputPesan.value = event.results[0][0].transcript; setTimeout(kirimPesanChatNative, 400); };
            }
        }
    });
</script>
<script>
    window.tutupTooltipSelamanya = function() { 
        var t = document.getElementById('ai-tooltip'); if (t) t.style.display = 'none'; 
        localStorage.setItem('dashboardTooltipShown', 'true'); if (window._ttTimeout) clearTimeout(window._ttTimeout); 
    };
    (function() { 
        var t = document.getElementById('ai-tooltip'); if (!t) return; 
        if (localStorage.getItem('dashboardTooltipShown')) { t.style.display = 'none'; } 
        else { window._ttTimeout = setTimeout(function() { window.tutupTooltipSelamanya(); }, 15000); } 
    })();
</script>