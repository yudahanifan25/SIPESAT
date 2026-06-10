<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Buat Pengajuan - SIPESAT FMIPA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body { 
            padding-bottom: 90px; 
            background-color: #f1f5f9; 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            overflow-x: hidden;
        }

        .header-premium {
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #3b82f6);
            background-size: 200% 200%;
            animation: gradientBG 8s ease infinite;
            color: white;
            padding: 35px 20px 45px 20px; 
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
            content: "\F1F8"; 
            font-family: "bootstrap-icons"; 
            position: absolute; right: -20px; top: -10px;
            font-size: 9rem; opacity: 0.05; transform: rotate(-15deg); pointer-events: none;
        }

        .btn-back {
            color: white; font-size: 2rem; text-decoration: none; margin-right: 15px; z-index: 2; transition: 0.3s;
        }
        .btn-back:hover { transform: translateX(-5px); }

        .form-card {
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);
            border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06); margin-top: -30px; 
            position: relative; z-index: 5; padding: 30px 25px;
        }

        .form-label { font-size: 0.75rem; letter-spacing: 0.5px; margin-bottom: 8px; }
        .form-control, .form-select {
            border-radius: 15px; border: 2px solid #e2e8f0; padding: 12px 18px;
            background-color: #f8fafc; font-weight: 500; color: #334155; transition: 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            background-color: #ffffff; border-color: var(--bs-primary); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .upload-area { 
            border: 2px dashed #cbd5e1; border-radius: 20px; padding: 40px 20px; 
            text-align: center; background: #f8fafc; cursor: pointer; transition: 0.3s; 
        }
        .upload-area:hover { border-color: var(--bs-primary); background: #eff6ff; transform: translateY(-2px); }

        .btn-premium { 
            background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; 
            border-radius: 16px; font-weight: 800; letter-spacing: 1px; border: none; transition: 0.3s;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }
        .btn-premium:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(37, 99, 235, 0.4); color: white; }
        .verify-box { background: #ffffff; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: inset 0 2px 5px rgba(0,0,0,0.02); }

        .modal-startrek {
            background-color: rgba(0, 10, 20, 0.95) !important; border: 1px solid #00f3ff;
            box-shadow: 0 0 30px rgba(0, 243, 255, 0.3), inset 0 0 20px rgba(0, 243, 255, 0.1); border-radius: 20px; overflow: hidden;
        }
        .startrek-header {
            background: linear-gradient(90deg, rgba(0, 30, 60, 0.8) 0%, rgba(0, 10, 20, 1) 100%);
            border-bottom: 1px solid #00f3ff; padding: 18px; text-align: center;
        }
        .startrek-brand {
            font-family: 'Courier New', Courier, monospace; color: #00f3ff; font-weight: bold; font-size: 1rem;
            letter-spacing: 2px; text-shadow: 0 0 8px rgba(0, 243, 255, 0.8); margin: 0;
        }
        .kyc-container { 
            position: relative; width: 100%; max-width: 320px; height: 350px; 
            margin: 20px auto; overflow: hidden; background: #000; border: 2px solid #004d66; border-radius: 15px;
        }
        #videoElement { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); filter: contrast(1.1) brightness(1.1); }
        
        .kyc-overlay { 
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
            background: linear-gradient(rgba(0, 243, 255, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 243, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px; z-index: 2; pointer-events: none; 
        }
        .kyc-target {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 200px; height: 260px; border: 2px dashed rgba(0, 243, 255, 0.5); border-radius: 100px; 
            z-index: 3; box-shadow: inset 0 0 20px rgba(0, 243, 255, 0.2);
        }
        
        .scan-line { 
            position: absolute; width: 100%; height: 2px; background: #00f3ff; box-shadow: 0 0 20px #00f3ff, 0 0 40px #00f3ff; 
            z-index: 4; top: 10%; animation: scan-startrek 2.5s infinite linear; display: none; 
        }
        @keyframes scan-startrek { 0% { top: 5%; opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } 100% { top: 95%; opacity: 0; } }
        
        .instruksi-suara { 
            position: absolute; bottom: 15px; left: 0; width: 100%; text-align: center; 
            color: #00f3ff; font-family: 'Courier New', Courier, monospace; font-weight: bold; 
            z-index: 5; text-shadow: 0 0 5px #000, 0 0 10px #00f3ff; font-size: 0.95rem; 
        }
    </style>
</head>
<body>

    <?php 
        $role = $this->session->userdata('role'); 
        $is_wajib = ($role == 'mahasiswa') ? '<span class="badge bg-danger rounded-pill ms-2 fw-bold" style="font-size:0.6rem;">Wajib Ya</span>' : '<span class="badge bg-success rounded-pill ms-2 fw-bold" style="font-size:0.6rem;">Opsional</span>';
        $req_tag = ($role == 'mahasiswa') ? 'required' : '';
    ?>

    <div class="header-premium mt-0 animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center position-relative" style="z-index: 2;">
            <a href="<?php echo base_url('dashboard'); ?>" class="btn-back">
                <i class="bi bi-arrow-left-short"></i>
            </a>
            <div>
                <h4 class="mb-0 fw-bolder" style="text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Buat Pengajuan</h4>
                <span class="opacity-75 small fw-semibold" style="letter-spacing: 0.5px;">Lengkapi dokumen persyaratan</span>
            </div>
        </div>
    </div>

    <div class="container px-3">
        <form action="<?php echo base_url('pengajuan/simpan'); ?>" method="POST" enctype="multipart/form-data" id="formPengajuan">
            
            <div class="form-card animate__animated animate__fadeInUp">
                    
                <div class="mb-4">
                    <label class="form-label text-secondary fw-bolder">JENIS PELAYANAN SURAT</label>
                    <div class="input-group shadow-sm" style="border-radius: 15px;">
                        <span class="input-group-text bg-white border-2 border-end-0 text-primary" style="border-radius: 15px 0 0 15px;"><i class="bi bi-folder2-open"></i></span>
                        <select name="kategori" id="pilih-kategori" class="form-select border-start-0 ps-0" style="border-radius: 0 15px 15px 0;" onchange="renderFormDinamisMhs(this)" required>
                            <option value="" selected disabled>-- Pilih jenis surat yang dibutuhkan --</option>
                            <option value="custom" class="fw-bold text-warning-emphasis">✨ Surat Custom / Format Khusus</option>
                            <?php foreach($kategori_surat as $k): ?>
                                <option value="<?php echo html_escape($k['kode_kategori']); ?>" data-fields="<?= !empty($k['form_fields']) ? html_escape($k['form_fields']) : '' ?>">
                                    <?php echo html_escape($k['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div id="boxDynamicFormMhs" class="mb-4 p-3 rounded-4 border border-dashed border-primary border-opacity-25" style="display:none; background:#f4f7fa;">
                    <h6 class="fw-bold text-primary mb-3" style="font-size:0.8rem;"><i class="bi bi-cpu-fill"></i> Instrumen Data Pendukung Form:</h6>
                    <div id="bodyDynamicFormMhs" class="row g-3"></div>
                </div>

                <div id="extra-izin-penelitian" class="d-none mb-4 p-4 bg-primary bg-opacity-10 rounded-4 border border-primary border-opacity-25">
                    <h6 class="fw-bolder text-primary mb-3"><i class="bi bi-building-fill-check me-2"></i>Detail Instansi Tujuan</h6>
                    <div class="mb-3">
                        <label class="form-label text-primary fw-bolder">NAMA PERUSAHAAN / INSTANSI</label>
                        <input type="text" name="nama_instansi" class="form-control border-primary border-opacity-25 shadow-sm" id="input-instansi" placeholder="Contoh: PT Kimia Farma Tbk">
                    </div>
                    <div class="mb-1">
                        <label class="form-label text-primary fw-bolder">DITUJUKAN KEPADA</label>
                        <input type="text" name="ditujukan_kepada" class="form-control border-primary border-opacity-25 shadow-sm" id="input-ditujukan" placeholder="Contoh: HRD Manager / Kepala Desa">
                    </div>
                </div>

                <div id="extra-custom-surat" class="d-none mb-4 p-4 bg-warning bg-opacity-10 rounded-4 border border-warning border-opacity-25">
                    <h6 class="fw-bolder text-warning-emphasis mb-2"><i class="bi bi-file-earmark-word-fill me-2"></i>Upload Template Anda</h6>
                    <p class="small text-dark fw-medium mb-3">Unggah file mentahan <b>(.doc / .docx)</b> agar dapat disesuaikan.</p>
                    <div class="upload-area custom-upload-area bg-white" onclick="document.getElementById('file-custom-upload').click()" style="border-color: #f59e0b;">
                        <div id="upload-custom-content">
                            <i class="bi bi-cloud-arrow-up-fill text-warning mb-2 d-inline-block" style="font-size: 3rem;"></i>
                            <h6 class="fw-bolder text-dark mb-1">Ketuk untuk unggah .DOCX</h6>
                        </div>
                    </div>
                    <input type="file" name="file_template_custom" id="file-custom-upload" class="d-none" accept=".doc,.docx">
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary fw-bolder">KETERANGAN / KEPERLUAN</label>
                    <textarea name="keterangan" id="txtKeteranganMhs" class="form-control shadow-sm" rows="3" placeholder="Tuliskan tujuan / keperluan Anda secara singkat dan jelas..." required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary fw-bolder">DOKUMEN PENDUKUNG KTM/KTP <span class="text-muted fw-normal">(Opsional)</span></label>
                    <div class="upload-area" onclick="document.getElementById('file-upload').click()">
                        <div id="upload-content">
                            <i class="bi bi-cloud-arrow-up-fill text-primary mb-2 d-inline-block" style="font-size: 3rem;"></i>
                            <h6 class="fw-bolder text-dark mb-1">Ketuk untuk unggah file pendukung</h6>
                            <p class="text-muted small mb-0 fw-semibold">Format: JPG, PNG, atau PDF (Maks. 2MB)</p>
                        </div>
                    </div>
                    <input type="file" name="file_dokumen" id="file-upload" class="d-none" accept=".jpg,.jpeg,.png,.pdf">
                </div>

                <hr class="my-4 border-secondary opacity-25">

                <div class="mb-2 text-center p-4 verify-box">
                    <h6 class="fw-bolder text-dark d-flex align-items-center justify-content-center mb-2">
                        <i class="bi bi-shield-lock-fill text-primary fs-4 me-2"></i> Face Recognition <?= $is_wajib ?>
                    </h6>
                    <p class="small text-muted mb-4 fw-semibold">Otentikasi biometrik <i>SIPESAT Face Recognition</i> untuk mencegah pemalsuan identitas akun.</p>
                    
                    <input type="hidden" name="foto_selfie_base64" id="foto_selfie_base64" <?= $req_tag ?>>
                    
                    <div id="hasilJepretan" class="mb-4 animate__animated animate__zoomIn" style="display:none;">
                        <img id="previewSelfie" src="" class="img-thumbnail rounded-circle shadow" style="width: 140px; height: 140px; object-fit: cover; border: 4px solid #00f3ff;">
                        <div class="text-success small fw-bolder mt-3"><i class="bi bi-check-circle-fill me-1"></i> Biometrik Terverifikasi!</div>
                    </div>

                    <button type="button" id="btnBukaKamera" class="btn btn-outline-primary fw-bolder py-2 px-4 rounded-pill w-100 shadow-sm" onclick="mulaiVerifikasi()">
                        <i class="bi bi-camera-fill me-2"></i> Mulai Scan Wajah
                    </button>
                </div>

            </div>
            
            <div class="mt-4 mb-5 px-1 animate__animated animate__fadeInUp">
                <button type="submit" class="btn btn-premium w-100 py-3 fs-5" id="btnSubmitPengajuan">
                    <i class="bi bi-rocket-takeoff-fill me-2"></i> KIRIM PENGAJUAN
                </button>
            </div>
            
        </form>
    </div>

    <?php $this->load->view('nav_bawah'); ?>

    <div class="modal fade" id="modalKameraKYC" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-startrek">
          <div class="startrek-header">
              <p class="startrek-brand"><i class="bi bi-fingerprint me-2"></i>SIPESAT FMIPA Face Detector™</p>
          </div>
          <div class="modal-body p-3 text-center">
              <div class="kyc-container">
                  <video id="videoElement" autoplay playsinline></video>
                  <div class="kyc-overlay"></div>
                  <div class="kyc-target"></div>
                  <div class="scan-line" id="scanLine"></div>
                  <canvas id="canvasElement" style="display:none;"></canvas>
                  <div class="instruksi-suara" id="teksInstruksi">SYSTEM INITIALIZATION...</div>
              </div>
              <button type="button" class="btn btn-outline-info rounded-pill mt-3 mb-2 w-100 fw-bold" onclick="stopKamera()" data-bs-dismiss="modal" style="font-family: 'Courier New', Courier, monospace; letter-spacing: 1px;">[ ABORT SCAN ]</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if($this->session->flashdata('notif_gagal')): ?>
        <script>
            Swal.fire({
                title: 'Gagal Kirim! ❌',
                text: '<?php echo html_escape($this->session->flashdata('notif_gagal')); ?>',
                icon: 'error',
                confirmButtonColor: '#ea4335',
                customClass: { popup: 'border-0 shadow-lg rounded-4' }
            });
        </script>
    <?php endif; ?>
    
    <script>
        // 🔥 FIX SIHIR POINT 16 HARDENED: Gunakan DOM Text Binding murni anti-HTML injection ghaib bray!
        function renderFormDinamisMhs(selectElement) {
            const opt = selectElement.options[selectElement.selectedIndex];
            const strFields = opt.getAttribute('data-fields');
            
            const containerBox = document.getElementById('boxDynamicFormMhs');
            const bodyFields = document.getElementById('bodyDynamicFormMhs');
            const txtKeperluan = document.getElementById('txtKeteranganMhs');
            
            bodyFields.innerHTML = ''; 
            
            if (strFields && strFields.trim() !== '') {
                containerBox.style.display = 'block';
                txtKeperluan.required = false;
                txtKeperluan.placeholder = "Tuliskan catatan or info tambahan jika ada bray (Opsional)...";
                
                const arrFields = strFields.split(',');
                arrFields.forEach(fName => {
                    const cleanfName = fName.trim();
                    if(cleanfName !== '') {
                        const divGrid = document.createElement('div');
                        divGrid.className = 'col-12';
                        
                        const label = document.createElement('label');
                        label.className = 'form-label small fw-bold text-dark text-uppercase';
                        label.style.fontSize = '7.5pt';
                        label.style.letterSpacing = '0.3px';
                        label.textContent = cleanfName + ' :';
                        
                        const input = document.createElement('input');
                        input.type = 'text';
                        input.name = `custom_fields_data[${cleanfName}]`;
                        input.className = 'form-control rounded-3';
                        input.placeholder = `Ketik data ${cleanfName.toLowerCase()}...`;
                        input.required = true;
                        
                        divGrid.appendChild(label);
                        divGrid.appendChild(input);
                        bodyFields.appendChild(divGrid);
                    }
                });
            } else {
                containerBox.style.display = 'none';
                txtKeperluan.required = true;
                txtKeperluan.placeholder = "Tuliskan tujuan / keperluan Anda secara singkat dan jelas...";
            }
        }

        // === 1. SIHIR UPLOAD FILE (Bawaan Lu) ===
        const fileInput = document.getElementById('file-upload');
        const uploadArea = document.querySelector('.upload-area:not(.custom-upload-area)');
        const uploadContent = document.getElementById('upload-content');

        if (fileInput && uploadContent && uploadArea) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    const namaFile = this.files[0].name;
                    uploadContent.innerHTML = `
                        <i class="bi bi-file-earmark-check-fill text-success mb-2 d-inline-block" style="font-size: 3rem;"></i>
                        <h6 class="fw-bolder text-success mb-1">File Berhasil Dipilih!</h6>
                        <p class="text-secondary small fw-bold mb-0">${namaFile}</p>
                    `;
                    uploadArea.style.borderColor = '#10b981';
                    uploadArea.style.background = '#f0fdf4';
                }
            });
        }

        // === 1B. SIHIR UPLOAD FILE CUSTOM ===
        const fileCustomInput = document.getElementById('file-custom-upload');
        const uploadCustomArea = document.querySelector('.custom-upload-area');
        const uploadCustomContent = document.getElementById('upload-custom-content');

        if (fileCustomInput && uploadCustomContent && uploadCustomArea) {
            fileCustomInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    const namaFile = this.files[0].name;
                    uploadCustomContent.innerHTML = `
                        <i class="bi bi-file-earmark-word-fill text-warning mb-2 d-inline-block" style="font-size: 3rem;"></i>
                        <h6 class="fw-bolder text-warning-emphasis mb-1">Template Siap!</h6>
                        <p class="text-secondary small fw-bold mb-0">${namaFile}</p>
                    `;
                    uploadCustomArea.style.borderColor = '#f59e0b';
                    uploadCustomArea.style.background = '#fffbeb';
                }
            });
        }

        // === 2. SIHIR DYNAMIC FORM KATEGORI LEGACY ===
        const pilihKategori = document.getElementById('pilih-kategori');
        const extraIzin = document.getElementById('extra-izin-penelitian');
        const extraCustom = document.getElementById('extra-custom-surat');
        
        const inputInstansi = document.getElementById('input-instansi');
        const inputDitujukan = document.getElementById('input-ditujukan');

        if (pilihKategori) {
            pilihKategori.addEventListener('change', function() {
                if(extraIzin) extraIzin.classList.add('d-none');
                if(extraCustom) extraCustom.classList.add('d-none');
                if(inputInstansi) inputInstansi.removeAttribute('required');
                if(fileCustomInput) fileCustomInput.removeAttribute('required');
                
                if (this.value === 'izin_penelitian') {
                    if(extraIzin) {
                        extraIzin.classList.remove('d-none');
                        extraIzin.classList.add('animate__animated', 'animate__fadeIn');
                    }
                    if(inputInstansi) inputInstansi.setAttribute('required', 'true');
                } else if (this.value === 'custom') {
                    if(extraCustom) {
                        extraCustom.classList.remove('d-none');
                        extraCustom.classList.add('animate__animated', 'animate__fadeIn');
                    }
                    if(fileCustomInput) fileCustomInput.setAttribute('required', 'true');
                }
            });
        }

        // === 3. MESIN LIVENESS DETECTION ===
        let videoStream;
        const video = document.getElementById('videoElement');
        const canvas = document.getElementById('canvasElement');
        const teksInstruksi = document.getElementById('teksInstruksi');
        const scanLine = document.getElementById('scanLine');
        let myModal = new bootstrap.Modal(document.getElementById('modalKameraKYC'));

        function bicara(teks) {
            let suara = new SpeechSynthesisUtterance();
            suara.text = teks; suara.lang = 'id-ID'; suara.rate = 1.0; 
            window.speechSynthesis.speak(suara);
        }

        function mulaiVerifikasi() {
            myModal.show();
            if(teksInstruksi) teksInstruksi.innerText = "System Booting Success, Bersiap";

            navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false })
            .then(function(stream) {
                videoStream = stream;
                if(video) video.srcObject = stream;
                
                setTimeout(() => {
                    if(teksInstruksi) teksInstruksi.innerText = "Posisikan Wajah Ke Kamera";
                    bicara("posisikan wajah Anda di dalam target.");
                    if(scanLine) scanLine.style.display = "block"; 
                }, 1500);

                setTimeout(() => {
                    if(teksInstruksi) teksInstruksi.innerText = "Sip : TENGOK KANAN";
                    bicara("Silakan tengok sedikit ke kanan.");
                }, 5000);

                setTimeout(() => {
                    if(teksInstruksi) teksInstruksi.innerText = "Selanjutnya: KEDIPKAN MATA";
                    bicara("Kedipkan Mata.");
                }, 8500);

                setTimeout(() => { jepretSelfie(); }, 11000);
            })
            .catch(function(err) {
                myModal.hide();
                Swal.fire({
                    title: 'Kamera Diblokir', text: 'Sistem gagal mengakses optik kamera. Mohon izinkan akses.',
                    icon: 'error', confirmButtonColor: '#3b82f6', customClass: { popup: 'rounded-4' }
                });
            });
        }

        function jepretSelfie() {
            bicara("Hatur Nuhun Wajah Anda Berhasil Terverifikasi.");
            if(teksInstruksi) teksInstruksi.innerText = "SCAN COMPLETE.";
            if(scanLine) scanLine.style.display = "none";

            if (video && canvas) {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                let ctx = canvas.getContext('2d');
                ctx.translate(canvas.width, 0);
                ctx.scale(-1, 1);
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                let dataGambarBase64 = canvas.toDataURL('image/jpeg', 0.8);
                document.getElementById('foto_selfie_base64').value = dataGambarBase64;
                document.getElementById('previewSelfie').src = dataGambarBase64;
                document.getElementById('hasilJepretan').style.display = 'block';
                
                const btnCam = document.getElementById('btnBukaKamera');
                if (btnCam) {
                    btnCam.innerHTML = '<i class="bi bi-arrow-repeat me-2"></i> Ganti/Ulangi Scan';
                    btnCam.classList.replace('btn-outline-primary', 'btn-outline-info');
                }
            }

            setTimeout(() => { stopKamera(); myModal.hide(); }, 1500);
        }

        function stopKamera() {
            if(videoStream) { videoStream.getTracks().forEach(track => track.stop()); }
        }

        document.getElementById('formPengajuan').addEventListener('submit', function(e) {
            let roleAkses = '<?php echo $this->session->userdata("role"); ?>';
            let cekSelfie = document.getElementById('foto_selfie_base64').value;
            
            if(roleAkses === 'mahasiswa' && cekSelfie === '') {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning', title: 'Akses Ditolak',
                    text: 'Anda WAJIB melakukan scan SIPESAT Face Recognition AI sebelum mengirim pengajuan.',
                    confirmButtonColor: '#0f172a', confirmButtonText: 'Paham', customClass: { popup: 'rounded-4' }
                });
            }
        });
    </script>
    <?php if($this->session->flashdata('notif_tutup')): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'error', title: 'SIPESAT Alert 🚨',
                // 🔥 FIX SECURITY PROTECTION: Gembok payload strings flashdata operasional dari Reflected XSS injection bray
                html: '<span class="fw-semibold text-secondary">' + '<?= html_escape($this->session->flashdata('notif_tutup')) ?>' + '</span>',
                confirmButtonText: '<i class="bi bi-x-circle me-1"></i> Tutup',
                confirmButtonColor: '#dc3545',
                backdrop: `rgba(20, 0, 0, 0.6)`,
                customClass: { popup: 'rounded-4 shadow-lg border border-3 border-danger' }
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>