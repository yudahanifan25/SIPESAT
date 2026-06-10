<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ocr extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function scan_dokumen()
    {
        header('Content-Type: application/json; charset=utf-8');

        // Cek apakah ada file yang diupload
        if (!isset($_FILES['foto_ktm']) || $_FILES['foto_ktm']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['status' => 'error', 'pesan' => 'Upload gambar gagal atau kosong.']);
            return;
        }

        $file_tmp = $_FILES['foto_ktm']['tmp_name'];
        $mime_type = mime_content_type($file_tmp);
        
        // Validasi format gambar
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime_type, $allowed_types)) {
            echo json_encode(['status' => 'error', 'pesan' => 'Format harus JPG/PNG.']);
            return;
        }

        // Convert gambar ke Base64 untuk dikirim ke AI
        $image_data = file_get_contents($file_tmp);
        $base64_image = base64_encode($image_data);

        // API Key Gemini (Pakai yang sama dengan Chatbot)
        $api_key = getenv('GEMINI_API_KEY') ?: 'AQ.Ab8RN6L0NUOZiTwBBLDoioKIFvT6k3ngYCZXk5UPQL_GYQ81NQ';
        
        // Kita wajib pakai model yang support Vision (2.0-flash atau 1.5-flash)
        $model = 'gemini-2.0-flash-lite';   
        $url = "https://generativelanguage.googleapis.com/v1beta/models/" . $model . ":generateContent?key=" . $api_key;

        // INSTRUKSI SUPER KETAT KE AI UNTUK JADI MESIN EKSTRAKTOR
        $system_prompt = "Kamu adalah mesin ekstraksi OCR cerdas. Tugasmu HANYA membaca gambar KTP atau Kartu Tanda Mahasiswa (KTM) yang diberikan. 
        Keluarkan output HANYA dalam format JSON valid (tanpa blok markdown ```json) dengan key berikut:
        {
            \"nama\": \"\",
            \"npm\": \"\", (Jika KTP, isi dengan NIK)
            \"ttl\": \"\", (Tempat dan Tanggal Lahir digabung)
            \"alamat\": \"\"
        }
        Jika ada data yang buram atau tidak terbaca, kosongkan saja value-nya.";

        // Payload Multimodal (Teks + Gambar)
        $payload = [
            "systemInstruction" => ["parts" => [["text" => $system_prompt]]],
            "contents" => [
                [
                    "parts" => [
                        ["text" => "Ekstrak data dari dokumen ini sekarang."],
                        [
                            "inline_data" => [
                                "mime_type" => $mime_type,
                                "data" => $base64_image
                            ]
                        ]
                    ]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.1, // Dibuat sangat rendah agar AI fokus nge-scan, bukan ngarang
                "response_mime_type" => "application/json" // Paksa output murni JSON
            ]
        ];
$ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 30
        ]);

      $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 429) {
            echo json_encode(['status' => 'error', 'pesan' => 'Quota limit habis (429). Pakai API Key sendiri di Google AI Studio!']);
        }else elseif ($http_code == 200) {
            $data = json_decode($response, true);
            echo json_encode(['status' => 'success', 'data' => json_decode(str_replace(['```json','```'], '', $data['candidates'][0]['content']['parts'][0]['text']), true)]);
        } else {
            echo json_encode(['status' => 'error', 'pesan' => 'Error code: ' . $http_code]);
        }
    }
}