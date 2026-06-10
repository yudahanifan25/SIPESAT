<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi extends CI_Controller {
    public function __construct() {
        parent::__construct();
        // 🔐 SATPAM ANTI-BOBOL: Wajib login AND dikunci mutlak khusus rumpun role mahasiswa bray!
        if(!$this->session->userdata('user_id') || $this->session->userdata('role') !== 'mahasiswa') {
            redirect('auth');
            return;
        }
    }

    public function index() {
        $user_id = $this->session->userdata('user_id');
        
        // Tarik rekap data notif pengajuan khusus milik mahasiswa yang sedang login bray
        $this->db->where('user_id', $user_id);
        $this->db->order_by('tanggal_pengajuan', 'DESC');
        $data['notif'] = $this->db->get('pengajuan')->result_array();
        
        $this->load->view('notifikasi_view', $data);
    }

    // 🔥 SMART QUERY UPDATE: Nandain dibaca secara cerdas and hemat RAM server lokal bray
    public function tandai_dibaca() {
        $user_id = $this->session->userdata('user_id');
        
        $this->db->where('user_id', $user_id);
        $this->db->where('is_read_user', 0); // <-- Cukup tembak berkas yang memang statusnya masih UNREAD (0) bray!
        $this->db->update('pengajuan', ['is_read_user' => 1]); 
        
        echo json_encode(['status' => 'sukses']);
    }
}