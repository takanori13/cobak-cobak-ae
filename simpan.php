<?php

include 'koneksi.php';

$kode_pentest = $_POST['kode_pentest'];
$nama_pentest = $_POST['nama_pentest'];
$kode_dinas = $_POST['kode_dinas'];
$bahasa_pemrograman = $_POST['bahasa_pemrograman'];
$database_pakai = $_POST['database_pakai'];
$tanggal = $_POST['tanggal'];
$penanggung_jawab = $_POST['penanggung_jawab'];
$nip = $_POST['nip'];
$hp = $_POST['hp'];
$email = $_POST['email'];
$hight = $_POST['hight'];
$mid = $_POST['mid'];
$low = $_POST['low'];
$ket = $_POST['ket'];

if (
    empty($_FILES['surat']['name']) ||
    empty($_FILES['laporan']['name'])
) {
    die("Surat dan Laporan wajib diupload");
}

$surat = time() . "_" . $_FILES['surat']['name'];
$laporan = time() . "_" . $_FILES['laporan']['name'];

move_uploaded_file(
    $_FILES['surat']['tmp_name'],
    "uploads/surat/" . $surat
);

move_uploaded_file(
    $_FILES['laporan']['tmp_name'],
    "uploads/laporan/" . $laporan
);

mysqli_query($conn, "
INSERT INTO pentest
(
kode_pentest,
nama_pentest,
kode_dinas,
bahasa_pemrograman,
database_pakai,
tanggal,
penanggung_jawab,
nip,
hp,
email,
hight,
mid,
low,
ket,
surat,
laporan
)
VALUES
(
'$kode_pentest',
'$nama_pentest',
'$kode_dinas',
'$bahasa_pemrograman',
'$database_pakai',
'$tanggal',
'$penanggung_jawab',
'$nip',
'$hp',
'$email',
'$hight',
'$mid',
'$low',
'$ket',
'$surat',
'$laporan'
)
");

echo "
<script>
alert('Data berhasil disimpan');
location='index.php';
</script>
";
?>