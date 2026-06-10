<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPESAT Enterprise | Manajemen User</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { 
            --primary-blue: #2563eb; 
            --bg-body: #f8fafc;
            --glass-bg: rgba(255, 255, 255, 0.95);
        }
        body { background: var(--bg-body); font-family: 'Segoe UI', system-ui, sans-serif; color: #334155; overflow-x: hidden; width: 100vw; }
        
        .sidebar-space { margin-left: 280px; padding: 30px; transition: all 0.3s ease; min-height: 100vh; display: flex; flex-direction: column; }
        footer { padding: 20px; text-align: center; font-size: 0.85rem; color: #64748b; margin-top: auto; }
        
        .glass-card { 
            background: var(--glass-bg); 
            backdrop-filter: blur(10px); 
            border: 1px solid rgba(226, 232, 240, 0.8); 
            border-radius: 20px; 
            padding: 25px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); 
            transition: all 0.4s ease; 
        }
        
        .search-box-custom { position: relative; width: 100%; }
        .search-box-custom i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.2rem; }
        .search-box-custom input { 
            padding-left: 50px; 
            border-radius: 15px; 
            border: 2px solid #e2e8f0; 
            height: 52px; 
            font-size: 1rem; 
            font-weight: 500;
            background-color: #f8fafc;
            transition: all 0.3s ease; 
        }
        .search-box-custom input:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); background-color: #fff; outline: none; }
        
        .filter-select {
            border-radius: 15px; 
            height: 52px;
            border: 2px solid #e2e8f0;
            background-color: #f8fafc;
            font-weight: 600;
            color: #475569;
            transition: 0.3s;
        }
        .filter-select:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        
        .foto-profil-mini { width: 48px; height: 48px; object-fit: cover; border-radius: 12px; border: 2px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
        .avatar-initial { width: 48px; height: 48px; border-radius: 12px; border: 2px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.08); background: linear-gradient(135deg, #1e3a8a, #3b82f6); display: flex; justify-content: center; align-items: center; color: white; font-weight: 800; font-size: 1.2rem; }

        .modal-content { border-radius: 25px; border: none; overflow: hidden; }
        .modal-header { border-bottom: none; padding: 20px 25px; }
        .modal-header.bg-success { background: linear-gradient(135deg, #047857, #10b981) !important; }
        .modal-header.bg-primary { background: linear-gradient(135deg, #1e3a8a, #3b82f6) !important; }
        .form-control, .form-select { border-radius: 14px; padding: 12px 15px; border: 2px solid #e2e8f0; background-color: #f8fafc; font-weight: 500; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); border-color: #3b82f6; background-color: #ffffff; }

        .btn-pill { border-radius: 30px; padding: 0.6rem 1.6rem; font-weight: 700; transition: all 0.2s ease; }
        .btn-pill:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        
        /* RESPONSIVE RESPONSIVE WORLD CLASS MOBILE VIEW ENGINE */
        @media (max-width: 991.98px) { 
            .sidebar-space { margin-left: 0; padding: 15px; width: 100vw; } 
            h2.fw-bolder { font-size: 1.4rem !important; }
            
            #tabelUsers thead { display: none !important; }
            #tabelUsers tbody tr { 
                display: block !important; 
                margin-bottom: 20px !important; 
                border: 1px solid #e2e8f0 !important; 
                border-radius: 22px !important; 
                background: #ffffff !important;
                padding: 20px !important;
                box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04) !important;
            }
            #tabelUsers tbody tr td { 
                display: flex !important; 
                justify-content: space-between !important; 
                align-items: center !important;
                padding: 12px 4px !important; 
                border: none !important;
                border-bottom: 1px dashed #f1f5f9 !important;
                text-align: right !important;
                width: 100% !important;
                min-height: 48px;
            }
            #tabelUsers tbody tr td:last-child { border-bottom: none !important; padding-top: 16px !important; justify-content: center !important; }
            #tabelUsers tbody tr td::before {
                content: attr(data-label);
                font-weight: 700 !important;
                color: #94a3b8 !important;
                text-align: left !important;
                font-size: 0.78rem !important;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            .btn-action-group { width: 100% !important; gap: 10px !important; }
            .btn-action-group .btn, .btn-action-group a { width: 50% !important; height: 46px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; font-size: 0.85rem !important; border-radius: 16px !important; }
        }
    </style>
</head>
<body>

    <?php $this->load->view('admin_sidebar'); ?>

    <main class="sidebar-space">
        
        <?php if($this->session->flashdata('notif_sukses')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center animate__animated animate__fadeInDown" style="border-radius: 16px; padding: 18px;" role="alert">
                <i class="bi bi-check-circle-fill fs-3 me-3 text-success"></i> 
                <div>
                    <h6 class="mb-0 fw-bold">Berhasil!</h6>
                    <span class="small fw-medium"><?= html_escape($this->session->flashdata('notif_sukses')) ?></span>
                </div>
                <button type="button" class="btn-close m-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('notif_gagal')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center animate__animated animate__fadeInDown" style="border-radius: 16px; padding: 18px;" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-3 me-3 text-danger"></i> 
                <div>
                    <h6 class="mb-0 fw-bold">Gagal!</h6>
                    <span class="small fw-medium"><?= html_escape($this->session->flashdata('notif_gagal')) ?></span>
                </div>
                <button type="button" class="btn-close m-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 animate__animated animate__fadeInDown">
            <div>
                <h2 class="fw-bolder text-dark mb-1">
                    <i class="bi bi-people-fill me-2 text-primary"></i>Manajemen User
                </h2>
                <p class="text-muted fw-semibold small mb-0">
                    Sistem Kontrol Akun, Hak Akses, dan Sinkronisasi Data Mahasiswa FMIPA UNIGA
                </p>
            </div>
            <button class="btn btn-primary btn-pill shadow mt-3 mt-md-0 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="bi bi-person-plus-fill me-1"></i> Registrasi Akun Baru
            </button>
        </div>

        <?php 
            $s_role  = $this->session->userdata('role');
            $s_prodi = $this->session->userdata('prodi');
            
            if ($s_role == 'admin') {
                $status_otoritas = 'Otoritas Penuh (Super Administrator Database)';
                $banner_style = 'border-left: 6px solid #ef4444; background: rgba(239, 68, 68, 0.05); color: #b91c1c;';
            } elseif ($s_role == 'staff_dosen') {
                $status_otoritas = 'Petugas Manajemen Data Kepegawaian & Dosen';
                $banner_style = 'border-left: 6px solid #2563eb; background: rgba(37, 99, 235, 0.05); color: #1d4ed8;';
            } else {
                $banner_style = 'border-left: 6px solid #10b981; background: rgba(16, 185, 129, 0.05); color: #047857;';
                if (strpos(strtolower($s_prodi), 's1') !== false) {
                    $status_otoritas = 'Petugas Manajemen Data Mahasiswa Rumpun Sarjana (S1)';
                } else {
                    $status_otoritas = 'Petugas Manajemen Data Mahasiswa Program Profesi Apoteker';
                }
            }
        ?>

        <div class="alert border-0 p-3 mb-4 d-flex align-items-center gap-3 animate__animated animate__fadeIn" style="<?= $banner_style ?>; border-radius: 14px;">
            <i class="bi bi-shield-lock-fill fs-4"></i>
            <div>
                <small class="d-block fw-bold text-uppercase tracking-wider" style="font-size:0.7rem; opacity:0.8;">Scope Otoritas Sesi Anda:</small>
                <span class="fw-bold small"><?= $status_otoritas ?></span>
            </div>
        </div>
        
        <div class="glass-card mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-3 mb-lg-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3 d-none d-sm-block">
                            <i class="bi bi-file-earmark-spreadsheet-fill fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bolder text-dark mb-1">Import Massal Mahasiswa</h5>
                            <p class="small text-muted mb-0">Sinkronisasi ratusan data user ke database via Excel (.xlsx)</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex flex-column flex-sm-row align-items-stretch justify-content-lg-end gap-2">
                        <a href="<?= base_url('assets/templates/template_mahasiswa.xlsx') ?>" class="btn btn-outline-success fw-bold rounded-pill px-4 d-inline-flex align-items-center justify-content-center" style="height:48px;" download>
                            <i class="bi bi-cloud-download me-1"></i> Format Excel
                        </a>
                        <form action="<?= base_url('admin/import_mahasiswa') ?>" method="POST" enctype="multipart/form-data" class="d-inline-block">
                            <div class="input-group">
                                <input type="file" name="file_excel" class="form-control" style="border-radius: 30px 0 0 30px; height: 48px; padding-top:10px;" accept=".xlsx" required>
                                <button class="btn btn-success fw-bold px-4" style="border-radius: 0 30px 30px 0; height: 48px;" type="submit">
                                    <i class="bi bi-cloud-upload-fill me-1"></i> Proses
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card mb-4 bg-white animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
            <div class="row g-3 align-items-center">
                <div class="col-lg-5">
                    <div class="search-box-custom">
                        <i class="bi bi-search"></i>
                        <input type="text" id="customSearch" class="form-control" placeholder="Cari Nama Lengkap, NPM, atau Email...">
                    </div>
                </div>
                <div class="col-lg-3">
                    <select id="filterProdi" class="form-select filter-select">
                        <option value="">🎓 Semua Program Studi</option>
                        <option value="S1 - Farmasi">S1 - Farmasi</option>
                        <option value="S1 - Kimia">S1 - Kimia</option>
                        <option value="Profesi Apoteker">Profesi Apoteker</option>
                        <option value="Umum">Umum / Staff / Dosen</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <select id="filterSemester" class="form-select filter-select">
                        <option value="">📚 Semua Smt</option>
                        <option value="Semester 2">Semester 2</option>
                        <option value="Semester 4">Semester 4</option>
                        <option value="Semester 6">Semester 6</option>
                        <option value="Semester 8">Semester 8</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <button id="btnResetFilter" class="btn btn-outline-danger w-100 fw-bold border-2" style="border-radius: 15px; height: 52px;">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset Filter
                    </button>
                </div>
            </div>
        </div>
        
        <div class="glass-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s; padding:15px 20px;">
            <div class="table-responsive" style="border:none; overflow:visible;">
                <table id="tabelUsers" class="table table-hover align-middle border-bottom w-100">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="28%">Profil User</th>
                            <th width="15%">NPM / Username</th>
                            <th width="17%">Program Studi</th>
                            <th width="10%">Semester</th>
                            <th width="12%" class="text-center">Hak Akses</th>
                            <th width="13%" class="text-center">Aksi / Kontrol</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($users as $u): ?>
                        <tr>
                            <td class="text-center fw-bold text-muted" data-label="No"><?= $no++ ?></td>
                            <td data-label="Profil User">
                                <div class="d-flex align-items-center text-start w-100 justify-content-end justify-content-md-start">
                                    <?php if(!empty($u['foto_profil'])): ?>
                                        <img src="<?= $u['foto_profil'] ?>" class="foto-profil-mini me-3" alt="Foto">
                                    <?php else: ?>
                                        <div class="avatar-initial me-3">
                                            <?= strtoupper(substr($u['nama_lengkap'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="text-end text-md-start">
                                        <span class="fw-bolder d-block text-dark mb-0.5" style="font-size: 0.95rem;"><?= $u['nama_lengkap'] ?></span>
                                        <small class="text-muted fw-semibold font-monospace" style="font-size:0.75rem;"><i class="bi bi-envelope-at me-1"></i><?= isset($u['email']) && !empty($u['email']) ? $u['email'] : 'No Email' ?></small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="NPM / ID">
                                <span class="badge bg-light text-primary border px-3 py-2 fs-6 font-monospace shadow-sm" style="font-size:0.8rem !important;">
                                    <?= $u['username'] ?>
                                </span>
                            </td>
                            <td data-label="Prodi">
                                <span class="fw-bold text-secondary text-compact" style="font-size:0.85rem;">
                                    <?= isset($u['prodi']) && !empty($u['prodi']) ? $u['prodi'] : '<span class="text-muted small fw-normal">Non-Akademik</span>' ?>
                                </span>
                            </td>
                            <td data-label="Semester">
                                <?php if(isset($u['semester']) && !empty($u['semester'])): ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2 py-1 fw-bold" style="font-size:0.75rem;">Smt <?= $u['semester'] ?></span>
                                <?php else: ?>
                                    <span class="text-muted fw-bold">-</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Akses">
                                <?php 
                                    if($u['role'] == 'admin') { $color = 'danger'; $icon = 'shield-lock'; $label = 'Admin'; }
                                    elseif($u['role'] == 'staff_dosen') { $color = 'primary'; $icon = 'person-workspace'; $label = 'Staff Dosen'; }
                                    elseif($u['role'] == 'staff_mhs') { $color = 'info'; $icon = 'person-vcard'; $label = 'Staff Mhs'; }
                                    elseif($u['role'] == 'dosen') { $color = 'success'; $icon = 'person-video3'; $label = 'Dosen'; }
                                    else { $color = 'secondary'; $icon = 'mortarboard'; $label = 'Mahasiswa'; }
                                ?>
                                <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> border border-<?= $color ?> w-100 py-2 rounded-pill shadow-sm fw-bold" style="font-size: 0.7rem; letter-spacing: 0.3px;">
                                    <i class="bi bi-<?= $icon ?> me-1"></i> <?= strtoupper($label) ?>
                                </span>
                            </td>
                            <td data-label="Kontrol">
                                <div class="d-flex justify-content-center gap-2 btn-action-group w-100">
                                    <button class="btn btn-sm btn-outline-primary shadow-sm fw-bold btn-edit rounded-pill px-3" 
                                        data-bs-toggle="modal" data-bs-target="#modalEditUser"
                                        data-id="<?= $u['id'] ?>" data-nama="<?= $u['nama_lengkap'] ?>"
                                        data-username="<?= $u['username'] ?>" data-email="<?= isset($u['email']) ? $u['email'] : '' ?>"
                                        data-role="<?= $u['role'] ?>" data-prodi="<?= isset($u['prodi']) ? $u['prodi'] : '' ?>"
                                        data-semester="<?= isset($u['semester']) ? $u['semester'] : '' ?>" title="Edit Akun">
                                        <i class="bi bi-pencil-square me-1 d-md-none"></i>Edit
                                    </button>
                                    
                                    <a href="<?= base_url('admin/reset_password/'.$u['id']) ?>" 
                                       class="btn btn-sm btn-warning text-dark fw-bold shadow-sm btn-reset-pass rounded-pill px-3"
                                       data-nama="<?= $u['nama_lengkap'] ?>" title="Reset Password">
                                        <i class="bi bi-key-fill me-1 d-md-none"></i>Reset
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>
            © <?= date('Y') ?> FMIPA Universitas Garut. System Security Architecture by <b class="text-primary">YuHaSa-Dev</b>
        </footer>
    </main>

    <div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
          <div class="modal-header bg-primary text-white px-4 py-3">
            <h5 class="modal-title fw-bold"><i class="bi bi-person-lines-fill me-2"></i>Update Data Sistem</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="<?= base_url('admin/update_user') ?>" method="POST">
              <div class="modal-body p-4 bg-white">
                  <input type="hidden" name="id" id="edit_id">
                  
                  <div class="mb-3">
                      <label class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap</label>
                      <input type="text" class="form-control fw-semibold" name="nama_lengkap" id="edit_nama" required>
                  </div>
                  <div class="row">
                      <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold small text-muted text-uppercase">NPM / Username</label>
                          <input type="text" class="form-control fw-semibold text-primary" name="username" id="edit_username" required>
                      </div>
                      <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold small text-muted text-uppercase">Hak Akses Sistem</label>
                          <select class="form-select fw-semibold" name="role" id="edit_role" required>
                              <?php if($s_role == 'admin'): ?>
                                  <option value="admin">Administrator IT</option>
                                  <option value="staff_dosen">Staff Dosen</option>
                                  <option value="staff_mhs">Staff Mahasiswa</option>
                              <?php endif; ?>
                              <?php if($s_role == 'admin' || $s_role == 'staff_dosen'): ?>
                                  <option value="dosen">Dosen</option>
                              <?php endif; ?>
                              <?php if($s_role == 'admin' || $s_role == 'staff_mhs'): ?>
                                  <option value="mahasiswa">Mahasiswa</option>
                              <?php endif; ?>
                          </select>
                      </div>
                  </div>
                  <div class="mb-3">
                      <label class="form-label fw-bold small text-muted text-uppercase">Alamat Email Aktif</label>
                      <input type="email" class="form-control fw-semibold" name="email" id="edit_email" placeholder="Kosongkan jika tidak ada">
                  </div>
                  <div class="row">
                      <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold small text-muted text-uppercase">Program Studi</label>
                          <select class="form-select fw-semibold" name="prodi" id="edit_prodi">
                              <?php if($s_role == 'admin' || $s_role == 'staff_dosen'): ?>
                                  <option value="">- Non Academic / Umum -</option>
                              <?php endif; ?>
                              
                              <?php if($s_role == 'admin' || ($s_role == 'staff_mhs' && strpos(strtolower($s_prodi), 's1') !== false)): ?>
                                  <option value="S1 - Farmasi">S1 - Farmasi</option>
                                  <option value="S1 - Kimia">S1 - Kimia</option>
                              <?php endif; ?>
                              
                              <?php if($s_role == 'admin' || ($s_role == 'staff_mhs' && (strpos(strtolower($s_prodi), 'profesi') !== false || strpos(strtolower($s_prodi), 'apoteker') !== false))): ?>
                                  <option value="Profesi Apoteker">Profesi Apoteker</option>
                              <?php endif; ?>
                          </select>
                      </div>
                      <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold small text-muted text-uppercase">Semester Berjalan</label>
                          <input type="number" class="form-control fw-semibold" name="semester" id="edit_semester" placeholder="Cth: 8">
                      </div>
                  </div>
              </div>
              <div class="modal-footer bg-light px-4 py-3" style="border-radius: 0 0 25px 25px;">
                  <button type="button" class="btn btn-light fw-bold px-4 rounded-pill border" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary fw-bold shadow-sm px-4 rounded-pill"><i class="bi bi-save2-fill me-1"></i> Simpan Perubahan</button>
              </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
          <div class="modal-header bg-success text-white px-4 py-3">
            <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Registrasi Akun Baru</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="<?= base_url('admin/tambah_user') ?>" method="POST">
              <div class="modal-body p-4 bg-white">
                  
                  <div class="alert alert-success bg-success bg-opacity-10 border-0 text-success small fw-semibold mb-4" style="border-radius: 14px; padding:15px;">
                      <i class="bi bi-shield-lock-fill me-2 fs-5 align-middle"></i> Password awal otomatis di-set menjadi: <span class="badge bg-success ms-1 fs-6 font-monospace">fmipa#2026</span>
                  </div>

                  <div class="mb-3">
                      <label class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap Sesuai KTP/KTM</label>
                      <input type="text" class="form-control fw-semibold" name="nama_lengkap" placeholder="Ketik nama lengkap..." required>
                  </div>
                  <div class="row">
                      <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold small text-muted text-uppercase">NPM / NIDN Login</label>
                          <input type="text" class="form-control fw-semibold" name="username" placeholder="Masukkan ID Login..." required>
                      </div>
                      <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold small text-muted text-uppercase">Hak Akses Sistem</label>
                          <select class="form-select fw-semibold" name="role" required>
                              <?php if($s_role == 'admin' || $s_role == 'staff_mhs'): ?>
                                  <option value="mahasiswa" selected>Mahasiswa</option>
                              <?php endif; ?>
                              <?php if($s_role == 'admin' || $s_role == 'staff_dosen'): ?>
                                  <option value="dosen">Dosen</option>
                              <?php endif; ?>
                              <?php if($s_role == 'admin'): ?>
                                  <option value="staff_mhs">Staff Mahasiswa</option>
                                  <option value="staff_dosen">Staff Dosen</option>
                                  <option value="admin">Administrator IT</option>
                              <?php endif; ?>
                          </select>
                      </div>
                  </div>
                  <div class="mb-3">
                      <label class="form-label fw-bold small text-muted text-uppercase">Alamat Email (Opsional)</label>
                      <input type="email" class="form-control fw-semibold" name="email" placeholder="Format: user@uniga.ac.id">
                  </div>
                  <div class="row">
                      <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold small text-muted text-uppercase">Program Studi Target</label>
                          <select class="form-select fw-semibold" name="prodi">
                              <?php if($s_role == 'admin' || $s_role == 'staff_dosen'): ?>
                                  <option value="">- Non Akademik -</option>
                              <?php endif; ?>
                              
                              <?php if($s_role == 'admin' || ($s_role == 'staff_mhs' && strpos(strtolower($s_prodi), 's1') !== false)): ?>
                                  <option value="S1 - Farmasi">S1 - Farmasi</option>
                                  <option value="S1 - Kimia">S1 - Kimia</option>
                              <?php endif; ?>
                              
                              <?php if($s_role == 'admin' || ($s_role == 'staff_mhs' && (strpos(strtolower($s_prodi), 'profesi') !== false || strpos(strtolower($s_prodi), 'apoteker') !== false))): ?>
                                  <option value="Profesi Apoteker">Profesi Apoteker</option>
                              <?php endif; ?>
                          </select>
                      </div>
                      <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold small text-muted text-uppercase">Semester (Khusus Mhs)</label>
                          <input type="number" class="form-control fw-semibold" name="semester" placeholder="Cth: 2, 4, 6">
                      </div>
                  </div>
              </div>
              <div class="modal-footer bg-light px-4 py-3" style="border-radius: 0 0 25px 25px;">
                  <button type="button" class="btn btn-light fw-bold px-4 rounded-pill border" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-success fw-bold shadow-sm px-4 rounded-pill"><i class="bi bi-person-check-fill me-1"></i> Daftarkan Akun</button>
              </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            var table = $('#tabelUsers').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json",
                    "emptyTable": "Belum ada data user di rumpun otorisasi Anda."
                },
                "pageLength": 10,
                "dom": '<"row"<"col-sm-12"tr>><"row mt-3 align-items-center"<"col-sm-5 small text-muted fw-semibold"i><"col-sm-7"p>>'
            });

            $('#customSearch').on('keyup', function() { table.search(this.value).draw(); });
            $('#filterProdi').on('change', function() { table.column(3).search(this.value).draw(); });
            $('#filterSemester').on('change', function() { table.column(4).search(this.value).draw(); });

            $('#btnResetFilter').on('click', function() {
                $('#customSearch').val(''); $('#filterProdi').val(''); $('#filterSemester').val('');
                table.search('').columns().search('').draw();
            });

            $('#tabelUsers tbody').on('click', '.btn-edit', function() {
                $('#edit_id').val($(this).data('id'));
                $('#edit_nama').val($(this).data('nama'));
                $('#edit_username').val($(this).data('username'));
                $('#edit_email').val($(this).data('email'));
                $('#edit_role').val($(this).data('role'));
                $('#edit_semester').val($(this).data('semester'));

                let inboundProdi = $(this).data('prodi');
                let selectProdi = $('#edit_prodi');

                if(!inboundProdi || inboundProdi === '-' || inboundProdi === 'null') {
                    selectProdi.val("");
                } else {
                    let cleanInbound = String(inboundProdi).toLowerCase().replace(/[\s-]/g, '');
                    let matched = false;
                    selectProdi.find('option').each(function() {
                        let cleanOption = $(this).val().toLowerCase().replace(/[\s-]/g, '');
                        if(cleanOption === cleanInbound && $(this).val() !== "") {
                            selectProdi.val($(this).val());
                            matched = true;
                            return false;
                        }
                    });
                    if(!matched && selectProdi.find(`option[value="${inboundProdi}"]`).length === 0) {
                        selectProdi.append(`<option value="${inboundProdi}" class="temp-opt">${inboundProdi}</option>`);
                        selectProdi.val(inboundProdi);
                    }
                }
            });

            $('#tabelUsers tbody').on('click', '.btn-reset-pass', function(e) {
                e.preventDefault(); 
                const href = $(this).attr('href'); 
                const nama = $(this).data('nama'); 
                
                Swal.fire({
                    title: 'Verifikasi Otorisasi Reset',
                    html: 'Anda akan mereset password akun <b>' + nama + '</b> menjadi <br><span class="badge bg-danger mt-3 mb-1 px-3 py-2 fs-5 shadow-sm font-monospace">fmipa#2026</span><br><small class="text-muted mt-2 d-block">Tindakan ini akan menimpa password lama di database.</small>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb', 
                    cancelButtonColor: '#94a3b8', 
                    confirmButtonText: '<i class="bi bi-shield-lock-fill me-1"></i> Eksekusi Reset!',
                    cancelButtonText: 'Batalkan',
                    reverseButtons: true,
                    customClass: { popup: 'rounded-4 shadow-lg', confirmButton: 'rounded-pill px-4 fw-bold', cancelButton: 'rounded-pill px-4 fw-bold' }
                }).then((result) => {
                    if (result.isConfirmed) { window.location.href = href; }
                });
            });
        });
    </script>
</body>
</html>