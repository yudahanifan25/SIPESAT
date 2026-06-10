<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dekan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
        
        // 🔒 SECURITY CHECK PROTOCOL
        if (!$this->session->userdata('role') || $this->session->userdata('role') !== 'dekan') {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger text-center shadow-sm" style="border-radius: 12px; font-size: 0.85rem; font-weight: bold;">🚨 Akses ditolak! Area enkripsi khusus Dekanat & Pimpinan.</div>');
            redirect('auth');
            return;
        }
    }

    public function index()
    {
        // ⏱️ 1. ANALITIK WAKTU PENGAJUAN (Harian & Bulanan)
        $today = date('Y-m-d');
        $this_month = date('m');
        $this_year = date('Y');

        $data['ajuan_hari_ini'] = $this->db->where('DATE(tanggal_pengajuan)', $today)->count_all_results('pengajuan');
        $data['ajuan_bulan_ini'] = $this->db->where('MONTH(tanggal_pengajuan)', $this_month)->where('YEAR(tanggal_pengajuan)', $this_year)->count_all_results('pengajuan');
        
        // 📊 2. METRIKS SURAT MAHASISWA
        $data['total_pengajuan'] = $this->db->count_all('pengajuan');
        // 🔥 FIX INDEKS STATUS SINKRON: Ubah 'proses' menjadi 'diproses' sesuai skema dump SQL bray!
        $data['menunggu_proses'] = $this->db->where_in('status', ['menunggu', 'diproses'])->count_all_results('pengajuan');
        $data['pengajuan_selesai'] = $this->db->where('status', 'selesai')->count_all_results('pengajuan');

        // 📨 3. METRIKS E-OFFICE (SURAT MASUK & KELUAR)
        $data['total_eoffice_masuk'] = $this->db->where('kategori_arsip', 'Surat Masuk')->count_all_results('e_office');
        $data['total_eoffice_keluar'] = $this->db->where('kategori_arsip', 'Surat Keluar')->count_all_results('e_office');

        // 🏆 4. KLASEMEN STAFF (Pelayanan Tercepat — KALIBRASI KODE SIBER)
        $this->db->select("diproses_oleh as nama_staff, COUNT(id) as total_surat, AVG(TIMESTAMPDIFF(MINUTE, tanggal_pengajuan, tanggal_selesai)) as avg_menit");
        $this->db->from('pengajuan');
        $this->db->where('status', 'selesai');
        // 🔥 FIX ACTIVE RECORD SAFE LAYER: Tambahkan FALSE agar query string mentah tidak di-escape salah bray
        $this->db->where('diproses_oleh IS NOT NULL', NULL, FALSE);
        $this->db->group_by('diproses_oleh');
        $this->db->order_by('avg_menit', 'ASC'); 
        $data['leaderboard'] = $this->db->limit(4)->get()->result_array();

        // 🗂️ 5. STATISTIK KATEGORI SURAT (Distribusi Layanan Mahasiswa)
        $this->db->select('kategori, COUNT(id) as jumlah');
        $this->db->from('pengajuan');
        $this->db->group_by('kategori');
        $this->db->order_by('jumlah', 'DESC');
        $data['statistik_kategori'] = $this->db->get()->result_array();

        // 👥 6. DEMOGRAFI MAHASISWA & STAFF
        $data['mhs_farmasi'] = $this->db->where('role', 'mahasiswa')->where('prodi', 'S1 Farmasi')->count_all_results('users');
        $data['mhs_kimia'] = $this->db->where('role', 'mahasiswa')->where('prodi', 'S1 Kimia')->count_all_results('users');
        $data['mhs_apoteker'] = $this->db->where('role', 'mahasiswa')->where('prodi', 'Profesi Apoteker')->count_all_results('users');
        
        $this->db->select('nama_lengkap, role, prodi');
        $this->db->where_in('role', ['staff_mhs', 'staff_dosen']);
        $data['list_staff'] = $this->db->get('users')->result_array();

        // 📂 7. MASTER DATA TABEL (Pengajuan Mahasiswa)
        $this->db->select('p.*, u.nama_lengkap as nama_pemohon, u.username, u.prodi as prodi_pemohon, u.no_wa as no_wa_mhs');
        $this->db->from('pengajuan p');
        $this->db->join('users u', 'u.id = p.user_id', 'left');
        $this->db->order_by('p.tanggal_pengajuan', 'DESC');
        $data['semua_pengajuan'] = $this->db->get()->result_array();

        // 📂 8. MASTER DATA TABEL (E-Office - Surat Masuk & Keluar)
        $this->db->select('e.*, u.nama_lengkap as nama_admin');
        $this->db->from('e_office e');
        $this->db->join('users u', 'u.id = e.dibuat_oleh', 'left');
        $this->db->order_by('e.created_at', 'DESC');
        $data['semua_eoffice'] = $this->db->get()->result_array();

        // Render View Command Center Dekanat bray bray bray
        $this->load->view('dekan_dashboard_view', $data);
    }
}