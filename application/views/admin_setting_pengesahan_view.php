<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting Pengesahan - SIPESAT Enterprise</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { --bg-body: #f8fafc; --glass-bg: rgba(255, 255, 255, 0.95); }
        body { background: var(--bg-body); font-family: 'Segoe UI', system-ui, sans-serif; color: #334155; overflow-x: hidden; }
        .sidebar-space { margin-left: 280px; padding: 30px; transition: 0.3s; min-height: 100vh; display: flex; flex-direction: column; }
        .glass-card { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 20px; padding: 25px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); }
        .table-hover tbody tr:hover { background-color: #f1f5f9; }
        .btn-pill { border-radius: 30px; padding: 0.5rem 1.2rem; font-weight: 700; transition: 0.3s; }
        @media (max-width: 992px) { .sidebar-space { margin-left: 0; padding: 15px; } }
    </style>
</head>
<body>

<?php $this->load->view('admin_sidebar'); ?>

<main class="sidebar-space">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 animate__animated animate__fadeInDown">
        <div>
            <h3 class="fw-bolder text-dark mb-1"><i class="bi bi-person-vcard-fill me-2 text-warning"></i>Setting Pengesahan</h3>
            <div class="text-muted fw-semibold small">Kelola Nama Pimpinan & Routing WhatsApp Otomatis</div>
        </div>
    </div>

    <div class="glass-card animate__animated animate__fadeInUp">
        <div class="alert alert-info bg-primary bg-opacity-10 border-0 text-primary fw-bold shadow-sm rounded-4 mb-4">
            <i class="bi bi-info-circle-fill me-2"></i> Nomor WA di bawah ini akan digunakan oleh sistem untuk mengirimkan notifikasi otomatis ke Pimpinan terkait ketika ada ajuan surat masuk.
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle border-top">
                <thead class="table-light text-secondary">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="25%">Jabatan</th>
                        <th width="35%">Nama Pimpinan FMIPA</th>
                        <th width="20%">No. WhatsApp</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($pimpinan as $p): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                        <td><span class="badge bg-dark bg-opacity-10 text-dark px-3 py-2 rounded-pill fw-bold border border-secondary border-opacity-25"><?= $p['jabatan'] ?></span></td>
                        <td><strong class="text-primary"><?= $p['nama_pejabat'] ?></strong></td>
                        <td class="font-monospace fw-semibold"><i class="bi bi-whatsapp text-success me-2"></i><?= $p['no_wa'] ?></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-warning btn-sm fw-bold rounded-pill shadow-sm px-3 text-dark" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $p['id'] ?>">
                                <i class="bi bi-pencil-square me-1"></i> Edit Data
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php foreach($pimpinan as $p): ?>
<div class="modal fade" id="modalEdit<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-warning text-dark px-4 py-3" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Pejabat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/update_pimpinan') ?>" method="POST">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <div class="modal-body p-4 bg-light">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Jabatan</label>
                        <input type="text" class="form-control bg-secondary bg-opacity-10 fw-bold" value="<?= $p['jabatan'] ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nama Pejabat (Beserta Gelar)</label>
                        <input type="text" name="nama_pejabat" class="form-control border-warning fw-semibold shadow-sm" value="<?= html_escape($p['nama_pejabat']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nomor WhatsApp Routing</label>
                        <input type="text" name="no_wa" class="form-control border-success fw-semibold shadow-sm" value="<?= html_escape($p['no_wa']) ?>" placeholder="Contoh: 0812xxxx / 62812xxxx" required>
                        <small class="text-success mt-1 d-block"><i class="bi bi-check-circle-fill me-1"></i> Sistem akan otomatis menyesuaikan ke kode negara +62.</small>
                    </div>
                </div>
                <div class="modal-footer bg-white px-4 py-3" style="border-radius: 0 0 15px 15px;">
                    <button type="button" class="btn btn-light fw-bold px-4 rounded-pill border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4 rounded-pill shadow"><i class="bi bi-save2-fill me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if($this->session->flashdata('notif_sukses')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 🔥 FIX SECURITY INJECTION: Amankan string flashdata dari manipulasi script ghaib bray bray bray
        Swal.fire({
            icon: 'success', 
            title: 'BERHASIL!',
            html: '<b class="text-success"><?= html_escape($this->session->flashdata('notif_sukses')) ?></b>',
            showConfirmButton: false, 
            timer: 3000, 
            customClass: { popup: 'rounded-4 shadow-lg' }
        });
    });
</script>
<?php endif; ?>

</body>
</html>