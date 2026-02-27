<?php
include_once("../koneksi.php");
$idedit = $_GET['id'];
$qry = "SELECT * FROM menu WHERE id='$idedit'";
$edit = mysqli_query($koneksi,$qry);
$data = mysqli_fetch_array($edit);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body style="background-color:#d1e6d4">
    <?php
    include_once("../navbar.php");
    ?>

    <div class="container">
        <div class="row my-5">
            <div class="col-8 m-auto">
                <div class="card shadow p-3 mb-5 bg-body-tertiary rounded">
                    <div class="card-header">
                        <b>FORM EDIT MENU</b>
                    </div>
                    <div class="card-body">
                        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?=$data['id']?>">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nama Menu</label>
                                <input value="<?=$data['nama_menu']?>" name="nama_menu" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Harga</label>
                                <input value="<?=$data['harga']?>" name="harga" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Stok</label>
                                <input value="<?=$data['stok']?>" name="stok" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">
                            </div>
                            
                            <!-- mengabil data supplier dari database untuk ditampilkan di form edit menu -->
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Supplier</label>
                                <select class="form-control" name="id_supplier" id="">
                                    <option value="">-Pilih Supplier-</option>
                                    <?php 
                                        //kode untuk looping datat supplier
                                        include_once('../koneksi.php');
                                        $qry_sup = "SELECT * FROM supplier";
                                        $data_sup = mysqli_query($koneksi,$qry_sup);
                                        foreach($data_sup as $item_sup){
                                    ?>
                                    <option <?php echo $data['id_supplier'] == $item_sup['id'] ? 'selected' : '' ?> value="<?=$item_sup['id']?>"><?=$item_sup['nama_supplier']?></option>
                                    <?php
                                        //penutup kode looping supplier
                                        }
                                    ?>
                                </select>
                            </div>

                            <!-- mengabil data jenis menu dari database untuk ditampilkan di form edit menu -->
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Jenis Menu</label>
                                <select class="form-control" name="id_jenis" id="">
                                    <option value="">-Pilih Jenis Menu-</option>
                                    <?php 
                                        //kode untuk looping datat jenis menu
                                        include_once('../koneksi.php');
                                        $qry_jen = "SELECT * FROM jenis_menu";
                                        $data_jen = mysqli_query($koneksi,$qry_jen);
                                        foreach($data_jen as $item_jen){
                                    ?>
                                    <option <?php echo $data['id_jenis'] == $item_jen['id'] ? 'selected' : '' ?> value="<?=$item_jen['id']?>"><?=$item_jen['nama_jenis']?></option>
                                    <?php
                                        //penutup kode looping jenis menu
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Foto</label>
                                <input name="foto_menu" type="file" accept="fotomenu/*" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">
                                <div id="emailHelp" class="form-text">Abaikan jika foto tidak diubah</div>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>