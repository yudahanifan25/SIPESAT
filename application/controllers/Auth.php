<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    private $google_client;

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
        
        // Konfigurasi Google Client SSO
        $this->google_client = new Google\Client();
        
        $this->google_client->setClientId('540046276583-ntdphnbfevq6ur55jujrv2eflekks6b4.apps.googleusercontent.com'); 
        $this->google_client->setClientSecret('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'); 
        
        $this->google_client->setRedirectUri(base_url('auth/callback_google'));
        $this->google_client->addScope("email");
        $this->google_client->addScope("profile");
    }

    public function index()
    {
        // Kalau user udah login, lempar langsung ke wilayah kekuasaannya bray
        if($this->session->userdata('role')){
            $role = $this->session->userdata('role');
            if (in_array($role, ['admin', 'staff_dosen', 'staff_mhs'])) {
                redirect('admin/pengajuan');
            } else {
                redirect('dashboard');
            }
        }
        
        $data['google_login_url'] = $this->google_client->createAuthUrl();
        $this->load->view('login_view', $data);
    }

    // --- PROSES LOGIN MANUAL (NPM / NIDN) ---
    public function proses_login()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->db->get_where('users', ['username' => $username])->row_array();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                
                // Amankan and bersihkan ID Sesi lama untuk mencegah Session Fixation bray
                $this->session->sess_regenerate(FALSE);

                $data_session = [
                    'user_id'      => $user['id'],
                    'username'     => $user['username'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'role'         => $user['role'],
                    'prodi'        => $user['prodi'], 
                    'foto_profil'  => $user['foto_profil']
                ];
                $this->session->set_userdata($data_session);
                
                if (in_array($user['role'], ['admin', 'staff_dosen', 'staff_mhs'])) {
                    redirect('admin/pengajuan'); 
                } else {
                    redirect('dashboard');
                }

            } else {
                $this->session->set_flashdata('pesan', '<div class="alert alert-danger text-center shadow-sm" style="border-radius: 12px; font-size: 0.85rem; font-weight: bold;">Password salah, Silahkan Coba lagi.</div>');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger text-center shadow-sm" style="border-radius: 12px; font-size: 0.85rem; font-weight: bold;">Akun tidak ditemukan!</div>');
            redirect('auth');
        }
    }

    // --- PROSES LOGIN GOOGLE SSO (SECURE GATEWAY) ---
    public function callback_google()
    {
        if (isset($_GET['code'])) {
            $token = $this->google_client->fetchAccessTokenWithAuthCode($_GET['code']);
            
            if (!isset($token['error'])) {
                $this->google_client->setAccessToken($token['access_token']);
                
                $google_oauth = new Google\Service\Oauth2($this->google_client);
                $google_account_info = $google_oauth->userinfo->get();
                
                $email        = $google_account_info->email;
                $google_id    = $google_account_info->id;
                $foto_profil  = $google_account_info->picture; 

                // 🔥 SECURITY ENFORCEMENT: Kunci mutlak wajib ber-domain institusi resmi UNIGA bray bray!
                if (strpos($email, '@uniga.ac.id') === false) {
                    $this->session->set_flashdata('pesan', '<div class="alert alert-danger text-center shadow-sm" style="border-radius: 12px; font-size: 0.85rem; font-weight: bold;">Akses Ditolak! Anda wajib login menggunakan Email Institusi Resmi Resmi (@uniga.ac.id).</div>');
                    redirect('auth');
                    return;
                }

                // Cek data di database kampus bray
                $user = $this->db->get_where('users', ['email' => $email])->row_array();

                if ($user) {
                    $this->db->where('email', $email)->update('users', [
                        'oauth_uid'   => $google_id,
                        'foto_profil' => $foto_profil
                    ]);

                    // Regenerasi Sesi SSO anti-hijack bray bray
                    $this->session->sess_regenerate(FALSE);

                    $data_session = [
                        'user_id'      => $user['id'],
                        'username'     => $user['username'],
                        'nama_lengkap' => $user['nama_lengkap'],
                        'role'         => $user['role'],
                        'prodi'        => $user['prodi'], 
                        'foto_profil'  => $foto_profil 
                    ];
                    
                    $this->session->set_userdata($data_session);
                    
                    if (in_array($user['role'], ['admin', 'staff_dosen', 'staff_mhs'])) {
                        redirect('admin/pengajuan');
                    } else {
                        redirect('dashboard');
                    }

                } else {
                    $this->session->set_flashdata('pesan', '<div class="alert alert-danger text-center shadow-sm" style="border-radius: 12px; font-size: 0.85rem; font-weight: bold;">Autentikasi Gagal! Email Google Anda belum terdaftar pada sistem pangkalan data FMIPA.</div>');
                    redirect('auth');
                }
            }
        }
        redirect('auth');
    }

    // --- LOGOUT SYSTEM (FULL DESTRUCTION MODE) ---
    public function logout()
    {
        // Bersihkan seluruh data array sesi murni bray
        $this->session->unset_userdata(['user_id', 'username', 'nama_lengkap', 'role', 'prodi', 'foto_profil']);
        
        // Hancurkan total and hapus cookie tracking browser bray bray
        $this->session->sess_destroy();
        
        redirect('auth');
    }
}