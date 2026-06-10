<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if(!$this->session->userdata('role')) redirect('auth');
    }

   public function index() {
        $user_id = $this->session->userdata('user_id');
        
        // Tarik data full dari DB biar selalu fresh
        $user_db = $this->db->get_where('users', ['id' => $user_id])->row_array();
        
        // Kirim kembali variabel satuan yang dicari sama view
        $data['user']         = $user_db; 
        $data['nama_lengkap'] = $user_db['nama_lengkap'];
        $data['email']        = $user_db['email'];
        $data['role']         = strtoupper($user_db['role']);
        
        // Khusus foto profil, kita tetap ambil dari tiket session SSO Google lu
        $data['foto_profil']  = $this->session->userdata('foto_profil');
        
        $this->load->view('profil_view', $data);
    }

    public function edit() {
        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->db->get_where('users', ['id' => $user_id])->row_array();
        
        $this->load->view('edit_profil_view', $data);
    }

    public function update_profil() {
        $user_id = $this->session->userdata('user_id');
        $role    = $this->session->userdata('role');
        
        $data_update = [
            'nama_lengkap'  => $this->input->post('nama_lengkap'),
            'no_wa'         => $this->input->post('no_wa'),
            'tempat_lahir'  => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'alamat'        => $this->input->post('alamat')
        ];

        // KHUSUS MAHASISWA: Tambahin data Angkatan & Prodi
        if ($role == 'mahasiswa') {
            $data_update['angkatan'] = $this->input->post('angkatan');
            $data_update['prodi']    = $this->input->post('prodi');
        }

        // KHUSUS DOSEN: Tambahin NIDN/NIP & Prodi
        if ($role == 'dosen') {
            $data_update['npm']      = $this->input->post('npm'); // NIDN disimpan di kolom npm
            $data_update['prodi']    = $this->input->post('prodi');
        }

        $this->db->where('id', $user_id);
        $this->db->update('users', $data_update);

        $this->session->set_flashdata('notif_sukses', 'Profil berhasil diperbarui!');
        redirect('profil');
    }

    public function ubah_password() {
        $this->load->view('ubah_password_view');
    }

    public function proses_ubah_password() {
        $user_id = $this->session->userdata('user_id');
        $password_baru = $this->input->post('password_baru');
        $konfirmasi = $this->input->post('konfirmasi_password');

        if ($password_baru !== $konfirmasi) {
            $this->session->set_flashdata('notif_gagal', 'Password tidak cocok!');
            redirect('profil/ubah_password');
        } else {
            // Enkripsi password baru pakai bawaan PHP
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            
            $this->db->where('id', $user_id);
            $this->db->update('users', ['password' => $password_hash]);

            $this->session->set_flashdata('notif_sukses', 'Password berhasil diubah!');
            redirect('profil');
        }
    }

    // --- FITUR BANTUAN & TENTANG ---
    public function bantuan() {
        $user_id = $this->session->userdata('user_id');
        // Tarik data user buat masukin ke format template WhatsApp otomatis
        $data['user'] = $this->db->get_where('users', ['id' => $user_id])->row_array();
        
        $this->load->view('bantuan_view', $data);
    }

    public function tentang() {
        $this->load->view('tentang_view');
    }
}