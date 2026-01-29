<?php
session_start();
header('Content-Type: application/json');

$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true);

if (!isset($data['message'])) {
    echo json_encode(['is_spam' => false]);
    exit;
}

$pesan = trim($data['message']);
$isSpam = false;

$currentTime = time();
$batas_jeda = 2; 
$batas_durasi = 2; 
if (isset($_SESSION['last_time'])) {
    $selisih = $currentTime - $_SESSION['last_time'];

    if ($selisih < $batas_jeda) {
        
        if (!isset($_SESSION['spam_start_time'])) {
            $_SESSION['spam_start_time'] = $_SESSION['last_time']; 
        }

        $durasi_spam = $currentTime - $_SESSION['spam_start_time'];

        if ($durasi_spam >= $batas_durasi) {
            $isSpam = true;
        }

    } else {
        unset($_SESSION['spam_start_time']);
    }
} else {
    unset($_SESSION['spam_start_time']);
}

$_SESSION['last_time'] = $currentTime;

if (!$isSpam) {
    if (!isset($_SESSION['last_message'])) {
        $_SESSION['last_message'] = "";
        $_SESSION['repeat_count'] = 0;
    }

    if ($pesan === $_SESSION['last_message'] && $pesan !== "") {
        $_SESSION['repeat_count']++;
    } else {
        $_SESSION['last_message'] = $pesan;
        $_SESSION['repeat_count'] = 1;
    }

    if ($_SESSION['repeat_count'] >= 3) {
        $isSpam = true;
    }
}

if (!$isSpam) {
    $spamKeywords = [
        "selamat anda terpilih", "hadiah ini dimenangkan oleh anda", "silahkan klik link ini untuk mendapatkan 5 juta", 
        "uang sebesar", "transfer untuk klaim hadiah", "selamat anda memenangkan hadiah", "klik disini", "gratis", "promo", "diskon besar-besaran", 
        "beli sekarang", "penawaran terbatas", "jangan lewatkan kesempatan ini", "dapatkan uang cepat","kerja freelance gaji harian", 
        "like dan subscribe dapat uang", "misi tiktok","tugas harian komisi cair",
    ];

    foreach ($spamKeywords as $word) {
        if (stripos($pesan, $word) !== false) {
            $isSpam = true;
            break;
        }
    }
}

echo json_encode(['is_spam' => $isSpam]);
?>