<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Terkirim</title>
</head>
<body>
    <h1>Data Anda Telah Terkirim!</h1>
    
    <?php
        var_dump($_POST);
        var_dump(isset($_POST['nama_lengkap']));
        echo "<br>";
        var_dump(isset($_POST['alamat']));
        echo "<br>";
        var_dump(isset($_POST['tanggal_lahir']));
        echo "<br>";
        var_dump(isset($_POST['jenis_kelamin']));
        echo "<br>";
       
        if (
            isset($_POST['nama_lengkap']) && 
            isset($_POST['alamat']) &&
            isset($_POST['tanggal_lahir']) && 
            isset($_POST['jenis_kelamin'])){

            $nama = $_POST['nama_lengkap'];
            $alamat = $_POST['alamat'];
            $tanggal = $_POST['tanggal_lahir'];
            $jenisKelamin = $_POST['jenis_kelamin'];
            
            echo "<p>Halo, <strong>" . htmlspecialchars($nama) . "</strong>!</p>";
            echo "<p>Anda berada di <strong>" . htmlspecialchars($alamat) . "</strong>.</p>";
            echo "<p>Anda lahir pada tanggal <strong>" . htmlspecialchars($tanggal) . "</strong>.</p>";
            echo "<p>Berjenis Kelamin <strong>" . htmlspecialchars($jenisKelamin) . "</strong>.</p>";
        } else {
            echo "<p>Maaf, terjadi kesalahan. Data tidak lengkap.</p>";
        }
    ?>

    <a href="form.html">Kembali ke Formulir</a>
</body>
</html>