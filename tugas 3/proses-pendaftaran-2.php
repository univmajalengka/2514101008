<?php
include "koneksi.php";

if (isset($_POST['daftar'])) {

    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah = trim($_POST['sekolah_asal']);

    if (
        empty($nama) ||
        empty($alamat) ||
        empty($jk) ||
        empty($agama) ||
        empty($sekolah)
    ) {
        die("Semua data wajib diisi!");
    }

    $sql = "INSERT INTO calon_siswa
    (nama, alamat, jenis_kelamin, agama, sekolah_asal)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($db));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Data berhasil disimpan!</h2>";
        echo "<a href='form-daftar.php'>Kembali ke formulir</a>";
    } else {
        echo "Gagal menyimpan data: " .
        mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

} else {
    echo "Formulir belum dikirim!";
}
?>