<?php defined('BASEPATH') or exit('No direct script access allowed');
if (!function_exists('response')) {
    function response(array $params): void
    {
        $CI = &get_instance();
        $status = !empty($params['status']) ? $params['status'] : 200;
        $params['csrf_token_hash'] = $CI->security->get_csrf_hash();
        $CI->output
            ->set_content_type('application/json')
            ->set_status_header($status)
            ->set_output(json_encode($params), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
// set global $this
if (!function_exists('this')) {
    function this()
    {
        $CI = &get_instance();
        return $CI;
    }
}

if (!function_exists('removeDuplicates')) {
    function removeDuplicates($array)
    {
        // Encode array to JSON to remove multidimensional array duplicate keys
        $jsonEncoded = json_encode($array);

        // Decode JSON to array
        $decodedArray = json_decode($jsonEncoded, true);

        // Remove duplicates from the array
        $uniqueArray = array_map("unserialize", array_unique(array_map("serialize", $decodedArray)));

        return $uniqueArray;
    }
}

if (!function_exists('cek_coa')) {
    function cek_coa($no_coa)
    {
        $CI = &get_instance();
        $CI->db->select('*');
        $CI->db->from('master_coa');
        $CI->db->where('no_coa', $no_coa);
        $coa = $CI->db->get()->row_array();
        if ($coa) {
            $res['status'] = true;
            $res['coa'] = $coa;
        } else {
            $res['status'] = false;
            $res['message']    = "No Coa {$no_coa} belum ada di Master Coa. Mohon diinput terlebih dahulu.";
        }
        return $res;
    }
}

if (!function_exists('kodeVerify')) {
    function kodeVerify($length = 6)
    {
        $token = "";
        $codeAlphabet = "ABCDEFGHJKMNPQRSTUVWXYZ";
        $codeAlphabet .= "23456789";
        $max = strlen($codeAlphabet); // edited

        for ($i = 0; $i < $length; $i++) {
            $token .= $codeAlphabet[crypto_rand_secure(0, $max - 1)];
        }

        return $token;
    }
}
if (!function_exists('format_desimal')) {
    function format_desimal($num, $desimal = 3)
    {
        return rtrim(rtrim((string)number_format($num, $desimal, ",", "."), "0"), ",");
    }
}

function crypto_rand_secure(int $min, int $max)
{
    // @codingStandardsIgnoreEnd
    $range = $max - $min;
    if ($range < 0) {
        return $min;
    } // not so random...
    $log    = log($range, 2);
    $bytes  = (int)($log / 8) + 1; // length in bytes
    $bits   = (int)$log + 1; // length in bits
    $filter = (int)(1 << $bits) - 1; // set all lower bits to 1
    do {
        $rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
        $rnd = $rnd & $filter; // discard irrelevant bits
    } while ($rnd >= $range);
    return $min + $rnd;
}

function get_string_between($string, $start, $end)
{
    $string = ' ' . $string;
    $ini = strpos($string, $start);
    if ($ini == 0) return '';
    $ini += strlen($start);
    $len = strpos($string, $end, $ini) - $ini;
    return substr($string, $ini, $len);
}

if (!function_exists('trace')) {
    function trace($data, $stop = true)
    {
        echo "<pre>";
        var_dump($data);
        echo "</pre>";

        if ($stop) {
            die();
        }
    }
}

if (!function_exists('idr_format')) {
    function idr_format($num)
    {
        $num_arr = explode('.', $num);

        $str_dec = !empty($num_arr[1]) ? ',' . $num_arr[1] : '';

        $hasil_rupiah = number_format(floatval($num_arr[0]), 0, ',', '.');
        return 'Rp. ' . $hasil_rupiah . $str_dec;
    }
}

if (!function_exists('idr_format3')) {
    function idr_format3($num)
    {

        $num_arr = explode('.', $num);

        $dec = count($num_arr) > 1 ? intval(strlen($num_arr[1])) : 0;

        $hasil_rupiah = "Rp " . number_format(floatval($num), $dec, ',', '.');
        return $hasil_rupiah;
    }
}

if (!function_exists('idr_format2')) {
    function idr_format2($num)
    {
        $num = is_null($num) ? 0 : $num;
        $dec = floor($num) == $num ? 0 : 2;

        $hasil_rupiah = "Rp. " . number_format(floatval($num), $dec, ',', '.');
        return $hasil_rupiah;
    }
}

if (!function_exists('idr_format_dec')) {
    function idr_format_dec($num)
    {
        $num = is_null($num) ? 0 : $num;
        $hasil_rupiah = "Rp " . number_format(floatval($num), 2, ',', '.');
        return $hasil_rupiah;
    }
}

if (!function_exists('idr')) {
    function idr($num)
    {
        $num = is_null($num) ? 0 : $num;
        $hasil_rupiah = "Rp " . number_format($num, 0, ',', '.');
        return $hasil_rupiah;
    }
}

function format_angka($num)
{
    $num = is_null($num) ? 0 : $num;
    $cek = explode(',', $num);
    if (!strpos($num, ',')) {
        $hasil = number_format($num, 0, ',', '.');
    } else {
        $hasil = $num;
    }
    return $hasil;
}

function valid_date($date = '')
{
    $d = DateTime::createFromFormat('Y-m-d', $date ?? '');
    return $d && $d->format('Y-m-d') === $date;
}

if (!function_exists('shortener')) {
    function shortener($text, $length = null)
    {
        if ($length == null) {
            $length = 25;
        }
        if (strlen($text) >= $length) {
            $text = substr($text, 0, $length) . ' ...';
        }
        return $text;
    }
}

if (!function_exists('dateID')) {
    function dateID($date = null)
    {
        if (!$date) return 'Jan 1999';
        $strBulan = "Januari Februari Maret April Mei Juni Juli Agustus September Oktober November Desember";
        $arrBulan = explode(' ', $strBulan);

        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));

        return $arrBulan[(int)$month - 1] . " - " . $year;
    }
}

if (!function_exists('base64ToImage')) {
    function base64ToImage($base64_string, $output_file)
    {
        $file = fopen($output_file, "wb");

        $data = explode(',', $base64_string);

        fwrite($file, base64_decode($data[1]));
        fclose($file);

        return $output_file;
    }
}

if (!function_exists('kodeUnik')) {
    function kodeUnik($length = 5)
    {
        // $length = $length < 1 ? 1 : $length;
        $characters = '13456789ABCDEFGHJKMNPQRSTUVWXY';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}

function check_data($data)
{
    return !empty($data) ? $data : '-';
}

function check_null($data)
{
    return !empty($data) ? $data : null;
}

function long_date($date, $simple = false)
{
    setlocale(LC_TIME, 'Indonesian');
    $resp = null;
    if (!empty($date)) {
        $waktu = date('H:i:s', strtotime($date));
        $tanggal = date('Y-m-d', strtotime($date));
        $daftar_hari = array(
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        );
        $namahari = date('l', strtotime($tanggal));
        $resp = date('d F Y', strtotime($tanggal));
        if (!$simple) {
            $resp = $daftar_hari[$namahari] . ', ' . date('d M Y', strtotime($tanggal));
        }
        if ($waktu != '00:00:00') {
            $resp .= ' ' . $waktu;
        }
    }

    return $resp;
}
