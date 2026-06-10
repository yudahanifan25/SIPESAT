<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akademik extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();

        if (!$this->session->userdata('role') || !in_array($this->session->userdata('role'), ['admin', 'staff_mhs', 'staff_dosen'])) {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger text-center">🚨 Akses Khusus Staff Academic & TU Loket!</div>');
            redirect('auth');
            return;
        }
    }

    // Fungsi utama menampilkan halaman loket dengan membawa data konfigurasi printer terkini
    public function index() {
        $data['printers'] = $this->db->get('printer_settings')->result_array();
        $this->load->view('loket_scanner_view', $data);
    }

    // ========================================================================
    // ⚙️ API SIMPAN PENGATURAN IP PRINTER SECARA DINAMIS (SECURE FILTER)
    // ========================================================================
    public function simpan_konfigurasi_printer() {
        header('Content-Type: application/json; charset=utf-8');
        
        $id   = $this->input->post('id_printer', TRUE);
        $ip   = trim($this->input->post('ip_address', TRUE));
        $port = trim($this->input->post('port', TRUE));

        if (empty($id) || empty($ip) || empty($port)) {
            echo json_encode(['status' => 'error', 'message' => 'Seluruh parameter data konfigurasi wajib diisi!']);
            return;
        }

        // 🔥 SECURITY SANITIZATION: Validasi murni format IP Address biar ga bisa disuntik script ghaib
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            echo json_encode(['status' => 'error', 'message' => 'Format IP Address Jaringan tidak valid!']);
            return;
        }

        $update_data = ['ip_address' => $ip, 'port' => $port];
        $this->db->where('id', $id)->update('printer_settings', $update_data);

        echo json_encode(['status' => 'success', 'message' => 'Konfigurasi parameter jaringan printer berhasil diperbarui!']);
    }

    // ========================================================================
    // 🖨️ DETONATOR DRIVE-THRU LOKET (SCAN & AUTOMATED MULTI-PRINT)
    // ========================================================================
    public function scan_barcode_loket() {
        header('Content-Type: application/json; charset=utf-8');
        set_time_limit(30);

        $qr_payload     = trim($this->input->post('qr_code', TRUE)); 
        $target_printer = trim($this->input->post('target_printer', TRUE));

        if (empty($qr_payload)) {
            echo json_encode(['status' => 'error', 'message' => 'Kode QR kosong atau tidak terbaca!']);
            return;
        }

        // Ambil arsip berkas pengajuan + join data mahasiswa
        $this->db->select('pengajuan.*, users.nama_lengkap, users.username as npm, users.prodi');
        $this->db->from('pengajuan');
        $this->db->join('users', 'users.id = pengajuan.user_id', 'left');
        $this->db->where('md5(pengajuan.id)', $qr_payload); 
        $surat = $this->db->get()->row_array();

        if (!$surat) {
            echo json_encode(['status' => 'error', 'message' => 'Berkas tidak terdaftar pada sistem SIPESAT!']);
            return;
        }

        if ($surat['status'] !== 'selesai') {
            echo json_encode(['status' => 'warning', 'message' => "Berkas masih berstatus: " . strtoupper($surat['status'])]);
            return;
        }

        if ($surat['hardcopy_diambil'] == 1) {
            echo json_encode(['status' => 'warning', 'message' => "Dokumen ini sudah pernah diambil/dicetak sebelumnya.", 'posisi_laci' => $surat['posisi_laci']]);
            return;
        }

        $path_file_pdf = FCPATH . 'assets/uploads/dokumen/' . $surat['file_hasil_final'];
        if (empty($surat['file_hasil_final']) || !file_exists($path_file_pdf)) {
            echo json_encode(['status' => 'error', 'message' => 'Dokumen master PDF tidak ditemukan pada server.']);
            return;
        }

        if (empty($target_printer)) { $target_printer = 'printer_1'; }
        $printer_db = $this->db->where('id', $target_printer)->get('printer_settings')->row_array();
        
        if (!$printer_db) {
            echo json_encode(['status' => 'error', 'message' => 'Konfigurasi profil printer tidak ditemukan di database!']);
            return;
        }

        $ip_printer   = $printer_db['ip_address'];
        $port_printer = $printer_db['port'];
        $nama_printer = $printer_db['nama_printer'];

        // 🔥 SMART FAILSAFE: Cek radar apakah printer online atau offline bray bray
        $fp = @fsockopen($ip_printer, $port_printer, $errno, $errstr, 2);
        
        if (!$fp) {
            // FIX LOGIC: Jangan diset 1 dulu bray kalau printer offline, biar mhs bisa scan ulang nanti!
            echo json_encode([
                'status' => 'failsafe',
                'message' => "Koneksi menuju {$nama_printer} (${ip_printer}) offline. Alihkan ke pengambilan manual di [{$surat['posisi_laci']}]!",
                'nama' => $surat['nama_lengkap'], 'npm' => $surat['npm'], 'prodi' => $surat['prodi'],
                'kategori' => strtoupper(str_replace('_', ' ', $surat['kategori'])),
                'file_url' => base_url('assets/uploads/dokumen/' . $surat['file_hasil_final']) // Lempar file url buat fallback browser print
            ]);
            return;
        }

        // Jalur transmisi biner aman terkendali bray bray
        $pdf_binary = file_get_contents($path_file_pdf);
        @fwrite($fp, $pdf_binary);
        @fclose($fp);

        // Kunci status logistik berkas di database FMIPA bray
        $update_success = ['hardcopy_diambil' => 1, 'waktu_ambil' => date('Y-m-d H:i:s')];
        $this->db->where('id', $surat['id'])->update('pengajuan', $update_success);

        echo json_encode([
            'status' => 'success',
            'message' => "Proses transmisi berhasil dikirimkan. Perangkat {$nama_printer} sedang memproses pencetakan.",
            'nama' => $surat['nama_lengkap'], 'npm' => $surat['npm'], 'prodi' => $surat['prodi'],
            'kategori' => strtoupper(str_replace('_', ' ', $surat['kategori'])), 'nomor_surat' => $surat['nomor_surat'],
            'file_url' => base_url('assets/uploads/dokumen/' . $surat['file_hasil_final']) // Lempar data url pendukung viewport loket
        ]);
    }
}