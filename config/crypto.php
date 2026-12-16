<?php
/** Kunci demo AES-256-GCM. Jaga rahasia; jangan unggah ke repositori publik. */
const MSI_ENCRYPTION_KEY_B64 = 'suAnGrA4pY7ndfXMNNOas8sH1PPOSS30tHrpt8hCw+4=';
function msi_crypto_key(): string {
    $key = base64_decode(MSI_ENCRYPTION_KEY_B64, true);
    if ($key === false || strlen($key) !== 32) throw new RuntimeException('Kunci enkripsi harus 32 byte.');
    return $key;
}
function encrypt_data(?string $plain): ?string {
    if ($plain === null || $plain === '') return $plain;
    if (str_starts_with($plain, 'enc:v1:')) return $plain;
    $iv=random_bytes(12); $tag='';
    $cipher=openssl_encrypt($plain, 'aes-256-gcm', msi_crypto_key(), OPENSSL_RAW_DATA, $iv, $tag);
    if ($cipher === false) throw new RuntimeException('Enkripsi gagal.');
    return 'enc:v1:'.base64_encode($iv.$tag.$cipher);
}
function decrypt_data(?string $stored): ?string {
    if ($stored === null || $stored === '' || !str_starts_with($stored, 'enc:v1:')) return $stored;
    $raw=base64_decode(substr($stored,7),true);
    if ($raw === false || strlen($raw)<29) throw new RuntimeException('Format ciphertext tidak valid.');
    $plain=openssl_decrypt(substr($raw,28),'aes-256-gcm',msi_crypto_key(),OPENSSL_RAW_DATA,substr($raw,0,12),substr($raw,12,16));
    if ($plain === false) throw new RuntimeException('Dekripsi gagal: kunci salah atau data berubah.');
    return $plain;
}
