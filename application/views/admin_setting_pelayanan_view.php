<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting Jam Operasional - SIPESAT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { --bg-body: #f8fafc; --glass-bg: rgba(255, 255, 255, 0.95); }
        body { background: var(--bg-body); font-family: 'Segoe UI', system-ui, sans-serif; color: #334155; overflow-x: hidden; }
        .sidebar-space { margin-left: 280px; padding: 30px; transition: 0.3s; min-height: 100vh; display: flex; flex-direction: column; }
        .glass-card { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 20px; padding: 25px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); }
        
        /* Desain Tombol Hari Mewah */
        .btn-hari { border-radius: 12px; font-weight: bold; border: 2px solid #cbd5e1; color: #64748b; transition: 0.3s; padding: 10px 15px; width: 100%; margin-bottom: 10px; background-color: transparent; cursor: pointer; display: inline-block; }
        .btn-hari:hover { background-color: #f1f5f9; }
        .btn-check:checked + .btn-hari { background-color: #0ea5e9 !important; border-color: #0ea5e9 !important; color: white !important; box-shadow: 0 4px 10px rgba(14, 165, 233, 0.3); }
        
        @media (max-width: 992px) { .sidebar-space { margin-left: 0; padding: 15px; } }
    </style>
</head>
<body>

<?php $this->load->view('admin_sidebar'); ?>

<main class="sidebar-space">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 animate__animated animate__fadeInDown">
        <div>
            <h3 class="fw-bolder text-dark mb-1"><i class="bi bi-calendar-range-fill me-2 text-info"></i>Jam & Hari Operasional</h3>
            <div class="text-muted fw-semibold small">Atur jadwal dinamis layanan pengajuan dokumen mahasiswa</div>
        </div>
    </div>

    <div class="glass-card animate__animated animate__fadeInUp">
        <div class="alert alert-primary bg-primary bg-opacity-10 border-0 text-primary-emphasis fw-bold shadow-sm rounded-4 mb-4">
            <i class="bi bi-info-circle-fill me-2"></i> Centang hari yang Anda inginkan untuk membuka sistem pengajuan. Mahasiswa akan otomatis diblokir jika mencoba mengirim surat di luar pengaturan ini.
        </div>

        <form action="<?= base_url('admin/update_pelayanan') ?>" method="POST">
            <div class="row g-4">
                
                <div class="col-12">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-3">Pilih Hari Pelayanan Aktif</label>
                    <div class="row g-2">
                        <?php 
                            $hari_array = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
                            $hari_aktif_db = explode(',', $setting['hari_buka']);
                            foreach($hari_array as $index => $nama_hari): 
                                $is_checked = in_array($index, $hari_aktif_db) ? 'checked' : '';
                        ?>
                        <div class="col-6 col-md-3 col-lg-2">
                            <input type="checkbox" class="btn-check" id="hari<?= $index ?>" name="hari_buka[]" value="<?= $index ?>" <?= $is_checked ?>>
                            <label class="btn-hari text-center" for="hari<?= $index ?>"><?= $nama_hari ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-12"><hr class="my-2 text-muted opacity-25"></div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase">Waktu Sistem Buka (WIB)</label>
                    <input type="time" name="jam_buka" class="form-control form-control-lg fw-bold text-success border-success" value="<?= date('H:i', strtotime($setting['jam_buka'])) ?>" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase">Waktu Sistem Tutup (WIB)</label>
                    <input type="time" name="jam_tutup" class="form-control form-control-lg fw-bold text-danger border-danger" value="<?= date('H:i', strtotime($setting['jam_tutup'])) ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-muted text-uppercase">Pesan Peringatan Jika Sistem Tutup</label>
                    <textarea name="pesan_tutup" class="form-control fw-semibold" rows="3" required><?= html_escape($setting['pesan_tutup']) ?></textarea>
                    <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle me-1"></i> Pesan ini akan tampil jika mahasiswa mencoba submit di luar jadwal.</small>
                </div>

                <div class="col-12"><hr class="my-2 text-muted opacity-25"></div>

                <div class="col-12 animate__animated animate__fadeIn">
                    <label class="form-label small fw-bold text-secondary text-uppercase mb-2">
                        <i class="bi bi-archive-fill me-1"></i> Manajemen Laci Arsip Fisik Kampus
                    </label>
                    
                    <textarea name="daftar_laci" 
                              class="form-control text-dark border-secondary border-opacity-50" 
                              style="font-weight: normal !important;" 
                              rows="3" 
                              placeholder="Contoh: Laci Utama Meja A-1, Lemari Arsip B-2, Baki Antrean Kiosk" 
                              required><?= isset($setting['daftar_laci']) ? html_escape(trim($setting['daftar_laci'])) : '' ?></textarea>
                                      
                    <div class="form-text text-muted mt-2" style="font-size: 0.8rem;">
                        <i class="bi bi-info-circle-fill text-muted me-1"></i> Gunakan tanda baca <b>koma (,)</b> untuk memisahkan nama-nama laci baru Anda bray.
                    </div>
                </div>
                
            </div>

            <hr class="my-4 text-muted opacity-25">
            <div class="text-end">
                <button type="submit" class="btn btn-info text-white fw-bold px-5 py-2 rounded-pill shadow-sm"><i class="bi bi-save2-fill me-2"></i> Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if($this->session->flashdata('notif_sukses')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 🔥 FIX SECURITY LAYER: Inject fungsi html_escape agar SweetAlert kebal dari serangan XSS Payload
        Swal.fire({ icon: 'success', title: 'BERHASIL!', text: '<?= html_escape($this->session->flashdata('notif_sukses')) ?>', showConfirmButton: false, timer: 3000, customClass: { popup: 'rounded-4 shadow-lg' } });
    });
</script>
<?php endif; ?>
</body>
</html>