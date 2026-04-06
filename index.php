<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membuat Kalkulator Sederhana Dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <?php
    if(isset($_POST['hitung'])){
        $bill1 = $_POST['bill1'];
        $bill2 = $_POST['bill2'];
        $operasi =  $_POST['operasi'];
        switch ($operasi) {
            case 'tambah': $hasil = $bill1+$bill2; break;
            case 'kurang': $hasil = $bill1-$bill2; break;
            case 'kali' : $hasil = $bill1*$bill2; break;
            case 'bagi': $hasil = $bill1/$bill2; break;
        }
    }
    ?>

    <div class="kalkulator">
        <hw class="judul">Kalkulator</hw>

        <form method="post" action="index.php">
            <input type="text" name="bill1" class="bil" autocomplete="off" placeholder="Masukkan Bilangan Pertama">
            <input type="text" name="bill2" class="bil" autocomplete="off" placeholder="Masukkan Bilangan Pertama">
            <select class="opt" name="operasi">
                <option value="tambah">+</option>		
				<option value="kurang">-</option>
				<option value="kali">×</option>
				<option value="bagi">/</option>
            </select>
            <input type="submit" name="hitung" value="Hitung" class="tombol">
        </form>

        <?php if(isset($_POST['hitung'])){ ?>
        <input type="text" value="<?php echo $hasil; ?>" class="bil">
        <?php  }else{ ?>
        <input type="text" value="0" class="bil">
        <?php } ?>
        
    </div>
</body>
</html>