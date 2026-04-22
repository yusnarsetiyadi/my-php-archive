<?php

class App_encryption
{

    public function encrypt($data)
    {
        $CI = &get_instance();
        $CI->encryption->initialize(
            array(
                'cipher' => 'aes-128',
                'mode' => 'ctr',
                'key' => $CI->config->item('encryption_key')
            )
        );
        $res = $CI->encryption->encrypt($data);

        return $res;
    }

    public function decrypt($data)
    {
        $CI = &get_instance();
        $CI->encryption->initialize(
            array(
                'cipher' => 'aes-128',
                'mode' => 'ctr',
                'key' => $CI->config->item('encryption_key')
            )
        );

        $res = $CI->encryption->decrypt($data);

        return $res;
    }

    function encrypt_id($params)
    {
        $CI = &get_instance();
        $ivlen = openssl_cipher_iv_length($cipher = "AES-128-CBC");
        $iv = openssl_random_pseudo_bytes($ivlen);
        $ciphertext_raw = openssl_encrypt($params, $cipher, $CI->config->item('encryption_key'), $options = OPENSSL_RAW_DATA, $iv);
        $hmac = hash_hmac('sha256', $ciphertext_raw, $CI->config->item('encryption_key'), $as_binary = true);
        $ciphertext = base64_encode($iv . $hmac . $ciphertext_raw);
        return bin2hex($ciphertext);
    }

    function decrypt_id($params)
    {
        $CI = &get_instance();
        $c = base64_decode(hex2bin($params));
        $ivlen = openssl_cipher_iv_length($cipher = "AES-128-CBC");
        $iv = substr($c, 0, $ivlen);
        $hmac = substr($c, $ivlen, $sha2len = 32);
        $params_raw = substr($c, $ivlen + $sha2len);
        $resp = openssl_decrypt($params_raw, $cipher, $CI->config->item('encryption_key'), $options = OPENSSL_RAW_DATA, $iv);
        $calcmac = hash_hmac('sha256', $params_raw, $CI->config->item('encryption_key'), $as_binary = true);
        if (hash_equals($hmac, $calcmac)) // timing attack safe comparison
        {
            return $resp;
        }
    }
}
