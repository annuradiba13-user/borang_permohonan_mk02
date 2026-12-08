<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fields = ['nama_pemohon', 'no_kp', 'email', 'nama_peralatan', 'catatan'];
$data = [];
foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}

$errors = [];

if ($data['nama_pemohon'] === '') {
    $errors['nama_pemohon'] = 'Sila isi nama pemohon.';
}

if ($data['no_kp'] === '') {
    $errors['no_kp'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['no_kp'])) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['no_kp']) !== 12) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['email'] === '') {
    $errors['email'] = 'Sila isi alamat e-mel.';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'E-mel anda tidak lengkap.';
}

if ($data['nama_peralatan'] === '') {
    $errors['nama_peralatan'] = 'Sila isi nama peralatan dipohon.';
}

if ($data['catatan'] === '') {
    $errors['catatan'] = 'Sila isi catatan pinjaman.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_input'] = $data;
    header('Location: index.php');
    exit;
}

$_SESSION['data_permohonan'] = $data;

$expired = time() + 120;
foreach ($data as $key => $val) {
    setcookie("ck_$key", $val, $expired, '/');
}

$db = new mysqli('localhost', 'root', '', 'permohonan_db', 3307);
if ($db->connect_error) {
    $_SESSION['db_error'] = 'Sambungan MySQL gagal: ' . $db->connect_error;
    header('Location: index.php');
    exit;
}

$db->set_charset('utf8mb4');
$existing = $db->query("SELECT id FROM permohonan_peralatan ORDER BY id ASC LIMIT 1")->fetch_assoc();

if ($existing) {
    $id = (int) $existing['id'];
    $stmt = $db->prepare(
        "UPDATE permohonan_peralatan
         SET nama_pemohon = ?, no_kp = ?, email = ?, nama_peralatan = ?, catatan = ?
         WHERE id = ?"
    );
    if ($stmt) {
        $stmt->bind_param(
            "sssssi",
            $data['nama_pemohon'],
            $data['no_kp'],
            $data['email'],
            $data['nama_peralatan'],
            $data['catatan'],
            $id
        );
        if (!$stmt->execute()) {
            $_SESSION['db_error'] = 'Gagal kemas kini data: ' . $stmt->error;
        }
        $stmt->close();
    }
} else {
    $stmt = $db->prepare(
        "INSERT INTO permohonan_peralatan
         (nama_pemohon, no_kp, email, nama_peralatan, catatan)
         VALUES (?, ?, ?, ?, ?)"
    );
    if ($stmt) {
        $stmt->bind_param(
            "sssss",
            $data['nama_pemohon'],
            $data['no_kp'],
            $data['email'],
            $data['nama_peralatan'],
            $data['catatan']
        );
        if (!$stmt->execute()) {
            $_SESSION['db_error'] = 'Gagal simpan data: ' . $stmt->error;
        }
        $stmt->close();
    }
}

$db->close();
$_SESSION['saved_ok'] = true;
header('Location: index.php');
exit;