
<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "borangpermohonon_kamsis");

if ($conn->connect_error) {
    die("Sambungan gagal: " . $conn->connect_error);
}

$mesej_berjaya = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama'] ?? '');
    $no_matrik = trim($_POST['no_matrik'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $blok = trim($_POST['blok'] ?? '');

    $error = [];

    if (empty($nama)) {
        $error['nama'] = "Sila masukkan nama penuh pelajar.";
    }

    if (empty($no_matrik)) {
        $error['no_matrik'] = "Sila masukkan nombor matrik anda.";
    }

    if (empty($jabatan)) {
        $error['jabatan'] = "Sila pilih jabatan akademik.";
    }

    if (empty($blok)) {
        $error['blok'] = "Sila pilih blok kamsis.";
    }

    // Redirect if there are errors
    if (!empty($error)) {
        $_SESSION['error'] = $error;
        $_SESSION['lama'] = $_POST;

        header("Location: index.php");
        exit();
    }

    // Store in SESSION
    $_SESSION['kamsis_pelajar'] = [
        'nama' => $nama,
        'no_matrik' => $no_matrik,
        'jabatan' => $jabatan,
        'blok' => $blok
    ];

    // Store in COOKIES (1 hour)
    setcookie("k_nama", $nama, time() + 3600, "/");
    setcookie("k_matrik", $no_matrik, time() + 3600, "/");
    setcookie("k_jabatan", $jabatan, time() + 3600, "/");
    setcookie("k_blok", $blok, time() + 3600, "/");

    // Store in MYSQL
    $stmt = $conn->prepare(
        "INSERT INTO kamsis (nama, no_matrik, jabatan, blok)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $nama, $no_matrik, $jabatan, $blok);
    $stmt->execute();
    $stmt->close();

    // Display cookies immediately
    $_COOKIE['k_nama'] = $nama;
    $_COOKIE['k_matrik'] = $no_matrik;
    $_COOKIE['k_jabatan'] = $jabatan;
    $_COOKIE['k_blok'] = $blok;

    $mesej_berjaya = "Permohonan kamsis berjaya disimpan!";
    $jenis = 'mysql';

} else {
    $jenis = $_GET['jenis'] ?? 'session';
}

// Allow only valid display types
if (!in_array($jenis, ['session', 'cookies', 'mysql'])) {
    $jenis = 'session';
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Paparan Data Kamsis</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f1;
            font-family: Arial, sans-serif;
            color: #26382e;
        }

        .container {
            max-width: 850px;
        }

        .main-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .card-header {
            background-color: #315c48;
            color: white;
            padding: 28px;
            border: none;
        }

        .subtitle {
            color: #dce9df;
            font-size: 14px;
        }

        .card-body {
            padding: 30px;
        }

        .navigation {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .navigation a {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            background-color: #f0f3ee;
            color: #315c48;
            font-size: 13px;
            font-weight: bold;
        }

        .navigation a:hover {
            background-color: #dce9df;
        }

        .navigation a.active {
            background-color: #315c48;
            color: white;
        }

        .info-box {
            background-color: #f8faf7;
            border: 1px solid #e3e9e2;
            border-radius: 10px;
            padding: 16px;
            height: 100%;
        }

        .info-label {
            color: #718078;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .info-value {
            font-weight: 600;
            font-size: 15px;
            word-break: break-word;
        }

        .btn-back {
            color: #315c48;
            border: 1px solid #315c48;
            border-radius: 8px;
            text-decoration: none;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-back:hover {
            background-color: #315c48;
            color: white;
        }

        .table {
            vertical-align: middle;
            font-size: 14px;
        }

        .table thead th {
            background-color: #315c48;
            color: white;
            padding: 13px;
            white-space: nowrap;
        }

        .table td {
            padding: 12px;
        }

        .status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-session {
            background: #e0eafa;
            color: #315b91;
        }

        .status-cookies {
            background: #fff0d9;
            color: #96601a;
        }

        .status-mysql {
            background: #dceee2;
            color: #315c48;
        }

        .empty-box {
            background-color: #f8faf7;
            border: 1px dashed #cbd7cb;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            color: #78847b;
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 20px;
            }

            .navigation {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="card main-card shadow-sm">

        <!-- Header -->
        <div class="card-header text-center">

            <h3 class="fw-bold mb-2">
                Paparan Data Kamsis
            </h3>

            <p class="subtitle mb-0">
                Sistem Pendaftaran Penginapan Pelajar
            </p>

        </div>

        <div class="card-body">

            <!-- Navigation -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <a href="index.php" class="btn-back">
                    &larr; Kembali ke Borang
                </a>

                <span class="status status-<?=
                    htmlspecialchars($jenis)
                ?>">
                    <?= strtoupper(htmlspecialchars($jenis)) ?>
                </span>

            </div>

            <!-- Success Message -->
            <?php if ($mesej_berjaya): ?>

                <div class="alert alert-success border-0">
                    <strong>Berjaya!</strong>
                    <?= htmlspecialchars($mesej_berjaya) ?>
                </div>

            <?php endif; ?>

            <!-- Navigation Tabs -->
            <div class="navigation mb-4">

                <a href="proses.php?jenis=session"
                   class="<?= $jenis == 'session' ? 'active' : '' ?>">
                    SESSION
                </a>

                <a href="proses.php?jenis=cookies"
                   class="<?= $jenis == 'cookies' ? 'active' : '' ?>">
                    COOKIES
                </a>

                <a href="proses.php?jenis=mysql"
                   class="<?= $jenis == 'mysql' ? 'active' : '' ?>">
                    MYSQL
                </a>

            </div>

            <hr>

            <!-- SESSION DISPLAY -->
            <?php if ($jenis == 'session'): ?>

                <h5 class="fw-bold mb-2">Maklumat Session</h5>

                <p class="text-muted small">
                    Data disimpan sementara sepanjang sesi pelayar aktif.
                </p>

                <?php if (isset($_SESSION['kamsis_pelajar'])): ?>

                    <?php $data = $_SESSION['kamsis_pelajar']; ?>

                    <div class="row g-3 mt-2">

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">NAMA PELAJAR</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($data['nama']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">NO. MATRIK</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($data['no_matrik']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">JABATAN</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($data['jabatan']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">BLOK KAMSIS</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($data['blok']) ?>
                                </div>
                            </div>
                        </div>

                    </div>

                <?php else: ?>

                    <div class="empty-box">
                        Tiada data dalam Session.
                    </div>

                <?php endif; ?>


            <!-- COOKIES DISPLAY -->
            <?php elseif ($jenis == 'cookies'): ?>

                <h5 class="fw-bold mb-2">Maklumat Cookies</h5>

                <p class="text-muted small">
                    Data cookies disimpan selama 1 jam.
                </p>

                <?php if (isset($_COOKIE['k_nama'])): ?>

                    <div class="row g-3 mt-2">

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">NAMA PELAJAR</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($_COOKIE['k_nama']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">NO. MATRIK</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($_COOKIE['k_matrik']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">JABATAN</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($_COOKIE['k_jabatan']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <div class="info-label">BLOK KAMSIS</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($_COOKIE['k_blok']) ?>
                                </div>
                            </div>
                        </div>

                    </div>

                <?php else: ?>

                    <div class="empty-box">
                        Tiada data dalam Cookies.
                    </div>

                <?php endif; ?>


            <!-- MYSQL DISPLAY -->
            <?php elseif ($jenis == 'mysql'): ?>

                <h5 class="fw-bold mb-2">Rekod Permohonan MySQL</h5>

                <p class="text-muted small">
                    Semua rekod permohonan yang disimpan dalam pangkalan data.
                </p>

                <?php
                $result = $conn->query(
                    "SELECT * FROM kamsis ORDER BY id DESC"
                );
                ?>

                <?php if ($result && $result->num_rows > 0): ?>

                    <div class="table-responsive mt-3">

                        <table class="table table-bordered table-hover">

                            <thead>
                                <tr>
                                    <th>Nama Pelajar</th>
                                    <th>No. Matrik</th>
                                    <th>Jabatan</th>
                                    <th>Blok</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php while ($row = $result->fetch_assoc()): ?>

                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($row['nama']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['no_matrik']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['jabatan']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['blok']) ?>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <div class="empty-box">
                        Tiada rekod permohonan kamsis dalam MySQL.
                    </div>

                <?php endif; ?>

            <?php endif; ?>

        </div>

        <!-- Footer -->
        <div class="text-center py-3 bg-light">

            <small class="text-muted">
                Sistem Permohonan Kamsis Pelajar
            </small>

        </div>

    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>
