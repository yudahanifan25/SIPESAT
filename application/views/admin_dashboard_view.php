<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pelayanan Surat - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0f2f5; display: flex; flex-direction: column; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .main-content { flex: 1; padding: 20px; margin-left: 280px; transition: 0.3s; }
        .glass-card { background: white; border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: 0.3s; }
        .glass-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        .stat-card-clickable { cursor: pointer; transition: 0.2s; }
        .stat-card-clickable:hover { transform: translateY(-5px); border-bottom: 4px solid var(--bs-primary); }
        footer { margin-left: 280px; padding: 20px; background: white; text-align: center; font-size: 0.85rem; color: #64748b; border-top: 1px solid #e2e8f0; }
        .img-preview { max-height: 300px; object-fit: cover; width: 100%; border-radius: 10px; }
        @media (max-width: 768px) { .main-content, footer { margin-left: 0; } }
    </style>
</head>
<body>

<?php $this->load->view('admin_sidebar'); ?>

<main class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard Pelayanan</h4>
    </div>
    
    <div class="row g-4 mb-4">
        <?php 
            $stat = [
                ['title' => 'Menunggu', 'val' => 'menunggu', 'count' => count(array_filter($pengajuan, fn($p)=>$p['status']=='menunggu')), 'bg' => 'warning', 'icon' => 'hourglass-split'],
                ['title' => 'Diproses', 'val' => 'diproses', 'count' => count(array_filter($pengajuan, fn($p)=>$p['status']=='diproses')), 'bg' => 'info', 'icon' => 'arrow-repeat'],
                ['title' => 'Selesai', 'val' => 'selesai', 'count' => count(array_filter($pengajuan, fn($p)=>$p['status']=='selesai')), 'bg' => 'success', 'icon' => 'check-circle-fill']
            ];
            foreach($stat as $s): ?>
            <div class="col-md-4">
                <div class="glass-card p-4 h-100 stat-card-clickable" onclick="setFilter('<?= $s['val'] ?>')">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div><h6 class="text-muted fw-bold"><?= strtoupper($s['title']) ?></h6><h2 class="fw-bold mb-0"><?= $s['count'] ?></h2></div>
                        <i class="bi bi-<?= $s['icon'] ?> fs-1 text-<?= $s['bg'] ?>"></i>
                    </div>
                    <small class="text-primary fw-bold"><i class="bi bi-hand-index-thumb"></i> Klik disini untuk detail</small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="glass-card p-4 border-top border-primary border-4">
        
        <div class="row g-2 mb-4 bg-light p-3 rounded">
            <div class="col-md-3">
                <label class="small fw-bold text-muted">Status</label>
                <select id="filterStatus" class="form-select form-select-sm" onchange="applyFilters()">
                    <option value="all">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
    <label class="small fw-bold text-muted">Kategori Surat</label>
    <?php $admin_role = $this->session->userdata('role'); ?>
    <select id="filterKategori" class="form-select form-select-sm" onchange="applyFilters()">
        <option value="all">Semua Kategori</option>
        
        <?php if($admin_role == 'admin' || $admin_role == 'staff_mhs'): ?>
        <optgroup label="Surat Mahasiswa">
            <option value="surat keterangan aktif">Surat Keterangan Aktif</option>
            <option value="surat izin penelitian">Surat Izin Penelitian</option>
            <option value="surat dispensasi">Surat Dispensasi</option>
            <option value="surat pengantar pkl">Surat Pengantar PKL</option>
            <option value="surat keterangan lulus">Surat Keterangan Lulus</option>
        </optgroup>
        <?php endif; ?>

        <?php if($admin_role == 'admin' || $admin_role == 'staff_dosen'): ?>
        <optgroup label="Surat Dosen">
            <option value="surat tugas">Surat Tugas</option>
            <option value="surat izin studi lanjut">Surat Izin Studi Lanjut</option>
            <option value="surat pengantar dekan">Surat Pengantar Dekan</option>
            <option value="surat cuti">Surat Cuti</option>
        </optgroup>
        <?php endif; ?>
    </select>
</div>
            <div class="col-md-4">
                <label class="small fw-bold text-muted">Program Studi</label>
                <select id="filterProdi" class="form-select form-select-sm" onchange="applyFilters()">
                    <option value="all">Semua Prodi / Umum</option>
                    <option value="s1 farmasi">S1 Farmasi</option>
                    <option value="s1 kimia">S1 Kimia</option>
                    <option value="profesi apoteker">Profesi Apoteker</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-sm btn-outline-danger w-100" onclick="resetFilters()">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>Pengaju</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody id="tableBody">
                    <?php $no=1; foreach($pengajuan as $p): 
                        // Ambil data untuk tag filter JS (dikecilkan hurufnya biar gampang dicocokkan)
                        $f_status = strtolower($p['status']);
                        $f_kat = strtolower($p['kategori']);
                        $f_prodi = !empty($p['prodi']) ? strtolower($p['prodi']) : 'umum';
                    ?>
                    <tr class="data-row" data-status="<?= $f_status ?>" data-kategori="<?= $f_kat ?>" data-prodi="<?= $f_prodi ?>">
                        <td><?= $no++ ?></td>
                        <td>
                            <strong class="text-primary"><?= $p['nama_lengkap'] ?></strong><br>
                            <small class="text-muted">
                                <?= isset($p['npm']) && !empty($p['npm']) ? $p['npm'] : '-' ?> | <?= isset($p['prodi']) && !empty($p['prodi']) ? $p['prodi'] : 'Umum' ?>
                            </small>
                        </td>
                        <td><span class="badge bg-secondary"><?= $p['kategori'] ?></span></td>
                        <td>
                            <span class="fw-bold"><?= date('d M Y', strtotime($p['tanggal_pengajuan'])) ?></span><br>
                            <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($p['tanggal_pengajuan'])) ?> WIB</small>
                        </td>
                        <td>
                            <span class="badge bg-<?= ($p['status']=='selesai'?'success':($p['status']=='diproses'?'info':'warning')) ?> px-3 py-2">
                                <?= strtoupper($p['status']) ?>
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalProses<?= $p['id'] ?>">
                                <i class="bi bi-pencil-square"></i> Proses
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div id="noDataMsg" class="text-center py-4 text-muted" style="display: none;">
                <i class="bi bi-search fs-1"></i><br>Tidak ada data yang sesuai dengan filter.
            </div>
        </div>
    </div>
</main>

<?php foreach($pengajuan as $p): ?>
<div class="modal fade" id="modalProses<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-check me-2"></i>Proses Pelayanan Surat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="row g-4">
                   <div class="col-md-5">
    <div class="card h-100 border-0 shadow-sm p-3">
        <h6 class="fw-bold text-primary mb-3">Berkas Pendukung / Selfie</h6>
        
        <?php if(!empty($p['file_dokumen'])): ?>
            <?php 
                // Ambil ekstensi file (pdf, jpg, png, dll)
                $file_ext = strtolower(pathinfo($p['file_dokumen'], PATHINFO_EXTENSION));
                $file_url = base_url('assets/uploads/dokumen/'.$p['file_dokumen']);
            ?>
            
            <?php if(in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                <img src="<?= $file_url ?>" class="img-preview shadow-sm" alt="Bukti" style="width: 100%; max-height: 400px; object-fit: contain;">
            
            <?php elseif($file_ext == 'pdf'): ?>
                <iframe src="<?= $file_url ?>" width="100%" height="350px" style="border: none; border-radius: 10px;" class="shadow-sm"></iframe>
                <div class="mt-3 text-center">
                    <a href="<?= $file_url ?>" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-box-arrow-up-right"></i> Buka PDF Layar Penuh
                    </a>
                </div>
            
            <?php else: ?>
                <div class="text-center py-5 bg-light rounded border border-dashed">
                    <i class="bi bi-file-earmark-arrow-down fs-1 text-primary"></i>
                    <p class="text-muted mt-2 mb-2">Format file: <strong><?= strtoupper($file_ext) ?></strong></p>
                    <a href="<?= $file_url ?>" target="_blank" class="btn btn-sm btn-primary">Download File</a>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="text-center py-5 bg-light rounded border border-dashed">
                <i class="bi bi-image fs-1 text-muted opacity-50"></i>
                <p class="text-muted mt-2 mb-0">Tidak ada lampiran berkas.</p>
            </div>
        <?php endif; ?>

        <div class="mt-3 border-top pt-3">
            <small class="text-muted d-block"><strong>Pengaju:</strong> <?= $p['nama_lengkap'] ?></small>
            <small class="text-muted d-block"><strong>Keterangan User:</strong> <?= $p['keterangan'] ?></small>
        </div>
    </div>
</div>
                    <div class="col-md-7">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <form action="<?= base_url('admin/update_status/'.$p['id']) ?>" method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-secondary">Update Status</label>
                                    <select name="status" class="form-select form-select-lg">
                                        <option value="menunggu" <?= $p['status']=='menunggu'?'selected':'' ?>>Menunggu</option>
                                        <option value="diproses" <?= $p['status']=='diproses'?'selected':'' ?>>Diproses</option>
                                        <option value="selesai" <?= $p['status']=='selesai'?'selected':'' ?>>Selesai (Disetujui)</option>
                                        <option value="ditolak" <?= $p['status']=='ditolak'?'selected':'' ?>>Ditolak</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-secondary">Nomor Surat (Otomatis terisi jika Selesai)</label>
                                    <input type="text" name="nomor_surat" class="form-control" value="<?= $p['nomor_surat'] ?>" placeholder="Generate otomatis..." readonly>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-secondary">Catatan Admin</label>
                                    <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan alasan jika ditolak, atau pesan untuk pengaju..."><?= isset($p['catatan']) ? $p['catatan'] : '' ?></textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="<?= base_url('admin/preview_surat/'.$p['id']) ?>" class="btn btn-outline-info w-50 py-2 fw-bold" target="_blank">
                                        <i class="bi bi-eye"></i> Preview Surat
                                    </a>
                                    <button type="submit" class="btn btn-primary w-50 py-2 fw-bold">
                                        <i class="bi bi-send-check"></i> Simpan & Update
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<footer>
    &copy; <?= date('Y') ?> FMIPA Universitas Garut. Developed by <b>YuHaSa-Dev</b>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // FUNGSI JAVASCRIPT UNTUK FILTER CERDAS
    function setFilter(statusVal) {
        document.getElementById('filterStatus').value = statusVal;
        applyFilters();
    }

    function resetFilters() {
        document.getElementById('filterStatus').value = 'all';
        document.getElementById('filterKategori').value = 'all';
        document.getElementById('filterProdi').value = 'all';
        applyFilters();
    }

    function applyFilters() {
        let status = document.getElementById('filterStatus').value;
        let kategori = document.getElementById('filterKategori').value;
        let prodi = document.getElementById('filterProdi').value;
        
        let rows = document.querySelectorAll('.data-row');
        let visibleCount = 0;

        rows.forEach(row => {
            let rowStatus = row.getAttribute('data-status');
            let rowKat = row.getAttribute('data-kategori');
            let rowProdi = row.getAttribute('data-prodi');

            let matchStatus = (status === 'all' || rowStatus === status);
            let matchKat = (kategori === 'all' || rowKat === kategori);
            let matchProdi = (prodi === 'all' || rowProdi === prodi);

            if (matchStatus && matchKat && matchProdi) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Tampilkan pesan jika data kosong
        document.getElementById('noDataMsg').style.display = (visibleCount === 0) ? 'block' : 'none';
    }
</script>
</body>
</html>