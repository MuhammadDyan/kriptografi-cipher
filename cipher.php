<?php
// ============================================================
//  cipher.php — Cipher Engine (Pure Logic, No HTML)
//  Berisi fungsi Caesar Cipher & Vigenère Cipher
// ============================================================

/**
 * Caesar Cipher
 * Menggeser setiap huruf sebesar $key posisi dalam alfabet.
 * Karakter non-huruf (spasi, angka, simbol) dipertahankan.
 *
 * @param string $text       Teks input
 * @param int    $key        Nilai pergeseran (0–25)
 * @param bool   $is_encrypt true = enkripsi, false = dekripsi
 * @return string
 */
function caesar_cipher(string $text, int $key, bool $is_encrypt): string {
    // Normalisasi key & balik arah jika dekripsi
    $key = $key % 26;
    if (!$is_encrypt) {
        $key = 26 - $key;
    }

    $result = '';

    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];

        if (ctype_alpha($char)) {
            $base   = ctype_upper($char) ? ord('A') : ord('a');
            $result .= chr($base + (ord($char) - $base + $key) % 26);
        } else {
            // Spasi, angka, tanda baca — pertahankan apa adanya
            $result .= $char;
        }
    }

    return $result;
}

/**
 * Vigenère Cipher
 * Setiap huruf digeser berdasarkan huruf keyword yang berulang.
 * Key index hanya maju saat karakter adalah huruf (standard Vigenère).
 *
 * @param string $text       Teks input
 * @param string $key        Keyword (hanya huruf A-Z)
 * @param bool   $is_encrypt true = enkripsi, false = dekripsi
 * @return string
 */
function vigenere_cipher(string $text, string $key, bool $is_encrypt): string {
    // Bersihkan key: hanya huruf, ubah ke uppercase
    $key    = strtoupper(preg_replace('/[^a-zA-Z]/', '', $key));
    $keyLen = strlen($key);

    if ($keyLen === 0) {
        return $text;
    }

    $result = '';
    $keyIdx = 0; // Index key maju independen dari index teks

    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];

        if (ctype_alpha($char)) {
            $base  = ctype_upper($char) ? ord('A') : ord('a');
            $shift = ord($key[$keyIdx % $keyLen]) - ord('A');

            if (!$is_encrypt) {
                $shift = 26 - $shift;
            }

            $result .= chr($base + (ord($char) - $base + $shift) % 26);
            $keyIdx++;
        } else {
            $result .= $char;
        }
    }

    return $result;
}