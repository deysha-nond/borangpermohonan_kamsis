
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Kamsis</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <!-- Button Session, Cookies & MySQL -->
            <div class="d-flex justify-content-end gap-2 mb-3">

                <a href="index.php?sumber=session"
                   class="btn btn-sm <?= ($sumber === 'session') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Session
                </a>

                <a href="index.php?sumber=cookies"
                   class="btn btn-sm <?= ($sumber === 'cookies') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Cookies
                </a>

                <a href="index.php?sumber=mysql"
                   class="btn btn-sm <?= ($sumber === 'mysql') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    MySQL
                </a>

            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <!-- Tajuk Borang -->
                    <h3 class="card-title mb-4">
                        Borang Permohonan Kamsis
                    </h3>

                    <!-- Borang Permohonan -->
                    <form action="proses.php" method="POST" novalidate>

                        <!-- Nama Penuh -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Penuh <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                id="nama"
                                name="nama"
                                value="<?= htmlspecialchars($data['nama'] ?? '') ?>">

                            <?php if (isset($errors['nama'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['nama']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- No. Kad Pengenalan -->
                        <div class="mb-3">
                            <label for="no_kp" class="form-label">
                                No. Kad Pengenalan <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['no_kp']) ? 'is-invalid' : '' ?>"
                                id="no_kp"
                                name="no_kp"
                                value="<?= htmlspecialchars($data['no_kp'] ?? '') ?>">

                            <?php if (isset($errors['no_kp'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['no_kp']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- No. Matrik -->
                        <div class="mb-3">
                            <label for="no_matrik" class="form-label">
                                No. Matrik <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['no_matrik']) ? 'is-invalid' : '' ?>"
                                id="no_matrik"
                                name="no_matrik"
                                value="<?= htmlspecialchars($data['no_matrik'] ?? '') ?>">

                            <?php if (isset($errors['no_matrik'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['no_matrik']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- E-mel -->
                        <div class="mb-3">
                            <label for="emel" class="form-label">
                                E-mel <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['emel']) ? 'is-invalid' : '' ?>"
                                id="emel"
                                name="emel"
                                value="<?= htmlspecialchars($data['emel'] ?? '') ?>">

                            <?php if (isset($errors['emel'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['emel']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Jabatan -->
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">
                                Jabatan <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select <?= isset($errors['jabatan']) ? 'is-invalid' : '' ?>"
                                id="jabatan"
                                name="jabatan">

                                <option value="">-- Sila Pilih Jabatan --</option>

                                <?php foreach ($senarai_jabatan as $kod => $label_jabatan): ?>
                                    <option value="<?= htmlspecialchars($kod) ?>"
                                        <?= (($data['jabatan'] ?? '') === $kod) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label_jabatan) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>

                            <?php if (isset($errors['jabatan'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['jabatan']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Pilihan Blok Kamsis -->
                        <div class="mb-4">
                            <label for="blok" class="form-label">
                                Pilihan Blok Kamsis <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select <?= isset($errors['blok']) ? 'is-invalid' : '' ?>"
                                id="blok"
                                name="blok">

                                <option value="">-- Sila Pilih Blok --</option>

                                <?php foreach ($senarai_blok as $item_blok): ?>
                                    <option value="<?= htmlspecialchars($item_blok) ?>"
                                        <?= (($data['blok'] ?? '') === $item_blok) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($item_blok) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>

                            <?php if (isset($errors['blok'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['blok']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Button Submit -->
                        <button type="submit" class="btn btn-primary w-100">
                            Submit
                        </button>

                    </form>

                    <!-- PAPARAN KEPUTUSAN PERMOHONAN -->
                    <?php if (!empty($data['nama']) && empty($errors)): ?>

                        <hr class="my-4">

                        <h4 class="mb-3">Keputusan Permohonan</h4>

                        <div class="alert alert-success">
                            Permohonan anda berjaya dihantar!
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Nama Penuh</th>
                                    <td><?= htmlspecialchars($data['nama']) ?></td>
                                </tr>

                                <tr>
                                    <th>No. Kad Pengenalan</th>
                                    <td><?= htmlspecialchars($data['no_kp']) ?></td>
                                </tr>

                                <tr>
                                    <th>No. Matrik</th>
                                    <td><?= htmlspecialchars($data['no_matrik']) ?></td>
                                </tr>

                                <tr>
                                    <th>E-mel</th>
                                    <td><?= htmlspecialchars($data['emel']) ?></td>
                                </tr>

                                <tr>
                                    <th>Jabatan</th>
                                    <td>
                                        <?= htmlspecialchars($senarai_jabatan[$data['jabatan']] ?? $data['jabatan']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Blok Kamsis</th>
                                    <td><?= htmlspecialchars($data['blok']) ?></td>
                                </tr>
                            </table>
                        </div>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
