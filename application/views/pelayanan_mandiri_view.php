<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anjungan Pelayanan Mandiri - FMIPA UNIGA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-main: #f8fafc;
            --primary-academic: #1e3a8a;
            --text-dark: #0f172a;
        }
        body {
            background-color: var(--bg-main);
            color: var(--text-dark);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .kiosk-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(30, 58, 138, 0.1);
            box-shadow: 0 20px 40px -15px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9 col-12">
                
                <div class="text-center mb-4 animate__animated animate__fadeIn">
                    <img src="<?= base_url('assets/img/logo-fmipa.png'); ?>" alt="Logo" style="width: 75px;">
                    <h4 class="fw-bold text-dark mt-3 mb-1">Anjungan Pelayanan Mandiri Akademik</h4>
                    <p class="text-muted small font-monospace">Fakultas Matematika dan Ilmu Pengetahuan Alam Universitas Garut</p>
                    <hr class="w-25 mx-auto">
                </div>

                <div class="kiosk-card p-4 p-md-5 animate__animated animate__fadeInUp">
                    
                    <?php if($is_logged_in): ?>
                        <div class="alert alert-success d-flex align-items-center rounded-3 p-3 mb-4" style="background:#f0fdf4; border-color:#bbf7d0">
                            <i class="bi bi-shield-check-fill fs-4 text-success me-3"></i>
                            <div>
                                <span class="small d-block text-secondary">Terautentikasi Sebagai:</span>
                                <strong class="text-dark"><?= html_escape($mhs['nama_lengkap']) ?> (NPM: <?= html_escape($mhs['username']) ?>)</strong>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning d-flex align-items-center rounded-3 p-3 mb-4" style="background:#fffbeb; border-color:#fef3c7">
                            <i class="bi bi-info-circle-fill fs-4 text-warning me-3"></i>
                            <div class="small text-secondary">
                                Anda mengakses jalur <strong class="text-dark">Tamu Non-Login</strong>. Silakan isi lembar identitas administrasi di bawah secara lengkap untuk proses verifikasi berkas.
                            </div>
                        </div>
                    <?php endif; ?>

                    <form id="formMandiri" onsubmit="kirimPengajuanMandiri(event)" enctype="multipart/form-data">
                        
                        <?php if(!$is_logged_in): ?>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6 col-12">
                                    <label class="form-label small fw-bold text-secondary">Nomor Pokok Mahasiswa (NPM):</label>
                                    <input type="text" name="npm" class="form-control rounded-3" placeholder="Masukkan NPM Anda" required>
                                </div>
                                <div class="col-md-6 col-12">
                                    <label class="form-label small fw-bold text-secondary">Nama Lengkap Mahasiswa:</label>
                                    <input type="text" name="nama_lengkap" class="form-control rounded-3" placeholder="Sesuai Kartu Tanda Mahasiswa" required>
                                </div>
                                <div class="col-md-6 col-12">
                                    <label class="form-label small fw-bold text-secondary">Program Studi / Rumpun:</label>
                                    <select name="prodi" class="form-select rounded-3" required>
                                        <option value="" disabled selected>Pilih Program Studi</option>
                                        <option value="S1 Farmasi">S1 Farmasi</option>
                                        <option value="S1 Kimia">S1 Kimia</option>
                                        <option value="Profesi Apoteker">Profesi Apoteker</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-12">
                                    <label class="form-label small fw-bold text-secondary">Nomor WhatsApp Aktif:</label>
                                    <input type="text" name="no_wa" class="form-control rounded-3" placeholder="Contoh: 08123456xxx" required>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary"><i class="bi bi-envelope-paper-fill text-primary me-1"></i> Kategori Surat / Dokumen:</label>
                            <select name="kategori" id="selectKategori" class="form-select rounded-3 py-2" onchange="generateDynamicFields(this)" required>
                                <option value="" disabled selected>Pilih dokumen yang ingin diajukan</option>
                                <?php foreach($kategori_list as $kat): ?>
                                    <option value="<?= html_escape($kat['kode_kategori']) ?>" data-fields="<?= !empty($kat['form_fields']) ? html_escape($kat['form_fields']) : '' ?>">
                                        <?= html_escape($kat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="dynamicFormContainer" class="mb-3 p-3 bg-light rounded-4 border border-dashed border-primary border-opacity-25 style-container" style="display:none;">
                            <h6 class="fw-bold text-primary mb-3" style="font-size: 0.85rem;"><i class="bi bi-magic"></i> Instrumen Isian Data Pendukung Dokumen:</h6>
                            <div id="dynamicFieldsBody" class="row g-3"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary"><i class="bi bi-pencil-square text-primary me-1"></i> Maksud & Keperluan Dokumen:</label>
                            <textarea name="keterangan" id="txtKeterangan" class="form-control rounded-3" rows="3" placeholder="Tuliskan tujuan pembuatan surat secara jelas dan sopan (Misal: Syarat Beasiswa, Penelitian, dll)" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary"><i class="bi bi-file-earmark-arrow-up-fill text-primary me-1"></i> Unggah Dokumen Pendukung (KTM/Persyaratan):</label>
                            <input type="file" name="file_dokumen" class="form-control rounded-3" accept=".pdf,.jpg,.jpeg,.png" required>
                            <div class="form-text text-muted" style="font-size:0.75rem;">Format dokumen yang didukung: .pdf, .jpg, .png. Batas ukuran maksimal file: 5 Megabytes.</div>
                        </div>

                        <button type="submit" id="btnSubmit" class="btn btn-primary w-100 rounded-pill py-2.5 fw-bold shadow-sm" style="background:var(--primary-academic); border:none;">
                            <i class="bi bi-send-check-fill me-1"></i> Kirim Permohonan Dokumen
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="<?= base_url('auth') ?>" class="text-decoration-none small fw-semibold text-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Portal Login Utama</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalKioskQrPreview" data-bs-backdrop="static" tabindex="-1" aria-hidden="true" style="z-index: 100060;">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden text-center bg-white">
                <div class="modal-header border-0 px-4 pt-4 pb-0 d-flex justify-content-end bg-white">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
                </div>
                <div class="modal-body p-4 pt-0 bg-white">
                    <div class="p-3 bg-white d-inline-block rounded-4 shadow-sm border mb-3">
                        <img id="modal-qr-injector" src="" alt="QR Tiket" class="img-fluid" style="width:160px; height:160px;">
                    </div>
                    <div class="font-monospace fw-bold text-primary mb-1" id="modal-ticket-title" style="font-size:10.5pt;">TIKET ID: SIPESAT-0000</div>
                    <p class="text-muted mx-1 mb-3" style="font-size: 7.5pt; line-height:1.45;">Simpan QR Tiket ini! Tunjukkan ke alat laser di loket Tata Usaha (TU) kampus untuk mencetak lembaran dokumen Anda bray.</p>
                    
                    <button type="button" id="btn-download-riwayat-qr" class="btn btn-sm btn-dark w-100 rounded-pill fw-bold py-2 shadow-sm" style="font-size:8.5pt;">
                        <i class="bi bi-download me-1"></i> Unduh File Gambar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTutorial" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content bg-dark text-white rounded-4 border-0"><div class="modal-header border-0"><h5 class="modal-title">Tutorial SIPESAT</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body p-0"><div class="ratio ratio-16x9"><iframe src="https://www.youtube.com/embed/YOUR_VIDEO_ID" allowfullscreen></iframe></div></div></div></div></div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function generateDynamicFields(selectElement) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const fieldsString = selectedOption.getAttribute('data-fields');
            
            const container = document.getElementById('dynamicFormContainer');
            const body = document.getElementById('dynamicFieldsBody');
            const txtKeterangan = document.getElementById('txtKeterangan');
            
            body.innerHTML = '';
            
            if (fieldsString && fieldsString.trim() !== '') {
                container.style.display = 'block';
                txtKeterangan.required = false;
                txtKeterangan.placeholder = "Catatan opsional tambahan dari Anda...";
                
                const fieldsArray = fieldsString.split(',');
                
                fieldsArray.forEach(fieldName => {
                    const cleanName = fieldName.trim();
                    if(cleanName !== '') {
                        const divCol = document.createElement('div');
                        divCol.className = 'col-12';
                        
                        const label = document.createElement('label');
                        label.className = 'form-label small fw-bold text-dark text-uppercase';
                        label.style.fontSize = '7.5pt';
                        label.style.letterSpacing = '0.3px';
                        label.textContent = cleanName + ' :';
                        
                        const input = document.createElement('input');
                        input.type = 'text';
                        input.name = `custom_fields_data[${cleanName}]`;
                        input.className = 'form-control rounded-3 bg-white';
                        input.placeholder = `Masukkan data ${cleanName.toLowerCase()}...`;
                        input.required = true;
                        
                        divCol.appendChild(label);
                        divCol.appendChild(input);
                        body.appendChild(divCol);
                    }
                });
            } else {
                container.style.display = 'none';
                txtKeterangan.required = true;
                txtKeterangan.placeholder = "Tuliskan tujuan pembuatan surat secara jelas dan sopan (Misal: Syarat Beasiswa, Penelitian, dll)";
            }
        }

        // 🔥 TRANSMISI AUTOMATIC DETECTOR QR TIKET SELESAI KIRIM
        function kirimPengajuanMandiri(e) {
            e.preventDefault();
            const form = document.getElementById('formMandiri');
            const btn = document.getElementById('btnSubmit');
            
            btn.disabled = true;
            btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Memproses Unggahan...`;

            let formData = new FormData(form);

            fetch('<?= base_url("pelayanan/ajukan_mandiri") ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = `<i class="bi bi-send-check-fill me-1"></i> Kirim Permohonan Dokumen`;

                if(data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pengajuan Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#1e3a8a'
                    }).then(() => {
                        // SUNTIKAN INTEGRASI MODAL: Panggil brankas QR Tiket secara instan setelah alert ditutup bray bray!
                        bukaBrankasQRTiket(data.md5_id, data.readable_id);
                        form.reset();
                        document.getElementById('dynamicFormContainer').style.display = 'none';
                        document.getElementById('txtKeterangan').required = true;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memproses!',
                        text: data.message,
                        confirmButtonColor: '#ef4444'
                    });
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = `<i class="bi bi-send-check-fill me-1"></i> Kirim Permohonan Dokumen`;
                Swal.fire({ icon: 'error', title: 'Kesalahan Sistem', text: 'Gagal terhubung dengan server pangkalan data.' });
            });
        }

        // 🔥 ENGINE EMULATOR UNDUH GAMBAR QR TIKET DIGITAL KIOSK BRAY
        function bukaBrankasQRTiket(md5Payload, readableId) {
            const modalElement = document.getElementById('modalKioskQrPreview');
            const qrImg = document.getElementById('modal-qr-injector');
            const titleText = document.getElementById('modal-ticket-title');
            const btnDownload = document.getElementById('btn-download-riwayat-qr');

            if(modalElement && qrImg) {
                const sourceUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${md5Payload}`;
                qrImg.src = sourceUrl;
                titleText.innerText = `TIKET ID: SIPESAT-${readableId}`;

                btnDownload.onclick = function(e) {
                    e.preventDefault(); 
                    
                    fetch(sourceUrl)
                        .then(response => response.blob())
                        .then(blob => {
                            const urlBlob = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = urlBlob;
                            a.download = `TIKET_SIPESAT_${readableId}.png`;
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                            window.URL.revokeObjectURL(urlBlob);
                        })
                        .catch(() => {
                            Swal.fire({ icon: 'error', title: 'Unduh Gagal', text: 'Gagal memproses biner canvas gambar QR.', confirmButtonColor: '#ef4444' });
                        });
                };

                const instanceModal = new bootstrap.Modal(modalElement);
                instanceModal.show();
            }
        }
    </script>
</body>
</html>