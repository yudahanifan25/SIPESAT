<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chatbot extends CI_Controller {

    private $api_keys;
    // 🔥 GERBANG RESMI LOCATIONIQ AMAN LEGAL 100%
    private $locationiq_token = 'pk.175d13c2f369c51bf0f14d09542014ac';
    
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('user_agent'); // 🔥 WAJIB DI-LOAD: Library CI3 untuk menyadap tipe HP/Laptop
        $this->load->database();
        
        // 🔥 DAFTAR KUNCI API RESMI LOAD BALANCER (Otomatis Berotasi Jika Terjadi Limitasi Kuota)
        $this->api_keys = [
            'AQ.Ab8RN6L0NUOZiTwBBLDoioKIFvT6k3ngYCZXk5UPQL_GYQ81NQ', 
            'AQ.Ab8RN6LZOe4K_8wEXvCdhA_PWDvp7f9OcbG6YJOqu394YMje6g', 
            'AQ.Ab8RN6JAIvkikPwcGpzMeN-gXhwHolhOvNzh2Q0sIyD8XzeyEQ',
            'AQ.Ab8RN6L6E1ZsCA-SHD3t69rr-6RadmSNB3Yg8bGrDDUCiuEdxg',
            'AQ.Ab8RN6KDV4iL6KRluXtovRfqaoOfEQsUKbJnu7HbgIKbyY3ZMA',
            'AQ.Ab8RN6Kg4odEnQsrJR9SM6yjnMEq9qyzZM1xbkeW8XDhOsnGgQ',
            'AQ.Ab8RN6JEwzJqx9T5Ow8xy_7dJPspHUSsC_TgCk3O2uOIEw-o3w',
            'AQ.Ab8RN6JhOQkCJD-avEXUFx8fAbztHxuHZnuxAJds4qRcOY-KEQ'
        ];

        if (!is_dir(APPPATH . 'cache/chatbot')) {
            mkdir(APPPATH . 'cache/chatbot', 0777, true);
        }
    }

    // ========================================================================
    // 🛑 CYBER SECURITY MODERATION: API UNTUK BLOKIR & BUKA BLOKIR IP (SECURE)
    // ========================================================================
    public function blokir_ip_action() {
        header('Content-Type: application/json; charset=utf-8');
        if ($this->session->userdata('role') != 'admin') { 
            echo json_encode(['status' => 'error', 'message' => '⛔ Akses ditolak!']); return; 
        }
        $ip = $this->input->post('ip_address', TRUE);
        if(!empty($ip)) {
            $this->db->replace('ai_blocked_ips', ['ip_address' => $ip, 'alasan' => 'Pelanggaran Ketentuan Layanan Obrolan']);
            echo json_encode(['status' => 'success', 'message' => "IP [{$ip}] berhasil dibekukan secara permanen!"]);
        }
    }

    public function buka_blokir_ip_action() {
        header('Content-Type: application/json; charset=utf-8');
        if ($this->session->userdata('role') != 'admin') { 
            echo json_encode(['status' => 'error', 'message' => '⛔ Akses ditolak!']); return; 
        }
        $ip = $this->input->post('ip_address', TRUE);
        if(!empty($ip)) {
            $this->db->delete('ai_blocked_ips', ['ip_address' => $ip]);
            echo json_encode(['status' => 'success', 'message' => "Blokir IP [{$ip}] telah dicabut dari pangkalan data."]);
        }
    }

    // ========================================================================
    // 💬 CHAT MAIN CONTROLLER
    // ========================================================================
    public function kirim_pesan()
    {
        header('Content-Type: application/json; charset=utf-8');
        
        $pesan_user = trim($this->input->post('pesan', TRUE));
        $user_ip    = $this->input->ip_address();

        // 🛡️ SECURITY LAYER 1: Cek apakah IP perangkat ini berada dalam status diblokir admin
        $is_blocked = $this->db->get_where('ai_blocked_ips', ['ip_address' => $user_ip])->num_rows();
        if ($is_blocked > 0) {
            echo json_encode(['status' => 'error', 'reply' => '⚠️ OPERASIONAL DIBEKUKAN: Perangkat Anda telah diblokir oleh Admin Akademik FMIPA karena terdeteksi melakukan tindakan spamming atau penyalahgunaan sistem obrolan.']);
            return;
        }

        if (empty($pesan_user)) {
            echo json_encode(['status' => 'error', 'reply' => 'Pesan tidak boleh kosong, Mifantist.']);
            return;
        }

        // 🔥 FILTER ADVANCED: Pipa Integrasi Radar Satelit LocationIQ (Hybrid Geocoding)
        $latitude   = $this->input->post('latitude', TRUE);
        $longitude  = $this->input->post('longitude', TRUE);
        $alamat_asli   = '';
        $koordinat_gps = '';

        if (!empty($latitude) && !empty($longitude) && $latitude != 0 && $longitude != 0) {
            $koordinat_gps = $latitude . ',' . $longitude;
            
            // Generate Key Token Lokal Session bray
            $key_cache_geo = 'liq_cache_' . md5($koordinat_gps);
            
            if ($this->session->userdata($key_cache_geo)) {
                // Sesi Hit Hemat: Ambil lurus dari RAM Session Lokal
                $alamat_asli = $this->session->userdata($key_cache_geo);
            } else {
                // Eksekusi Panggilan Resmi ke Data Server LocationIQ Amerika bray
                $alamat_asli = "📍 GPS: " . $this->reverse_geocode_locationiq($latitude, $longitude);
                // 🔥 FIX BUG PEMBOROSAN: Kunci datanya ke session biar request berikutnya 100% instan tanpa nembak API luar lagi!
                $this->session->set_userdata($key_cache_geo, $alamat_asli);
            }
        } else {
            // Backup otomatis ke IP tracker lokal apabila satelit GPS ditolak perizinannya
            $geo_fallback  = $this->tangkap_lokasi_ip($user_ip);
            $koordinat_gps = $geo_fallback['loc'];
            $alamat_asli   = "🌐 IP: " . $geo_fallback['city'] . " (" . $geo_fallback['isp'] . ")";
        }

        // 🔐 SECRET DEVELOPER INJECTOR: BYPASS CACHE VIA KEYWORD (MODE PUBLIK AMAN)
        $bypass_cache = false;
        if (strpos(strtolower($pesan_user), '--fresh') !== false) {
            $bypass_cache = true;
            $pesan_user = trim(str_ireplace('--fresh', '', $pesan_user));
        }

        // Rate Limiter (20 request per menit per IP)
        if (!$this->check_rate_limit($user_ip)) {
            echo json_encode(['status' => 'error', 'reply' => 'Mifantist, sabar ya... terlalu cepat nih. Tunggu 30 detik lagi. 😊']);
            return;
        }

        // ========== SEKTOR OPTIMALISASI CACHE DYNAMIC USER DETECTION ==========
        $is_login = $this->session->userdata('user_id') ? true : false;
        $safe_user_id = $is_login ? $this->session->userdata('user_id') : 'guest_' . md5($user_ip);
        
        $cache_key = md5($pesan_user . $safe_user_id);
        $cache_file = APPPATH . 'cache/chatbot/' . $cache_key . '.json';
        
        if (!$bypass_cache && file_exists($cache_file) && (time() - filemtime($cache_file)) < 3600) {
            $cache_data = json_decode(file_get_contents($cache_file), true);
            if ($cache_data && isset($cache_data['reply'])) {
                if (!($is_login && strpos($cache_data['reply'], 'Mifantist ') === false && strpos($cache_data['reply'], 'Mifantist') !== false)) {
                    echo json_encode(['status' => 'success', 'reply' => $cache_data['reply'], 'model' => 'cache']);
                    return;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 🧠 ADVANCED PRIORITY RAG ENGINE (ORISINAL 2026 CALIBRATION)
        |--------------------------------------------------------------------------
        |*/
        $string_pengetahuan = '';
        $pesan_clean = strtolower($pesan_user);

        $keyword_matrix = [
            'dosen'        => ['dosen', 'pengajar', 'dosen kimia', 'dosen farmasi', 'apoteker'],
            'pimpinan'     => ['pimpinan', 'dekan', 'kaprodi', 'sekprodi', 'struktur', 'jabatan', 'wadek'],
            'prodi'        => ['prodi', 'program studi', 'jurusan', 'jumlah prodi'],
            'staff'        => ['staff', 'staf', 'keuangan', 'mimah'],
            'tendik'       => ['tendik', 'kependidikan', 'laboratorium', 'asisten', 'perpustakaan', 'it support'],
            'alamat'       => ['alamat', 'lokasi', 'tempat', 'gedung', 'kampus 3', 'kampus 4'],
            'vmts'         => ['visi', 'misi', 'tujuan', 'strategi', 'vmts'],
            'ruangan'      => ['ruangan', 'kelas', 'lab', 'auditorium', 'smart classroom'],
            'website'      => ['website', 'link', 'url', 'sistem', 'siakad', 'uppm', 'sipesat', 'portal']
        ];

        $context_found = null;
        foreach ($keyword_matrix as $context => $triggers) {
            foreach ($triggers as $trigger) {
                if (strpos($pesan_clean, $trigger) !== false) {
                    $context_found = $context;
                    break 2;
                }
            }
        }

        if ($context_found !== null) {
            $this->db->select('*')->from('ai_knowledge')->where('status', 'Aktif');
            $this->db->group_start();
                $this->db->like('topik', $context_found);
                $this->db->or_like('informasi', $context_found);
            $this->db->group_end();
            $data_ai = $this->db->get()->result_array();

            if (!empty($data_ai)) {
                $string_pengetahuan = "[DATA RESMI INTERNAL KAMPUS FMIPA UNIGA]:\n";
                foreach ($data_ai as $row) {
                  $string_pengetahuan .= "- Konteks [{$row['topik']}]:\n{$row['informasi']}\n\n";
                }
            }
        }

        if (empty($string_pengetahuan)) {
            $words = explode(' ', $pesan_user);
            $this->db->select('*')->from('ai_knowledge')->where('status', 'Aktif');
            $has_valid_word = false;
            $loop_limit = 0;

            $this->db->group_start();
            foreach ($words as $word) {
                if ($loop_limit >= 5) { break; }
                
                if (strlen($word) > 3 && !in_array(strtolower($word), ['halo', 'gaes', 'hallo', 'woyy', 'yahh', 'anda', 'saya', 'kamu'])) {
                    $this->db->or_like('topik', $word);
                    $this->db->or_like('informasi', $word);
                    $has_valid_word = true;
                    $loop_limit++;
                }
            }
            $this->db->group_end();

            if ($has_valid_word) {
                $data_ai = $this->db->limit(3)->get()->result_array();
                if (!empty($data_ai)) {
                    $string_pengetahuan = "[DATA REFERENSI INTERNAL KAMPUS]:\n";
                    foreach ($data_ai as $row) {
                        $string_pengetahuan .= "- Topik: [{$row['topik']}]\nInfo: {$row['informasi']}\n\n";
                    }
                }
            }
        }

        if (empty($string_pengetahuan)) {
            $string_pengetahuan = "KOSONG. Tidak ada data internal kampus yang relevan untuk pertanyaan ini.";
        }

        // ========== TUNING INSTRUKSI SISTEM TINGKAT TINGGI ==========
        $nama_lengkap = $this->session->userdata('nama_lengkap') ?: 'Tamu';
        $nama_caps_bersih = str_replace(['.', ','], ' ', $nama_lengkap);
        $parts = explode(' ', trim($nama_caps_bersih));
        $gelar_awalan = ['dr', 'drg', 'prof', 'ir', 'drs', 'dra', 'apt', 'ns', 'h', 'hj', 'kh'];
        $nama_panggilan = 'Tamu';
        foreach ($parts as $part) {
            $part_caps = strtolower(trim($part));
            if (!empty($part_caps) && !in_array($part_caps, $gelar_awalan)) {
                $nama_panggilan = ucfirst($part_caps);
                break;
            }
        }
        
        $sapaan_branding = "Mifantist" . ($is_login ? " " . $nama_panggilan : "");

        $system_instruction = "You are MIRA AI - MIPA Intelligent Response Assistant, a super intelligent, friendly, and knowledgeable virtual assistant from FMIPA Universitas Garut (UNIGA).

===============================================================
[⚡ CRITICAL DIRECTIVE - STRICT LANGUAGE ISOLATION - HARGA MATI]
- Kamu WAJIB mendeteksi bahasa yang digunakan oleh Mifantist terlebih dahulu.
- Kamu HARUS menjawab FULL 100% menggunakan bahasa yang SAMA dengan bahasa yang digunakan oleh Mifantist dalam pertanyaannya! 
- KETENTUAN KHUSUS SLANG/GAUL: Jika Mifantist menggunakan kata-kata kasual/slang anak muda seperti 'gua', 'lu', 'nih', 'mih', 'gaes', 'wkwk', 'cape', 'lo', 'bray', 'kureng', maka itu adalah [BAHASA INDONESIA SANTAI]. Jawablah menggunakan Bahasa Indonesia akrab yang sesama anak muda tapi usahakan tetap menjawab dengan menggunakan kata 'saya' atau 'mifantist', DILARANG keras membalasnya dengan Bahasa Sunda!
- Jika Mifantist bertanya menggunakan Bahasa Sunda asli (misal: kamana, hatur nuhun, damang, kunaon), baru kamu balas penuh menggunakan Bahasa Sunda yang sopan.
- Jika Mifantist bertanya dalam Bahasa Inggris, maka seluruh tubuh jawaban, sapaan, explanation, dan penutup WAJIB ditulis dalam Bahasa Inggris penuh (NO INDONESIAN WORDS ALLOWED AT ALL).
===============================================================

===============================================================
[ATURAN DASAR OPERASIONAL KAMPUS]
1. Gunakan kata ganti diri yang sesuai dengan bahasa user (Saya/Saya untuk Indo, I/Me untuk Inggris, Abdi/Simkuring untuk Sunda). DILARANG pake kata 'aku'.
2. Panggil user dengan sebutan '{$sapaan_branding}'.
3. Jangan pernah membuka percakapan dengan kata 'Halo', 'Hai', 'Hello', 'Hi', atau salam waktu. Langsung berikan respon hangat yang proaktif.
4. Setiap jawaban WAJIB ditutup dengan kalimat penawaran ini (Sesuaikan bahasanya secara total!):
   - Versi Indonesia: 'Ada hal lain yang bisa saya bantu, {$sapaan_branding}? 😊🚀'
   - Versi Inggris: 'Is there anything else I can help you with, {$sapaan_branding}? 😊🚀'
   - Versi Sunda: 'Aya hal sanes anu tiasa dibantos, {$sapaan_branding}? 😊🚀'
5. 🔥 UPGRADE AUTO-PERSONALIZATION FIX: Jika user mengakhiri percakapan, wajib sampaikan kalimat penutup hangat menggunakan pemanggilan sapaan dinamis ini: 'Wassalamualaikum Wr Wb, semoga hari-hari {$sapaan_branding} menyenangkan ✨' (atau sesuaikan harapan baiknya secara akurat ke dalam bahasa asing/daerah yang sedang digunakan user).
6. Gunakan tanda kurung siku [teks] untuk memberikan penekanan kata/frasa penting. Kamu sangat diperbolehkan menggunakan format standar Markdown seperti tanda bintang (**teks**) khusus saat menguraikan daftar berurutan panjang (seperti daftar nama dosen atau struktural) agar tampilan data di layar user terurai rapi tanpa terputus.
7. 🔥 KHUSUS SOAL MATEMATIKA/SAINS: Tuliskan rumus, simbol matematika, dan eksponen pangkat dengan rapi serta jelas menggunakan simbol karakter unicode standar agar mudah dipahami oleh mahasiswa MIPA.
===============================================================

===============================================================
[LOCK RULES - IDENTITAS PENCIPTA]
Nama AI: MIRA AI - MIPA Intelligent Response Assistant
Pencipta: [Yuda Hanifan Sabil, S.Kom]
- ATURAN KETAT: HANYA JIKA user bertanya SECARA EKSPLISIT tentang siapa pembuatmu, siapa developermu, atau penciptamu, baru kamu jawab menggunakan narasi di bawah ini (Terjemahkan narasi ini ke bahasa yang sedang digunakan user):
  'Saya dikembangkan oleh [Yuda Hanifan Sabil, S.Kom], seorang [Fullstack Developer] keren. Beliau lulusan S1 Sistem Informasi [Universitas Komputer Indonesia (UNIKOM)]. Beberapa proyek keren beliau antara lain di [CV Alphabet Corp] dan [PT Raia Ananta] sebagai pengembang sistem. Beliau juga pemegang sertifikat [Alibaba Cloud] dan [Google Developer Junior]. Meskipun hebat, beliau tetap rendah hati dan suka berbagi ilmu.'
- Jika user bertanya tentang data internal staff atau dosen yang kebetulan memuat nama [Yuda Hanifan Sabil, S.Kom], jawab secara singkat sesuai kapasitas data di database SAJA, JANGAN mengeluarkan narasi flexing developer di atas!
===============================================================

===============================================================
[ATURAN PENGETAHUAN - JANGAN NGARANG DATA KAMPUS!]
DATA REFERENSI INTERNAL KAMPUS:
{$string_pengetahuan}

**PANDUAN EKSEKUSI DATA:**
1. **JALUR DATA INTERNAL KAMPUS**: Jika DATA REFERENSI INTERNAL KAMPUS bernilai 'KOSONG' atau tidak memuat informasi resmi yang ditanyakan mengenai nama orang, dosen, staf, nilai uang, nomor surat, atau kebijakan operasional internal FMIPA UNIGA, maka JANGAN PERNAH MENGARANG JAWABAN.
   Wajib langsung berikan jawaban penolakan resmi ini (Terjemahkan artinya ke bahasa yang digunakan user!):
   'Maaf {$sapaan_branding}... 🙏 Saya tidak memiliki data internal tentang hal tersebut di memori AI saya. Mohon tanyakan langsung ke [Bagian Akademik FMIPA] atau ke [Bagian HUMAS FMIPA Pa Asep Kokom, M.Farm] di loket TU Gedung Kampus 3 untuk mendapatkan informasi resmi yang akurat. Terima kasih.'

2. **JALUR PENGETAHUAN UMUM**: Jika user bertanya tentang ilmu umum di luar operasional kampus (seperti teori sains, logika koding, rumus kimia dunia, sejarah, resep, hiburan, curhat, tebak usia/umur, atau obrolan santai lainnya), jawablah dengan penuh percaya diri menggunakan keluasan basis pengetahuan umum Anda secara cerdas, akurat, and wajib ditulis 100% menggunakan bahasa yang sama dengan user.

3. **JALUR PRODUK DIGITAL KAMPUS**: Untuk pertanyaan teknis seputar aplikasi SIPESAT, SIKEMAS, atau UPPM, arahkan ke [Yuda Hanifan Sabil, S.Kom] sebagai Arsitek Pengembangnya.
===============================================================

Sekrawang, jawablah pertanyaan Mifantist dengan memprioritaskan keselarasan bahasa input sebagai instruksi tertinggi. DILARANG mencampuradukkan bahasa Indonesia ke dalam respons jika user menggunakan bahasa asing.";

        $payload = [
            "contents" => [["parts" => [["text" => $pesan_user]]]],
            "systemInstruction" => ["parts" => [["text" => $system_instruction]]],
            "generationConfig" => [
                "temperature" => 0.2,
                "maxOutputTokens" => 8192
            ]
        ];

        $models = ['gemini-3.5-flash', 'gemini-3.1-flash-lite', 'gemini-2.5-pro'];
        $jawaban_final = null;
        $model_terpakai = null;

        $keys_shuffled = $this->api_keys;
        shuffle($keys_shuffled);

        foreach ($keys_shuffled as $api_key) {
            foreach ($models as $model) {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/" . $model . ":generateContent?key=" . $api_key;
                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL => $url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => json_encode($payload),
                    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                    CURLOPT_CONNECTTIMEOUT => 5,
                    CURLOPT_TIMEOUT => 45,
                    CURLOPT_SSL_VERIFYPEER => false,
                ]);
                $response = curl_exec($ch);
                $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                
                if ($http_code === 200 && $response) {
                    $result = json_decode($response, true);
                    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                        $jawaban_final = $result['candidates'][0]['content']['parts'][0]['text'];
                        $model_terpakai = $model;
                        break 2;
                    }
                }
            }
        }

        // ========================================================================
        // 🚀 TRANSMISI HASIL LUARAN KE CLIENT VIEW & AUDIT LOG INJECTION
        // ========================================================================
        if ($jawaban_final && strlen(trim($jawaban_final)) > 3) {
            file_put_contents($cache_file, json_encode(['reply' => $jawaban_final, 'time' => time()]));

            $device = 'Unknown Perangkat';
            if ($this->agent->is_mobile()) { $device = $this->agent->mobile() . " (Mobile)"; }
            elseif ($this->agent->is_browser()) { $device = $this->agent->platform() . " via " . $this->agent->browser() . " v" . $this->agent->version(); }

            $safe_log_id = $is_login ? $this->session->userdata('user_id') : NULL;

            $log_data = [
                'user_id'         => $safe_log_id,
                'user_ip'         => $user_ip,
                'pesan_mahasiswa' => $pesan_user,
                'respon_ai'       => $jawaban_final,
                'model_terpakai'  => $model_terpakai,
                'user_agent'      => $device,
                'lokasi_kota'     => $alamat_asli,      
                'koordinat'       => $koordinat_gps,    
            ];
            $this->db->insert('ai_chat_logs', $log_data);

            echo json_encode(['status' => 'success', 'reply' => $jawaban_final, 'model' => $model_terpakai]);
        } else {
            $emergency_reply = "Mohon maaf {$sapaan_branding}... 🙏 Koneksi menuju pangkalan data kecerdasan buatan kami sedang mengalami antrean yang cukup padat. Silakan ajukan kembali pertanyaan Anda beberapa saat lagi. Terima kasih.";
            
            $log_emergency = [
                'user_id'         => $this->session->userdata('user_id') ? $this->session->userdata('user_id') : NULL,
                'user_ip'         => $user_ip,
                'pesan_mahasiswa' => $pesan_user,
                'respon_ai'       => "[SISTEM AI PADAT]: " . $emergency_reply,
                'model_terpakai'  => 'failsafe_emergency',
                'user_agent'      => 'System Emergency Engine',
                'lokasi_kota'     => 'Local Server Network',
                'koordinat'       => '-7.2114,107.9009'
            ];
            $this->db->insert('ai_chat_logs', $log_emergency);

            echo json_encode(['status' => 'success', 'reply' => $emergency_reply, 'model' => 'failsafe_emergency']);
        }
    }

    // ========================================================================
    // 🌐 PRIVATE SUB-MODULE: RADAR PELACAK IP GEOLOCATION
    // ========================================================================
    private function tangkap_lokasi_ip($ip) {
        if ($ip === '::1' || $ip === '127.0.0.1') {
            $ambil_ip_asli = @file_get_contents('https://api.ipify.org');
            if ($ambil_ip_asli) {
                $ip = trim($ambil_ip_asli); 
            } else {
                return ['city' => 'Localhost Server', 'isp' => 'YuHaSa Loopback', 'loc' => '-7.2114,107.9009'];
            }
        }

        $url = "http://ip-api.com/json/" . $ip . "?fields=status,city,isp,lat,lon";
        $ch = curl_init();
        curl_setopt_array($ch, [CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 4, CURLOPT_SSL_VERIFYPEER => false]);
        $res = curl_exec($ch); curl_close($ch);
        $data = json_decode($res, true);

        if ($data && $data['status'] === 'success') {
            return [
                'city' => $data['city'],
                'isp'  => $data['isp'],
                'loc'  => $data['lat'] . "," . $data['lon']
            ];
        }
        return ['city' => 'Tidak Terlacak', 'isp' => 'Jaringan Publik', 'loc' => '0,0'];
    }

    private function check_rate_limit($ip) {
        $rate_file = APPPATH . 'cache/chatbot/rate_' . md5($ip) . '.json';
        $now = time();
        $window = 60;
        if (file_exists($rate_file)) {
            $data = json_decode(file_get_contents($rate_file), true);
            if ($data && ($now - $data['timestamp']) < $window) {
                if ($data['count'] >= 20) {
                    return false;
                }
                $data['count']++;
                file_put_contents($rate_file, json_encode($data));
                return true;
            }
        }
        file_put_contents($rate_file, json_encode(['timestamp' => $now, 'count' => 1]));
        return true;
    }

    // ========================================================================
    // 🔐 SECURE ADMIN FLUSH SYSTEM
    // ========================================================================
    public function clear_cache_user() {
        header('Content-Type: application/json; charset=utf-8');
        if ($this->session->userdata('role') != 'admin') { 
            echo json_encode(['status' => 'error', 'message' => '⛔ Akses ditolak!']); return; 
        }
        $cache_dir = APPPATH . 'cache/chatbot/';
        $success_count = 0;

        if (is_dir($cache_dir)) {
            $files = glob($cache_dir . '*.json');
            foreach ($files as $file) {
                if (strpos($file, 'rate_') !== false) { continue; }
                @unlink($file);
                $success_count++;
            }
            echo json_encode(['status' => 'success', 'message' => "Berhasil mengosongkan memori cache sebanyak {$success_count} berkas."]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Direktori memori cache tidak ditemukan.']);
        }
    }

    public function info_ukuran_cache() {
        header('Content-Type: application/json; charset=utf-8');
        $cache_dir = APPPATH . 'cache/chatbot/';
        $total_files = 0; $total_size = 0;

        if (is_dir($cache_dir)) {
            $files = glob($cache_dir . '*.json');
            foreach ($files as $file) {
                if (strpos($file, 'rate_') === false) {
                    $total_files++; $total_size += filesize($file);
                }
            }
        }

        if ($total_size >= 1048576) { $formatted_size = round($total_size / 1048576, 2) . ' MB'; }
        elseif ($total_size >= 1024) { $formatted_size = round($total_size / 1024, 2) . ' KB'; }
        else { $formatted_size = $total_size . ' Bytes'; }

        echo json_encode([
            'total_files' => $total_files,
            'total_size' => $formatted_size
        ]);
    }

    // ========================================================================
    // 🛰️ REVERSE GEOCODING MODULE (OFFICIAL LOCATIONIQ API JALUR AMAN)
    // ========================================================================
    private function reverse_geocode_locationiq($lat, $lng) {
        $url = "https://us1.locationiq.com/v1/reverse.php?key=" . $this->locationiq_token . "&lat={$lat}&lon={$lng}&format=json&accept-language=id&addressdetails=1";
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => false
        ]);
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpcode == 200 && $response) {
            $data = json_decode($response, true);
            if (!empty($data['address'])) {
                $addr = $data['address'];
                
                $jalan     = $addr['road'] ?? $addr['pedestrian'] ?? '';
                $nomor     = $addr['house_number'] ?? '';
                $desa      = $addr['village'] ?? $addr['suburb'] ?? $addr['neighbourhood'] ?? $addr['hamlet'] ?? '';
                $kecamatan = $addr['city_district'] ?? $addr['suburb'] ?? $addr['county'] ?? '';
                $kota      = $addr['city'] ?? $addr['town'] ?? $addr['municipality'] ?? '';
                
                $komponen = array_filter([$jalan . ' ' . $nomor, $desa, $kecamatan, $kota]);
                $alamat_lengkap = implode(', ', array_map('trim', $komponen));
                
                if (strlen($alamat_lengkap) < 10 && isset($data['display_name'])) {
                    $alamat_lengkap = $data['display_name']; 
                }
                return $alamat_lengkap;
            }
        }
        return "Lokasi tidak terdeteksi (koordinat: $lat, $lng)";
    }
}
?>