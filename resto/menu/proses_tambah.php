<?php
include("../koneksi.php");

# Ambil data dari form
$nama_menu   = $_POST['nama_menu'];
$harga       = $_POST['harga'];
$stok        = $_POST['stok'];
$id_supplier = $_POST['nama_supplier'];
$id_jenis    = $_POST['nama_jenis'];

// Handle file upload only if a file was selected
if (!empty($_FILES['foto_menu']['name']) && $_FILES['foto_menu']['error'] == 0) {
    $foto_menu = $_FILES['foto_menu']['name'];
    $tmp_foto  = $_FILES['foto_menu']['tmp_name'];
    
    # Upload foto
    move_uploaded_file($tmp_foto,"../fotomenu/".$foto_menu);
    
    # Query insert with foto
    $query = "INSERT INTO menu 
              (nama_menu, harga, stok, id_supplier, id_jenis, foto_menu)
              VALUES 
              ('$nama_menu','$harga','$stok','$id_supplier','$id_jenis','$foto_menu')";
} else {
    # Query insert without foto
    $query = "INSERT INTO menu 
              (nama_menu, harga, stok, id_supplier, id_jenis)
              VALUES 
              ('$nama_menu','$harga','$stok','$id_supplier','$id_jenis')";
}



$tambah = mysqli_query($koneksi,$query);

if($tambah){
    header("location:index.php");
}else{
    echo "Data Gagal ditambah";
}
?>