
<?php
session_start();

$error = isset($_SESSION['error']) ? $_SESSION['error'] : [];
$lama = isset($_SESSION['lama']) ? $_SESSION['lama'] : [];

unset($_SESSION['error'], $_SESSION['lama']);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Kamsis</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f1;
            font-family: Arial, sans-serif;
            color: #26382e;
        }

        .container {
            max-width: 650px;
        }

        .card {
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

        .card-body {
            padding: 30px;
        }

        .navigation a {
            color: #315c48;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            margin-left: 12px;
        }

        .navigation a:hover {
            color: #71977d;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 11px;
            border: 1px solid #dce3dc;
        }

        .form-control:focus, .form-select:focus {
            border-color: #527d64;
            box-shadow: 0 0 0 3px rgba(49, 92, 72, 0.12);
        }

        .btn-submit {
            background-color: #315c48;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: bold;
        }

        .btn-submit:hover {
            background-color: #244735;
            color: white;
        }

        .required {
            color: #d9534f;
        }

        .subtitle {
            color: #dce9df;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="card shadow-sm">

        <!-- Header -->
        <div class="card-header text-center">
            <h3 class="fw-bold mb-2">Permohonan Kamsis</h3>
            <p class="subtitle mb-0">
                Sistem Pendaftaran Penginapan Pelajar
            </p>
        </div>

        <div class="card-body">

            <!-- Navigation -->
            <div class="navigation text-end mb-4">
                <a href="proses.php?jenis=session">SESSION</a>
                <a href="proses.php?jenis=cookies">COOKIES</a>
                <a href="proses.php?jenis=mysql">MYSQL</a>
            </div>

            <h5 class="fw-bold mb-1">Maklumat Pelajar</h5>
            <p class="text-muted small mb-4">
                Sila lengkapkan semua maklumat yang diperlukan.
            </p>

            <form action="proses.php" method="POST">

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label" for="nama">
                        Nama Penuh Pelajar <span class="required">*</span>
                    </label>

                    <input type="text" class="form-control"
                        id="nama" name="nama"
                        placeholder="Masukkan nama penuh"
                        value="<?= htmlspecialchars($lama['nama'] ?? '') ?>">

                    <?php if (isset($error['nama'])): ?>
                        <small class="text-danger"><?= $error['nama'] ?></small>
                    <?php endif; ?>
                </div>

                <!-- No Matrik -->
                <div class="mb-3">
                    <label class="form-label" for="no_matrik">
                        No. Pendaftaran / Matrik <span class="required">*</span>
                    </label>

                    <input type="text" class="form-control"
                        id="no_matrik" name="no_matrik"
                        placeholder="Contoh: 18DDT22F1001"
                        value="<?= htmlspecialchars($lama['no_matrik'] ?? '') ?>">

                    <?php if (isset($error['no_matrik'])): ?>
                        <small class="text-danger"><?= $error['no_matrik'] ?></small>
                    <?php endif; ?>
                </div>

                <!-- Jabatan -->
                <div class="mb-3">
                    <label class="form-label" for="jabatan">
                        Jabatan Akademik <span class="required">*</span>
                    </label>

                    <select class="form-select" id="jabatan" name="jabatan">
                        <option value="">-- Sila Pilih Jabatan --</option>

                        <option value="JTMK" <?= (($lama['jabatan'] ?? '') == 'JTMK') ? 'selected' : '' ?>>
                            JTMK (Teknologi Maklumat & Komunikasi)
                        </option>

                        <option value="JKE" <?= (($lama['jabatan'] ?? '') == 'JKE') ? 'selected' : '' ?>>
                            JKE (Kejuruteraan Elektrik)
                        </option>

                        <option value="JKM" <?= (($lama['jabatan'] ?? '') == 'JKM') ? 'selected' : '' ?>>
                            JKM (Kejuruteraan Mekanikal)
                        </option>

                        <option value="JP" <?= (($lama['jabatan'] ?? '') == 'JP') ? 'selected' : '' ?>>
                            JP (Perdagangan)
                        </option>

                        <option value="JPH" <?= (($lama['jabatan'] ?? '') == 'JPH') ? 'selected' : '' ?>>
                            JPH (Pelancongan & Hospitaliti)
                        </option>
                    </select>

                    <?php if (isset($error['jabatan'])): ?>
                        <small class="text-danger"><?= $error['jabatan'] ?></small>
                    <?php endif; ?>
                </div>

                <!-- Blok -->
                <div class="mb-4">
                    <label class="form-label" for="blok">
                        Pilihan Blok Kamsis <span class="required">*</span>
                    </label>

                    <select class="form-select" id="blok" name="blok">
                        <option value="">-- Sila Pilih Blok --</option>

                        <option value="Blok Siswa A" <?= (($lama['blok'] ?? '') == 'Blok Siswa A') ? 'selected' : '' ?>>
                            Blok Siswa A
                        </option>

                        <option value="Blok Siswa B" <?= (($lama['blok'] ?? '') == 'Blok Siswa B') ? 'selected' : '' ?>>
                            Blok Siswa B
                        </option>

                        <option value="Blok Siswi C" <?= (($lama['blok'] ?? '') == 'Blok Siswi C') ? 'selected' : '' ?>>
                            Blok Siswi C
                        </option>

                        <option value="Blok Siswi D" <?= (($lama['blok'] ?? '') == 'Blok Siswi D') ? 'selected' : '' ?>>
                            Blok Siswi D
                        </option>
                    </select>

                    <?php if (isset($error['blok'])): ?>
                        <small class="text-danger"><?= $error['blok'] ?></small>
                    <?php endif; ?>
                </div>

                <!-- Submit -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-submit">
                        Hantar Permohonan →
                    </button>
                </div>

            </form>

        </div>

        <div class="text-center py-3 bg-light">
            <small class="text-muted">
                Sistem Permohonan Kamsis Pelajar
            </small>
        </div>

    </div>

</div>

</body>
</html>
