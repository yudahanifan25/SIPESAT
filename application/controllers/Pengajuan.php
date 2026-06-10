<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Wajib login buat bisa akses form pengajuan
        if(!$this->session->userdata('role')){
            redirect('auth');
        }
    }

    public function index()
    {
        $role = $this->session->userdata('role');
        
        // Logika Pinter: Kalau Admin/Staff bisa lihat semua kategori.
        // Kalau Mahasiswa/Dosen cuma bisa lihat kategori sesuai rolenya atau yang 'semua'
        if ($role == 'admin' || $role == 'staff') {
            $data['kategori_surat'] = $this->db->get('kategori_surat')->result_array();
        } else {
            $this->db->where('role_akses', $role);
            $this->db->or_where('role_akses', 'semua');
            $data['kategori_surat'] = $this->db->get('kategori_surat')->result_array();
        }

        // Lempar data kategori ke View
        $this->load->view('pengajuan_view', $data);
    }

    public function simpan()
    {
        // ====================================================
        // 🔥 SATPAM 1: SISTEM JAM & HARI OPERASIONAL DINAMIS 🔥
        // ====================================================
        date_default_timezone_set('Asia/Jakarta');
        $jam_sekarang = date('H:i:s');
        $hari_ini = date('N'); // 1 = Senin, 2 = Selasa ... 7 = Minggu

        // Tarik settingan dari database Admin
        $setting = $this->db->get('setting_pelayanan')->row_array();
        
        if ($setting) {
            $hari_aktif_db = explode(',', $setting['hari_buka']); 
            
            // 1. Cek Hari 
            if (!in_array($hari_ini, $hari_aktif_db)) {
                $this->session->set_flashdata('notif_tutup', $setting['pesan_tutup']);
                redirect('pengajuan'); 
                return; 
            }

            // 2. Cek Jam Operasional
            if ($jam_sekarang < $setting['jam_buka'] || $jam_sekarang > $setting['jam_tutup']) {
                $this->session->set_flashdata('notif_tutup', $setting['pesan_tutup']);
                redirect('pengajuan');
                return; 
            }
        }

        // ====================================================
        // 🔥 SATPAM 2: SMART ANTI-SPAM (COOLDOWN TIMER 5 MENIT) 🔥
        // ====================================================
        $user_id_sekarang = $this->session->userdata('user_id');
        
        $last_ajuan = $this->db->order_by('tanggal_pengajuan', 'DESC')
                               ->get_where('pengajuan', ['user_id' => $user_id_sekarang])
                               ->row_array();

        if ($last_ajuan) {
            $waktu_terakhir = strtotime($last_ajuan['tanggal_pengajuan']);
            $waktu_sekarang = time();
            $selisih_detik = $waktu_sekarang - $waktu_terakhir;

            if ($selisih_detik < 300) { 
                $sisa_waktu = ceil((300 - $selisih_detik) / 60);
                $pesan_spam = "Sabar dulu yaa.. ✋<br>Sistem sedang memproses surat sebelumnya. Silakan ajukan surat berikutnya dalam <b>$sisa_waktu menit</b> lagi.";
                $this->session->set_flashdata('notif_tutup', $pesan_spam);
                redirect('pengajuan');
                return; 
            }
        }

        // 1. Tangkap nama dari session & kategori dari form
        $nama_lengkap = $this->session->userdata('nama_lengkap');
        $kategori     = $this->input->post('kategori');
        $keterangan   = $this->input->post('keterangan');
        
        // 2. Bersihkan nama & bikin waktu
        $nama_bersih  = preg_replace('/[^A-Za-z0-9\-]/', '_', strtolower($nama_lengkap));
        $waktu        = date('Ymd_His'); 
        $nama_file_custom = $nama_bersih . '_' . $kategori . '_' . $waktu;

        $nama_file_final = null; 
        $nama_file_custom_template = null; 

        // ====================================================
        // UPLOAD DOKUMEN PENDUKUNG BIASA bray
        // ====================================================
        if (!empty($_FILES['file_dokumen']['name'])) {
            $config['upload_path']   = './assets/uploads/dokumen/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size']      = 2048;
            $config['file_name']     = $nama_file_custom; 

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file_dokumen')) {
                $file_data = $this->upload->data();
                $nama_file_final = $file_data['file_name']; 
            } else {
                $error = $this->upload->display_errors();
                $this->session->set_flashdata('notif_gagal', strip_tags($error));
                redirect('pengajuan'); return;
            }
        }

        // ====================================================
        // UPLOAD SURAT TEMPLATE CUSTOM MAHASISWA (.DOCX)
        // ====================================================
        if (!empty($_FILES['file_template_custom']['name'])) {
            $config_custom['upload_path']   = './assets/uploads/custom/';
            $config_custom['allowed_types'] = 'doc|docx';
            $config_custom['max_size']      = 5120; 
            $config_custom['file_name']     = 'Custom_' . $waktu . '_' . $nama_bersih;

            $this->load->library('upload', $config_custom, 'upload_custom');
            $this->upload_custom->initialize($config_custom);

            if ($this->upload_custom->do_upload('file_template_custom')) {
                $file_custom_data = $this->upload_custom->data();
                $nama_file_custom_template = $file_custom_data['file_name'];
            } else {
                $error = $this->upload_custom->display_errors();
                $this->session->set_flashdata('notif_gagal', strip_tags($error));
                redirect('pengajuan'); return;
            }
        }

        // ====================================================
        // SIHIR KYC BIOMETRIK LIVENESS BASE64
        // ====================================================
        $foto_base64 = $this->input->post('foto_selfie_base64');
        $nama_file_selfie = null;

        if (!empty($foto_base64)) {
            $image_parts = explode(";base64,", $foto_base64);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1]; 
            $image_base64 = base64_decode($image_parts[1]); 
            
            $username_user = $this->session->userdata('username') ? $this->session->userdata('username') : 'User';
            $nama_file_selfie = 'KYC_' . $username_user . '_' . time() . '.' . $image_type;
            
            $file_dir = './assets/uploads/selfie/';
            if (!is_dir($file_dir)) { mkdir($file_dir, 0777, true); }
            
            file_put_contents($file_dir . $nama_file_selfie, $image_base64);
        }

        // ========================================================================
        // 🔥 ULTRA RE-ENGINEERING: SINKRONISASI BUNGKUS DATA CUSTOM FIELDS POIN 16 BRAY
        // Membungkus kiriman input form dinamis ke dalam string kolom keterangan bray!
        // ========================================================================
        $custom_inputs = $this->input->post('custom_fields_data');
        if (!empty($custom_inputs) && is_array($custom_inputs)) {
            $array_bungkus = [];
            foreach ($custom_inputs as $f_name => $f_value) {
                $clean_f_name = htmlspecialchars(trim($f_name));
                $clean_f_val  = htmlspecialchars(trim($f_value));
                if ($clean_f_val !== '') {
                    $array_bungkus[] = $clean_f_name . ":" . $clean_f_val;
                }
            }
            if (!empty($array_bungkus)) {
                $keterangan = implode(' | ', $array_bungkus);
            }
        }

        // Pertahankan struktur data tambahan legacy lu bray biar data_tambahan ga pincang
        $data_ekstra = [
            'nama_instansi'    => $this->input->post('nama_instansi'),
            'ditujukan_kepada' => $this->input->post('ditujukan_kepada')
        ];
        $json_tambahan = json_encode($data_ekstra);

        $data = [
            'user_id'              => $this->session->userdata('user_id'),
            'kategori'             => $kategori,
            'keterangan'           => $keterangan, // <-- Data serialize form dinamis terpatri aman di sini bray
            'file_dokumen'         => $nama_file_final,
            'file_template_custom' => $nama_file_custom_template, 
            'data_tambahan'        => $json_tambahan,
            'foto_selfie'          => $nama_file_selfie,
            'status'               => 'menunggu',
            'tanggal_pengajuan'    => date('Y-m-d H:i:s')
        ];

        $this->db->insert('pengajuan', $data);

        // ==========================================================
        // 🔥 NOTIFIKASI SMART ROUTING WA KE PEJABAT FAAL BRAY 🔥
        // ==========================================================
        $kategori_dipilih = $this->input->post('kategori');
        $nama_mhs = $this->session->userdata('nama_lengkap');

        $this->db->select('master_pimpinan.nama_pejabat');
        $this->db->from('kategori_surat');
        $this->db->join('master_pimpinan', 'kategori_surat.id_pimpinan = master_pimpinan.id', 'left'); 
        $this->db->where('kategori_surat.kode_kategori', $kategori_dipilih);
        $pimpinan = $this->db->get()->row_array();

        if ($pimpinan) {
            $nama_pejabat = !empty($pimpinan['nama_pejabat']) ? $pimpinan['nama_pejabat'] : 'Pimpinan Fakultas';
            $no_wa_pimpinan = '6282117535369'; // Override nomor uji coba lu bray
            
            $pesan_bos = "🔔 *NOTIFIKASI SIPESAT FMIPA* 🔔\n"
                       . "--------------------------------------------------------\n\n"
                       . "Yth. *{$nama_pejabat}*,\n\n"
                       . "Terdapat 1 (satu) ajuan dokumen baru yang memerlukan pengesahan/perhatian Bapak/Ibu, dengan rincian:\n\n"
                       . "👤 *Nama Pengaju:* {$nama_mhs}\n"
                       . "📄 *Jenis Surat:* " . ucwords(str_replace('_', ' ', $kategori_dipilih)) . "\n"
                       . "⏰ *Waktu Ajuan:* " . date('d M Y, H:i') . " WIB\n\n"
                       . "Mohon untuk segera meninjau ajuan tersebut melalui *Command Center SIPESAT*.\n\n"
                       . "Terima Kasih.\n"
                       . "--------------------------------------------------------\n"
                       . "_Pesan dibuat otomatis dengan WA API Sipesat Fmipa Version 2.0_";

            $token_fonnte = '4FJc5mPH4ssJD5JrEsU9'; 
            
            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => 'https://api.fonnte.com/send',
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'POST',
              CURLOPT_POSTFIELDS => array(
                  'target' => $no_wa_pimpinan,
                  'message' => $pesan_bos,
                  'countryCode' => '62',
              ),
              CURLOPT_HTTPHEADER => array('Authorization: ' . $token_fonnte),
              CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0
            ));

            curl_exec($curl); curl_close($curl);
        }

        $this->session->set_flashdata('notif_sukses', 'Pengajuan berhasil dikirim dan diverifikasi!');
        redirect('dashboard');
    }
}