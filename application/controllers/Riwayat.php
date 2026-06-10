<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('role')){
            redirect('auth');
        }
    }

    public function index()
    {
        // Tarik data surat khusus milik user yang lagi login
        $user_id = $this->session->userdata('user_id');
        
        $this->db->where('user_id', $user_id);
        $this->db->order_by('tanggal_pengajuan', 'DESC'); // Urutkan dari yang terbaru
        $data['riwayat'] = $this->db->get('pengajuan')->result_array();

        // Panggil view
        $this->load->view('riwayat_view', $data);
    }
}