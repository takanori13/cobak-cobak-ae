<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data Pentest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-header text-center bg-primary text-white">
                <h3>Form Input Data Pentest</h3>
            </div>
            <div class="card-body">
                <form action="simpan.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Pentest</label>
                            <input type="text" name="kode_pentest" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Pentest</label>
                            <input type="text" name="nama_pentest" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dinas</label>
                            <select name="kode_dinas" class="form-select" required>
                                <option value="">-- Pilih Dinas --</option>
                                <?php
                                $q = mysqli_query($conn, "SELECT * FROM dinas ORDER BY nama_dinas");
                                while ($d = mysqli_fetch_assoc($q)) {
                                    echo "<option value='{$d['kode_dinas']}'>{$d['kode_dinas']} - {$d['nama_dinas']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bahasa Pemrograman</label>
                            <input type="text" name="bahasa_pemrograman" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Database</label>
                            <input type="text" name="database_pakai" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penanggung Jawab</label>
                            <input type="text" name="penanggung_jawab" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIP</label>
                            <input type="text" name="nip" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">HP</label>
                            <input type="text" name="hp" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">High</label>
                            <input type="number" name="hight" class="form-control" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mid</label>
                            <input type="number" name="mid" class="form-control" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Low</label>
                            <input type="number" name="low" class="form-control" value="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="ket" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload Surat (PDF)</label>
                            <input type="file" name="surat" class="form-control" accept=".pdf" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload Laporan (PDF)</label>
                            <input type="file" name="laporan" class="form-control" accept=".pdf" required>
                        </div>
                        <div class="col-12 text-center mt-3">
                            <button class="btn btn-primary btn-lg px-5" type="submit"><i class="bi bi-send"></i>
                                Kirim</button>
                            <button class="btn btn-secondary btn-lg px-5" type="reset"><i
                                    class="bi bi-arrow-clockwise"></i> Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>