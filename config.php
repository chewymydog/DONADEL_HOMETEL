<?php
define('ENCRYPTION_KEY', 'my_secret_key_123');
define('ENCRYPTION_METHOD', 'aes-256-cbc');

function encryptData($data){
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length(ENCRYPTION_METHOD));
    $encrypted = openssl_encrypt($data, ENCRYPTION_METHOD, ENCRYPTION_KEY, 0, $iv);
    return base64_encode($encrypted . '::' . $iv);
}

function decryptData($data){
    list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
    return openssl_decrypt($encrypted_data, ENCRYPTION_METHOD, ENCRYPTION_KEY, 0, $iv);
}

function sanitizeInput($input){
    return htmlspecialchars(strip_tags(trim($input)));
}

function isAdmin(){
    return isset($_SESSION['admin_id']);
}

function isTenant(){
    return isset($_SESSION['tenant_id']);
}
?>
