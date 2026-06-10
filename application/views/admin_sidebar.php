<nav class="navbar navbar-dark bg-primary sticky-top d-md-none shadow-sm" style="z-index: 1050;">
    <div class="container-fluid px-2 d-flex justify-content-between align-items-center">
        <button class="navbar-toggler border-0 px-2 py-2" type="button" 
        data-bs-toggle="offcanvas" 
        data-bs-target="#adminSidebar" 
        aria-controls="adminSidebar"
        style="z-index: 9999; cursor: pointer; position: relative !important;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <span class="navbar-brand fw-bold fs-6 mb-0 text-truncate" style="letter-spacing: 1px;">PANEL ADMIN</span>

        <button type="button" class="btn btn-sm btn-danger rounded-pill shadow-sm d-flex justify-content-center align-items-center px-3" onclick="konfirmasiLogoutAdmin('<?= base_url('auth/logout') ?>')" style="background: linear-gradient(135deg, #ea4335, #b31412); border: none; padding-top: 6px; padding-bottom: 6px;">
            <i class="bi bi-power text-white me-1" style="font-size: 1rem;"></i> 
            <span class="text-white fw-bold" style="font-size: 0.8rem; letter-spacing: 0.5px;">Logout</span>
        </button>
    </div>
</nav>

<!-- TOMBOL HAMBURGER UNTUK PC/DESKTOP TOGGLE SIDEBAR -->
<button class="btn btn-primary d-none d-md-flex align-items-center justify-content-center position-fixed shadow-sm" id="desktopToggleBtn" onclick="toggleSidebarDesktop()" style="top: 15px; left: 15px; z-index: 1060; width: 40px; height: 40px; border-radius: 10px;">
    <i class="bi bi-list fs-4"></i>
</button>

<div class="offcanvas-md offcanvas-start bg-primary text-white" id="adminSidebar" style="width: 280px; height: 100dvh; position: fixed; box-shadow: 10px 0 30px rgba(0,0,0,0.2); z-index: 1040; overflow-y: auto;">

    <div class="offcanvas-header border-bottom border-light border-opacity-25 d-flex justify-content-between align-items-center p-4 sticky-top bg-primary">
        <h5 class="offcanvas-title fw-bold m-0"><i class="bi bi-rocket-takeoff me-2 text-warning"></i>SIPESAT ADMIN</h5>
        <button type="button" class="btn-close btn-close-white d-md-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar"></button>
    </div>
    
    <div class="offcanvas-body p-0">
        <div class="list-group list-group-flush pb-3">

            <div class="px-4 mt-4 mb-2">
                <small class="text-warning fw-bold" style="letter-spacing: 1.5px; font-size: 0.7rem;">OPERASIONAL LOKET</small>
            </div>

            <a href="<?= base_url('akademik') ?>" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4 position-relative" style="background: linear-gradient(90deg, rgba(255,193,7,0.12) 0%, rgba(0,0,0,0) 100%);">
    <i class="bi bi-qr-code-scan me-3 fs-5 align-middle text-warning animate__animated animate__pulse animate__infinite" style="display:inline-block;"></i> 
    <span class="align-middle fw-bold text-warning">Scanner QR</span>
    <span class="position-absolute top-50 end-0 translate-middle-y me-4">
        <span class="badge bg-danger rounded-pill shadow-sm animate__animated animate__flash animate__infinite" style="font-size: 0.55rem; font-weight: 900; letter-spacing: 0.5px; animation-duration: 2s;">LIVE</span>
    </span>
</a>

            <div class="px-4 mt-4 mb-2">
                <small class="text-info fw-bold" style="letter-spacing: 1.5px; font-size: 0.7rem;">Menu Utama</small>
            </div>
            
            <a href="<?= base_url('admin/pengajuan') ?>" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4 d-flex align-items-center justify-content-between position-relative">
                <div>
                    <i class="bi bi-speedometer2 me-3 fs-5 align-middle"></i> 
                    <span class="align-middle fw-semibold">Beranda</span>
                </div>
                <div id="wrapper-live-bell" class="d-flex align-items-center gap-1.5" style="display:none !important;">
                    <i class="bi bi-bell-fill text-warning animate__animated" id="icon-lonceng-live" style="font-size:1rem;"></i>
                    <span class="badge bg-danger rounded-pill shadow-sm" id="badge-counter-live" style="font-size: 0.55rem; font-weight:900;" title="Ajuan Belum Diproses">0</span>
                </div>
            </a>
            
            <a href="<?= base_url('admin/template') ?>" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4">
                <i class="bi bi-file-earmark-word me-3 fs-5 align-middle"></i> <span class="align-middle fw-semibold">Pusat Template Surat</span>
            </a>
             <a href="<?= base_url('admin/e_office') ?>" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4">
               <i class="bi bi-archive-fill me-3 fs-5 align-middle"></i><span class="align-middle fw-semibold">E-Office & Arsip</span>
            </a>

            <?php if ($this->session->userdata('role') == 'admin'): ?>
            <a href="<?= base_url('admin/laporan_akreditasi') ?>" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4">
                <i class="bi bi-file-earmark-bar-graph me-3 fs-5 align-middle"></i> 
                <span class="align-middle fw-semibold">Laporan Akreditasi</span>
            </a>
            <?php endif; ?>

            <div class="px-4 mt-4 mb-2">
                <small class="text-info fw-bold" style="letter-spacing: 1.5px; font-size: 0.7rem;">Pengaturan</small>
            </div>

            <a href="javascript:void(0)" onclick="bukaMenuProteksi('<?= base_url('admin/users') ?>', 'Konfigurasi Master User')" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4">
                <i class="bi bi-people me-3 fs-5 align-middle"></i> <span class="align-middle fw-semibold">Master User</span>
            </a>

            <?php if ($this->session->userdata('role') == 'admin'): ?>
            <a href="javascript:void(0)" onclick="bukaMenuProteksi('<?= base_url('admin/setting_pengesahan') ?>', 'Konfigurasi Master Pimpinan')" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4">
                <i class="bi bi-person-badge me-3 fs-5 align-middle"></i> <span class="align-middle fw-semibold">Master Pimpinan</span>
            </a>
            
            <a href="javascript:void(0)" onclick="bukaMenuProteksi('<?= base_url('admin/ai_knowledge') ?>', 'Pangkalan Otak SMART MIPA AI')" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4 position-relative">
                <i class="bi bi-robot me-3 fs-5 align-middle text-warning"></i> 
                <span class="align-middle fw-semibold">Kelola Data AI</span>
                <span class="position-absolute top-50 end-0 translate-middle-y me-4">
                    <span class="badge bg-warning text-dark rounded-pill shadow-sm" style="font-size: 0.6rem; font-weight: 900; letter-spacing: 0.5px;">NEW</span>
                </span>
            </a>

            <a href="javascript:void(0)" onclick="bukaMenuProteksi('<?= base_url('admin/setting_pelayanan') ?>', 'Manajemen Jam Operasional')" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4">
                <i class="bi bi-clock-history me-3 fs-5 align-middle"></i>
                <span class="align-middle fw-semibold">Jam Operasional</span>
            </a>
            <?php endif; ?>

            <div class="px-4 mt-4 mb-2">
                <small class="text-warning fw-bold" style="letter-spacing: 1.5px; font-size: 0.7rem;"><i class="bi bi-stars me-1"></i> Fitur Pengembangan</small>
            </div>

            <a href="<?= base_url('pelayanan_admin/analytics') ?>" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4 opacity-75">
    <i class="bi bi-graph-up-arrow me-3 fs-5 align-middle"></i> 
    <span class="align-middle fw-medium">AI Analytics</span>
    <span class="badge bg-warning text-dark ms-2" style="font-size: 0.6rem;">PRO</span>
</a>
            
            <a href="javascript:void(0)" onclick="fiturMasaDepan('WhatsApp Bot Auto-Reply')" class="list-group-item list-group-item-action bg-primary text-white border-0 py-2 px-4 opacity-75">
                <i class="bi bi-chat-dots me-3 fs-5 align-middle"></i> 
                <span class="align-middle fw-medium">WA Bot Config</span>
                <span class="badge bg-warning text-dark ms-2" style="font-size: 0.6rem;">PRO</span>
            </a>

            <hr class="my-4 mx-4 border-light border-opacity-25">

            <div class="px-4 pb-4">
                <button type="button" onclick="konfirmasiLogoutAdmin('<?= base_url('auth/logout') ?>')" class="btn btn-danger w-100 fw-bold shadow-sm text-start px-4 py-2" style="border-radius: 12px; background: linear-gradient(135deg, #ea4335, #b31412); border: none;">
                    <i class="bi bi-power me-3 fs-5 align-middle"></i> <span class="align-middle">Logout System</span>
                </button>
            </div>
            
        </div>
    </div>
</div>

<style>
    #adminSidebar::-webkit-scrollbar { width: 6px; }
    #adminSidebar::-webkit-scrollbar-track { background: transparent; }
    #adminSidebar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 10px; }
    #adminSidebar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.4); }
    
    /* RE-ENGINEERING CORE DESKTOP COLLAPSE ENGINE */
    @media (min-width: 768px) {
        #adminSidebar { transform: none; visibility: visible; left: 0; transition: left 0.3s ease; }
        body.sidebar-closed #adminSidebar { left: -280px; }
        body.sidebar-closed .sidebar-space { margin-left: 0 !important; }
        body:not(.sidebar-closed) .sidebar-space { margin-left: 280px !important; }
        body:not(.sidebar-closed) #desktopToggleBtn { left: 295px !important; transition: left 0.3s ease; }
        body.sidebar-closed #desktopToggleBtn { left: 15px !important; transition: left 0.3s ease; }
        /* Perbaikan overlay button header atas */
        .sidebar-space { padding-top: 75px !important; }
    }
    @media (max-width: 767.98px) {
        #desktopToggleBtn { display: none !important; }
        #adminSidebar { height: 100dvh !important; overflow-y: auto !important; -webkit-overflow-scrolling: touch; z-index: 1045 !important; }
        .offcanvas-backdrop { z-index: 1040 !important; }
    }
</style>

<!-- SCRIPT PANGKALAN UTAMA SIDEBAR CORE -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function toggleSidebarDesktop() {
        document.body.classList.toggle('sidebar-closed');
    }

    function tutupSidebarMobile() {
        if (window.innerWidth < 768) { 
            var sidebarEl = document.getElementById('adminSidebar');
            try {
                var instance = bootstrap.Offcanvas.getInstance(sidebarEl);
                if(instance) instance.hide();
            } catch(e) {}
        }
    }

    function bukaMenuProteksi(targetUrl, namaModul) {
        tutupSidebarMobile();
        setTimeout(() => {
            Swal.fire({
                title: '<i class="bi bi-lock-fill text-primary fs-2"></i>',
                html: `
                    <div style="text-align: center; font-family: 'Segoe UI', sans-serif;">
                        <h6 class="fw-bold mb-2" style="color: #1e293b;">Menu Pengaturan Terkunci</h6>
                        <p class="text-muted mb-3" style="font-size: 0.85rem;">Modul [${namaModul}] memerlukan kode akses khusus admin.</p>
                        <div class="p-3 mb-3 text-start rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.8rem; color: #475569;">
                            <i class="bi bi-person-circle text-primary"></i> <b>Kontak IT Support:</b><br>Jika memerlukan akses ke halaman ini, silakan hubungi <b>Yuda Hanifan</b> di Bagian IT FMIPA.
                        </div>
                        <span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">Masukkan Kode Akses:</span>
                    </div>
                `,
                input: 'password',
                inputAttributes: {
                    autocapitalize: 'off', autocorrect: 'off', placeholder: '••••',
                    style: 'text-center; font-weight:700; letter-spacing:6px; font-size:1.2rem; border-radius:10px; margin-top:8px; max-width:180px;'
                },
                showCancelButton: true, confirmButtonColor: '#0d6efd', cancelButtonColor: '#6c757d', confirmButtonText: 'Buka Menu', cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4 border-0' }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (result.value === 'fmipa#admin') {
                        Swal.fire({ toast: true, position: 'top', icon: 'success', title: 'Akses diterima! 👍', showConfirmButton: false, timer: 1000 })
                        .then(() => { window.location.replace(targetUrl);});
                    } else {
                        Swal.fire({ icon: 'error', title: 'Akses Gagal', text: 'Waduh...Kode akses salah.', confirmButtonColor: '#dc3545' });
                    }
                }
            });
        }, 400);
    }

    function konfirmasiLogoutAdmin(url) {
        tutupSidebarMobile(); 
        setTimeout(() => {
            Swal.fire({
                title: 'SIPESAT - Akhiri Sesi Admin?',
                text: "Mifantist yakin ingin keluar? Sesi operasional Anda di panel kendali SIPESAT akan disudahi demi menjaga kerahasiaan data.",
                icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#ea4335', cancelButtonColor: '#6c757d', confirmButtonText: '<i class="bi bi-power me-1"></i> Ya, Keluar', cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ toast: true, position: 'top', icon: 'success', title: 'SIPESAT: Logged Out! 👋', showConfirmButton: false, timer: 1000 })
                    .then(() => { window.location.href = url; });
                }
            });
        }, 400); 
    }

    function fiturMasaDepan(namaFitur) {
        tutupSidebarMobile(); 
        setTimeout(() => {
            Swal.fire({
                position: 'center', icon: 'info',
                title: '<span style="font-weight: 900; letter-spacing: 1px;">UNDER CONSTRUCTION 🚧</span>',
                html: `<div style="font-size: 1.1rem; font-weight: 600; margin-top: 10px;">Modul <br><b style="font-size: 1.3rem; text-transform: uppercase; background: #000; color: #FFD700; padding: 2px 10px; border-radius: 5px; display: inline-block; margin: 10px 0;">${namaFitur}</b><br>sedang diracik oleh <b>YuHaSa-Dev</b>.</div>`,
                showConfirmButton: false, timer: 2000, timerProgressBar: true, width: '450px', 
                background: 'linear-gradient(145deg, #FFD700, #DAA520)', color: '#1a1a1a', iconColor: '#1a1a1a'
            });
        }, 400);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const sidebarEl = document.getElementById('adminSidebar');
        document.querySelectorAll('#adminSidebar a[href]').forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth < 768) {
                    try {
                        var sidebar = bootstrap.Offcanvas.getInstance(sidebarEl);
                        if (sidebar) { sidebar.hide(); }
                    } catch (e) {}
                }
            });
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (Notification.permission !== "granted" && Notification.permission !== "denied") {
            Notification.requestPermission();
        }

        let audioUnlocked = false;
        document.body.addEventListener('click', function() { audioUnlocked = true; }, { once: true });

        let lastIdGlobal = 0;
        
        function playGlobalSpam() {
            if (!audioUnlocked) return; 
            let audioSrc = '<?= base_url("assets/audio/notif_surat.mp3") ?>';
            let audio = new Audio(audioSrc);
            audio.play().catch(e => console.log("Audio ditahan browser"));
        }

        function pushNativeNotification(title, message) {
            if (Notification.permission === "granted") {
                let notif = new Notification(title, { body: message });
                notif.onclick = function() { window.focus(); };
            }
        }

        function sinkronisasiLoncengGetar() {
            fetch("<?= base_url('admin/cek_pengajuan_baru') ?>")
            .then(response => response.text())
            .then(total => {
                let count = parseInt(total);
                const wrapperBell = document.getElementById('wrapper-live-bell');
                const badgeLive = document.getElementById('badge-counter-live');
                const iconLive = document.getElementById('icon-lonceng-live');

                if (count > 0 && badgeLive && wrapperBell && iconLive) {
                    wrapperBell.setAttribute('style', 'display: flex !important;');
                    badgeLive.textContent = count;
                    iconLive.classList.remove('animate__swing');
                    void iconLive.offsetWidth; 
                    iconLive.classList.add('animate__swing');
                } else if (wrapperBell) {
                    wrapperBell.setAttribute('style', 'display: none !important;');
                }
            }).catch(e => console.error("Error Live Counter:", e));
        }

        sinkronisasiLoncengGetar();

        setInterval(function() {
            sinkronisasiLoncengGetar();

            fetch("<?= base_url('admin/agenda_arsip_office') ?>")
                .then(response => response.text())
                .then(data => {
                    let currentMaxId = parseInt(data);
                    if (lastIdGlobal > 0 && currentMaxId > lastIdGlobal) {
                        playGlobalSpam(); 
                        pushNativeNotification("🚨 Dokumen Baru Masuk!", "Ada pengajuan surat baru di SIPESAT. Segera periksa di sistem!");

                        if(window.location.href.includes('admin/pengajuan')) {
                            Swal.fire({ 
                                toast: true, position: 'top-end', icon: 'info', 
                                title: 'SIPESAT: Masuk Pengajuan Baru!', 
                                text: 'MIRA AI otomatis menyegarkan antrean data...', showConfirmButton: false, timer: 2500
                            });
                            setTimeout(() => { location.reload(); }, 2500);
                        } else {
                            Swal.fire({ 
                                toast: true, position: 'top-end', icon: 'info', 
                                title: 'SIPESAT - Surat Baru Masuk!', 
                                text: 'Silakan periksa menu Pusat Kendali Pengajuan bray.', showConfirmButton: false, timer: 4000,
                                customClass: { popup: 'rounded-4 shadow-lg border border-info' }
                            });
                        }
                    }
                    if(currentMaxId > 0) { lastIdGlobal = currentMaxId; }
                })
                .catch(error => console.error('Radar SIPESAT Offline:', error));
        }, 5000);
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let link = document.querySelector("link[rel~='icon']");
        if (!link) {
            link = document.createElement('link');
            link.rel = 'icon';
            document.head.appendChild(link);
        }
        // Menembak langsung logo resmi asset FMIPA UNIGA lu bray!
        link.href = '<?= base_url("assets/img/fmipa.png") ?>';
        link.type = 'image/png';
    });
</script>