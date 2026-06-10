<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Validasi Dokumen - FMIPA UNIGA</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', system-ui, sans-serif; }
        .validation-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
            overflow: hidden;
            position: relative;
        }
        .header-pattern {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            padding: 40px 20px;
            text-align: center;
            color: white;
            position: relative;
        }
        .header-pattern::after {
            content: "\F3DD"; font-family: "bootstrap-icons"; position: absolute; 
            right: -20px; bottom: -20px; font-size: 8rem; opacity: 0.1; transform: rotate(-15deg);
        }
        .status-icon {
            width: 80px; height: 80px;
            background: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem;
            margin: -40px auto 20px auto;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }
        .icon-valid { color: #10b981; border: 4px solid #10b981; }
        .icon-invalid { color: #ef4444; border: 4px solid #ef4444; }
        .icon-pending { color: #f59e0b; border: 4px solid #f59e0b; }
        
        .detail-row { border-bottom: 1px dashed #e2e8f0; padding: 12px 0; }
        .detail-row:last-child { border-bottom: none; }
        .label-detail { font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .value-detail { font-size: 0.95rem; color: #1e293b; font-weight: 700; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="validation-card animate__animated animate__fadeInUp">
                <div class="header-pattern">
                    <h5 class="fw-bolder mb-0" style="letter-spacing: 1px;">SIPESAT FMIPA</h5>
                    <small class="opacity-75">Sistem Verifikasi Dokumen Digital</small>
                </div>

                <?php if($status_validasi == 'valid'): ?>
                    <div class="status-icon icon-valid animate__animated animate__bounceIn animate__delay-1s">
                        <i class="bi bi-shield-fill-check"></i>
                    </div>
                    
                    <div class="px-4 pb-4">
                        <div class="text-center mb-4">
                            <h4 class="fw-bolder text-success mb-1">DOKUMEN VALID</h4>
                            <p class="text-muted small">Tanda tangan digital pada dokumen ini dinyatakan <b>SAH</b> dan dikeluarkan resmi oleh Fakultas MIPA Universitas Garut.</p>
                        </div>

                        <div class="bg-light p-3 rounded-4 border mb-4">
                            <div class="detail-row">
                                <div class="label-detail">Nomor Surat</div>
                                <div class="value-detail text-primary"><?= !empty($surat['nomor_surat']) ? html_escape($surat['nomor_surat']) : '-' ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="label-detail">Jenis Surat</div>
                                <div class="value-detail"><?= html_escape(ucwords(str_replace('_', ' ', $surat['kategori']))) ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="label-detail">Nama Mahasiswa</div>
                                <div class="value-detail"><?= html_escape($surat['nama_lengkap']) ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="label-detail">NPM / Program Studi</div>
                                <div class="value-detail"><?= html_escape($surat['username']) ?> — <?= html_escape($surat['prodi']) ?></div>
                            </div>
                            <div class="detail-row">
                                <div class="label-detail">Tanggal Disahkan</div>
                                <div class="value-detail"><i class="bi bi-calendar-check me-1 text-success"></i> <?= date('d M Y, H:i', strtotime($surat['tanggal_selesai'])) ?> WIB</div>
                            </div>
                        </div>

                        <?php if(!empty($surat['file_hasil_final'])): ?>
                            <a href="<?= base_url('assets/uploads/dokumen/'.html_escape($surat['file_hasil_final'])) ?>" target="_blank" class="btn btn-primary w-100 fw-bold rounded-pill shadow-sm py-2">
                                <i class="bi bi-cloud-download-fill me-2"></i> Unduh File Asli (.pdf)
                            </a>
                        <?php endif; ?>
                    </div>

                <?php elseif($status_validasi == 'menunggu'): ?>
                    <div class="status-icon icon-pending animate__animated animate__bounceIn animate__delay-1s">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div class="px-4 pb-5 text-center">
                        <h4 class="fw-bolder text-warning mb-2">BELUM DISAHKAN</h4>
                        <p class="text-muted">Dokumen ini belum mendapatkan pengesahan/tanda tangan resmi dari Pimpinan Fakultas.</p>
                        <a href="<?= base_url() ?>" class="btn btn-light border fw-bold rounded-pill mt-3 px-4">Kembali ke Beranda</a>
                    </div>

                <?php else: ?>
                    <div class="status-icon icon-invalid animate__animated animate__bounceIn animate__delay-1s">
                        <i class="bi bi-x-octagon-fill"></i>
                    </div>
                    <div class="px-4 pb-5 text-center">
                        <h4 class="fw-bolder text-danger mb-2">DOKUMEN TIDAK VALID</h4>
                        <p class="text-muted">Awas! QR Code tidak terdaftar di database kami. Dokumen ini diduga <b>PALSU / BODONG</b> bray.</p>
                        <a href="<?= base_url() ?>" class="btn btn-light border fw-bold rounded-pill mt-3 px-4">Kembali ke Beranda</a>
                    </div>
                <?php endif; ?>
                
            </div>

            <div class="text-center mt-4 text-muted small fw-semibold opacity-75">
                &copy; <?= date('Y') ?> SIPESAT FMIPA UNIGA.<br>Powered by Advanced Security Technology.
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>