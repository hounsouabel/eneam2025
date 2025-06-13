<?php
function encryptid($id)
{
    if ($id) {
        $key = "@ENEAM#T@2000$";
        $ivlen = openssl_cipher_iv_length($cipher = "AES-128-CBC");
        $iv = openssl_random_pseudo_bytes($ivlen);
        $ciphertext_raw = openssl_encrypt($id, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
        $hmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);
        $ciphertext = base64_encode($iv . $hmac . $ciphertext_raw);
        return $ciphertext;
    } else {
        return null;
    }
}

function decryptid($id)
{
    if ($id) {
        $key = "@ENEAM#T@2000$";
        $c = base64_decode($id);
        $ivlen = openssl_cipher_iv_length($cipher = "AES-128-CBC");
        $iv = substr($c, 0, $ivlen);
        $hmac = substr($c, $ivlen, $sha2len = 32);
        $ciphertext_raw = substr($c, $ivlen + $sha2len);
        $original_plaintext = openssl_decrypt($ciphertext_raw, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
        $calcmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);
        if (hash_equals($hmac, $calcmac)) // timing attack safe comparison
        {
            return $original_plaintext;
        } else {
            return null;
        }
    } else {
        return null;
    }
}

function masquerEmail(string $email): string {
    [$identifiant, $domaine] = explode('@', $email);

    $longueur = strlen($identifiant);

    if ($longueur <= 4) {
        // Si le nom est très court, garde la première lettre seulement
        $masque = substr($identifiant, 0, 1) . str_repeat('*', $longueur - 1);
    } else {
        $debut = substr($identifiant, 0, 3); // Les 3 premières lettres visibles
        $fin = substr($identifiant, -1);     // La dernière lettre visible
        $masque = $debut
                . str_repeat('*', $longueur - 4)
                . $fin;
    }

    return $masque . '@' . $domaine;
}