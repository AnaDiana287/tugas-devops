
<!DOCTYPE html>
<html>
<head>
    <title>Hitung Luas Persegi Panjang</title>
</head>
<body>

    <h2>Menghitung Luas Persegi Panjang</h2>

    <form method="POST">
        <label>Masukkan Panjang:</label><br>
        <input type="number" name="panjang" required>
        <br><br>

        <label>Masukkan Lebar:</label><br>
        <input type="number" name="lebar" required>
        <br><br>

        <button type="submit" name="hitung">
            Hitung Luas
        </button>
    </form>

    <?php

    // Function 1: Menghitung luas
    function hitungLuas($panjang, $lebar) {
        return $panjang * $lebar;
    }

    // Function 2: Menampilkan hasil
    function tampilkanHasil($panjang, $lebar, $luas) {
        echo "<h3>Hasil Perhitungan</h3>";
        echo "Panjang = $panjang cm <br>";
        echo "Lebar = $lebar cm <br>";
        echo "Luas = $luas cm2";
    }

    // Program utama
    if (isset($_POST['hitung'])) {

        $panjang = (float) $_POST['panjang'];
        $lebar = (float) $_POST['lebar'];

        // Memanggil function 1
        $luas = hitungLuas($panjang, $lebar);

        // Memanggil function 2
        tampilkanHasil($panjang, $lebar, $luas);
    }

    ?>

</body>
</html>
