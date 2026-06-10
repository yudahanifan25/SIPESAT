<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Validasi extends CI_Controller {

    public function surat($hash_id) {
        // 1. Cari data pengajuan berdasarkan Hash MD5 dari ID
        // (Karena di QR Code kita enkripsi ID-nya pakai md5 biar ga gampang ditebak)
        $this->db->select('pengajuan.*, users.nama_lengkap, users.username, users.prodi');
        $this->db->from('pengajuan');
        $this->db->join('users', 'users.id = pengajuan.user_id', 'left');
        
        // MySQL punya fungsi MD5(), jadi kita bisa cocokin langsung
        $this->db->where('MD5(pengajuan.id)', $hash_id);
        $data['surat'] = $this->db->get()->row_array();

        // 2. Logika Pengecekan Status Validasi
        if (!$data['surat']) {
            // Surat bodong / Hash tidak ditemukan di database
            $data['status_validasi'] = 'tidak_ditemukan';
        } else {
            // Cek apakah surat sudah berstatus 'selesai' (Disahkan)
            if ($data['surat']['status'] == 'selesai') {
                $data['status_validasi'] = 'valid';
            } else {
                // QR Code bocor sebelum surat di-ACC
                $data['status_validasi'] = 'menunggu';
            }
        }

        // 3. Tampilkan Halaman Landing Page Publik
        $this->load->view('validasi_surat_view', $data);
    }
}