<?php
    #1. Meng-koneksikan PHP ke MySQL
    include("../koneksi.php");

    #2. Mengambil Value dari Form Edit
    $id = $_POST['id'];
    $nama_menu = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_supplier = $_POST['id_supplier'];
    $id_jenis = $_POST['id_jenis'];
    $nama_foto = isset($_FILES['nama_foto']) ? $_FILES['nama_foto']['name'] : '';
    $tmp_foto = isset($_FILES['nama_foto']) ? $_FILES['nama_foto']['tmp_name'] : '';

    if($nama_foto != ""){
        $qry = "SELECT * FROM menu WHERE id='$id'";
        $hapus_foto = mysqli_query($koneksi,$qry);
        $data = mysqli_fetch_array($hapus_foto);
        $nama_foto_hapus = $data['foto_menu'];
        if(!empty($nama_foto_hapus)) {
            $lokasi_foto = "../fotomenu/$nama_foto_hapus";
            if(file_exists($lokasi_foto)){
                unlink($lokasi_foto);
            }
        }

        #3. Query Update (proses edit data)
        $query = "UPDATE menu SET nama_menu='$nama_menu', harga='$harga', stok='$stok', 
        id_supplier='$id_supplier', id_jenis='$id_jenis', foto_menu='$nama_foto' 
        WHERE id='$id'";

        #hapus foto
        // $lokasi_foto = "../fotomenu/$nama_foto";
        // if(file_exists($lokasi_foto)){
        //     unlink($lokasi_foto);
        // }

        #tambahkan foto
        move_uploaded_file($tmp_foto,"../fotomenu/$nama_foto");
    }else{
        #3. Query Update (proses edit data)
        $query = "UPDATE menu SET nama_menu='$nama_menu', harga='$harga', stok='$stok', 
        id_supplier='$id_supplier', id_jenis='$id_jenis' 
        WHERE id='$id'";
    }

    
    $tambah = mysqli_query($koneksi,$query);

    #4. Jika Berhasil triggernya apa? (optional)
    if($tambah){
        header("location:index.php");
    }else{
        echo "Data Gagal ditambah";
    }
?>