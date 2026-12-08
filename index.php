
<?php
session_start();

// Sambungan ke MySQL
$conn = mysqli_connect("localhost", "root", "", "kamsis_db");
if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}

$senarai_jabatan = [
    'JTMK' => 'Jabatan Teknologi Maklumat & Komunikasi',
    'JKE'  => 'Jabatan Kejuruteraan Elektrik',
    'JKM'  => 'Jabatan Kejuruteraan Mekanikal',
    'JP'   => 'Jabatan Perdagangan'
];

$senarai_blok = ['Blok A (Siswa)', 'Blok B (Siswa)', 'Blok C (Siswi)', 'Blok D (Siswi)'];

// Tentukan sumber data apabila butang di kanan atas diklik (Default: session)
$sumber = $_GET['sumber'] ?? 'session';
$data   = [
    'nama'      => '',
    'no_kp'     => '',
    'no_matrik' => '',
    'emel'      => '',
    'jabatan'   => '',
    'blok'      => ''
];

// Ambil mesej ralat & input lama jika validasi gagal di proses.php
$errors = $_SESSION['errors'] ?? [];
if (!empty($errors) && isset($_SESSION['input_ralat'])) {
    $data = $_SESSION['input_ralat'];
} else {
    // Paparkan data berdasarkan sumber yang dipilih
    if ($sumber === 'session' && isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    } elseif ($sumber === 'cookies' && isset($_COOKIE['permohonan_kamsis'])) {
        $data = json_decode($_COOKIE['permohonan_kamsis'], true) ?? $data;
    } elseif ($sumber === 'mysql') {
        $res = mysqli_query($conn, "SELECT * FROM permohonan WHERE id = 1");
        if ($row = mysqli_fetch_assoc($res)) {
            $data = $row;
        }
    }
}

// Bersihkan ralat selepas diambil supaya hilang apabila page di-refresh
unset($_SESSION['errors'], $_SESSION['input_ralat']);

// Panggil fail antaramuka (View)
require 'borang.view.php';