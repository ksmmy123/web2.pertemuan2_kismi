<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Registrasi</title>
</head>
<body>
    <?php 
    $kembali = "<a href= 'formregistrasi.php'>kembali</a>";
    if ($_POST['nama']==""){
        echo "Maaf...nama tidak boleh kosong" ."<br>". $kembali;
    }else if ($_POST['email']==""){
        echo "Maaf...email tidak boleh kosong" ."<br>". $kembali;
    }else if ($_POST['alamat']==""){
        echo "Maaf...alamat tidak boleh kosong" ."<br>". $kembali;
    }
    else{
    ?>
    <h2>Registrasi Berhasil</h2>
    <table border="1">
        <tr>
            <td>nama</td>
            <td><?php echo $_POST['nama'];?></td>
        </tr>
        <tr>
            <td>email</td>
            <td><?php echo $_POST['email'];?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?php echo $_POST['alamat']; ?></td>
        </tr>
        <tr>
        <tr>
            <td></td>
            <td><a href="formregistrasi.php">Kembali</a></td>
        </tr>
    </table>
    <?php
    }
    ?>
</body>
</html>