<?php defined('BASEPATH') OR exit('No direct script access allowed'); $e=fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#0052A2">
  <meta name="color-scheme" content="light">
  <title>Studio Jadwal Perkuliahan · SIPESAT FMIPA</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="preload" href="<?=base_url('assets/fonts/inter-latin.woff2')?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?=base_url('assets/vendor/sweetalert2/sweetalert2.min.css')?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?=base_url('assets/css/jadwal-studio.css')?>?v=<?= @filemtime(FCPATH.'assets/css/jadwal-studio.css') ?: time() ?>">
<style>
#myActivities .lesson-card{border:1px solid #dce2e8;border-radius:4px;box-shadow:none;padding:14px;align-items:flex-start;flex-wrap:wrap;gap:10px}
#myActivities .lesson-card b{font-size:14px;color:#24374b}#myActivities .lesson-card small{display:block;color:#526479;line-height:1.7;margin-top:6px}
#myActivities .lesson-card .actions{display:flex;gap:6px;flex-wrap:wrap}#myActivities .lesson-card .slot-candidates{flex-basis:100%}
#myActivities>div{border-radius:4px!important;background:#fff!important;border-top:2px solid #159d7c!important}
.history-table table{width:100%;border-collapse:collapse;font-size:12px}.history-table th{background:#074e7e;color:#fff;padding:12px;text-align:left}.history-table td{padding:10px;border:1px solid #e1e5e9;vertical-align:top;line-height:1.6}.history-table tbody tr:nth-child(even){background:#f7f8fa}.agenda-explanation{font-size:12px;line-height:1.6;margin:5px 0 15px}
@media(max-width:700px){#myActivities .lesson-card{display:block}#myActivities .lesson-card .actions{margin-top:10px}#myActivities .lesson-card .actions button{flex:1 1 auto}.history-table table{min-width:700px}.lecturer-agenda-actions{display:flex;gap:8px}.lecturer-agenda-actions a{width:100%;justify-content:center}}
</style>
</head>
<body class="studio-workspace">

<!-- Mobile Drawer Backdrop -->
<div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

<!-- 1. CLASSY HEADER (SUPREME SIAKAD STYLE) -->
<header class="studio-header">
  <div class="studio-header-left">
    <button type="button" id="sidebarToggle" class="btn-icon-ghost" aria-label="Buka atau tutup menu navigasi" aria-expanded="false">
      <i class="bi bi-list"></i>
    </button>
    <a href="<?=site_url('beranda')?>" class="btn-back" title="Kembali ke Beranda Utama SIPESAT">
      <i class="bi bi-arrow-left"></i> <span>Beranda</span>
    </a>
    <div class="studio-brand-group">
      <div class="studio-brand-title">
        <img class="uniga-brand-logo" src="<?=base_url('assets/img/logo-fmipa.png')?>" alt="Universitas Garut">
        <span>SIPESAT FMIPA</span>
        
      </div>
      <div class="studio-brand-badges">
        <span class="badge-accent"><?=$editor?'S1 FARMASI · S1 KIMIA':'PORTAL DOSEN'?></span>
        <span class="badge-subtle">Kurikulum 2022 &amp; 2026</span>
      </div>
    </div>
  </div>

  <div class="studio-header-right">
    <span id="headerSyncPill" class="sync-pill" title="Status sinkronisasi server">
      <span class="sync-dot"></span><span id="headerSyncText">Terhubung</span>
    </span>
    <?php if($editor):?>
    <a href="<?=site_url('jadwal_kanvas?action=exam_read&view=exam')?>" class="header-action-link" title="Buka Studio Jadwal UTS/UAS">
      <i class="bi bi-journal-check"></i> <span>UTS / UAS</span>
    </a>
    <a href="<?=site_url('generator_sk_akademik')?>" class="header-action-link" title="Buka Studio SK Mengajar FMIPA">
      <i class="bi bi-file-earmark-text"></i> <span>Studio SK ↗</span>
    </a>
    <?php endif?>
    <div class="user-pill">
      <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
      <div class="user-meta">
        <span class="user-name"><?=$e($name)?></span>
        <span class="user-role"><?=$editor ? 'Editor Akademik' : 'Dosen Pengampu'?></span>
      </div>
    </div>
  </div>
</header>

<!-- 2. APP SHELL & WORLD-CLASS SIDEBAR NAVIGATION -->
<div class="app-shell">
  <aside class="sidebar" id="studioSidebar" aria-label="Navigasi Utama Studio Jadwal">
    <div class="sidebar-brand-block">
      <div class="sidebar-logo-icon"><i class="bi bi-grid-1x2-fill"></i></div>
      <div class="sidebar-brand-text">
        <b>SIPESAT FMIPA</b>
        <small>FMIPA · Univ. Garut</small>
      </div>
      <button type="button" id="sidebarClose" class="btn-icon-ghost sidebar-close-btn" aria-label="Tutup menu">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <nav class="tabs" aria-label="Navigasi studio">
      <details class="studio-area" open>
        <summary class="studio-nav-group"><span>Penyusunan</span><i class="bi bi-chevron-down nav-chevron"></i></summary>
        <div class="studio-area-links">
          <?php if ($editor): ?>
          <button type="button" data-tab="overview" class="active" aria-current="page"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i><span class="nav-label">Beranda</span></button>
          <?php endif; ?>
          <button type="button" data-tab="plans">
            <i class="bi bi-calendar3-week" aria-hidden="true"></i>
            <span class="nav-label">Draf &amp; Jadwal</span>
            <span class="nav-badge" id="navBadgeIssues" hidden>0</span>
          </button>
          <?php if ($editor): ?>
          <button type="button" data-tab="create">
            <i class="bi bi-plus-circle" aria-hidden="true"></i>
            <span class="nav-label">Buat Draf Baru</span>
          </button>
          <button type="button" data-tab="demo">
            <i class="bi bi-play-circle" aria-hidden="true"></i>
            <span class="nav-label">Demo Alur Jadwal</span>
          </button>
          <?php endif; ?>
          <button type="button" data-tab="opening"><i class="bi bi-calendar-event"></i><span class="nav-label">Pembukaan Pemesanan</span></button>
          <button type="button" data-tab="requests">
            <i class="bi bi-inbox-fill" aria-hidden="true"></i>
            <span class="nav-label">Antrean Pengajuan</span>
            <span class="nav-badge nav-badge-amber" id="navBadgeRequests" hidden>0</span>
          </button>
        </div>
      </details>

      <details class="studio-area" open>
        <summary class="studio-nav-group"><span>Persiapan Data</span><i class="bi bi-chevron-down nav-chevron"></i></summary>
        <div class="studio-area-links">
          <button type="button" data-tab="preferences">
            <i class="bi bi-clock-history" aria-hidden="true"></i>
            <span class="nav-label">Ketersediaan Mengajar</span>
          </button>
          <?php if ($editor): ?>
          <button type="button" data-tab="rooms">
            <i class="bi bi-door-open" aria-hidden="true"></i>
            <span class="nav-label">Master Ruang Kuliah</span>
            <span class="nav-badge nav-badge-slate" id="navBadgeRooms" hidden>0</span>
          </button>
          <button type="button" data-tab="identity">
            <i class="bi bi-person-check" aria-hidden="true"></i>
            <span class="nav-label">Daftar Dosen</span>
            <span class="nav-badge nav-badge-amber" id="navBadgeIdentity" hidden>0</span>
          </button>
          <?php endif; ?>
        </div>
      </details>

      <details class="studio-area" open>
        <summary class="studio-nav-group"><span>Pemantauan</span><i class="bi bi-chevron-down nav-chevron"></i></summary>
        <div class="studio-area-links">
          <button type="button" data-tab="mine">
            <i class="bi bi-person-workspace" aria-hidden="true"></i>
            <span class="nav-label"><?= $editor ? 'Agenda & Booking Dosen' : 'Jadwal & Booking Saya' ?></span>
          </button>
          <?php if ($editor): ?>
          <button type="button" data-tab="insights">
            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
            <span class="nav-label">Beban &amp; Kesiapan</span>
          </button>
          <?php endif; ?>
        </div>
      </details>

      <?php if ($editor): ?>
      <details class="studio-area" open>
        <summary class="studio-nav-group"><span>Ujian &amp; Arsip</span><i class="bi bi-chevron-down nav-chevron"></i></summary>
        <div class="studio-area-links">
          <a class="sidebar-ext-link" href="<?=site_url('jadwal_kanvas?action=exam_read&view=exam')?>">
            <i class="bi bi-journal-check" aria-hidden="true"></i>
            <span class="nav-label">Studio UTS / UAS</span>
            <span class="nav-badge nav-badge-indigo">BARU</span>
          </a>
          <button type="button" data-tab="history">
            <i class="bi bi-shield-check" aria-hidden="true"></i>
            <span class="nav-label">Versi &amp; Jejak Audit</span>
          </button>
        </div>
      </details>
      <?php endif; ?>
    </nav>

    <div class="sidebar-footer-card">
      <div class="sidebar-footer-head">
        <i class="bi bi-cpu-fill"></i>
        <strong>Engine Anti-Bentrok v2</strong>
      </div>
      <small>FIFO Booking · Multi-Kampus · SIAKAD Read-Only</small>
      <?php if($editor):?>
      <a class="sidebar-link" href="<?=site_url('generator_sk_akademik')?>">
        <i class="bi bi-file-earmark-text"></i> Buka Studio SK Mengajar ↗
      </a>
      <?php endif?>
    </div>
  </aside>

  <main>
    <div id="storageWarning" class="hint alert-banner" role="alert" hidden></div>

    <div class="page-heading">
      <div class="page-heading-main">
        <h1 id="studioPageTitle" tabindex="-1">Draf dan Jadwal Perkuliahan</h1>
        <p id="panelPurpose">Susun kegiatan, periksa kendala, dan sahkan jadwal semester.</p>
      </div>
      <div class="page-heading-badges">
        <span class="scope-pill"><i class="bi bi-shield-check"></i> <?=$editor?'S1 Farmasi &amp; S1 Kimia':'Penugasan saya'?></span>
      </div>
    </div>

    <?php if(!$editor):?><style>#stats,#readinessStrip,#preflight,#issueDetails,#rules,.draft-readiness,.history-workflow-note{display:none!important}</style><?php endif?>
    <div id="toast" role="status" hidden></div>
    <div id="loading" role="status" class="initial-loading">
      <span class="small-spinner"></span> Menyiapkan ruang kerja Studio Jadwal…
    </div>

    <!-- Executive KPI Statistics -->
    <section class="stats" id="stats"></section>

    <?php if ($editor): ?>
    <section data-panel="overview" class="academic-overview" hidden>
      <div class="overview-filters" aria-label="Filter beranda akademik">
        <label>Periode Akademik<select id="overviewPeriod" aria-label="Periode akademik"></select></label>
        <label>Unit / Program Studi<select id="overviewProgram" aria-label="Program studi"><option value="">S1 Farmasi &amp; S1 Kimia</option><option value="S1 - Farmasi">S1 - Farmasi</option><option value="S1 - Kimia">S1 - Kimia</option></select></label>
      </div>
      <div class="overview-layout">
        <div class="overview-metrics" id="overviewMetrics" aria-live="polite"></div>
        <section class="overview-attention"><div class="overview-section-header"><h2>Tanggungan Jadwal</h2><span id="overviewAttentionCount" class="badge-subtle"></span></div><p class="overview-subtitle">Pemeriksaan draf pada periode dan program studi terpilih.</p><div id="overviewAttention"></div></section>
      </div>
      <section class="overview-summary"><div class="overview-section-header"><div><h2>Statistik Jadwal per Semester</h2><p class="overview-subtitle">Kegiatan aktif dan hasil pemeriksaan pada draf periode terpilih.</p></div><button type="button" class="btn-chip" id="overviewGoPlans"><i class="bi bi-calendar3"></i> Buka Draf &amp; Jadwal</button></div><div class="overview-table-wrap"><table><thead><tr><th>Program Studi</th><th>Semester</th><th>Angkatan</th><th>Kurikulum</th><th>Kegiatan Aktif</th><th>Terjadwal</th><th>Belum Lengkap</th><th>Temuan</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="overviewRows"></tbody></table></div><p class="overview-subtitle">Angka terjadwal menghitung hari, jam dan ruang yang terisi. Temuan tetap perlu diperiksa; peserta per NIM belum menjadi dasar pemeriksaan.</p></section>
    </section>
    <?php endif; ?>

    <!-- PANEL 1: DRAF DAN JADWAL (PLANS) -->
    <section data-panel="plans">
      <!-- Sleek Horizontal Draft Selection Bar -->
      <div class="draft-picker-bar">
        <div class="draft-picker-left">
          <span class="draft-picker-label"><i class="bi bi-collection-fill"></i> <b>Draf Aktif:</b></span>
          <div id="planList" class="plan-list"></div>
        </div>
        <button id="refresh" type="button" class="btn-refresh" title="Muat ulang data dari server">
          <i class="bi bi-arrow-clockwise"></i> <span>Segarkan</span>
        </button>
      </div>

      <!-- Active Workspace -->
      <div id="workspace" class="workspace-container" hidden>
        <!-- Unified Command Header Bar -->
        <div class="workspace-command-bar">
          <div class="plan-info-box">
            <h2 id="planTitle"></h2>
            <div id="planMeta" class="plan-meta-pill"></div>
          </div>
          <?php if ($editor): ?>
          <div class="workspace-actions">
            <span id="draftSaveStatus" class="save-status-pill" role="status"></span>
            <div class="undo-redo-group" role="group" aria-label="Riwayat koreksi lokal">
              <button type="button" id="btnUndo" class="btn-icon-outline" title="Urungkan perubahan (Ctrl+Z)" disabled>
                <i class="bi bi-arrow-counterclockwise"></i>
              </button>
              <button type="button" id="btnRedo" class="btn-icon-outline" title="Ulangi perubahan (Ctrl+Y)" disabled>
                <i class="bi bi-arrow-clockwise"></i>
              </button>
            </div>
            <button type="button" id="generate" class="btn-primary-action">
              <i class="bi bi-stars"></i> <span>Susun Jadwal</span>
            </button>
            <button type="button" id="generatePeriod" class="btn-secondary-action"><i class="bi bi-collection"></i> Susun satu periode</button>
            <button type="button" id="save" class="btn-secondary-action">
              <i class="bi bi-floppy"></i> <span>Simpan</span>
            </button>
          </div>
          <?php endif; ?>
        </div>

        <!-- Unified Dashboard Card (Supreme Siakad Style: Actions & Quick Prep Split) -->
        <?php if ($editor): ?>
        <div class="workspace-subactions-card">
          <div class="subactions-left">
            <section class="studio-disclosure always-visible studio-more" id="moreActionsDisclosure">
              <h3>
                <span>Opsi Jadwal &amp; Ekspor</span>
              </h3>
              <div class="subaction-tools">
                <button type="button" id="simulateButton" class="btn-chip"><i class="bi bi-play-circle"></i> Simulasi Koreksi</button>
                <button type="button" id="finalize" class="btn-chip btn-chip-danger" aria-describedby="finalizeReason"><i class="bi bi-check2-circle"></i> Finalisasi</button>
                <button type="button" id="reopen" class="btn-chip"><i class="bi bi-unlock"></i> Buka Revisi</button>
                <div class="export-menu">
                  <button type="button" id="exportMenuToggle" class="btn-chip" aria-expanded="false" aria-controls="exportMenu"><i class="bi bi-download"></i> Unduh <i class="bi bi-chevron-down"></i></button>
                  <div id="exportMenu" class="export-menu-panel" hidden>
                    <a id="pdf" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf"></i> Jadwal PDF</a>
                    <a id="csv"><i class="bi bi-file-earmark-spreadsheet"></i> Jadwal Excel (CSV)</a>
                    <a id="json"><i class="bi bi-filetype-json"></i> Data jadwal JSON</a>
                  </div>
                </div>
                <button type="button" id="sk" class="btn-chip btn-chip-primary"><i class="bi bi-file-earmark-text"></i> Buat Draf SK</button>
                <button type="button" id="archive" class="btn-chip btn-chip-danger"><i class="bi bi-archive"></i> Arsipkan</button>
              </div>
              <p id="finalizeReason" class="muted" style="margin:8px 0 0;"></p>
            </section>
          </div>
          <div class="studio-steps-pills">
            <span class="steps-label"><i class="bi bi-info-circle-fill text-primary"></i> Persiapan Cepat:</span>
            <button type="button" data-studio-step="identity" class="step-pill"><i class="bi bi-person-check"></i> Dosen</button>
            <button type="button" data-studio-step="preferences" class="step-pill"><i class="bi bi-clock"></i> Ketersediaan</button>
            <button type="button" data-studio-step="rooms" class="step-pill"><i class="bi bi-door-open"></i> Master Ruang</button>
          </div>
        </div>
        <?php endif; ?>

        <!-- Preflight Readiness Strip -->
        <div id="readinessStrip" class="readiness-strip"></div><p class="history-workflow-note">Susun satu periode: sistem melengkapi usulan pengampu dan kebutuhan lab dari riwayat, lalu menempatkan hari, jam dan ruang. Penugasan tetap dipertahankan; data tanpa kecocokan dilaporkan untuk ditinjau.</p>

        <!-- Search & Filters Toolbar + Active Filter Badges Box (Supreme Siakad Style) -->
        <div class="schedule-toolbar">
          <div class="schedule-context">
            <h3>Kegiatan Perkuliahan</h3>
            <p id="scheduleResultCount" role="status"></p>
          </div>
          <div class="search-box">
            <i class="bi bi-search"></i>
            <input id="search" type="search" placeholder="Cari mata kuliah, kode, dosen, kelas, ruang…" aria-label="Cari kegiatan">
          </div>
          <div class="toolbar-controls">
            <select id="placementFilter" aria-label="Filter status penempatan">
              <option value="all">Semua status</option>
              <option value="pending">Belum terjadwal</option>
              <option value="placed">Sudah terjadwal</option>
              <option value="no_teacher">Pengampu belum diisi</option>
            </select>
            <div class="view-toggle-group" role="group" aria-label="Mode tampilan jadwal">
              <button type="button" id="listView" aria-pressed="true" class="toggle-btn active" title="Tampilan Tabel"><i class="bi bi-table"></i> <span>Tabel</span></button>
              <button type="button" id="calendarView" aria-pressed="false" class="toggle-btn" title="Tampilan Kalender Visual"><i class="bi bi-calendar3-week"></i> <span>Kalender</span></button>
            </div>
            <label class="filter-issue-checkbox">
              <input id="onlyIssues" type="checkbox">
              <span>Bermasalah</span>
            </label>
          </div>
        </div>

        <div class="schedule-filter-grid" aria-label="Filter kegiatan perkuliahan">
          <label>Semester<select id="semesterFilter"><option value="all">Semua semester</option><?php for($semester=1;$semester<=12;$semester++):?><option value="<?=$semester?>">Semester <?=$semester?></option><?php endfor?></select></label>
          <label>Jenis kegiatan<select id="typeFilter"><option value="all">Teori &amp; praktikum</option><option value="theory">Teori</option><option value="lab">Praktikum</option></select></label>
          <label>Hari<select id="dayFilter"><option value="all">Semua hari</option><option value="0">Belum diatur</option><?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $dayIndex=>$dayName):?><option value="<?=$dayIndex+1?>"><?=$dayName?></option><?php endforeach?></select></label>
          <label>Kelas<select id="groupFilter"><option value="all">Semua kelas</option></select></label>
          <label>Baris per halaman<select id="schedulePageSize"><option value="10">10 kegiatan</option><option value="25">25 kegiatan</option><option value="50">50 kegiatan</option><option value="100">100 kegiatan</option></select></label>
        </div>

        <!-- Active Filters Bar (Left-Aligned Supreme Siakad Style) -->
        <div id="activeFiltersBar" class="active-filters-bar" hidden></div>

        <!-- Visual Interactive Weekly Timetable Container -->
        <div id="calendar" hidden></div>

        <!-- Schedule Table (Desktop Table + Supreme Mobile Card-Bar 2.0 Zero-Scroll) -->
        <div class="table-wrap table-responsive" id="scheduleTable">
          <table>
            <thead>
              <tr>
                <th class="col-flags">Status</th>
                <th class="col-course">Mata Kuliah</th>
                <th class="col-group">Kelas</th>
                <th class="col-teacher">Dosen Pengampu</th>
                <th class="col-time">Hari &amp; Waktu</th>
                <th class="col-room">Ruang</th>
                <th class="col-action text-end">Aksi</th>
              </tr>
            </thead>
            <tbody id="rows"></tbody>
          </table>
          <div id="schedulePagination" class="table-pagination" aria-label="Halaman kegiatan"></div>
        </div>
        <!-- Accordions Row -->
        <div class="workspace-accordions">
          <section class="dashboard-accordion always-visible draft-readiness">
            <h3><i class="bi bi-info-circle-fill text-primary"></i> <span>Kesiapan Data &amp; Kendala Penempatan</span></h3>
            <div id="preflight" class="accordion-content"></div>
          </section>

          <?php if ($editor): ?>
          <section id="rules" class="dashboard-accordion always-visible">
            <h3><i class="bi bi-sliders"></i> <span>Jam Operasional, Istirahat &amp; Kebijakan Kampus</span></h3>
            <div class="accordion-content">
              <div class="generator-seed-box">
                <label for="generatorSeed"><i class="bi bi-shuffle"></i> Varian Penyusunan (Seed Acak):</label>
                <input id="generatorSeed" type="number" value="1" min="0" max="2147483647">
                <small class="muted">Ganti angka seed untuk mengeksplorasi alternatif susunan jadwal seimbang lainnya.</small>
              </div>
              <div class="grid rules-grid" id="ruleFields"></div>
            </div>
          </section>
          <?php endif; ?>

          <section id="issueDetails" class="dashboard-accordion always-visible issue-panel">
            <h3 id="issueSummary"><i class="bi bi-shield-exclamation"></i> <span>Pemeriksaan Jadwal</span></h3>
            <div id="issues" class="issue-list accordion-content"></div>
          </section>
        </div>


      </div>
    </section>

    <!-- PANEL 2: BUAT DRAF JADWAL (CREATE) -->
    <?php if($editor):?>
    <section data-panel="create" class="card" hidden>
      <div class="page-header-sub">
        <h2><i class="bi bi-plus-circle text-primary"></i> Siapkan Satu Periode Akademik</h2>
        <p class="muted">Pilih Ganjil untuk semester 1/3/5/7, atau Genap untuk 2/4/6/8. Semua paket S1 Farmasi dan S1 Kimia ditinjau bersama.</p>
      </div>
      <form id="createForm" class="studio-draft-form">
        <div class="studio-create-fields">
          <fieldset class="grid">
            <legend>Periode Akademik</legend>
            <label>Program Studi
              <select name="prodi">
                <option>S1 - Farmasi</option>
                <option>S1 - Kimia</option>
              </select>
            </label>
            <label>Kurikulum
              <input name="curriculum" value="2026" readonly aria-readonly="true">
              <small class="muted">Ditentukan dari angkatan dan kurikulum yang tersedia.</small>
            </label>
            <label>Tahun Akademik Awal
              <input name="year" type="number" value="2026" min="2026" max="2040" required>
            </label>
            <label>Periode
              <select name="parity">
                <option>Genap</option>
                <option>Ganjil</option>
              </select>
            </label>
          </fieldset>

          <fieldset class="grid">
            <legend>Kelompok Mahasiswa</legend>
            <label>Angkatan
              <input name="cohort" type="number" value="2026" min="2000" max="2040" required>
            </label>
            <label>Semester Mahasiswa
              <input name="semester" type="number" value="2" min="1" max="12" readonly aria-readonly="true">
              <small class="muted">Otomatis mengikuti tahun, periode, dan angkatan.</small>
            </label>
            <label>Kelas (Pisahkan dengan titik koma)
              <input name="groups" value="A;B" required>
            </label>
            <label>Peserta per Kelas
              <input name="size" type="number" value="40" min="1" max="300" required>
            </label>
          </fieldset>
        </div>

        <aside class="studio-create-summary">
          <h3><i class="bi bi-info-circle-fill text-primary"></i> Ringkasan Katalog</h3>
          <div id="catalogInfo" class="catalog-info-box" aria-live="polite"></div>
          <div id="createMappingMessage" class="hint create-mapping-ok" aria-live="polite" style="margin-top:10px;"></div>
          <div class="actions create-actions-stack">
            <button type="submit" class="btn-primary-action"><i class="bi bi-check-lg"></i> Siapkan Semua Semester Periode Ini</button>
            <button type="button" id="projection" class="btn-secondary-action"><i class="bi bi-layers"></i> Buat Proyeksi 3 Tahun</button>
          </div>
          <p class="muted" style="margin-top:12px;font-size:12px;line-height:1.5;">Paket reguler semester 1–8. Semester 9–12 hanya dibuat bila katalog dan peserta telah diperiksa. Semester 11 masuk Ganjil; Genap lanjut 10/12. Genap 2026/2027: angkatan 2026→semester 2/Kurikulum 2026; 2025→4, 2024→6, 2023→8/Kurikulum 2022. Angkatan yang tidak cocok perlu draf khusus.</p>
        </aside>
      </form>
    </section>

    <?php if($editor):?>
    <section data-panel="demo" class="card schedule-demo" hidden>
      <div class="demo-hero">
        <div>
          <span class="demo-eyebrow"><i class="bi bi-shield-lock-fill"></i> PUSAT KENDALI AKADEMIK</span>
          <h2>Ruang kendali penyusunan jadwal</h2>
          <p>Peragakan alur dosen mengisi ketersediaan, memilih slot, lalu akademik menyusun sisa kegiatan dan memeriksa bentrok.</p>
        </div>
        <button type="button" id="demoReset" class="btn-secondary-action"><i class="bi bi-arrow-counterclockwise"></i> Mulai sesi baru</button>
      </div>
      <div class="demo-safety-note" role="note"><i class="bi bi-shield-lock-fill"></i><span>Ruang latihan terisolasi · perubahan di sini tidak diterapkan ke jadwal akademik.</span></div>

      <div class="demo-stepper" role="group" aria-label="Langkah demo jadwal">
        <button type="button" class="demo-step active" data-demo-nav="1"><span>1</span><b>Siapkan data</b></button>
        <button type="button" class="demo-step" data-demo-nav="2"><span>2</span><b>Dosen mengisi</b></button>
        <button type="button" class="demo-step" data-demo-nav="3"><span>3</span><b>Pilih waktu</b></button>
        <button type="button" class="demo-step" data-demo-nav="4"><span>4</span><b>Susun sisa</b></button>
        <button type="button" class="demo-step" data-demo-nav="5"><span>5</span><b>Tinjau hasil</b></button>
      </div>

      <section class="demo-stage" data-demo-stage="1">
        <div class="demo-stage-heading"><span class="demo-stage-number">01</span><div><h3>Akademik siapkan periode dan aturan</h3><p>Atur pengecualian dosen/ruang lebih dulu, lalu buka tahap partisipasi dosen.</p></div></div>
        <div class="demo-cohort-grid">
          <article><small>ANGKATAN 2026</small><b>Semester 2</b><span>Kurikulum 2026</span></article>
          <article><small>ANGKATAN 2025</small><b>Semester 4</b><span>Kurikulum 2022</span></article>
          <article><small>ANGKATAN 2024</small><b>Semester 6</b><span>Kurikulum 2022</span></article>
          <article><small>ANGKATAN 2023</small><b>Semester 8</b><span>Kurikulum 2022</span></article>
        </div>
        <div class="demo-control-grid">
          <label class="demo-control-card"><input type="checkbox" id="demoSpecialLock" checked><span><b>Penugasan khusus</b><small>Tetapkan dosen pimpinan/dosen luar dengan hari dan ruang wajib. Waktu ini dikunci sebelum dosen lain memilih.</small></span></label>
          <label class="demo-control-card"><input type="checkbox" id="demoPracticalFirst" checked><span><b>Praktikum diprioritaskan</b><small>Blok lab panjang ditempatkan dahulu, lalu teori mengisi ruang dan waktu yang masih tersedia.</small></span></label>
        </div>
        <div class="demo-stage-actions"><button type="button" class="btn-primary-action" data-demo-next="2">Lihat sisi dosen <i class="bi bi-arrow-right"></i></button></div>
      </section>

      <section class="demo-stage" data-demo-stage="2" hidden>
        <div class="demo-stage-heading"><span class="demo-stage-number">02</span><div><h3>Dosen mengisi ketersediaan</h3><p>Di akun dosen, pilih status waktu dan kirim preferensi. Akademik memantau progres tanpa mengisi atas nama dosen.</p></div></div>
        <div class="demo-lecturer-preview"><div class="demo-avatar"><i class="bi bi-person-fill"></i></div><div><b>Dosen A</b><span>Genap 2026/2027 · Portal dosen</span></div><span class="demo-pill demo-pill-green">Preferensi terkirim</span></div>
        <div class="demo-preference-options" role="group" aria-label="Contoh preferensi dosen">
          <button type="button" data-demo-preference="available" class="selected"><i class="bi bi-check-circle-fill"></i><b>Bersedia</b><small>Boleh dijadwalkan</small></button>
          <button type="button" data-demo-preference="avoid"><i class="bi bi-dash-circle-fill"></i><b>Hindari</b><small>Masih mungkin, kena penalti</small></button>
          <button type="button" data-demo-preference="blocked"><i class="bi bi-x-circle-fill"></i><b>Tidak bersedia</b><small>Waktu tidak ditawarkan</small></button>
        </div>
        <div class="demo-callout"><i class="bi bi-lightbulb-fill"></i><span><b>Waktu khusus ditetapkan akademik sebelum tahap ini.</b> Preferensi dosen tidak dapat memindahkan kunci yang sudah disahkan sebagai kebutuhan tetap.</span></div>
        <div class="demo-stage-actions"><button type="button" class="btn-secondary-action" data-demo-next="1"><i class="bi bi-arrow-left"></i> Kembali</button><button type="button" class="btn-primary-action" data-demo-next="3">Buka pemilihan waktu <i class="bi bi-arrow-right"></i></button></div>
      </section>

      <section class="demo-stage" data-demo-stage="3" hidden>
        <div class="demo-stage-heading"><span class="demo-stage-number">03</span><div><h3>Dosen memilih waktu yang dibuka</h3><p>Antrean FIFO: waktu hanya dapat ditahan sekali; sistem memeriksa pengampu, kelas, ruangan, dan waktu.</p></div></div>
        <div id="demoOpenSlots" class="demo-open-slots"></div>
        <div class="demo-queue-panel"><div class="demo-panel-title"><i class="bi bi-list-ol"></i><b>Antrean pengajuan</b><span id="demoQueueCount" class="badge-subtle">Belum ada permintaan</span></div><div id="demoQueue" class="demo-queue-empty">Belum ada dosen contoh yang memilih slot.</div></div>
        <div class="demo-stage-actions"><button type="button" class="btn-secondary-action" data-demo-next="2"><i class="bi bi-arrow-left"></i> Kembali</button><button type="button" class="btn-primary-action" data-demo-next="4">Akademik menyusun sisa <i class="bi bi-arrow-right"></i></button></div>
      </section>

      <section class="demo-stage" data-demo-stage="4" hidden>
        <div class="demo-stage-heading"><span class="demo-stage-number">04</span><div><h3>Akademik menyusun kegiatan yang tersisa</h3><p>Engine mengunci kebutuhan khusus, menghormati preferensi, memprioritaskan praktikum, lalu mencari kombinasi ruang dan waktu yang tidak bentrok.</p></div></div>
        <div class="demo-engine-status" id="demoEngineStatus"><div class="demo-engine-orb"><i class="bi bi-stars"></i></div><div><b>Siap menjalankan penyusunan</b><span>Belum ada perubahan pada draf akademik.</span></div><button type="button" id="demoRunEngine" class="btn-primary-action"><i class="bi bi-play-fill"></i> Susun jadwal</button></div>
        <div id="demoEngineResults" class="demo-engine-results" hidden></div>
        <div class="demo-stage-actions"><button type="button" class="btn-secondary-action" data-demo-next="3"><i class="bi bi-arrow-left"></i> Kembali</button><button type="button" class="btn-primary-action" data-demo-next="5">Lihat pemeriksaan <i class="bi bi-arrow-right"></i></button></div>
      </section>

      <section class="demo-stage" data-demo-stage="5" hidden>
        <div class="demo-stage-heading"><span class="demo-stage-number">05</span><div><h3>Akademik meninjau waktu kosong dan hasil</h3><p>Tinjau distribusi jam, kapasitas ruang, serta laporan bentrok sebelum mengesahkan jadwal.</p></div></div>
        <div id="demoReviewSummary" class="demo-review-summary"></div>
        <div class="demo-calendar-wrap"><div class="demo-panel-title"><i class="bi bi-calendar3-week"></i><b>Kalender penyusunan</b><span class="muted">Farmasi &amp; Kimia · Kampus 3</span></div><div id="demoCalendar" class="demo-calendar"></div></div>
        <div class="demo-stage-actions"><button type="button" class="btn-secondary-action" data-demo-next="4"><i class="bi bi-arrow-left"></i> Kembali</button><button type="button" id="demoPrint" class="btn-primary-action"><i class="bi bi-file-earmark-pdf"></i> Cetak / simpan jadwal PDF</button></div>
      </section>
    </section>
    <?php endif?>

    <!-- PANEL 3: MASTER RUANGAN (ROOMS) -->
    <section data-panel="rooms" class="card" hidden>
      <div class="panel-top-bar">
        <div>
          <h2><i class="bi bi-door-open text-primary"></i> Master Ruang Kuliah</h2>
          <p class="muted">Kode, kapasitas, lokasi, dan unit dari master Ruang Kuliah SIAKAD (read-only).</p>
        </div>
        <div class="actions">
          <button type="button" id="syncRooms" class="btn-chip"><i class="bi bi-arrow-repeat"></i> Snapshot SIAKAD</button>
          <button type="button" id="addRoom" class="btn-chip"><i class="bi bi-plus-lg"></i> Tambah Ruang</button>
          <button type="button" id="saveRooms" class="btn-chip btn-chip-primary"><i class="bi bi-floppy"></i> Simpan Master</button>
        </div>
      </div>
      <div id="roomSource" class="hint" style="margin-bottom:14px;"></div>
      <div class="schedule-toolbar room-filters" style="margin-bottom:14px;">
        <div class="search-box">
          <i class="bi bi-search"></i>
          <input id="roomSearch" type="search" placeholder="Cari nama, kode, lokasi, atau unit…" aria-label="Cari ruangan">
        </div>
        <select id="roomFilter" aria-label="Filter ruangan">
          <option value="all">Semua Ruang</option>
          <option value="ready">Siap Digunakan</option>
          <option value="review" selected>Perlu Diperiksa</option>
          <option value="lab">Laboratorium</option>
          <option value="inactive">Nonaktif / Sementara</option>
        </select>
        <span id="roomCount" class="muted" style="font-weight:600;font-size:12px;"></span>
      </div>
      <p class="hint" style="margin-bottom:14px;">Jika dua kode adalah ruangan fisik yang sama, pilih kode induk pada kolom <b>Ruang Fisik Induk</b>. Engine anti-bentrok akan menguncinya sebagai satu ruang fisik.</p>
      <div class="table-wrap table-responsive">
        <table>
          <thead>
            <tr>
              <th>Ruang &amp; Lokasi</th><th>Jenis &amp; Fasilitas</th><th>Kampus &amp; Kapasitas</th><th>Ruang Induk &amp; Hak Guna</th><th>Status</th>
            </tr>
          </thead>
          <tbody id="roomRows"></tbody>
        </table>
      </div>
    </section>
    <?php endif?>

    <!-- PANEL 4: KETERSEDIAAN MENGAJAR (PREFERENCES) -->
    <section data-panel="preferences" class="card" hidden>
      <div class="page-header-sub">
        <h2><i class="bi bi-clock-history text-primary"></i> <?=$editor?'Ketersediaan Jam Mengajar Dosen':'Ketersediaan Jam Mengajar Saya'?></h2>
        <p class="muted"><?=$editor?'Kelola dan bantu atur ketersediaan hari serta jam mengajar dosen terpilih.':'Tandai hari &amp; jam Anda bisa mengajar. Generator otomatis &amp; pemeriksaan anti-bentrok mengikuti preferensi ini.'?></p>
      </div>

      <?php if($editor):?>
      <div class="lecturer-selector-card">
        <div class="lecturer-selector-flex">
          <div>
            <label class="selector-title"><i class="bi bi-person-lines-fill"></i> Pilih Dosen Yang Diatur</label>
            <small class="selector-sub">Pilih dosen pengampu untuk melihat atau menyesuaikan rentang waktu ketersediaan mengajar.</small>
          </div>
          <div class="lecturer-picker-input-group">
            <input type="search" id="adminPrefLecturerSelectSearch" data-lecturer-search="adminPrefLecturerSelect" placeholder="Ketik nama dosen…">
            <select id="adminPrefLecturerSelect" aria-label="Dosen terpilih"></select>
          </div>
        </div>
      </div>
      <?php endif?>

      <!-- Main Availability Workbench Card -->
      <div class="availability-card">
        <div class="availability-header-bar">
          <div class="availability-controls-row">
            <label class="inline-select-label">
              <i class="bi bi-calendar3 text-primary"></i> Semester:
              <select id="mineSemester">
                <option value="2026|Genap" selected>Genap 2026/2027</option>
                <option value="2026|Ganjil">Ganjil 2026/2027</option>
                <option value="2025|Genap">Genap 2025/2026</option>
              </select>
            </label>
            <input type="hidden" id="minePlan">
            <label class="inline-select-label" <?=$editor?'':'hidden'?>>
              <i class="bi bi-door-open text-primary"></i> Cek Ruang:
              <select id="mineRoom">
                <option value="">Semua penugasan saya</option>
              </select>
            </label>
          </div>
          <div id="availabilityDeadline"></div>
        </div>

        <div class="availability-progress-bar">
          <div id="availabilityProgress" class="progress-text">
            <i class="bi bi-pie-chart-fill text-primary"></i> <span>Menghitung progres ketersediaan…</span>
          </div>
          <div class="actions">
            <button type="button" id="markAllAvailable" class="btn-chip"><i class="bi bi-check2-all"></i> Semua Bisa</button>
            <button type="button" id="copyAvailability" class="btn-chip"><i class="bi bi-copy"></i> Salin Lalu</button>
            <button type="button" id="saveGrid" class="btn-chip"><i class="bi bi-floppy"></i> Simpan Draf</button>
            <button type="button" id="submitAvailability" class="btn-chip btn-chip-primary"><i class="bi bi-send-check"></i> Kirim Ketersediaan</button>
          </div>
        </div>

        <!-- Paint Mode Selector -->
        <div class="paint-mode-box">
          <div class="paint-mode-options">
            <span class="paint-label">1. Pilih status</span>
            <label class="paint-mode-option">
              <input type="radio" name="paintMode" value="available" checked>
              <span class="paint-pill paint-pill-ok">✓ Bersedia</span>
            </label>
            <label class="paint-mode-option">
              <input type="radio" name="paintMode" value="avoid">
              <span class="paint-pill paint-pill-warn">◐ Lebih Baik Tidak</span>
            </label>
            <label class="paint-mode-option">
              <input type="radio" name="paintMode" value="blocked">
              <span class="paint-pill paint-pill-off">✕ Tidak bersedia</span>
            </label>
            <label class="paint-mode-option">
              <input type="radio" name="paintMode" value="unknown">
              <span class="paint-pill paint-pill-clear">○ Hapus Isian</span>
            </label>
          </div>
          <p class="muted paint-help">2. Klik kotak waktu atau seret untuk menerapkan status. Gunakan aksi harian untuk satu hari sekaligus. <b>✓ Bisa</b> = boleh dijadwalkan · <b>◐ Lebih Baik Tidak</b> = penalti lunak · <b>✕ Tidak bersedia</b> = diblokir mutlak.</p>
        </div>

        <!-- Matrix Timetable Grid -->
        <div class="grid-scroll">
          <div id="availabilityGrid" role="grid" aria-label="Grid ketersediaan waktu mengajar dosen"></div>
        </div>
      </div>

      <div id="gridSaveBar" class="save-bar" hidden role="status">
        <span><i class="bi bi-exclamation-circle-fill"></i> <b id="gridChangeCount">0</b> blok diubah, belum disimpan</span>
        <div class="actions">
          <button type="button" id="gridDiscard" class="btn-secondary-action">Batalkan</button>
          <button type="button" id="gridSaveNow" class="btn-primary-action"><i class="bi bi-floppy"></i> Simpan Sekarang</button>
        </div>
      </div>

      <section class="studio-disclosure always-visible" style="margin-top:14px;">
        <h3>Rentang waktu khusus (presisi menit)</h3>
        <form id="preferencesForm" style="margin-top:12px;">
          <p class="muted">Tambahkan rentang hari dan jam persis (kelipatan 5 menit) ketika Anda tersedia mengajar.</p>
          <div id="availabilityRows" class="availability-list"></div>
          <div class="actions" style="margin-top:14px;">
            <button type="button" id="addAvailability" class="btn-secondary-action"><i class="bi bi-plus-lg"></i> Tambah Rentang</button>
            <button type="submit" class="btn-primary-action"><i class="bi bi-check-lg"></i> Simpan Rentang Khusus</button>
          </div>
        </form>
      </section>
    </section>

    <!-- PANEL 5: ANTREAN FIFO PENGAJUAN SLOT (REQUESTS) -->
    <section data-panel="requests" class="card" hidden>
      <div class="page-header-sub">
        <div class="fifo-header-row">
          <div>
            <h2><i class="bi bi-inbox-fill text-primary"></i> <?=$editor?'Antrean FIFO Usulan Booking Dosen':'Usulan &amp; Booking Jadwal Saya'?></h2>
            <p class="muted">Sistem menggunakan <b>Prioritas FIFO (First-In, First-Out)</b>. Dosen yang mengajukan waktu bebas bentrok lebih awal mendapatkan prioritas antrean dan penahanan atomik.</p>
          </div>
          <span class="fifo-engine-badge"><i class="bi bi-sort-numeric-down"></i> FIFO Anti-Bentrok Aktif</span>
        </div>
      </div>
      <div id="requestList"></div>
    </section>

    <!-- PANEL 6: JADWAL SAYA / AGENDA DOSEN (MINE) -->
    <section data-panel="mine" hidden>
      <div class="panel-top-bar" style="margin-bottom:14px;">
        <div>
          <h2><i class="bi bi-person-workspace text-primary"></i> <?=$editor?'Agenda Dosen':'Agenda Saya'?></h2>
          <p class="muted">Jadwal mengajar dan pengajuan perubahan waktu.</p>
        </div>
        <span id="pollStatus" class="badge-subtle" role="status" aria-live="polite">Memeriksa pembaruan…</span>
      </div>

      <?php if($editor):?>
      <div class="lecturer-selector-card">
        <div class="lecturer-selector-flex">
          <div>
            <label class="selector-title"><i class="bi bi-person-workspace"></i> Pilih Dosen</label>
            <small class="selector-sub">Pilih dosen untuk memeriksa penugasan semester aktif dan riwayat mengajar SIAKAD.</small>
          </div>
          <div class="lecturer-picker-input-group">
            <input type="search" id="adminLecturerSelectSearch" data-lecturer-search="adminLecturerSelect" placeholder="Ketik nama dosen…">
            <select id="adminLecturerSelect" aria-label="Dosen terpilih"></select>
          </div>
        </div>
      </div>
      <?php endif?>

      <div id="mineIdentity"></div>
      <div style="margin-bottom:14px;">
        <button type="button" data-studio-step="preferences" class="btn-secondary-action">
          <i class="bi bi-clock-history"></i> Atur Ketersediaan Mengajar
        </button>
      </div>

      <!-- Kegiatan Semester Ini -->
      <div class="card">
        <div class="lecturer-agenda-heading"><h3 class="section-card-title"><i class="bi bi-journal-bookmark-fill text-primary"></i> Penugasan Mengajar</h3><div class="lecturer-agenda-actions"><div class="view-toggle-group" role="group" aria-label="Tampilan agenda dosen"><button type="button" id="myActivitiesListView" class="toggle-btn active" aria-pressed="true"><i class="bi bi-list-ul"></i><span>Daftar</span></button><button type="button" id="myActivitiesCalendarView" class="toggle-btn" aria-pressed="false"><i class="bi bi-calendar3-week"></i><span>Kalender</span></button></div><a id="myLecturerPdf" class="btn-chip btn-chip-primary" hidden><i class="bi bi-file-earmark-pdf"></i> Unduh PDF per dosen</a></div></div>
        <div id="myActivities"></div>
        <div id="myCalendar" hidden></div>
      </div>

      <section class="studio-disclosure always-visible" style="margin-top:14px;">
        <div class="card" style="margin-top:12px;">
          <div class="panel-top-bar" style="border-bottom:1px solid #e2e8f0;padding-bottom:12px;margin-bottom:14px;">
            <div>
              <h3 style="margin:0 0 4px;"><i class="bi bi-clock-history text-primary"></i> Riwayat Mengajar SIAKAD</h3>
              <p class="muted" style="margin:0;">Rekam jejak mengajar dari arsip SIAKAD pada periode yang dipilih.</p>
            </div>
            <div class="actions">
              <label class="inline-select-label">Periode:
                <select id="siakadHistoryPeriod"></select>
              </label>
              <button type="button" id="refreshSiakadHistory" class="btn-chip"><i class="bi bi-arrow-clockwise"></i> Segarkan</button>
              <a id="siakadHistoryPdf" class="btn-chip btn-chip-primary" target="_blank" rel="noopener" hidden><i class="bi bi-file-earmark-pdf"></i> Unduh PDF Riwayat</a>
            </div>
          </div>
          <div id="siakadHistoryContainer">
            <div class="initial-loading" style="padding:18px;margin:0;"><span class="small-spinner"></span> Menyiapkan arsip riwayat mengajar SIAKAD…</div>
          </div>
        </div>
      </section>
    </section>

    <!-- PANEL 7: PENCOCOKAN DOSEN & IDENTITAS (IDENTITY) -->
    <?php if($editor):?>
    <section data-panel="identity" class="card" hidden>
      <div class="page-header-sub">
        <h2><i class="bi bi-person-check text-primary"></i> Daftar &amp; Identitas Dosen</h2>
        <p class="muted">Nama mirip hanya saran. Setujui pasangan secara terpisah; tidak ada penggabungan otomatis.</p>
      </div>

      <div class="schedule-toolbar" style="margin-bottom:14px;">
        <div class="search-box">
          <i class="bi bi-search"></i>
          <input type="search" id="registryQuery" placeholder="Cari nama atau NIDN/NUPTK dosen…">
        </div>
        <select id="registryStatus" aria-label="Filter status dosen"><option value="all">Semua dosen</option><option value="linked">Akun tertaut</option><option value="unlinked">Belum ditautkan</option><option value="inactive">Nonaktif</option></select><button type="button" id="newLecturer" class="btn-chip btn-chip-primary">+ Tambah Dosen</button><span id="registryCount" role="status" class="muted" style="font-weight:600;font-size:12px;"></span>
      </div>

      <h3 class="section-sub-title"><i class="bi bi-question-circle-fill text-warning"></i> Nama Lama Yang Perlu Keputusan</h3>
      <div id="identityMatches"></div>

      <section class="studio-disclosure always-visible" style="margin-top:18px;">
        <h3>Daftar Identitas Dosen Terdaftar</h3>
        <div id="lecturerRegistry" style="margin-top:12px;"></div>
      </section>

      <section class="studio-disclosure always-visible" id="lecturerEditor" style="margin-top:14px;">
        <h3 id="lecturerEditorTitle">Tambah Identitas Dosen</h3><p class="muted">Pilih Sunting pada daftar untuk memperbarui dosen. Perubahan disimpan melalui tombol Simpan Identitas.</p>
        <form id="lecturerForm" class="grid form-surface-box">
          <input type="hidden" name="dosen_id">
          <label class="checkbox-inline"><input id="lecturerActive" type="checkbox" checked> Identitas aktif</label>
          <label>Nama Tampil<input name="nama_tampil" required maxlength="160"></label>
          <label>Cari Akun SIPESAT
            <input id="accountQuery" placeholder="Ketik minimal 2 karakter…">
            <select id="accountResults" aria-label="Hasil pencarian akun"><option value="">Pilih akun bila tersedia</option></select>
          </label>
          <label>ID Akun SIPESAT (Opsional)<input name="user_id" type="number" min="1" placeholder="Kosong untuk dosen luar"></label>
          <label>NIDN / NIDK (Opsional)<input name="nidn" maxlength="30"></label>
          <div class="wide">
            <button type="submit" class="btn-primary-action"><i class="bi bi-check-lg"></i> Simpan Identitas</button> <button type="button" id="cancelLecturerEdit" class="btn-secondary-action">Reset Form</button>
          </div>
        </form>
      </section>

      <h3 class="section-sub-title" style="margin-top:24px;"><i class="bi bi-intersect text-primary"></i> Kandidat Ruang Kembar</h3>
      <p class="muted">Bandingkan nama, unit, kapasitas, dan kampus. Setujui hanya bila ruangan fisiknya sama.</p>
      <div id="roomMatches"></div>
    </section>

    <!-- PANEL 8: BEBAN & KESIAPAN (INSIGHTS) -->
    <section data-panel="insights" class="card" hidden>
      <div class="page-header-sub">
        <h2><i class="bi bi-bar-chart-line text-primary"></i> Beban &amp; Kesiapan Periode</h2>
        <p class="muted">Peringatan beban bersifat lunak. SKS ajar memakai alokasi eksplisit; jam mingguan memakai maksimum antar fase.</p>
      </div>
      <div class="schedule-toolbar" style="margin-bottom:16px;">
        <label class="inline-select-label">Draf: <select id="reportPlan"></select></label>
        <label class="inline-select-label">Prodi:
          <select id="reportProgram"><option value="">Semua prodi</option><option>S1 - Farmasi</option><option>S1 - Kimia</option></select>
        </label>
        <label class="inline-select-label">Dosen: <select id="reportLecturer"><option value="">Semua dosen</option></select></label>
      </div>

      <section class="studio-disclosure always-visible">
        <h3>Rincian Heatmap Beban Dosen &amp; Ruang</h3>
        <div id="loadHeatmap" style="margin-top:12px;"></div>
        <div id="roomHeatmap" style="margin-top:16px;"></div>
      </section>

      <h3 class="section-sub-title" style="margin-top:22px;"><i class="bi bi-person-lines-fill text-primary"></i> Pelacak Ketersediaan Dosen</h3>
      <div id="availabilityTracker"></div>
      <div id="reportActions" class="report-actions"></div>


    </section>

<?php if($editor):?><section data-panel="opening" class="card" hidden><div id="openingCountdown"></div>      <section class="studio-disclosure always-visible" style="margin-top:18px;">
        <h3>Pembukaan Pemesanan Jadwal</h3>
        <form id="studioSettings" class="grid form-surface-box">
          <h3 class="wide" style="margin:0 0 8px;font-size:15px;"><i class="bi bi-gear text-primary"></i> Jadwal Pengajuan Dosen</h3>
          <p class="wide muted">Tetapkan penugasan khusus sebelum membuka pengajuan.</p>
          <label class="wide"><span><input name="booking_enabled" type="checkbox"> Aktifkan pengajuan hari/jam dosen</span></label>
          <label>Periode pengajuan<select name="booking_period" id="bookingPeriod"></select></label>
          <label>Pembukaan (WIB)<input name="booking_open" type="datetime-local"></label>
          <label>Penutupan (WIB)<input name="booking_close" type="datetime-local"></label>
          <label hidden>Masa Tahan Waktu FIFO (Jam)<input name="hold_hours" type="number" min="1" max="72"></label>
          <label hidden>Tenggat Ketersediaan (WIB)<input name="deadline" type="datetime-local"></label>
          <label hidden>Peringatan SKS Ajar<input name="max_sks" type="number" min="1" max="60"></label>
          <label hidden>Peringatan Jam per Minggu<input name="max_hours" type="number" min="1" max="80"></label>
          <label hidden>Bobot Jeda Dosen<input name="weight_gap" type="number" min="0" max="100"></label>
          <label hidden>Bobot Jumlah Hari Hadir<input name="weight_days" type="number" min="0" max="100"></label>
          <label hidden>Bobot Kecocokan Kapasitas<input name="weight_capacity" type="number" min="0" max="100"></label>
          <label hidden>Bobot Waktu Dihindari<input name="weight_soft" type="number" min="0" max="100"></label>
          <label hidden>Bobot Pemerataan Hari<input name="weight_balance" type="number" min="0" max="100"></label>
          <label hidden>Bobot Perpindahan Kampus<input name="weight_travel" type="number" min="0" max="100"></label>
          <div class="wide">
            <button type="submit" class="btn-primary-action"><i class="bi bi-check-lg"></i> Simpan Pengaturan</button>
          </div>
        </form>
      </section></section><?php endif?>
    <!-- PANEL 9: VERSI, ARSIP & AUDIT (HISTORY) -->
    <section data-panel="history" class="card" hidden>
      <div class="page-header-sub">
        <h2><i class="bi bi-shield-check text-primary"></i> Versi, Arsip &amp; Jejak Perubahan</h2>
        <p class="muted">Setiap penyusunan dan finalisasi menciptakan snapshot otomatis. Lepaskan hold aktif sebelum memulihkan versi.</p>
      </div>
      <div id="versionList"></div>
      <h3 class="section-sub-title" style="margin-top:24px;"><i class="bi bi-archive text-primary"></i> Draf Diarsipkan</h3>
      <div id="archivedPlans"></div>
      <section class="studio-disclosure always-visible" style="margin-top:18px;">
        <h3>Jejak Audit Transaksi</h3>
        <div class="schedule-toolbar" style="margin:12px 0;">
          <div class="search-box"><i class="bi bi-search"></i><input id="auditSearch" type="search" placeholder="Cari aksi, akun, atau alasan…" aria-label="Cari jejak audit"></div>
        </div>
        <div id="auditTrail"></div>
      </section>
    </section>
    <?php endif?>

  </main>
</div>

<!-- 3. MODAL DIALOG — KOREKSI KEGIATAN & SMART BOOKING ANTI-BENTROK -->
<dialog id="rowDialog">
  <form id="rowForm">
    <div class="modal-header-bar">
      <h2 id="rowDialogTitle"><i class="bi bi-pencil-square text-primary"></i> Koreksi Kegiatan Perkuliahan</h2>
      <button type="button" id="closeDialog" class="btn-close-modal" title="Tutup">✕</button>
    </div>
    <div class="modal-body-scroll">
      <p id="rowCaption" class="muted" style="margin-top:0;margin-bottom:12px;"></p>

      <!-- Real-time Anti-Bentrok Live Banner -->
      <div id="slotCheckBanner" class="slot-check-banner" hidden role="status" aria-live="polite"></div>

      <!-- Quick Auto-Recommend Slots Button inside Modal -->
      <div id="modalQuickCandidatesWrap" class="modal-candidates-wrap">
        <div class="modal-candidates-head">
          <span><i class="bi bi-magic text-primary"></i> Butuh saran waktu bebas bentrok?</span>
          <button type="button" id="btnFindModalSlots" class="btn-chip btn-chip-primary">
            <i class="bi bi-search"></i> Cari Rekomendasi Waktu Aman
          </button>
        </div>
        <div id="modalCandidateChips" class="modal-candidate-chips"></div>
      </div>

      <div class="grid">
        <label class="wide">Nama Mata Kuliah
          <input name="name" required>
        </label>
        <label>Kelas Gabungan (Pisahkan ;)
          <input name="groups" required>
        </label>
        <label>Jumlah Peserta Gabungan
          <input type="number" name="size" min="1" max="300" required>
        </label>
        <label class="wide">Pengampu Terverifikasi
          <select id="verifiedTeachers" multiple size="4" aria-label="Pilih pengampu terverifikasi"></select>
          <small class="muted">Penugasan baru memakai identitas ini. Nama lama dicocokkan melalui Daftar Dosen.</small>
        </label>
        <label class="wide">Dosen (Satu nama per baris)
          <textarea name="teachers" rows="2" placeholder="Gunakan nama profil dosen yang sama untuk booking"></textarea>
        </label>
        <div class="wide" id="suggestions"></div>
        <label>Hari
          <select name="day">
            <option value="0">Belum dijadwalkan</option>
            <?php foreach([1=>'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $i=>$d):?>
            <option value="<?=$i?>"><?=$d?></option>
            <?php endforeach?>
          </select>
        </label>
        <label>Jam Mulai
          <input name="start" type="time" step="300">
        </label>
        <label>Durasi (Menit)
          <input name="duration" type="number" min="0" max="600" required>
        </label>
        <label>Ruangan
          <select name="room" id="rowRoom"></select>
        </label>
        <label>Kebutuhan Fasilitas Lab
          <input name="lab_requirement" placeholder="Contoh: mikrobiologi">
        </label>
        <label>Minggu Mulai
          <input name="week_from" type="number" min="1" max="24" required>
        </label>
        <label>Minggu Selesai
          <input name="week_to" type="number" min="1" max="24" required>
        </label>
        <label class="wide">Kelompok Pilihan Eksklusif (Opsional)
          <input name="choice_group" placeholder="Isi sama hanya bila pesertanya memilih satu dari mata kuliah ini">
        </label>
        <label class="wide">SKS Ajar Tim (satu nama=angka per baris)
          <textarea name="credits" rows="2" placeholder="Nama Dosen=1&#10;Nama Dosen Lain=1"></textarea>
        </label>
        <label class="wide fixed-assignment"><span><input type="checkbox" name="locked"> Penugasan tetap akademik</span><small>Pilih pengampu (termasuk dosen luar), hari, jam dan ruang. Catat alasan di bawah. Generator mempertahankan penugasan ini; bentrok tetap diperiksa.</small></label>
        <label class="wide">Catatan / alasan penugasan tetap
          <textarea name="note" rows="2"></textarea>
        </label>
      </div>
    </div>
    <div class="modal-footer-bar">
      <button type="button" class="btn-secondary-action" onclick="document.getElementById('rowDialog').close()">Batal</button>
      <button type="submit" id="rowSubmitBtn" class="btn-primary-action"><i class="bi bi-check-lg"></i> <span>Terapkan ke Draf</span></button>
    </div>
  </form>
</dialog>

<script src="<?=base_url('assets/vendor/sweetalert2/sweetalert2.all.min.js')?>"></script>
<script>
window.JADWAL_CONFIG = <?=json_encode([
  'endpoint' => site_url('jadwal'),
  'csrf'     => $csrf,
  'editor'   => $editor,
  'userId'   => $userId,
  'name'     => $name
], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)?>;
</script>
<script src="<?=base_url('assets/js/jadwal-studio.js')?>?v=<?= substr(hash_file('sha256', FCPATH.'assets/js/jadwal-studio.js'),0,16) ?>"></script>
<script src="<?=base_url('assets/js/jadwal-upgrade.js')?>?v=<?= @filemtime(FCPATH.'assets/js/jadwal-upgrade.js') ?: time() ?>"></script>
</body>
</html>
