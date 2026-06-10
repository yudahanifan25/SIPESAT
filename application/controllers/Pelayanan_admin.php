<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelayanan_admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $role = $this->session->userdata('role');
        if($role != 'admin' && $role != 'staff_dosen' && $role != 'staff_mhs') {
            redirect('dashboard'); 
        }
    }

    public function index() {
        redirect('pelayanan_admin/analytics');
    }

    public function analytics() {
        $staff_role  = $this->session->userdata('role');
        $staff_prodi = $this->session->userdata('prodi');

        // 1. DATA AGREGAT UTAMA UNTUK KPI DASHBOARD
        $data['total_surat'] = $this->db->count_all_results('pengajuan');
        $data['total_users'] = $this->db->count_all_results('users');
        $data['total_selesai'] = $this->db->where('status', 'selesai')->count_all_results('pengajuan');
        $data['status_chart'] = $this->db->select('status, count(*) as total')->group_by('status')->get('pengajuan')->result_array();
        $data['statistik_kategori'] = $this->db->select('kategori, count(*) as total')->group_by('kategori')->get('pengajuan')->result_array();
        
        // Tren bulanan untuk grafik line chart
        $data['trend_bulanan'] = $this->db->query("SELECT DATE_FORMAT(tanggal_pengajuan, '%M') as bulan, COUNT(*) as total FROM pengajuan GROUP BY MONTH(tanggal_pengajuan) ORDER BY MONTH(tanggal_pengajuan) ASC LIMIT 6")->result_array();
        
        // Performa staf verifikator
        $data['performa_staf'] = $this->db->select('diproses_oleh, count(*) as total')->where('status', 'selesai')->where('diproses_oleh !=', '')->where('diproses_oleh IS NOT NULL', null, false)->group_by('diproses_oleh')->order_by('total', 'DESC')->limit(5)->get('pengajuan')->result_array();
        
        // Hitung rata-rata Lead Time pengerjaan berkas
        $query_lead = $this->db->query("SELECT AVG(DATEDIFF(tanggal_selesai, tanggal_pengajuan)) as rata FROM pengajuan WHERE status = 'selesai' AND tanggal_selesai IS NOT NULL")->row();
        $data['avg_lead_time'] = ($query_lead && $query_lead->rata > 0) ? $query_lead->rata : 0;

        // 2. KLASTERISASI DATA PIE CHART UNTUK PROGRAM STUDI
        $q_prodi = $this->db->query("SELECT u.prodi, COUNT(*) as total FROM pengajuan p JOIN users u ON p.user_id = u.id GROUP BY u.prodi")->result_array();
        $data['labels_prodi'] = []; $data['data_prodi'] = [];
        foreach($q_prodi as $qp) {
            $data['labels_prodi'][] = !empty($qp['prodi']) ? $qp['prodi'] : 'Umum/Non-Akademik';
            $data['data_prodi'][] = (int)$qp['total'];
        }

        // 3. KUERI UTAMA LIVE RECORD EVIDENCE AUDIT (SINKRON 100% DENGAN DATA UTAMA BERKAS AMAN)
        $this->db->select('pengajuan.*, users.nama_lengkap, users.username, users.prodi, users.tempat_lahir, users.tanggal_lahir, users.nama_ayah, users.nama_ibu, users.no_wa as no_wa_mhs, users.semester, users.role as user_role');
        $this->db->from('pengajuan');
        $this->db->join('users', 'users.id = pengajuan.user_id', 'left');

        // Filter scope berdasarkan rumpun kerja sesi login staf
        if ($staff_role == 'staff_dosen') {
            $this->db->where('users.role', 'dosen');
        } elseif ($staff_role == 'staff_mhs') {
            $this->db->where('users.role', 'mahasiswa');
            if (!empty($staff_prodi) && !in_array(strtolower($staff_prodi), ['all', 'semua'])) {
                if (strpos(strtolower($staff_prodi), 's1') !== false) {
                    $this->db->group_start();
                    $this->db->like('users.prodi', 'S1');
                    $this->db->or_like('users.prodi', 'Kimia');
                    $this->db->or_like('users.prodi', 'Farmasi');
                    $this->db->group_end();
                } elseif (strpos(strtolower($staff_prodi), 'profesi') !== false || strpos(strtolower($staff_prodi), 'apoteker') !== false) {
                    $this->db->group_start();
                    $this->db->like('users.prodi', 'Profesi');
                    $this->db->or_like('users.prodi', 'Apoteker');
                    $this->db->group_end();
                } else {
                    $staff_prodi_clean = str_replace([' ', '-'], '', strtolower($staff_prodi));
                    $this->db->where("REPLACE(REPLACE(LOWER(users.prodi), ' ', ''), '-', '') =", $staff_prodi_clean);
                }
            }
        }
        $this->db->order_by('pengajuan.tanggal_pengajuan', 'DESC');
        $data['pengajuan_terbaru'] = $this->db->get()->result_array();

        // 4. MESIN AI PREDICTIVE FORECASTING
        $n = count($data['trend_bulanan']);
        if ($n >= 2) {
            $sum_x = 0; $sum_y = 0; $sum_xx = 0; $sum_xy = 0;
            foreach ($data['trend_bulanan'] as $x => $t) {
                $sum_x += $x; $sum_y += $t['total'];
                $sum_xx += ($x * $x); $sum_xy += ($x * $t['total']);
            }
            $slope_b = (($n * $sum_xy) - ($sum_x * $sum_y)) / (($n * $sum_xx) - ($sum_x * $sum_x));
            $intercept_a = ($sum_y - ($slope_b * $sum_x)) / $n;
            $prediction = $intercept_a + ($slope_b * $n);
            $data['ai_prediction'] = max(1, round($prediction));
            $data['ai_trend_status'] = ($slope_b > 0) ? 'MENINGKAT' : 'MENURUN';
        } else {
            $data['ai_prediction'] = $data['total_surat'] > 0 ? round($data['total_surat'] / 2) : 5;
            $data['ai_trend_status'] = 'STABIL';
        }

        $this->load->view('admin_analytics_view', $data);
    }
}