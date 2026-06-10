<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan_model extends CI_Model {

    public function get_pengajuan($role = 'admin') {
        // Tambahkan u.role as user_role biar jelas ini surat dari siapa
        $this->db->select('p.*, u.nama_lengkap, u.npm, u.prodi, u.role as user_role');
        $this->db->from('pengajuan p');
        $this->db->join('users u', 'p.user_id = u.id', 'left');
        
        // PERBAIKAN LOGIKA: Filter berdasarkan Role User pengaju, BUKAN kategori surat
        if ($role == 'staff_dosen') {
            $this->db->where('u.role', 'dosen');
        } elseif ($role == 'staff_mhs') {
            $this->db->where('u.role', 'mahasiswa');
        }
        
        $this->db->order_by('p.tanggal_pengajuan', 'DESC');
        return $this->db->get()->result_array();
    }

    // Tambahkan di Model lu atau panggil di Controller sebelum lempar ke view
public function get_status_step($status) {
    $map = [
        'menunggu' => 1,
        'diproses' => 2,
        'selesai'  => 3
    ];
    return isset($map[$status]) ? $map[$status] : 0;
}
}