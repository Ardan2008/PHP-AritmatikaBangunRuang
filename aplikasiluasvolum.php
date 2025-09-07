<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="aplikasiluasvolum.css" />
    <title>Kalkulator Bangun Ruang</title>
</head>
<body>
    <div class="container">
        <h1>✨ Kalkulator Bangun Ruang ✨</h1>
        <?php
        $pilihan = isset($_POST['opsi']) ? $_POST['opsi'] : '';
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
            <select class="option" name="opsi" id="opsi" onchange="this.form.submit()">
                <option value="">-- PILIH --</option>
                <option value="kubus" <?php echo ($pilihan == 'kubus' ? 'selected' : '');?>>Kubus</option>
                <option value="balok" <?php echo ($pilihan == 'balok' ? 'selected' : '');?>>Balok</option>
                <option value="kerucut" <?php echo ($pilihan == 'kerucut' ? 'selected' : '');?>>Kerucut</option>
                <option value="tabung" <?php echo ($pilihan == 'tabung' ? 'selected' : '');?>>Tabung</option>
                <option value="bola" <?php echo ($pilihan == 'bola' ? 'selected' : '');?>>Bola</option>
            </select>
        </form>

        <?php if($pilihan == 'kubus'): ?>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
        <input type="hidden" name="opsi" value="kubus" />
        <h2 class="subjudul">Kubus</h2><br>
        <input type="text" name="sisi" placeholder="Masukkan Panjang Sisi" 
            required value="<?php echo isset($_POST['sisi']) ? htmlspecialchars($_POST['sisi']) : ''; ?>" /> 
        <br><br>
        <button type="submit" value="submit">SUBMIT</button>

        <?php
        if(isset($_POST['sisi'])){
            $sisi = $_POST['sisi'];
            if(is_numeric($sisi) && $sisi > 0){
                $luas = 6 * pow($sisi, 2);
                $volume = pow($sisi, 3);
                echo "
                    <h2>
                        Luas Permukaan Kubus adalah " . number_format($luas, 2) . " cm² <br>
                        Volume Kubus adalah " . number_format($volume, 2) . " cm³
                    </h2> 
                    <img src='image/horee.jpg' alt='kubus' width='200px'>";
            } else {
                echo "<p style='color:red;'>Masukkan angka positif yang valid untuk sisi!</p> 
                        <img src='image/sedih.jpg' alt='error' width='200px'>";
            }
            }
            ?>
        </form>

        <?php elseif($pilihan == 'balok'): ?>
    <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
        <input type="hidden" name="opsi" value="balok" />
        <h2 class="subjudul">Balok</h2><br>
        <input type="text" name="panjang" placeholder="Masukkan Panjang" 
            required value="<?php echo isset($_POST['panjang']) ? htmlspecialchars($_POST['panjang']) : ''; ?>" /> <br><br>
        <input type="text" name="lebar" placeholder="Masukkan Lebar" 
            required value="<?php echo isset($_POST['lebar']) ? htmlspecialchars($_POST['lebar']) : ''; ?>" /> <br><br>
        <input type="text" name="tinggi" placeholder="Masukkan Tinggi" 
            required value="<?php echo isset($_POST['tinggi']) ? htmlspecialchars($_POST['tinggi']) : ''; ?>" /> <br><br>
        <button type="submit" value="submit">SUBMIT</button>

        <?php
        if(isset($_POST['panjang']) && isset($_POST['lebar']) && isset($_POST['tinggi'])){
            $p = $_POST['panjang'];
            $l = $_POST['lebar'];
            $t = $_POST['tinggi'];
            
            if(is_numeric($p) && $p > 0 && is_numeric($l) && $l > 0 && is_numeric($t) && $t > 0){
                $luas = 2 * (($p * $l) + ($p * $t) + ($l * $t));
                $volume = $p * $l * $t;
                echo "
                    <h2>
                        Luas Permukaan Balok adalah " . number_format($luas, 2) . " cm² <br>
                        Volume Balok adalah " . number_format($volume, 2) . " cm³
                    </h2> 
                    <img src='image/horee.jpg' alt='balok' width='200px'>";
            } else {
                echo "<p style='color:red;'>Masukkan angka positif yang valid untuk panjang, lebar, dan tinggi!</p> 
                <img src='image/sedih.jpg' alt='error' width='200px'>";
            }
            }
            ?>
        </form>

        <?php elseif($pilihan == 'kerucut'): ?>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
        <input type="hidden" name="opsi" value="kerucut" />
        <h2 class="subjudul">Kerucut</h2><br>
        <input type="text" name="jari" placeholder="Masukkan Jari-jari" 
            required value="<?php echo isset($_POST['jari']) ? htmlspecialchars($_POST['jari']) : ''; ?>" /> <br><br>
        <input type="text" name="tinggi" placeholder="Masukkan Tinggi" 
            required value="<?php echo isset($_POST['tinggi']) ? htmlspecialchars($_POST['tinggi']) : ''; ?>" /> <br><br>
        <button type="submit" value="submit">SUBMIT</button>

        <?php
        if(isset($_POST['jari']) && isset($_POST['tinggi'])){
            $r = $_POST['jari'];
            $t = $_POST['tinggi'];

            if(is_numeric($r) && $r > 0 && is_numeric($t) && $t > 0){
                $s = sqrt(pow($r, 2) + pow($t, 2)); // garis pelukis
                $luas = M_PI * pow($r, 2) + M_PI * $r * $s;
                $volume = (1/3) * M_PI * pow($r, 2) * $t;

                echo "
                    <h2>
                        Luas Permukaan Kerucut adalah " . number_format($luas, 2) . " cm² <br>
                        Volume Kerucut adalah " . number_format($volume, 2) . " cm³
                    </h2> 
                    <img src='image/horee.jpg' alt='kerucut' width='200px'>";
            } else {
                echo "<p style='color:red;'>Masukkan angka positif yang valid untuk jari-jari dan tinggi!</p> 
                    <img src='image/sedih.jpg' alt='error' width='200px'>";
            }
            }
            ?>
        </form>

        <?php elseif($pilihan == 'tabung'): ?>
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
                <input type="hidden" name="opsi" value="tabung" />
                <h2 class="subjudul">Tabung</h2><br>
                <input type="text" name="jarijari" placeholder="Masukkan Jari - Jari Tabung" required value="<?php echo isset($_POST['jarijari']) ? htmlspecialchars($_POST['jarijari']) : ''; ?>" /> <br><br>
                <input type="text" name="tinggi" placeholder="Masukkan Tinggi Tabung" required value="<?php echo isset($_POST['tinggi']) ? htmlspecialchars($_POST['tinggi']) : ''; ?>" /> <br><br>
                <button type="submit" value="submit">SUBMIT</button>

                <?php
                if(isset($_POST['jarijari']) && isset($_POST['tinggi'])){
                    $jarijari = $_POST['jarijari'];
                    $tinggi = $_POST['tinggi'];
                    if(is_numeric($jarijari) && $jarijari > 0 && is_numeric($tinggi) && $tinggi > 0){
                        $luas = 2 * pi() * $jarijari * ($jarijari + $tinggi);
                        $volume =  pi() * pow($jarijari, 2) * $tinggi;
                        echo "
                            <h2>Luas Permukaan Tabung adalah " . number_format($luas, 2) . " cm² <br>
                            Volume Tabung adalah " . number_format($volume, 2) . " cm³</h2> 
                            <img src='image/horee.jpg' alt='tabung' width='200px'>";
                    } else {
                        echo "<p style='color:red;'>Masukkan angka positif yang valid untuk jari-jari dan tinggi!</p> <img src='image/sedih.jpg' alt='eror' width='200px'>";
                    }
                }
                ?>
            </form>

        <?php elseif($pilihan == 'bola'): ?>
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
                <input type="hidden" name="opsi" value="bola" />
                <h2 class="subjudul">Bola</h2>
                <input type="text" name="jarijari" placeholder="Masukkan Jari - Jari Bola" required value="<?php echo isset($_POST['jarijari']) ? htmlspecialchars($_POST['jarijari']) : ''; ?>" /> <br><br>
                <button type="submit" value="submit">SUBMIT</button>

                <?php
                if(isset($_POST['jarijari'])){
                    $jarijari = $_POST['jarijari'];
                    if(is_numeric($jarijari) && $jarijari > 0){
                        $luas = 4 * pi() * pow($jarijari, 2);
                        $volume = (4/3) * pi() * pow($jarijari, 3);
                        echo "
                            <h2>Luas Permukaan Bola adalah " . number_format($luas, 2) . " cm² <br>
                            Volume Bola adalah " . number_format($volume, 2) . " cm³</h2> 
                            <img src='image/horee.jpg' alt='bola' width='200px'>";
                    } else {
                        echo "<p style='color:red;'>Masukkan angka positif yang valid!</p> <img src='image/sedih.jpg' alt='eror' width='200px'>";
                    }
                }
                ?>
            </form>    
        <?php endif;?>
    </div>

    <div class="footer">
        &copy; <?=date("Y")?> Kalkulator Bangun Ruang - PHP
    </div>

    <script>
        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            var oldValues = {};
            <?php
                foreach(['jarijari','sisi','panjang','lebar','tinggi'] as $field) {
                    if (isset($_POST[$field])) {
                        echo "oldValues['$field'] = '".htmlspecialchars($_POST[$field], ENT_QUOTES)."';\n";
                    }
                }
            ?>
        <?php endif; ?>

        document.addEventListener('DOMContentLoaded', function() {
            if(typeof renderFields === 'function'){
                renderFields();
            }
        });
    </script>
</body>
</html>
