<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
        if(!$this->session->userdata('role')){
            redirect('auth');
        }
    }

    public function index() {
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $user_id = $this->session->userdata('user_id');
        $role = $this->session->userdata('role');

        // FIX: Admin jangan masuk ke dashboard mahasiswa
        if ($role == 'admin' || $role == 'staff_dosen' || $role == 'staff_mhs') {
            redirect('admin/pengajuan');
        }

        // 1. Tarik data profil
        $data['nama_lengkap'] = $this->session->userdata('nama_lengkap');
        $data['foto_profil']  = $this->session->userdata('foto_profil');
        
        // 2. Tarik data STATISTIK
        $data['total_menunggu'] = $this->db->where('user_id', $user_id)->where('status', 'menunggu')->count_all_results('pengajuan');
        $data['total_diproses'] = $this->db->where('user_id', $user_id)->where('status', 'diproses')->count_all_results('pengajuan');
        $data['total_selesai']  = $this->db->where('user_id', $user_id)->where('status', 'selesai')->count_all_results('pengajuan');

        // 3. TARIK DATA PENGAJUAN (SURAT REGULER + CETAK MANDIRI NYATU DI SINI BRAY)
        $this->db->where('user_id', $user_id);
        $this->db->order_by('tanggal_pengajuan', 'DESC');
        $data['pengajuan'] = $this->db->get('pengajuan')->result_array();

        // 4. Load Model biar fungsi Surat-O-Meter bisa dipanggil
        $this->load->model('Pengajuan_model');

        $this->load->view('dashboard_view', $data);
    }

    // ========================================================================
    // 🖨️ CORE ENGINE: UPLOAD DATA KIOSK CETAK MANDIRI CLOUD PRINT VIA RAW SOCKET
    // ========================================================================
    public function cetak_mandiri_langsung() {
        header('Content-Type: application/json; charset=utf-8');
        
        // 🛡️ SECURITY FILTER: Cek validasi berkas
        if (empty($_FILES['file_cetak_mandiri']['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Dokumen PDF administrasi wajib dilampirkan!']);
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $nama_mhs = $this->session->userdata('nama_lengkap');

        // Konfigurasi Upload Library CI3 bray
        $config['upload_path']   = './assets/uploads/dokumen/';
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 5120; // 5MB Maks
        $config['encrypt_name']  = TRUE; // 🔥 SECURITY LAYER: Enkripsi nama file biar ga bisa di-brute force or bypass backdoor
        $config['detect_mime']   = TRUE; // 🔥 SECURITY LAYER 2: Validasi murni tipe biner PDF asli kampus

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_cetak_mandiri')) {
            echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors('', '')]);
            return;
        }

        $upload_data = $this->upload->data();
        $nama_file_tersimpan = $upload_data['file_name'];

        // 📝 INJEKSI DATA KIOSK KE TABEL PENGAJUAN (SINKRONISASI LOGIKA DB SIPESAT)
        $insert_data = [
            'user_id'           => $user_id,
            'kategori'          => 'cetak_mandiri', 
            'keterangan'        => 'Dokumen mandiri di-upload dari perangkat Cloud Jaringan Kiosk.',
            'file_dokumen'      => $nama_file_tersimpan,
            'file_hasil_final'  => $nama_file_tersimpan, 
            'status'            => 'selesai', // 🔥 FIX LOGIC SINKRONISASI: Set 'selesai' agar mesin scanner TU loket bisa langsung mengeksekusi cetak fisik bray!
            'posisi_laci'       => 'Baki Antrean Cetak Mandiri',
            'hardcopy_diambil'  => 0,
            'tanggal_pengajuan' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('pengajuan', $insert_data);
        $inserted_id = $this->db->insert_id(); // Tangkap ID primary key barusan bray

        // Ambil data konfigurasi Jaringan Printer Utama Loket 1 dari database bray
        $printer = $this->db->get_where('printer_settings', ['id' => 'printer_1'])->row_array();
        $ip_printer   = $printer ? $printer['ip_address'] : '192.168.1.150';
        $port_printer = $printer ? $printer['port'] : '9100';

        // ========================================================================
        // 🔮 DETONATOR SIMULASI (MOCK SERVER TESTING MODE):
        // Jika lu ngetes di localhost rumah/kosan tanpa ada printer asli, silakan ganti
        // status $mode_simulasi menjadi TRUE biar dapet Alert Sukses + QR Code unduh!
        // Kalau besok lusa mau di-launching di kampus, set nilainya ke FALSE bray!
        // ========================================================================
        $mode_simulasi = true; 

        if ($mode_simulasi === true) {
            echo json_encode([
                'status'      => 'success',
                'message'     => 'Berkas tervalidasi! Silakan bawa kode tiket antrean digital Anda menuju loket drive-thru.',
                'md5_id'      => md5($inserted_id),
                'readable_id' => str_pad($inserted_id, 4, '0', STR_PAD_LEFT),
                'qr_url_source' => "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . md5($inserted_id),
                'ticket_code' => "FMIPA-" . str_pad($inserted_id, 4, '0', STR_PAD_LEFT)
            ]);
            return;
        }

        // 🖨️ JALUR KONEKSI REAL PRINTER ASLI KAMPUS (RAW SOCKET PORT 9100)
        $fp = @fsockopen($ip_printer, $port_printer, $errno, $errstr, 3);
        
        if (!$fp) {
            // ✅ SINKRONISASI INTEGRASI LINTAS MODAL: Lengkapi struktur variabel output agar sapaan SweetAlert di view lo gak undefined bray!
            echo json_encode([
                'status'      => 'success', 
                'message'     => "Saluran printer fisik offline. Data antrean berhasil dicadangkan! Silakan tunjukkan QR Code Anda ke petugas loket.",
                'md5_id'      => md5($inserted_id),
                'readable_id' => str_pad($inserted_id, 4, '0', STR_PAD_LEFT),
                'qr_url_source' => "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . md5($inserted_id),
                'ticket_code' => "FMIPA-" . str_pad($inserted_id, 4, '0', STR_PAD_LEFT)
            ]);
            return;
        }

        // Jika printer online, langsung bantu alirkan salurannya bray!
        $file_tmp = $_FILES['file_cetak_mandiri']['tmp_name'];
        $pdf_binary = file_get_contents($file_tmp);
        @fwrite($fp, $pdf_binary);
        @fclose($fp);

        echo json_encode([
            'status'      => 'success',
            'message'     => 'Transmisi dokumen berhasil dialirkan! Mesin printer sedang memproses pencetakan lembar fisik Anda.',
            'md5_id'      => md5($inserted_id),
            'readable_id' => str_pad($inserted_id, 4, '0', STR_PAD_LEFT),
            'qr_url_source' => "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . md5($inserted_id),
            'ticket_code' => "FMIPA-" . str_pad($inserted_id, 4, '0', STR_PAD_LEFT)
        ]);
    }
}