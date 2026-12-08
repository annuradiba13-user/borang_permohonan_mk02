<?php
session_start();

$errors   = $_SESSION['errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
$dbError  = $_SESSION['db_error'] ?? '';
$savedOk  = !empty($_SESSION['saved_ok']);
unset($_SESSION['errors'], $_SESSION['old_input'], $_SESSION['db_error'], $_SESSION['saved_ok']);

$sumber = $_GET['sumber'] ?? '';

$form = [
    'nama_pemohon'   => '',
    'no_kp'          => '',
    'email'          => '',
    'nama_peralatan' => '',
    'catatan'        => '',
];

if (!empty($oldInput)) {
    $form = array_merge($form, $oldInput);
} elseif ($sumber === 'session') {
    $form = array_merge($form, $_SESSION['data_permohonan'] ?? []);
} elseif ($sumber === 'cookies') {
    foreach ($form as $key => $_) {
        $form[$key] = $_COOKIE["ck_$key"] ?? '';
    }
} elseif ($sumber === 'mysql') {
    $db = @new mysqli('localhost', 'root', '', 'permohonan_db', 3307);
    if ($db->connect_error) {
        $dbError = 'Sambungan MySQL gagal: ' . $db->connect_error;
    } else {
        $db->set_charset('utf8mb4');
        $res = $db->query(
            "SELECT nama_pemohon, no_kp, email, nama_peralatan, catatan
             FROM permohonan_peralatan ORDER BY id ASC LIMIT 1"
        );
        if ($res && $row = $res->fetch_assoc()) {
            $form = array_merge($form, $row);
        }
        $db->close();
    }
} else {
    $form = array_merge($form, $_SESSION['data_permohonan'] ?? []);
}

$labels = [
    'nama_pemohon'   => 'Nama Pemohon',
    'no_kp'          => 'Nombor Kad Pengenalan (12 Digit)',
    'email'          => 'Alamat E-mel',
    'nama_peralatan' => 'Nama Peralatan Dipohon',
    'catatan'        => 'Catatan Pinjaman',
];

function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';