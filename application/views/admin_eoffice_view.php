<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Office Enterprise | FMIPA UNIGA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', system-ui, sans-serif; color: #334155; }
        .sidebar-space { margin-left: 280px; padding: 30px; min-height: 100vh; display: flex; flex-direction: column; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 20px; padding: 25px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); }
        .form-control, .form-select { border-radius: 12px; padding: 10px 15px; border: 1px solid #cbd5e1; background-color: #f8fafc; }
        .btn-pill { border-radius: 30px; padding: 0.5rem 1.5rem; font-weight: 700; transition: 0.3s; }
        
        /* Custom Nav Tabs Mewah */
        .nav-pills .nav-link { border-radius: 15px; font-weight: bold; padding: 12px 25px; color: #64748b; transition: all 0.3s; border: 2px solid transparent; }
        .nav-pills .nav-link.active { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; box-shadow: 0 8px 15px rgba(37,99,235,0.2); border-color: transparent; }
        .nav-pills .nav-link:hover:not(.active) { background: #f1f5f9; border-color: #e2e8f0; }

        @media (max-width: 992px) { .sidebar-space { margin-left: 0; padding: 15px; } }
    </style>
</head>
<body>

<?php $this->load->view('admin_sidebar'); ?>

<main class="sidebar-space">
    <?php if($this->session->flashdata('notif_sukses')): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 fw-bold mb-4"><i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('notif_sukses') ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata('notif_gagal')): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 fw-bold mb-4"><i class="bi bi-x-circle-fill me-2"></i><?= $this->session->flashdata('notif_gagal') ?></div>
    <?php endif; ?>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 animate__animated animate__fadeInDown">
        <div>
            <h3 class="fw-bolder text-dark mb-1"><i class="bi bi-envelope-paper-fill me-2 text-primary"></i>E-Office & Arsip Digital</h3>
            <div class="text-muted fw-semibold small">Layanan Penerbitan Surat Internal & Pengarsipan Surat Eksternal FMIPA</div>
        </div>
    </div>

    <div class="glass-card animate__animated animate__fadeInUp">
        
        <ul class="nav nav-pills mb-4 gap-2" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-keluar-tab" data-bs-toggle="pill" data-bs-target="#pills-keluar" type="button" role="tab">
                    <i class="bi bi-send-fill me-2"></i>Surat Keluar (Internal)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-masuk-tab" data-bs-toggle="pill" data-bs-target="#pills-masuk" type="button" role="tab">
                    <i class="bi bi-inbox-fill me-2"></i>Arsip Surat Masuk
                </button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            
            <div class="tab-pane fade show active" id="pills-keluar" role="tabpanel">
                <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-primary fw-bold btn-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSuratKeluar">
                        <i class="bi bi-pencil-square me-1"></i> Terbitkan Surat Keluar
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Jenis</th>
                                <th>Perihal & Tujuan</th>
                                <th>Tanggal</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($surat_keluar)): ?>
                                <tr><td colspan="6" class="text-center text-muted fw-semibold py-4">Belum ada surat keluar yang diterbitkan.</td></tr>
                            <?php else: $no=1; foreach($surat_keluar as $sk): ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?= $no++ ?></td>
                                    <td><span class="badge bg-primary-subtle text-primary border border-primary rounded-pill px-2 py-1"><?= $sk['nomor_surat'] ?></span></td>
                                    <td class="fw-bold text-dark"><?= $sk['jenis_surat'] ?></td>
                                    <td>
                                        <strong class="d-block"><?= $sk['perihal'] ?></strong>
                                        <small class="text-muted">Tujuan: <?= $sk['asal_tujuan'] ?></small>
                                    </td>
                                    <td class="fw-semibold text-muted"><?= date('d M Y', strtotime($sk['tanggal_surat'])) ?></td>
                                    <td>
                                        <span class="text-success small fw-bold d-block mb-1"><i class="bi bi-person-fill"></i> <?= $sk['nama_admin'] ?></span>
                                        <a href="..<?= base_url('admin/cetak_eoffice/'.$sk['id']) ?>" target="_blank" class="btn btn-sm btn-danger fw-bold rounded-pill shadow-sm" style="font-size: 0.7rem;">
                                            <i class="bi bi-printer-fill me-1"></i> Cetak / PDF
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="pills-masuk" role="tabpanel">
                <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-success fw-bold btn-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSuratMasuk">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Surat Masuk
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Instansi Asal</th>
                                <th>Perihal Surat</th>
                                <th>Tanggal Diterima</th>
                                <th>Petugas</th>
                                <th>Lampiran Berkas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($surat_masuk)): ?>
                                <tr><td colspan="6" class="text-center text-muted fw-semibold py-4">Belum ada arsip surat masuk.</td></tr>
                            <?php else: $no=1; foreach($surat_masuk as $sm): ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <strong class="d-block text-dark"><?= $sm['asal_tujuan'] ?></strong>
                                        <small class="text-muted">No: <?= $sm['nomor_surat'] ?></small>
                                    </td>
                                    <td class="fw-bold text-dark"><?= $sm['perihal'] ?></td>
                                    <td class="fw-semibold text-muted"><?= date('d M Y', strtotime($sm['tanggal_surat'])) ?></td>
                                    <td><span class="text-success small fw-bold"><i class="bi bi-person-fill"></i> <?= $sm['nama_admin'] ?></span></td>
                                    <td>
                                        <?php if(!empty($sm['file_lampiran'])): ?>
                                            <a href="<?= base_url('assets/uploads/arsip/'.$sm['file_lampiran']) ?>" target="_blank" class="btn btn-sm btn-danger fw-bold rounded-pill shadow-sm">
                                                <i class="bi bi-file-pdf-fill"></i> Lihat PDF
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</main>

<div class="modal fade" id="modalSuratKeluar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white px-4 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-send-fill me-2"></i>Terbitkan Surat Keluar</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/simpan_surat_keluar') ?>" method="POST">
                <div class="modal-body p-4 bg-white row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Nomor Surat Resmi</label>
                        <input type="text" class="form-control fw-bold border-primary text-primary bg-light" name="nomor_surat" value="<?= $auto_nomor ?>" readonly required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Jenis Surat</label>
                        <select name="jenis_surat" class="form-select fw-semibold" required>
                            <option value="Surat Tugas">👨‍🏫 Surat Tugas</option>
                            <option value="Surat Undangan">✉️ Surat Undangan</option>
                            <option value="Surat Keterangan">📄 Surat Keterangan</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-muted">Perihal Surat</label>
                        <input type="text" class="form-control fw-semibold" name="perihal" placeholder="Cth: Surat Tugas Delegasi Kompetisi" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Tanggal Dibuat</label>
                        <input type="date" class="form-control fw-semibold" name="tanggal_surat" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Ditujukan Kepada</label>
                        <input type="text" class="form-control fw-semibold" name="asal_tujuan" placeholder="Cth: Dr. Adam Malik, M.Si (Dosen Farmasi)" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Isi / Batang Tubuh Surat</label>
                        <textarea name="isi_surat" class="form-control fw-semibold" rows="4" placeholder="Tulis instruksi atau maklumat di sini..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-light fw-bold px-4 rounded-pill border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill shadow"><i class="bi bi-save-fill me-1"></i> Simpan & Arsipkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSuratMasuk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-success text-white px-4 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-cloud-arrow-up-fill me-2"></i>Upload Arsip Surat Masuk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/simpan_surat_masuk') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4 bg-white row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Asal Instansi / Pengirim</label>
                        <input type="text" class="form-control fw-bold border-success text-success" name="asal_tujuan" placeholder="Cth: Kemenristekdikti RI" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Nomor Surat dari Instansi</label>
                        <input type="text" class="form-control fw-semibold" name="nomor_surat" placeholder="Cth: 192/KEM/XI/2026" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-muted">Perihal Surat</label>
                        <input type="text" class="form-control fw-semibold" name="perihal" placeholder="Cth: Undangan Workshop Akreditasi" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Tanggal Diterima</label>
                        <input type="date" class="form-control fw-semibold" name="tanggal_surat" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Upload File Scan / PDF</label>
                        <input type="file" class="form-control form-control-lg border-2 border-success border-opacity-50" name="file_lampiran" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Format yang diizinkan: PDF, JPG, PNG (Maks 5MB).</small>
                    </div>
                    <input type="hidden" name="jenis_surat" value="Surat Eksternal">
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-light fw-bold px-4 rounded-pill border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4 rounded-pill shadow"><i class="bi bi-upload me-1"></i> Simpan Arsip Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>