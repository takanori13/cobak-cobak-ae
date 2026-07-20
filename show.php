<?php
include 'koneksi.php';

$query = mysqli_query($conn, "
SELECT
    p.*,
    d.nama_dinas
FROM pentest p
INNER JOIN dinas d
ON p.kode_dinas = d.kode_dinas
ORDER BY p.kode_pentest DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pentest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Data Pentest</h2>

            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Data
            </a>

        </div>

        <div class="card shadow">

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark text-center">

                        <tr>

                            <th>No</th>
                            <th>Kode Pentest</th>
                            <th>Nama Pentest</th>
                            <th>Nama Dinas</th>
                            <th>Bahasa</th>
                            <th>Database</th>
                            <th>Tanggal</th>
                            <th>Penanggung Jawab</th>
                            <th>High</th>
                            <th>Mid</th>
                            <th>Low</th>
                            <th>Surat</th>
                            <th>Laporan</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        $no = 1;

                        while ($row = mysqli_fetch_assoc($query)) {

                            ?>

                            <tr>

                                <td class="text-center"><?= $no++; ?></td>

                                <td><?= $row['kode_pentest']; ?></td>

                                <td><?= $row['nama_pentest']; ?></td>

                                <td><?= $row['nama_dinas']; ?></td>

                                <td><?= $row['bahasa_pemrograman']; ?></td>

                                <td><?= $row['database_pakai']; ?></td>

                                <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

                                <td><?= $row['penanggung_jawab']; ?></td>

                                <td class="text-center">

                                    <span class="badge bg-danger fs-6">

                                        <?= $row['hight']; ?>

                                    </span>

                                </td>

                                <td class="text-center">

                                    <span class="badge bg-warning text-dark fs-6">

                                        <?= $row['mid']; ?>

                                    </span>

                                </td>

                                <td class="text-center">

                                    <span class="badge bg-success fs-6">

                                        <?= $row['low']; ?>

                                    </span>

                                </td>

                                <td class="text-center">

                                    <?php if (!empty($row['surat'])) { ?>

                                        <a href="uploads/surat/<?= $row['surat']; ?>" target="_blank"
                                            class="btn btn-info btn-sm text-white">

                                            <i class="bi bi-eye-fill"></i>
                                            Lihat

                                        </a>

                                    <?php } else { ?>

                                        <span class="text-danger">Tidak Ada</span>

                                    <?php } ?>

                                </td>

                                <td class="text-center">

                                    <?php if (!empty($row['laporan'])) { ?>

                                        <a href="uploads/laporan/<?= $row['laporan']; ?>" target="_blank"
                                            class="btn btn-info btn-sm text-white">

                                            <i class="bi bi-eye-fill"></i>
                                            Lihat

                                        </a>

                                    <?php } else { ?>

                                        <span class="text-danger">Tidak Ada</span>

                                    <?php } ?>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>