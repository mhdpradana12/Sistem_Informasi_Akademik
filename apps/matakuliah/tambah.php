<?php
session_start();
    if (isset($_POST['tambah_matakuliah'])) {
        
        //Include file koneksi, untuk koneksikan ke database
        include '../../config/database.php';
        
        //Fungsi untuk mencegah inputan karakter yang tidak sesuai
        function input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        //Cek apakah ada kiriman form dari method post
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            //Memulai transaksi
            mysqli_query($kon,"START TRANSACTION");

            $kode_matakuliah=input($_POST["kode_matakuliah"]);
            $nama_matakuliah=input($_POST["nama_matakuliah"]);
            $status=input($_POST["status"]);
            $sks=input($_POST["sks"]);

            //Menambah matakuliah
            $sql="insert into matakuliah (kode_matakuliah,nama_matakuliah,status,sks) values
            ('$kode_matakuliah','$nama_matakuliah','$status','$sks')";

            $simpan_matakuliah=mysqli_query($kon,$sql);

            //Jika berhasil lakukan commit
            if ($simpan_matakuliah) {
                mysqli_query($kon,"COMMIT");
                header("Location:../../index.php?page=matakuliah&add=berhasil");
            }
            else {
                mysqli_query($kon,"ROLLBACK");
                header("Location:../../index.php?page=matakuliah&add=gagal");
            }
        }
    }
?>

<?php
    // mengambil data matakuliah dengan kode paling besar
    include '../../config/database.php';
    $query = mysqli_query($kon, "SELECT max(id_matakuliah) as kodeTerbesar FROM matakuliah");
    $data = mysqli_fetch_array($query);
    $id_matakuliah = $data['kodeTerbesar'];
    $id_matakuliah++;
    $huruf = "M";
    $kodematakuliah = $huruf . sprintf("%03s", $id_matakuliah);
?>
<form action="apps/matakuliah/tambah.php" method="post">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <label>Kode Mata Kuliah :</label>
                <h3><?php echo $kodematakuliah; ?></h3>
                <input name="kode_matakuliah" value="<?php echo $kodematakuliah; ?>" type="hidden" class="form-control">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <label>Nama Mata Kuliah :</label>
                <input type="text" name="nama_matakuliah" class="form-control" placeholder="Masukan Nama Matakuliah" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <label>Status :</label>
                <select class="form-control" name="status" required>
                    <option value="W">Wajib</option>
                    <option value="P">Pilihan</option>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <label>Jumlah SKS :</label>
                <input type="text" name="sks" class="form-control" placeholder="Masukan Jumlah SKS" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-4">
            <button type="submit" name="tambah_matakuliah" id="Submit" class="btn btn-success"><i class="fa fa-plus"></i> Tambah</button>
            <button type="reset" class="btn btn-warning"><i class="fa fa-trash"></i> Reset</button>
        </div>
    </div>
</form>

