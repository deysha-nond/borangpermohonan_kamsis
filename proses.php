<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "kamsis_db");
if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}

// Ambil & bersihkan input
$data = [
    'nama'      => trim($_POST['nama'] ?? ''),
    'no_kp'     => trim($_POST['no_kp'] ?? ''),
    'no_matrik' => trim($_POST['no_matrik'] ?? ''),
    'emel'      => trim($_POST['emel'] ?? ''),
    'jabatan'   => trim($_POST['jabatan'] ?? ''),
    'blok'      => trim($_POST['blok'] ?? '')
];

// Validasi PHP sepenuhnya (tanpa JavaScript)
$errors = [];

if ($data['nama'] === '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

if ($data['no_kp'] === '') {
    $errors['no_kp'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['no_kp'])) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['no_kp']) !== 12) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['no_matrik'] === '') {
    $errors['no_matrik'] = 'Sila isi nombor matrik.';
}

if ($data['emel'] === '') {
    $errors['emel'] = 'Sila isi alamat e-mel.';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = 'E-mel anda tidak lengkap.';
}

if ($data['jabatan'] === '') {
    $errors['jabatan'] = 'Sila pilih jabatan.';
}

if ($data['blok'] === '') {
    $errors['blok'] = 'Sila pilih blok kamsis.';
}

// Jika terdapat ralat, hantar semula ralat & input ke index.php
if (!empty($errors)) {
    $_SESSION['errors']      = $errors;
    $_SESSION['input_ralat'] = $data;
    header('Location: index.php');
    exit;
}

// 1. Simpan ke SESSION
$_SESSION['permohonan'] = $data;

// 2. Simpan ke COOKIES (tamat tempoh dalam 2 minit = 120 saat untuk ujian)
setcookie('permohonan_kamsis', json_encode($data), time() + 120, "/");

// 3. Simpan ke MySQL (1 Rekod sahaja: INSERT kali pertama, UPDATE jika sudah ada)
$semak = mysqli_query($conn, "SELECT id FROM permohonan WHERE id = 1");

if (mysqli_num_rows($semak) > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE permohonan SET nama=?, no_kp=?, no_matrik=?, emel=?, jabatan=?, blok=? WHERE id=1");
    mysqli_stmt_bind_param($stmt, "ssssss", $data['nama'], $data['no_kp'], $data['no_matrik'], $data['emel'], $data['jabatan'], $data['blok']);
} else {
    $stmt = mysqli_prepare($conn, "INSERT INTO permohonan (id, nama, no_kp, no_matrik, emel, jabatan, blok) VALUES (1, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $data['nama'], $data['no_kp'], $data['no_matrik'], $data['emel'], $data['jabatan'], $data['blok']);
}

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);

// Terus balik ke index.php dan paparkan semula data yang diisi
header('Location: index.php?sumber=session');
exit;