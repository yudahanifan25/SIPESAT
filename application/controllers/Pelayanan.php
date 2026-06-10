<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelayanan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
    }

    public function index() {
        $this->db->where_in('role_akses', ['mahasiswa', 'semua']);
        $data['kategori_list'] = $this->db->get('kategori_surat')->result_array();
        $data['is_logged_in'] = ($this->session->userdata('user_id') && $this->session->userdata('role') == 'mahasiswa') ? TRUE : FALSE;
        
        if ($data['is_logged_in']) {
            $data['mhs'] = $this->db->get_where('users', ['id' => $this->session->userdata('user_id')])->row_array();
        }
        $this->load->view('pelayanan_mandiri_view', $data);
    }

    public function ajukan_mandiri() {
        header('Content-Type: application/json; charset=utf-8');
        $is_logged_in = ($this->session->userdata('user_id') && $this->session->userdata('role') == 'mahasiswa') ? TRUE : FALSE;
        $kategori   = $this->input->post('kategori', TRUE);
        $keterangan = $this->input->post('keterangan', TRUE);

        if (empty($_FILES['file_dokumen']['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Dokumen persyaratan wajib diunggah!']);
            return;
        }

        $config['upload_path']   = './assets/uploads/dokumen/';
        $config['allowed_types'] = 'pdf|jpg|jpeg|png';
        $config['max_size']      = 5120;
        $config['encrypt_name']  = TRUE; 
        $config['detect_mime']   = TRUE; 
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_dokumen')) {
            echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors('','')]);
            return;
        }

        $file_name = $this->upload->data('file_name');

        if ($is_logged_in) {
            $user_id = $this->session->userdata('user_id');
        } else {
            $npm   = trim($this->input->post('npm', TRUE));
            $nama  = trim($this->input->post('nama_lengkap', TRUE));
            $prodi = trim($this->input->post('prodi', TRUE));
            $no_wa = trim($this->input->post('no_wa', TRUE));

            if (empty($npm) || empty($nama) || empty($prodi) || empty($no_wa)) {
                echo json_encode(['status' => 'error', 'message' => 'Biodata wajib diisi lengkap!']);
                return;
            }

            $cek_user = $this->db->get_where('users', ['username' => $npm])->row_array();
            if ($cek_user) {
                $user_id = $cek_user['id'];
            } else {
                $data_tamu = [
                    'username'     => $npm,
                    'nama_lengkap' => $nama,
                    'prodi'        => $prodi,
                    'no_wa'        => $no_wa,
                    'role'         => 'mahasiswa',
                    'password'     => password_hash('fmipa#2026', PASSWORD_DEFAULT)
                ];
                $this->db->insert('users', $data_tamu);
                $user_id = $this->db->insert_id();
            }
        }

        $custom_inputs = $this->input->post('custom_fields_data');
        if (!empty($custom_inputs) && is_array($custom_inputs)) {
            $array_bungkus = [];
            foreach ($custom_inputs as $field_name => $field_value) {
                $clean_name = str_replace(' ', '_', strtolower(trim($field_name)));
                $clean_val  = htmlspecialchars(trim($field_value));
                if ($clean_val !== '') {
                    $array_bungkus[] = $clean_name . ":" . $clean_val;
                }
            }
            if (!empty($array_bungkus)) {
                $keterangan = implode(' | ', $array_bungkus);
            }
        }

        $data_pengajuan = [
            'user_id'           => $user_id,
            'kategori'          => $kategori,
            'keterangan'        => $keterangan, 
            'file_dokumen'      => $file_name,
            'status'            => 'menunggu',
            'tanggal_pengajuan' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('pengajuan', $data_pengajuan);

        // 🔥 SINKRONISASI PARIPURNA: Tarik ID baris terakhir and kirim balik datanya ke halaman depan bray!
        $insert_id = $this->db->insert_id();
        echo json_encode([
            'status' => 'success', 
            'message' => 'Permohonan dokumen mandiri Anda berhasil didaftarkan!',
            'readable_id' => str_pad($insert_id, 4, '0', STR_PAD_LEFT),
            'md5_id' => md5($insert_id)
        ]);
    }
}