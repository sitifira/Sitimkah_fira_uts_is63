<?php
#1. Meng-koneksikan PHP ke MySQL
include("../koneksi.php");

#2. Mengambil Value dari Form Tambah
$id = $_POST['id'];
$nama_supplier = $_POST['nama_supplier'];


#3. Query Insert (proses edit data)
$query = "UPDATE supplier SET nama_supplier='$nama_supplier' WHERE id='$id'";



$tambah = mysqli_query($koneksi, $query);

#4. Jika Berhasil triggernya apa? (optional)
if ($tambah) {
    header("location:index.php");
} else {
    echo "Data Gagal ditambah";
}
?>