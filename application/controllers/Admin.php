<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $role = $this->session->userdata('role');
        if($role != 'admin' && $role != 'staff_dosen' && $role != 'staff_mhs') {
            redirect('dashboard'); 
        }
        $this->load->model('Pengajuan_model');
    }

    public function import_mahasiswa() {
        if (empty($_FILES['file_excel']['name'])) {
            $this->session->set_flashdata('notif_gagal', 'Pilih file Excel dulu woy!');
            redirect('admin/users');
        }

        $ext = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);
        if ($ext !== 'xlsx') {
            $this->session->set_flashdata('notif_gagal', 'Wajib file .xlsx bro!');
            redirect('admin/users');
        }

        require FCPATH . 'vendor/autoload.php';

        try {
            $file = $_FILES['file_excel']['tmp_name'];
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

            $data_to_insert = [];
            foreach ($sheet as $idx => $row) {
                if ($idx == 1) continue; 
                if (empty($row['A'])) continue; 

                $data_to_insert[] = [
                    'username' => htmlspecialchars(str_replace("'", "", $row['A'])), 
                    'nama_lengkap'  => htmlspecialchars($row['B']),
                    'prodi'         => htmlspecialchars($row['C']),
                    'semester'      => htmlspecialchars($row['D']),
                    'tempat_lahir'  => htmlspecialchars($row['E']),
                    'tanggal_lahir' => $this->parse_tgl_indo($row['F']),
                    'alamat'        => htmlspecialchars($row['G']),
                    'nama_ayah'     => htmlspecialchars($row['H']),
                    'nama_ibu'      => htmlspecialchars($row['I']),
                    'no_wa'         => $this->format_wa($row['J']),
                    'email'         => htmlspecialchars($row['K']),
                    'role'          => 'mahasiswa',
                    'password'      => password_hash('fmipa#2026', PASSWORD_DEFAULT)
                ];
            }
            
            if (!empty($data_to_insert)) {
                $this->db->insert_batch('users', $data_to_insert);
                $this->session->set_flashdata('notif_sukses', 'Alhamdulillah berhasil! ' . count($data_to_insert) . ' data mahasiswa masuk sistem.');
            } else {
                $this->session->set_flashdata('notif_gagal', 'Data di Excel kosong!');
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('notif_gagal', 'File rusak atau tidak bisa dibaca!');
        }
        
        redirect('admin/users');
    }

    private function parse_tgl_indo($tgl_str) {
        $bulan = [
            'Januari'=>'01', 'Februari'=>'02', 'Maret'=>'03', 'April'=>'04', 'Mei'=>'05', 'Juni'=>'06',
            'Juli'=>'07', 'Agustus'=>'08', 'September'=>'09', 'Oktober'=>'10', 'November'=>'11', 'Desember'=>'12'
        ];

        $parts = explode(' ', trim($tgl_str));
        if (count($parts) == 3) {
            $day = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
            $month = isset($bulan[$parts[1]]) ? $bulan[$parts[1]] : '01';
            $year = $parts[2];
            return "$year-$month-$day";
        }
        return date('Y-m-d');
    }

    private function format_wa($nomor) {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);
        if (substr($nomor, 0, 1) == '0') {
            return '62' . substr($nomor, 1);
        }
        if (substr($nomor, 0, 1) == '8') {
            return '62' . $nomor;
        }
        return $nomor;
    }

    public function index() {
        redirect('admin/pengajuan');
    }

    public function update_status($id) {
        $status = $this->input->post('status');
        $catatan = $this->input->post('catatan');
        $posisi_laci = $this->input->post('posisi_laci', TRUE);
        
        $pengajuan_lama = $this->db->get_where('pengajuan', ['id' => $id])->row_array();
        $nomor_surat = $pengajuan_lama['nomor_surat'];
        $kategori = $pengajuan_lama['kategori'];

        if ($status == 'selesai' && empty($nomor_surat)) {
            if ($kategori == 'cetak_mandiri') {
                $nomor_surat = 'KIOSK-ONLINE'; 
            } else {
                $nomor_surat = $this->generate_nomor_surat_terpadu();
            }
        }

        $update_data = [
            'status' => $status,
            'catatan' => $catatan,
            'nomor_surat' => $nomor_surat,
            'posisi_laci' => !empty($posisi_laci) ? $posisi_laci : 'Baki Antrean Kiosk',
            'diproses_oleh' => $this->session->userdata('nama_lengkap'),
            'tanggal_selesai' => ($status == 'selesai') ? date('Y-m-d H:i:s') : NULL 
        ];

        $this->db->where('id', $id)->update('pengajuan', $update_data);
       // 🚀 GANTI JALURNYA BIAR LANGSUNG NEMBAK LURUS KE VIEW TANPA TRANSIT:
$this->session->set_flashdata('notif_sukses', 'Pengajuan berhasil diupdate dan divalidasi!');
redirect('admin/pengajuan');
    }

    public function preview_surat($id) {
        $query_str = "SELECT p.*, u.nama_lengkap, u.username as npm, u.prodi 
                      FROM pengajuan p 
                      JOIN users u ON p.user_id = u.id 
                      WHERE p.id = ?";
        $data['surat'] = $this->db->query($query_str, array($id))->row_array();
        $this->load->view('template_surat_view', $data);
    }

    public function pengajuan() {
        $staff_role  = $this->session->userdata('role');
        $staff_prodi = $this->session->userdata('prodi');

        $this->db->select('pengajuan.*, users.nama_lengkap, users.username, users.prodi, users.tempat_lahir, users.tanggal_lahir, users.nama_ayah, users.nama_ibu, users.no_wa as no_wa_mhs, users.semester, users.role as user_role');
        $this->db->from('pengajuan');
        $this->db->join('users', 'users.id = pengajuan.user_id', 'left');

        if ($staff_role == 'staff_dosen') {
            $this->db->where('users.role', 'dosen');
        } elseif ($staff_role == 'staff_mhs') {
            $this->db->where('users.role', 'mahasiswa');
            
            if (!empty($staff_prodi) && !in_array(strtolower($staff_prodi), ['all', 'semua'])) {
                if (strpos(strtolower($staff_prodi), 's1') !== false) {
                    $this->db->group_start();
                    $this->db->like('users.prodi', 'S1');
                    $this->db->or_like('users.prodi', 'Kimia');
                    $this->db->or_like('users.prodi', 'Farmasi');
                    $this->db->group_end();
                } elseif (strpos(strtolower($staff_prodi), 'profesi') !== false || strpos(strtolower($staff_prodi), 'apoteker') !== false) {
                    $this->db->group_start();
                    $this->db->like('users.prodi', 'Profesi');
                    $this->db->or_like('users.prodi', 'Apoteker');
                    $this->db->group_end();
                } else {
                    $staff_prodi_clean = str_replace([' ', '-'], '', strtolower($staff_prodi));
                    $this->db->where("REPLACE(REPLACE(LOWER(users.prodi), ' ', ''), '-', '') =", $staff_prodi_clean);
                }
            }
        }

        $this->db->order_by('pengajuan.tanggal_pengajuan', 'DESC');
        $data['pengajuan'] = $this->db->get()->result_array();

        $this->db->select('*')->from('kategori_surat');
        if ($staff_role == 'staff_dosen') {
            $this->db->where('role_akses', 'dosen');
        } elseif ($staff_role == 'staff_mhs') {
            $this->db->where('role_akses', 'mahasiswa');
        }
        $this->db->or_where('role_akses', 'semua');
        $data['kategori_list'] = $this->db->get()->result_array();

        $setting_data = $this->db->get_where('setting_pelayanan', ['id' => 1])->row_array();
        if (!empty($setting_data['daftar_laci'])) {
            $data['laci_list'] = explode(',', $setting_data['daftar_laci']);
        } else {
            $data['laci_list'] = ['Laci Utama Meja A-1', 'Baki Antrean Kiosk Mandiri'];
        }

        $this->load->view('admin_pengajuan_view', $data);
    }

    public function hapus_pengajuan_permanen($id) {
        $pengajuan = $this->db->get_where('pengajuan', ['id' => $id])->row_array();
        if ($pengajuan) {
            if (!empty($pengajuan['file_dokumen'])) {
                @unlink('./assets/uploads/dokumen/' . $pengajuan['file_dokumen']);
            }
            if (!empty($pengajuan['file_hasil_final'])) {
                @unlink('./assets/uploads/dokumen/' . $pengajuan['file_hasil_final']);
            }
            if (!empty($pengajuan['file_template_custom'])) {
                @unlink('./assets/uploads/custom/' . $pengajuan['file_template_custom']);
            }
            if (!empty($pengajuan['foto_selfie'])) {
                @unlink('./assets/uploads/selfie/' . $pengajuan['foto_selfie']);
            }

            $this->db->where('id', $id)->delete('pengajuan');
            $this->session->set_flashdata('notif_sukses', 'Data pengajuan dan berkas fisiknya berhasil disapu bersih!');
        } else {
            $this->session->set_flashdata('notif_gagal', 'Data ajuan gagal ditemukan.');
        }
        redirect('admin/pengajuan');
    }

    public function cek_pengajuan_baru() {
        $staff_role  = $this->session->userdata('role');
        $staff_prodi = $this->session->userdata('prodi');

        $this->db->from('pengajuan');
        $this->db->join('users', 'users.id = pengajuan.user_id', 'left');
        $this->db->where('pengajuan.status', 'menunggu');

        if ($staff_role == 'staff_dosen') {
            $this->db->where('users.role', 'dosen');
        } elseif ($staff_role == 'staff_mhs') {
            $this->db->where('users.role', 'mahasiswa');
            if (!empty($staff_prodi) && !in_array(strtolower($staff_prodi), ['all', 'semua'])) {
                if (strpos(strtolower($staff_prodi), 's1') !== false) {
                    $this->db->group_start();
                    $this->db->like('users.prodi', 'S1');
                    $this->db->or_like('users.prodi', 'Kimia');
                    $this->db->or_like('users.prodi', 'Farmasi');
                    $this->db->group_end();
                } elseif (strpos(strtolower($staff_prodi), 'profesi') !== false || strpos(strtolower($staff_prodi), 'apoteker') !== false) {
                    $this->db->group_start();
                    $this->db->like('users.prodi', 'Profesi');
                    $this->db->or_like('users.prodi', 'Apoteker');
                    $this->db->group_end();
                }
            }
        }
        echo $this->db->count_all_results();
    }

    public function agenda_arsip_office() {
        $row = $this->db->select_max('id')->get('pengajuan')->row_array();
        echo $row['id'] ?? 0;
    }

    public function export_excel() {
        $role = $this->session->userdata('role');
        $pengajuan = $this->Pengajuan_model->get_pengajuan($role);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'UNIVERSITAS GARUT');
        $sheet->setCellValue('A2', 'FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM');
        $sheet->setCellValue('A3', 'Laporan Rekapitulasi Pelayanan Surat');
        $sheet->getStyle('A1:A3')->getFont()->setBold(true)->setSize(14);

        $sheet->setCellValue('A5', 'No')->setCellValue('B5', 'Nomor Surat')->setCellValue('C5', 'Nama Pengaju')->setCellValue('D5', 'Kategori Surat')->setCellValue('E5', 'Tanggal Pengajuan')->setCellValue('F5', 'Status');
        $sheet->getStyle('A5:F5')->getFont()->setBold(true);
        $sheet->getStyle('A5:F5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF0D6EFD');
        $sheet->getStyle('A5:F5')->getFont()->getColor()->setARGB('FFFFFFFF');

        $row = 6; $no = 1;
        foreach ($pengajuan as $p) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $p['nomor_surat']);
            $sheet->setCellValue('C' . $row, $p['nama_lengkap']);
            $sheet->setCellValue('D' . $row, ucwords($p['kategori']));
            $sheet->setCellValue('E' . $row, $p['tanggal_pengajuan']);
            $sheet->setCellValue('F' . $row, ucfirst($p['status']));
            $row++;
        }

        $sheet->setCellValue('A' . ($row + 2), 'Dokumen ini diunduh otomatis dari sistem | Cetak: ' . date('d F Y, H:i:s') . ' WIB');
        $sheet->getStyle('A' . ($row + 2))->getFont()->setItalic(true);

        foreach (range('A', 'F') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

        $nama_file_excel = 'Lap_SIPESAT-FMIPA_' . date('d-m-Y') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nama_file_excel . '"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
    }

    public function export_pdf() {
        $role = $this->session->userdata('role');
        $data['pengajuan'] = $this->Pengajuan_model->get_pengajuan($role);

        $mpdf = new \Mpdf\Mpdf(['orientation' => 'L', 'format' => 'A4', 'margin_top' => 45]);
        $mpdf->SetWatermarkText('FMIPA UNIGA', 0.08);
        $mpdf->showWatermarkText = true;

        $header = '
        <div style="text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px;">
            <h3 style="margin: 0;">UNIVERSITAS GARUT</h3>
            <h2 style="margin: 0; color: #000;">FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</h2>
            <p style="margin: 0; font-size: 10pt;">Jl. Jati No. 42B Tarogong Kaler, Garut 53152</p>
        </div>';
        $mpdf->SetHTMLHeader($header);

        $footer = '
        <table width="100%" style="font-size: 8pt; font-style: italic; border-top: 1px solid #000; padding-top: 5px;">
            <tr>
                <td>Dokumen diunduh otomatis dari SIPESAT | Cetak: '.date('d F Y, H:i:s').' WIB</td>
                <td style="text-align: right;">Halaman {PAGENO} dari {nbpg}</td>
            </tr>
        </table>';
        $mpdf->SetHTMLFooter($footer);

        $html = $this->load->view('laporan_pdf_view', $data, TRUE);
        $mpdf->WriteHTML($html);
        
        $nama_file = 'Lap_SIPESAT-FMIPA_' . date('d-m-Y') . '.pdf';
        $mpdf->Output($nama_file, \Mpdf\Output\Destination::INLINE);
    }

    public function users() {
        $staff_role  = $this->session->userdata('role');
        $staff_prodi = $this->session->userdata('prodi');

        $this->db->select('*');
        if ($staff_role == 'staff_dosen') {
            $this->db->where('role', 'dosen');
        } elseif ($staff_role == 'staff_mhs') {
            $this->db->where('role', 'mahasiswa');
            if (!empty($staff_prodi) && !in_array(strtolower($staff_prodi), ['all', 'semua'])) {
                if (strpos(strtolower($staff_prodi), 's1') !== false) {
                    $this->db->like('prodi', 'S1');
                } elseif (strpos(strtolower($staff_prodi), 'profesi') !== false || strpos(strtolower($staff_prodi), 'apoteker') !== false) {
                    $this->db->like('prodi', 'Profesi');
                } else {
                    $this->db->where('prodi', $staff_prodi);
                }
            }
        }

        $this->db->order_by('id', 'DESC');
        // 🚀 FIX: Langsung panggil nama tabel di dalam method get() tanpa deklarasi ->from() sebelumnya
        $data['users'] = $this->db->get('users')->result_array(); 
        $this->load->view('admin_users_view', $data);
    }

    public function reset_password($id) {
        $password_hash = password_hash('fmipa#2026', PASSWORD_DEFAULT);
        $this->db->where('id', $id)->update('users', ['password' => $password_hash]);
        $this->session->set_flashdata('notif_sukses', 'Password user berhasil direset menjadi: <b>fmipa#2026</b>');
        redirect('admin/users');
    }

    public function update_user() {
        $id = $this->input->post('id');
        $data_update = [
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'username'     => $this->input->post('username'),
            'email'        => $this->input->post('email'),
            'role'         => $this->input->post('role'),
            'prodi'        => $this->input->post('prodi'),
            'semester'     => $this->input->post('semester')
        ];
        $this->db->where('id', $id)->update('users', $data_update);
        $this->session->set_flashdata('notif_sukses', 'Data akun berhasil diperbarui!');
        redirect('admin/users');
    }

    public function tambah_user() {
        $data_insert = [
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'username'     => $this->input->post('username'),
            'password'     => password_hash('fmipa#2026', PASSWORD_DEFAULT),
            'email'        => $this->input->post('email'),
            'role'         => $this->input->post('role'),
            'prodi'        => $this->input->post('prodi'),
            'semester'     => $this->input->post('semester')
        ];
        $this->db->insert('users', $data_insert);
        $this->session->set_flashdata('notif_sukses', 'Akun baru berhasil ditambahkan!');
        redirect('admin/users');
    }

    public function template() {
        $data['templates'] = $this->db->get('template_surat')->result_array();
        $data['kategori_surat'] = $this->db->get('kategori_surat')->result_array();
        $this->load->view('admin_template_view', $data);
    }

    public function simpan_layanan_surat_baru() {
        if ($this->session->userdata('role') != 'admin') { redirect('auth'); return; }

        $nama_kategori = trim($this->input->post('nama_kategori', TRUE));
        $kode_kategori = trim($this->input->post('kode_kategori', TRUE));
        $role_akses    = $this->input->post('role_akses', TRUE);
        $id_pimpinan   = $this->input->post('id_pimpinan', TRUE);
        $custom_fields = trim($this->input->post('custom_fields', TRUE));

        if (empty($nama_kategori) || empty($kode_kategori) || empty($id_pimpinan)) {
            $this->session->set_flashdata('notif_gagal', 'Gagal memproses! Spesifikasi aturan wajib diisi.');
            redirect('admin/template'); return;
        }

        $cek_kategori = $this->db->get_where('kategori_surat', ['kode_kategori' => $kode_kategori])->row_array();
        if ($cek_kategori) {
            $this->session->set_flashdata('notif_gagal', 'Gagal! Kode token ['.$kode_kategori.'] sudah terdaftar.');
            redirect('admin/template'); return;
        }

        if (empty($_FILES['file_template']['name'])) {
            $this->session->set_flashdata('notif_gagal', 'Gagal! Berkas fisik template .docx wajib dilampirkan.');
            redirect('admin/template'); return;
        }

        $config['upload_path']   = './assets/uploads/dokumen/';
        $config['allowed_types'] = 'docx|doc';
        $config['max_size']      = 5120;
        $config['encrypt_name']  = TRUE; 
        
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_template')) {
            $this->session->set_flashdata('notif_gagal', $this->upload->display_errors('', ''));
            redirect('admin/template'); return;
        }

        $file_name_encrypted = $this->upload->data('file_name');

        $data_kategori = [
            'nama_kategori' => $nama_kategori,
            'kode_kategori' => $kode_kategori,
            'role_akses'    => $role_akses,
            'id_pimpinan'   => $id_pimpinan,
            'form_fields'   => $custom_fields
        ];
        $this->db->insert('kategori_surat', $data_kategori);

        $data_template = [
            'nama_template' => 'Master Template ' . $nama_kategori,
            'kategori'      => $kode_kategori,
            'file_template' => $file_name_encrypted
        ];
        $this->db->insert('template_surat', $data_template);

        $this->session->set_flashdata('notif_sukses', 'Layanan Surat ['.$nama_kategori.'] Berhasil Diaktifkan!');
        redirect('admin/template');
    }

    public function hapus_template_terpadu($id) {
        if ($this->session->userdata('role') != 'admin') { redirect('auth'); return; }

        $template = $this->db->get_where('template_surat', ['id' => $id])->row_array();
        if ($template) {
            $path_file = './assets/uploads/dokumen/' . $template['file_template'];
            if (file_exists($path_file)) { unlink($path_file); }

            $this->db->where('kode_kategori', $template['kategori'])->delete('kategori_surat');
            $this->db->where('id', $id)->delete('template_surat');

            $this->session->set_flashdata('notif_sukses', 'Layanan Surat dan Master Template berhasil dihapus!');
        } else {
            $this->session->set_flashdata('notif_gagal', 'Data layanan tidak ditemukan.');
        }
        redirect('admin/template');
    }

    public function cetak_surat_otomatis($id_pengajuan) {
        $this->db->select('pengajuan.*, users.nama_lengkap, users.username, users.prodi, users.tempat_lahir, users.tanggal_lahir, users.nama_ayah, users.nama_ibu');
        $this->db->from('pengajuan')->join('users', 'users.id = pengajuan.user_id', 'left')->where('pengajuan.id', $id_pengajuan);
        $pengajuan = $this->db->get()->row_array();
        
        if(!$pengajuan) {
            $this->session->set_flashdata('notif_gagal', 'Data pengajuan tidak ditemukan!');
            redirect('admin/pengajuan');
        }

        if (strtolower($pengajuan['kategori']) == 'custom') {
            if (empty($pengajuan['file_template_custom'])) {
                $this->session->set_flashdata('notif_gagal', 'Gagal cetak! File Custom kosong.');
                redirect('admin/pengajuan');
            }
            $path_template = FCPATH . 'assets/uploads/custom/' . $pengajuan['file_template_custom'];
        } else {
            $this->db->where('LOWER(kategori)', strtolower($pengajuan['kategori']));
            $template = $this->db->get('template_surat')->row_array();
            if(!$template) {
                $this->session->set_flashdata('notif_gagal', 'Template surat belum di-upload!');
                redirect('admin/pengajuan');
            }
            $path_template = FCPATH . 'assets/uploads/dokumen/' . $template['file_template'];
        }

        try {
            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($path_template);
        } catch (\Exception $e) {
            $this->session->set_flashdata('notif_gagal', 'File template rusak.');
            redirect('admin/pengajuan');
        }

        $bulan_indo = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
        $tanggal_indo = date('d') . ' ' . $bulan_indo[date('m')] . ' ' . date('Y');

        $ttl_db = (!empty($pengajuan['tempat_lahir']) && !empty($pengajuan['tanggal_lahir'])) ? $pengajuan['tempat_lahir'] . ', ' . date('d F Y', strtotime($pengajuan['tanggal_lahir'])) : '-';
        $nama_ortu_db = !empty($pengajuan['nama_ayah']) ? $pengajuan['nama_ayah'] : (!empty($pengajuan['nama_ibu']) ? $pengajuan['nama_ibu'] : '-');
        $nomor_final = $this->input->post('nomor_surat') ? $this->input->post('nomor_surat') : (!empty($pengajuan['nomor_surat']) ? $pengajuan['nomor_surat'] : $this->generate_nomor_surat_terpadu());

        $data_replace = [
            'nomor_surat'    => $nomor_final,
            'nama_lengkap'   => $this->input->post('nama_lengkap') ?: $pengajuan['nama_lengkap'],
            'npm'            => $this->input->post('npm') ?: $pengajuan['username'],
            'ttl'            => $this->input->post('ttl') ?: $ttl_db,
            'semester'       => $this->input->post('semester') ?: '-',
            'prodi'          => $this->input->post('prodi') ?: $pengajuan['prodi'],
            'tahun_akademik' => $this->input->post('tahun_akademik') ?: '2025 / 2026',
            'nama_ortu'      => $this->input->post('nama_ortu') ?: $nama_ortu_db,
            'nip_ortu'       => $this->input->post('nip_ortu') ?: '-',
            'pangkat_ortu'   => $this->input->post('pangkat_ortu') ?: '-',
            'instansi_ortu'  => $this->input->post('instansi_ortu') ?: '-',
            'tanggal_cetak'  => $tanggal_indo
        ];

        if(!empty($pengajuan['keterangan']) && strpos($pengajuan['keterangan'], ':') !== false) {
            $custom_data_pairs = explode('|', $pengajuan['keterangan']);
            foreach($custom_data_pairs as $pair) {
                $sub_pecah = explode(':', $pair, 2);
                if(count($sub_pecah) == 2) {
                    $clean_key = str_replace(' ', '_', strtolower(trim($sub_pecah[0])));
                    $data_replace[$clean_key] = trim($sub_pecah[1]);
                }
            }
        }

        foreach ($data_replace as $key => $value) {
            try { $templateProcessor->setValue($key, $value); } catch (\Exception $e) { continue; }
        }

        if (in_array('qr_ttd', $templateProcessor->getVariables())) {
            if ($pengajuan['status'] == 'selesai') {
                $link_validasi = base_url('validasi/surat/' . md5($pengajuan['id']));
                $options = new \chillerlan\QRCode\QROptions(['outputType' => \chillerlan\QRCode\QRCode::OUTPUT_IMAGE_PNG, 'scale' => 5]);
                $qr = new \chillerlan\QRCode\QRCode($options);
                $temp_qr_path = FCPATH . 'assets/uploads/dokumen/temp_qr_'.$pengajuan['id'].'.png';
                $qr->render($link_validasi, $temp_qr_path);
                $templateProcessor->setImageValue('qr_ttd', ['path' => $temp_qr_path, 'width' => 100, 'height' => 100, 'ratio' => false]);
                if(file_exists($temp_qr_path)) unlink($temp_qr_path);
            } else {
                $templateProcessor->setValue('qr_ttd', " [ MENUNGGU ACC DEKAN ] ");
            }
        }

        $pecah_nomor = explode('/', $nomor_final);
        $no_awal = isset($pecah_nomor[0]) ? $pecah_nomor[0] : '000';
        $nama_file_dasar = str_replace(' ', '_', 'ST_F.MIPA_D_' . $no_awal . '_' . $pengajuan['nama_lengkap']);
        
        $temp_docx_path = FCPATH . 'assets/uploads/dokumen/temp_'.$pengajuan['id'].'.docx';
        $templateProcessor->saveAs($temp_docx_path);

        $convertapi_token = 'wJCnY89xyoBG46fPyo2FD5YB28dp8oQn'; 
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://v2.convertapi.com/convert/docx/to/pdf',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array('File' => new \CURLFile($temp_docx_path), 'StoreFile' => 'false'),
            CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $convertapi_token),
            CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $hasil_api = json_decode($response, true);

        if (!$err && isset($hasil_api['Files'][0]['FileData'])) {
            $pdf_binary = base64_decode($hasil_api['Files'][0]['FileData']);
            $path_simpan_pdf = FCPATH . 'assets/uploads/dokumen/' . $nama_file_dasar . '.pdf';
            file_put_contents($path_simpan_pdf, $pdf_binary);

            $this->db->where('id', $id_pengajuan)->update('pengajuan', ['file_hasil_final' => $nama_file_dasar . '.pdf', 'nomor_surat' => $nomor_final]);
            if(file_exists($temp_docx_path)) { unlink($temp_docx_path); }

            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="'.$nama_file_dasar.'.pdf"');
            echo $pdf_binary;
            exit;
        } else {
            header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
            header('Content-Disposition: attachment; filename="'.$nama_file_dasar.'.docx"');
            readfile($temp_docx_path);
            if(file_exists($temp_docx_path)) { unlink($temp_docx_path); } 
            exit;
        }
    }

    public function kirim_dokumen_wa() {
        $id_pengajuan = $this->input->post('id_pengajuan');
        $no_wa = $this->format_wa($this->input->post('no_wa'));
        $nama_mahasiswa = $this->input->post('nama_mahasiswa');
        $pengajuan = $this->db->get_where('pengajuan', ['id' => $id_pengajuan])->row_array();

        if (empty($pengajuan['file_hasil_final'])) {
            echo json_encode(['status' => 'error', 'message' => 'Anda harus melakukan "Generate PDF" terlebih dahulu!']);
            return;
        }

        $path_file = FCPATH . 'assets/uploads/dokumen/' . $pengajuan['file_hasil_final'];
        if (!file_exists($path_file)) {
            echo json_encode(['status' => 'error', 'message' => 'File fisik PDF tidak ditemukan di server.']);
            return;
        }

        $pesan = "🎓 *SIPESAT FMIPA UNIGA* 🎓\n-----------------------------\n\nHalo *{$nama_mahasiswa}*,\n\nSurat pengajuan Anda telah selesai divalidasi.\n\n📄 *Status:* Selesai\n✅ *Validasi:* Terverifikasi\n\nSilakan unduh dokumen pada lampiran.\n\n_Pesan otomatis SIPESAT FMIPA_";
        $token = '4FJc5mPH4ssJD5JrEsU9'; 
        
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api.fonnte.com/send',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array('target' => $no_wa, 'message' => $pesan, 'file' => new \CURLFile($path_file), 'countryCode' => '62'),
          CURLOPT_HTTPHEADER => array('Authorization: ' . $token),
          CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            echo json_encode(['status' => 'error', 'message' => 'Error API Fonnte: ' . $err]);
        } else {
            $this->db->where('id', $id_pengajuan)->update('pengajuan', ['wa_terkirim' => 1]);
            echo json_encode(['status' => 'success', 'message' => 'File PDF berhasil ditembak ke WhatsApp!']);
        }
    }

    public function laporan_akreditasi() {
        $data['status_chart'] = $this->db->select('status, count(*) as total')->group_by('status')->get('pengajuan')->result_array();
        $data['trend_bulanan'] = $this->db->query("SELECT DATE_FORMAT(tanggal_pengajuan, '%M') as bulan, COUNT(*) as total FROM pengajuan GROUP BY MONTH(tanggal_pengajuan) ORDER BY MONTH(tanggal_pengajuan) ASC LIMIT 6")->result_array();
        $data['performa_staf'] = $this->db->select('diproses_oleh, count(*) as total')->where('status', 'selesai')->where('diproses_oleh !=', '')->where('diproses_oleh IS NOT NULL', null, false)->group_by('diproses_oleh')->order_by('total', 'DESC')->limit(5)->get('pengajuan')->result_array();
        $query_lead = $this->db->query("SELECT AVG(DATEDIFF(tanggal_selesai, tanggal_pengajuan)) as rata FROM pengajuan WHERE status = 'selesai' AND tanggal_selesai IS NOT NULL")->row();
        $data['avg_lead_time'] = ($query_lead && $query_lead->rata > 0) ? $query_lead->rata : 0;
        $data['statistik_kategori'] = $this->db->select('kategori, count(*) as total')->group_by('kategori')->get('pengajuan')->result_array();
        $data['pengajuan_terbaru'] = $this->db->select('pengajuan.*, users.nama_lengkap')->from('pengajuan')->join('users', 'users.id = pengajuan.user_id', 'left')->order_by('pengajuan.tanggal_pengajuan', 'DESC')->limit(100)->get()->result_array();
        $data['total_surat'] = $this->db->count_all_results('pengajuan');
        $this->load->view('admin_laporan_akreditasi_view', $data);
    }

    public function cetak_laporan_akreditasi() {
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');

        $this->db->select('pengajuan.*, users.nama_lengkap')->from('pengajuan')->join('users', 'users.id = pengajuan.user_id', 'left');
        $this->db->where('DATE(pengajuan.tanggal_pengajuan) >=', $tgl_awal)->where('DATE(pengajuan.tanggal_pengajuan) <=', $tgl_akhir);
        $data['rekap'] = $this->db->get()->result_array();
        $data['tgl_awal'] = $tgl_awal; $data['tgl_akhir'] = $tgl_akhir;

        $html = $this->load->view('laporan_akreditasi_pdf', $data, TRUE);
        $mpdf = new \Mpdf\Mpdf(['orientation' => 'L', 'format' => 'A4', 'margin_top' => 10, 'margin_left' => 10, 'margin_right' => 10, 'margin_bottom' => 15]);
        $mpdf->SetWatermarkImage(FCPATH . 'assets/img/fmipa.png', 0.08, [100, 100], 'P');
        $mpdf->showWatermarkImage = true;

        $footer = '<table width="100%" style="font-size: 8pt; font-style: italic; border-top: 1px solid #777; padding-top: 5px;"><tr><td>SIPESAT FMIPA UNIGA | Cetak: '.date('d-m-Y H:i:s').'</td><td style="text-align: right;">Halaman {PAGENO} dari {nbpg}</td></tr></table>';
        $mpdf->SetHTMLFooter($footer);
        $mpdf->WriteHTML($html);
        $mpdf->Output('Laporan_Akreditasi_SIPESAT_' . date('d-m-Y_H-i') . '.pdf', \Mpdf\Output\Destination::INLINE);
    }

    public function setting_pengesahan() {
        $data['pimpinan'] = $this->db->get('master_pimpinan')->result_array();
        $this->load->view('admin_setting_pengesahan_view', $data);
    }

    public function update_pimpinan() {
        $id = $this->input->post('id');
        $no_wa = $this->format_wa($this->input->post('no_wa')); 
        $this->db->where('id', $id)->update('master_pimpinan', ['nama_pejabat' => $this->input->post('nama_pejabat'), 'no_wa' => $no_wa]);
        $this->session->set_flashdata('notif_sukses', 'Data Pejabat Pengesah berhasil diperbarui!');
        redirect('admin/setting_pengesahan');
    }

    public function setting_pelayanan() {
        if ($this->session->userdata('role') != 'admin') {
            $this->session->set_flashdata('notif_gagal', '⛔ Akses Ditutup.');
            redirect('admin/pengajuan'); return;
        }
        $data['setting'] = $this->db->get('setting_pelayanan')->row_array();
        $this->load->view('admin_setting_pelayanan_view', $data);
    }

    public function update_pelayanan() {
        if ($this->session->userdata('role') != 'admin') { redirect('admin/pengajuan'); return; }
        
        $hari_input = $this->input->post('hari_buka');
        $hari_buka_str = !empty($hari_input) ? implode(',', $hari_input) : '';
        $daftar_laci_input = trim($this->input->post('daftar_laci', TRUE));

        $data_update = [
            'jam_buka'    => $this->input->post('jam_buka'), 
            'jam_tutup'   => $this->input->post('jam_tutup'), 
            'hari_buka'   => $hari_buka_str, 
            'pesan_tutup' => $this->input->post('pesan_tutup'),
            'daftar_laci' => $daftar_laci_input 
        ];
        
        $this->db->where('id', 1)->update('setting_pelayanan', $data_update);
        $this->session->set_flashdata('notif_sukses', 'Setting Jam Operasional & Daftar Laci diperbarui!');
        redirect('admin/setting_pelayanan');
    }

    public function e_office() {
        $this->db->select('e_office.*, users.nama_lengkap as nama_admin')->from('e_office')->join('users', 'users.id = e_office.dibuat_oleh', 'left');
        $data['surat_keluar'] = $this->db->where('kategori_arsip', 'Surat Keluar')->order_by('e_office.created_at', 'DESC')->get()->result_array();
        
        $this->db->select('e_office.*, users.nama_lengkap as nama_admin')->from('e_office')->join('users', 'users.id = e_office.dibuat_oleh', 'left');
        $data['surat_masuk'] = $this->db->where('kategori_arsip', 'Surat Masuk')->order_by('e_office.created_at', 'DESC')->get()->result_array();
        
        $data['auto_nomor'] = $this->generate_nomor_surat_terpadu();
        $this->load->view('admin_eoffice_view', $data);
    }

    public function cetak_eoffice($id) {
        $data['surat'] = $this->db->get_where('e_office', ['id' => $id])->row_array();
        if(!$data['surat'] || $data['surat']['kategori_arsip'] != 'Surat Keluar'){
            $this->session->set_flashdata('notif_gagal', 'Dokumen tidak ditemukan!');
            redirect('admin/e_office'); return;
        }

        $secret_salt_key = "FMIPA_UNIGA_SECURE_SALT_2026"; 
        $raw_string = $data['surat']['nomor_surat'] . $data['surat']['perihal'] . $data['surat']['tanggal_surat'] . $secret_salt_key;
        $data['digital_hash_seal'] = hash('sha256', $raw_string);

        $mpdf = new \Mpdf\Mpdf(['orientation' => 'P', 'format' => 'Legal', 'margin_top' => 70, 'margin_left' => 25, 'margin_right' => 25, 'margin_bottom' => 20]);
        $mpdf->SetWatermarkImage(FCPATH . 'assets/img/fmipa.png', 0.05, [100, 100], 'P');
        $mpdf->showWatermarkImage = true;
        $mpdf->SetHTMLHeader('<img src="'.base_url('assets/img/kop_fmipa.png').'" width="100%">');

        $footer = '<table width="100%" style="font-size: 9pt; color: #555;"><tr><td><em>Dicetak dari SIPESAT FMIPA</em></td><td style="text-align: right;">Halaman {PAGENO} dari {nbpg}</td></tr></table>';
        $mpdf->SetHTMLFooter($footer);

        $html = $this->load->view('cetak_eoffice_pdf', $data, TRUE);
        $mpdf->WriteHTML($html);
        $mpdf->Output(str_replace(['/', '\\', ' '], '_', $data['surat']['nomor_surat']) . '.pdf', \Mpdf\Output\Destination::INLINE);
    }

    public function simpan_surat_keluar() {
        $data = ['kategori_arsip' => 'Surat Keluar', 'nomor_surat' => $this->input->post('nomor_surat'), 'jenis_surat' => $this->input->post('jenis_surat'), 'perihal' => $this->input->post('perihal'), 'asal_tujuan' => $this->input->post('asal_tujuan'), 'isi_surat' => $this->input->post('isi_surat'), 'tanggal_surat' => $this->input->post('tanggal_surat'), 'dibuat_oleh' => $this->session->userdata('user_id')];
        $this->db->insert('e_office', $data);
        $this->session->set_flashdata('notif_sukses', 'Surat Keluar Berhasil Diterbitkan!');
        redirect('admin/e_office');
    }

    public function simpan_surat_masuk() {
        $file_name = '';
        if (!empty($_FILES['file_lampiran']['name'])) {
            $config['upload_path']   = './assets/uploads/arsip/';
            $config['allowed_types'] = 'pdf|jpg|jpeg|png';
            $config['max_size']      = 5120;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_lampiran')) {
                $file_name = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('notif_gagal', $this->upload->display_errors('',''));
                redirect('admin/e_office'); return;
            }
        }

        $data = ['kategori_arsip' => 'Surat Masuk', 'nomor_surat' => $this->input->post('nomor_surat'), 'jenis_surat' => $this->input->post('jenis_surat'), 'perihal' => $this->input->post('perihal'), 'asal_tujuan' => $this->input->post('asal_tujuan'), 'tanggal_surat' => $this->input->post('tanggal_surat'), 'file_lampiran' => $file_name, 'dibuat_oleh' => $this->session->userdata('user_id')];
        $this->db->insert('e_office', $data);
        $this->session->set_flashdata('notif_sukses', 'Arsip Surat Masuk Berhasil Disimpan!');
        redirect('admin/e_office');
    }

    private function generate_nomor_surat_terpadu() {
        $bulan_romawi = [1=>'I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
        $romawi = $bulan_romawi[date('n')]; $tahun = date('Y');

        $q_pengajuan = $this->db->query("SELECT MAX(CAST(SUBSTRING_INDEX(nomor_surat, '/', 1) AS UNSIGNED)) as max_no FROM pengajuan WHERE nomor_surat LIKE '%/$tahun'")->row_array();
        $max_pengajuan = $q_pengajuan['max_no'] ?? 0;

        $q_eoffice = $this->db->query("SELECT MAX(CAST(SUBSTRING_INDEX(nomor_surat, '/', 1) AS UNSIGNED)) as max_no FROM e_office WHERE nomor_surat LIKE '%/$tahun'")->row_array();
        $max_eoffice = $q_eoffice['max_no'] ?? 0;

        $max_absolute = max($max_pengajuan, $max_eoffice);
        $new_no = str_pad(($max_absolute + 1), 3, '0', STR_PAD_LEFT);
        return "$new_no-D/F.MIPA-UNIGA/$romawi/$tahun";
    }

    public function ai_knowledge() {
        if ($this->session->userdata('role') != 'admin') { redirect('auth'); }
        $data['knowledge'] = $this->db->order_by('id', 'DESC')->get('ai_knowledge')->result_array();

        $this->db->select('ai_chat_logs.*, users.nama_lengkap, users.username as npm, users.role');
        $this->db->from('ai_chat_logs');
        $this->db->join('users', 'users.id = ai_chat_logs.user_id', 'left');
        $this->db->order_by('ai_chat_logs.waktu_chat', 'DESC');
        $this->db->limit(500); 
        $data['chat_logs'] = $this->db->get()->result_array();

        $this->load->view('ai_knowledge_view', $data);
    }

    public function simpan_ai() {
        $informasi = $this->input->post('informasi', TRUE);
        if (strlen($informasi) > 65000) {
            $this->session->set_flashdata('notif_error', 'Teks terlalu panjang!');
            redirect('admin/ai_knowledge'); return;
        }
        $this->db->insert('ai_knowledge', ['topik' => $this->input->post('topik', TRUE), 'informasi' => $informasi, 'status' => $this->input->post('status', TRUE)]);
        $this->session->set_flashdata('notif_sukses', 'Sistem berhasil menyerap informasi!');
        redirect('admin/ai_knowledge');
    }

    public function update_ai() {
        $informasi = $this->input->post('informasi', TRUE);
        if (strlen($informasi) > 65000) {
            $this->session->set_flashdata('notif_error', 'Teks terlalu panjang!');
            redirect('admin/ai_knowledge'); return;
        }
        $this->db->where('id', $this->input->post('id', TRUE))->update('ai_knowledge', ['topik' => $this->input->post('topik', TRUE), 'informasi' => $informasi, 'status' => $this->input->post('status', TRUE)]);
        $this->session->set_flashdata('notif_sukses', 'Memori AI diperbarui!');
        redirect('admin/ai_knowledge');
    }

    public function hapus_ai($id) {
        $this->db->where('id', $id)->delete('ai_knowledge');
        $this->session->set_flashdata('notif_sukses', 'Informasi terhapus!');
        redirect('admin/ai_knowledge');
    }

    public function cetak_rekap_ai() {
        if ($this->session->userdata('role') != 'admin') { redirect('admin/ai_knowledge'); return; }
        $knowledge_data = $this->db->order_by('topik', 'ASC')->get_where('ai_knowledge', ['status' => 'Aktif'])->result_array();

        $mpdf = new \Mpdf\Mpdf(['orientation' => 'P', 'format' => 'A4', 'margin_top' => 15, 'margin_left' => 20, 'margin_right' => 20, 'margin_bottom' => 20]);
        $mpdf->SetWatermarkImage(FCPATH . 'assets/img/fmipa.png', 0.08, [95, 95], 'P');
        $mpdf->showWatermarkImage = true;
        $mpdf->SetHTMLFooter('<table width="100%" style="font-size: 8pt; color: #64748b;"><tr><td>Arsip RAG SMART MIPA AI | '.date('d-m-Y').'</td><td align="right">{PAGENO}/{nbpg}</td></tr></table>');

        $html = '<div style="font-family: sans-serif;"><table width="100%" style="border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 25px;"><tr><td width="15%"><img src="' . FCPATH . 'assets/img/fmipa.png" style="width: 75px;"></td><td width="85%" align="center" style="padding-right: 60px;"><h4 style="margin: 0;">UNIVERSITAS GARUT</h4><h2 style="margin: 4px 0; color: #1e3a8a;">FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</h2></td></tr></table><div style="text-align: center; margin-bottom: 25px;"><h3>Laporan Basis Pengetahuan AI</h3></div>';
        if (empty($knowledge_data)) {
            $html .= '<p style="text-align:center;">Memori AI Kosong.</p>';
        } else {
            $html .= '<table width="100%" border="1" style="border-collapse: collapse; font-size: 10pt;"><tr style="background-color: #1e3a8a; color: white;"><th width="6%">No</th><th width="28%">Topik</th><th width="66%">Informasi Faktual</th></tr>';
            $no = 1;
            foreach ($knowledge_data as $row) {
                $bg = ($no % 2 == 0) ? '#f8fafc' : '#ffffff';
                $html .= '<tr style="background-color:'.$bg.';"><td align="center">'.$no++.'</td><td>'.htmlspecialchars(trim($row['topik'])).'</td><td style="text-align: justify; white-space: pre-line;">'.htmlspecialchars($row['informasi']).'</td></tr>';
            }
            $html .= '</table>';
        }
        $html .= '</div>';
        $mpdf->WriteHTML($html);
        $mpdf->Output('Rekap_Memori_SMART_MIPA_AI.pdf', \Mpdf\Output\Destination::INLINE);
    }
}