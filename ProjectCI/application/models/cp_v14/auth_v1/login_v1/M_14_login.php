<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_14_login extends CI_Model
{
    protected $table = 'hr';
    private $secret_key = 'ci_lax_secret_key';

    public function validate_user($data)
    {
        $this->db->select('tb.username, tb.pin');
        $this->db->from("{$this->table} tb");
        $this->db->where('tb.username', $data['username']);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $user = $query->row();

            // Lakukan validasi pin menggunakan password_verify
            if (password_verify($data['pin'], $user->pin)) {
                // Jika pin sesuai, buat token manual
                $token = $this->generate_token($user->username);
                return [
                    'username' => $user->username,
                    'token' => $token
                ];
            } else {
                return false; // Pin tidak sesuai
            }
        } else {
            return false; // User tidak ditemukan
        }
    }

    private function generate_token($data)
    {
        $issuedAt = time();
        $expirationTime = $issuedAt + 86400; // Token valid selama 1 hari (86400 detik)
        $payload = $data . '.' . $issuedAt . '.' . $expirationTime;
        
        // Buat signature menggunakan hash_hmac dengan algoritma SHA256
        $signature = hash_hmac('sha256', $payload, $this->secret_key);

        // Gabungkan payload dan signature menjadi token
        $token = base64_encode($payload . '.' . $signature);
        return $token;
    }

    public function validate_token($token)
    {
        // Decode token dari base64
        $decoded = base64_decode($token);
        if ($decoded === false) {
            return false; // Token tidak valid
        }

        // Pisahkan payload dan signature
        $parts = explode('.', $decoded);
        if (count($parts) !== 4) {
            return false; // Token tidak valid
        }

        [$username, $issuedAt, $expirationTime, $signature] = $parts;

        // Validasi waktu kadaluwarsa
        if (time() > $expirationTime) {
            return false; // Token sudah kadaluwarsa
        }

        // Verifikasi signature
        $payload = $username . '.' . $issuedAt . '.' . $expirationTime;
        $expectedSignature = hash_hmac('sha256', $payload, $this->secret_key);

        if (hash_equals($expectedSignature, $signature)) {
            return ['username' => $username]; // Token valid
        } else {
            return false; // Signature tidak valid
        }
    }
}
