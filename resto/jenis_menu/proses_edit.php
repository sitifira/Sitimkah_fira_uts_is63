<?php
#1. Meng-koneksikan PHP ke MySQL
include("../koneksi.php");

#2. Mengambil Value dari Form Tambah
$id = $_POST['id'];
$nama_jenis = $_POST['nama_jenis'];


#3. Query Insert (proses edit data)
$query = "UPDATE jenis_menu SET nama_jenis='$nama_jenis' WHERE id='$id'";



$tambah = mysqli_query($koneksi, $query);

#4. Jika Berhasil triggernya apa? (optional)
if ($tambah) {
    header("location:index.php");
} else {
    echo "Data Gagal ditambah";
}
?>