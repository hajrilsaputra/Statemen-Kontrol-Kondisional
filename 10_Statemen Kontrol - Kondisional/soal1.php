<!DOCTYPE html>
<html>
<head>
    <title>Cek Tahun Kabisat</title>
</head>
<body>
    <h1>Cek Tahun Kabisat</h1>

    <form method="post" action="">
        <label for="tahun">Masukkan Tahun:</label>
        <input type="number" name="tahun" id="tahun" required>
        <input type="submit" value="Cek">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tahun = $_POST['tahun'];

        // Mengecek apakah tahun kabisat
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            echo "<p>Tahun <strong>$tahun</strong> adalah tahun kabisat.</p>";
        } else {
            echo "<p>Tahun <strong>$tahun</strong> bukan tahun kabisat.</p>";
        }
    }
    ?>
</body>
</html>
