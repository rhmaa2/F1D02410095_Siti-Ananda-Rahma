<?php
include "dbms.php";

$nama = $_POST['nama'];
$umur = $_POST['umur'];
$jenis = $_POST['jenisKulit'];
$email = $_POST['email'];
$rutinitas = $_POST['rutinitas'];
$pertanyaan = $_POST['pertanyaan'];
$kondisi = "";

if (isset($_POST['kondisiKulit'])) {
    $kondisi = implode(", ", $_POST['kondisiKulit']);
}

$query = "INSERT INTO konsultasi (nama, umur, jenis_kulit, kondisi_kulit, email, rutinitas, pertanyaan)
VALUES ('$nama', '$umur', '$jenis', '$kondisi', '$email', '$rutinitas', '$pertanyaan')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil disimpan!";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>