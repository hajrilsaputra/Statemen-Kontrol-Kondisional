<!DOCTYPE html>
<html>
<head>
    <title>Hitung Upah Karyawan</title>
</head>
<body>
    <h1>Hitung Upah Karyawan per Minggu</h1>

    <form method="post" action="">
        <label for="jam">Masukkan jumlah jam kerja selama seminggu:</label>
        <input type="number" name="jam" id="jam" required>
        <input type="submit" value="Hitung Upah">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jam = $_POST['jam'];
        $upah_per_jam = 2000;
        $upah_lembur = 3000;
        $batas_jam_normal = 48;

        if ($jam <= $batas_jam_normal) {
            $total_upah = $jam * $upah_per_jam;
        } else {
            $jam_lembur = $jam - $batas_jam_normal;
            $total_upah = ($batas_jam_normal * $upah_per_jam) + ($jam_lembur * $upah_lembur);
        }

        echo "<p>Total jam kerja: <strong>$jam</strong> jam</p>";
        echo "<p>Total upah yang diterima: <strong>Rp " . number_format($total_upah, 0, ',', '.') . "</strong></p>";
    }
    ?>
</body>
</html>
