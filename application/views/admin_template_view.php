<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPESAT Enterprise | Master Template Surat</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        /* BASE & TYPOGRAPHY */
        :root { 
            --primary-blue: #2563eb; 
            --bg-body: #f8fafc;
            --glass-bg: rgba(255, 255, 255, 0.95);
        }
        body { background: var(--bg-body); font-family: 'Segoe UI', system-ui, sans-serif; color: #334155; overflow-x: hidden; }
        
        /* LAYOUTING */
        .sidebar-space { margin-left: 280px; padding: 30px; transition: 0.3s; min-height: 100vh; display: flex; flex-direction: column; }
        
        /* THE GLASSMORPHISM CARD */
        .glass-card { 
            background: var(--glass-bg); 
            backdrop-filter: blur(10px); 
            border: 1px solid rgba(226, 232, 240, 0.8); 
            border-radius: 20px; 
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); 
            transition: all 0.4s ease; 
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .glass-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 30px -5px rgba(37, 99, 235, 0.15); 
            border-color: rgba(37, 99, 235, 0.3);
        }
        
        .card-bg-icon {
            position: absolute; right: -20px; bottom: -20px; font-size: 8rem; opacity: 0.04;
            transform: rotate(-15deg); z-index: -1; transition: 0.4s;
        }
        .glass-card:hover .card-bg-icon { transform: rotate(0deg) scale(1.1); opacity: 0.08; color: var(--primary-blue); }

        /* ICON BOX BLOCK */
        .icon-box { 
            width: 55px; height: 55px; border-radius: 16px; 
            display: flex; align-items: center; justify-content: center; font-size: 1.8rem; 
            box-shadow: 0 8px 15px rgba(0,0,0,0.1); 
        }
        .badge-premium { padding: 0.5em 1em; font-weight: 700; border-radius: 30px; font-size: 0.75rem; letter-spacing: 0.5px; }

        .pulse-dot { display: inline-block; width: 10px; height: 10px; background-color: #10b981; border-radius: 50%; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: pulse 2s infinite; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }

        /* MODAL STYLING */
        .modal-content { border-radius: 20px; border: none; }
        .modal-header { border-radius: 20px 20px 0 0; background: linear-gradient(135deg, #1e3a8a, #3b82f6); border-bottom: none; }
        .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 1px solid #cbd5e1; background-color: #f8fafc; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.15); border-color: #3b82f6; background-color: #ffffff; }

        @media (max-width: 768px) { 
            .sidebar-space { margin-left: 0; padding: 15px; width: 100vw; } 
            h2.fw-bolder { font-size: 1.5rem !important; }
            .btn-action-group { flex-direction: column; }
        }
    </style>
</head>
<body>

    <?php $this->load->view('admin_sidebar'); ?>

    <main class="sidebar-space">
        
        <?php if($this->session->flashdata('notif_sukses')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center animate__animated animate__fadeInDown" style="border-radius: 15px;" role="alert">
                <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i> 
                <div>
                    <h6 class="mb-0 fw-bold">Berhasil!</h6>
                    <span class="small"><?= html_escape($this->session->flashdata('notif_sukses')) ?></span>
                </div>
                <button type="button" class="btn-close m-2" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('notif_gagal')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center animate__animated animate__fadeInDown" style="border-radius: 15px;" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger"></i> 
                <div>
                    <h6 class="mb-0 fw-bold">Gagal!</h6>
                    <span class="small"><?= html_escape($this->session->flashdata('notif_gagal')) ?></span>
                </div>
                <button type="button" class="btn-close m-2" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 animate__animated animate__fadeInDown">
            <div>
                <h2 class="fw-bolder text-dark mb-1">
                    <i class="bi bi-file-earmark-break-fill me-2 text-primary"></i>Master Alur & Template Surat
                </h2>
                <div class="d-flex align-items-center text-muted fw-semibold small">
                    <span class="pulse-dot me-2"></span> 
                    Manajemen Kategori, Penandatangan, Dokumen Word & Form Dinamis
                </div>
            </div>
            
            <div>
                <button class="btn btn-primary shadow fw-bold rounded-pill px-4 py-2.5 mt-3 mt-md-0" data-bs-toggle="modal" data-bs-target="#modalLayananBaru">
                    <i class="bi bi-magic me-2 text-warning"></i> Tambah Layanan Surat Baru
                </button>
            </div>
        </div>

        <div class="row g-4 flex-grow-1">
            
            <?php if(empty($templates)): ?>
                <div class="col-12 text-center py-5 mt-4 animate__animated animate__fadeIn">
                    <div class="d-inline-flex bg-primary bg-opacity-10 text-primary rounded-circle p-4 mb-3">
                        <i class="bi bi-folder-x display-1"></i>
                    </div>
                    <h4 class="text-dark mt-3 fw-bolder">Belum Ada Layanan Aktif</h4>
                    <p class="text-muted">Sistem belum mendeteksi adanya jenis surat dan template dokumen baku.<br>Silakan klik tombol di atas untuk merakit layanan pertama lu bray!</p>
                </div>
            <?php endif; ?>

            <?php $delay = 0.1; foreach($templates as $t): ?>
                <?php 
                    $ext = strtolower(pathinfo($t['file_template'], PATHINFO_EXTENSION));
                    $icon_color = ($ext == 'pdf') ? 'bg-danger text-white' : 'bg-primary text-white';
                    $icon_type = ($ext == 'pdf') ? 'bi-file-earmark-pdf' : 'bi-file-earmark-word';
                ?>
                <div class="col-md-6 col-lg-4 col-xl-3 animate__animated animate__fadeInUp" style="animation-delay: <?= $delay ?>s;">
                    <div class="glass-card p-4 h-100 d-flex flex-column">
                        
                        <i class="bi bi-file-earmark-word-fill card-bg-icon"></i>

                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="icon-box <?= $icon_color ?>">
                                <i class="bi <?= $icon_type ?>"></i>
                            </div>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary badge-premium">
                                <?= ucwords(str_replace('_', ' ', $t['kategori'])) ?>
                            </span>
                        </div>
                        
                        <h5 class="fw-bolder mb-2 text-dark text-truncate" title="<?= $t['nama_template'] ?>">
                            <?= $t['nama_template'] ?>
                        </h5>
                        <div class="text-muted small fw-semibold mb-4">
                            <i class="bi bi-calendar2-check-fill text-success me-1"></i> Aktif Sejak: <?= date('d M Y', strtotime($t['diupload_pada'])) ?>
                        </div>
                        
                        <div class="mt-auto pt-3 border-top d-flex gap-2 btn-action-group">
                            <a href="<?= base_url('assets/uploads/dokumen/'.$t['file_template']) ?>" target="_blank" class="btn btn-sm btn-outline-primary w-100 fw-bold rounded-pill">
                                <i class="bi bi-cloud-download me-1"></i> Unduh Master
                            </a>
                            <a href="<?= base_url('admin/hapus_template_terpadu/'.$t['id']) ?>" 
                               class="btn btn-sm btn-outline-danger fw-bold rounded-pill px-3"
                               onclick="return confirm('Peringatan Resmi Campus Security: Menghapus dokumen ini akan mematikan alur kerja kategori terkait secara berantai. Yakin hapus bray?');"
                               title="Hapus Layanan">
                                <i class="bi bi-trash3-fill"></i>
                            </a>
                        </div>

                    </div>
                </div>
            <?php $delay += 0.1; endforeach; ?>

        </div>
    </main>

    <div class="modal fade" id="modalLayananBaru" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg">
          <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #1e3a8a, #0f172a); border:none;">
            <h5 class="modal-title fw-bold"><i class="bi bi-magic text-warning me-2"></i>Siber Wizard: Buat Layanan Surat Terpadu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          
          <form action="<?= base_url('admin/simpan_layanan_surat_baru') ?>" method="POST" enctype="multipart/form-data">
              <div class="modal-body p-4 bg-white text-start">
                  
                  <div class="alert alert-info bg-primary bg-opacity-10 border-0 text-primary small fw-semibold mb-4" style="border-radius: 12px;">
                      <i class="bi bi-info-circle-fill me-2"></i> <b>Sistem Integrasi Sekali Klik:</b> Formulir ini akan mendaftarkan nama kategori baru, memetakan pimpinan TTD, sekaligus mengunggah berkas template dokumen `.docx` pendukungnya secara bersamaan bray.
                  </div>

                  <div class="row">
                      <div class="col-md-6 border-end">
                          <h6 class="fw-bold text-dark mb-3 text-uppercase small tracking-wider"><i class="bi bi-sliders me-1 text-primary"></i> 1. Struktur Aturan Alur</h6>
                          
                          <div class="mb-3">
                              <label class="form-label fw-bold text-secondary small">NAMA SURAT RESMI</label>
                              <input type="text" class="form-control" name="nama_kategori" placeholder="Cth: Surat Keterangan Aktif Kuliah" required>
                          </div>

                          <div class="mb-3">
                              <label class="form-label fw-bold text-secondary small">KODE TOKEN KATEGORI (TAG IDENTIFIER)</label>
                              <input type="text" class="form-control font-monospace" name="kode_kategori" placeholder="Cth: aktif_kuliah (Tanpa spasi)" required>
                          </div>
                          
                          <div class="mb-3">
                              <label class="form-label fw-bold text-secondary small">OTORITAS HAK AKSES PENGAJU</label>
                              <select class="form-select fw-semibold" name="role_akses" required>
                                  <option value="mahasiswa" selected>Mahasiswa (S1 & Profesi)</option>
                                  <option value="dosen">Dosen / Tenaga Pengajar</option>
                                  <option value="semua">Semua Role Civitas (Umum)</option>
                              </select>
                          </div>

                          <div class="mb-3">
                              <label class="form-label fw-bold text-secondary small">PEJABAT PENANDATANGAN (TTD VALIDATION)</label>
                              <select class="form-select fw-bold text-primary" name="id_pimpinan" required>
                                  <option value="" selected disabled>-- Pilih Penanggung Jawab TTD --</option>
                                  <?php 
                                    $pimpinan_list = $this->db->get('master_pimpinan')->result_array();
                                    foreach($pimpinan_list as $pl): 
                                  ?>
                                      <option value="<?= $pl['id'] ?>">✍️ <?= html_escape($pl['nama_pejabat']) ?> (<?= html_escape($pl['jabatan']) ?>)</option>
                                  <?php endforeach; ?>
                              </select>
                          </div>
                      </div>

                      <div class="col-md-6 ps-md-4 mt-4 mt-md-0">
                          <h6 class="fw-bold text-dark mb-3 text-uppercase small tracking-wider"><i class="bi bi-file-earmark-arrow-up-fill me-1 text-success"></i> 2. Berkas & Form Builder</h6>
                          
                          <div class="mb-3">
                              <label class="form-label fw-bold text-secondary small">FILE MASTER TEMPLATE (.DOCX)</label>
                              <input type="file" class="form-control border-primary" name="file_template" accept=".docx,.doc" required>
                              <div class="form-text text-muted" style="font-size:7pt;">*Wajib berformat Word Document (.docx). Pastikan di dalam dokumen sudah tertanam tag penampung data (cth: <code>\${nama_lengkap}</code>).</div>
                          </div>

                          <div class="mb-2">
                              <label class="form-label fw-bold text-danger small"><i class="bi bi-magic me-1"></i> FORM ISIAN CUSTOM (PANDUAN LIST):</label>
                              <textarea name="custom_fields" class="form-control font-monospace" rows="4" placeholder="Contoh: Nama Instansi,Alamat Tempat Penelitian,Judul Penelitian"></textarea>
                              <div class="form-text text-muted" style="font-size: 7.2pt; line-height: 1.45;">
                                  <b>Aturan Pakai:</b> Tuliskan nama field isian yang wajib diisi oleh pemohon, <b>pisahkan dengan tanda koma (,)</b> tanpa spasi tambahan bray.<br>
                                  Sistem siber kita otomatis merubahnya menjadi kolom form di aplikasi HP mahasiswa, and isinya langsung menyuplai tag <code>\${nama_instansi}</code>, <code>\${alamat_tempat_penelitian}</code> di lembar Word bray!
                              </div>
                          </div>
                      </div>
                  </div>

              </div>
              <div class="modal-footer bg-light px-4 py-3" style="border-radius: 0 0 20px 20px;">
                  <button type="button" class="btn btn-light fw-bold px-4" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">
                      <i class="bi bi-check-circle-fill me-1 text-warning"></i> Simpan & Aktifkan Layanan
                  </button>
              </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>