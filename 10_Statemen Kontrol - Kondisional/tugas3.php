<!DOCTYPE html>
<html>
<head>
    <title>Hitung Upah Karyawan Berdasarkan Golongan</title>
</head>
<body>
    <h1>Hitung Upah Karyawan Berdasarkan Golongan</h1>

    <form method="post" action="">
        <label for="jam">Masukkan jumlah jam kerja selama seminggu:</label>
        <input type="number" name="jam" id="jam" required><br><br>

        <label for="golongan">Pilih Golongan Karyawan:</label>
        <select name="golongan" id="golongan" required>
            <option value="">-- Pilih Golongan --</option>
            <option value="A">Golongan A</option>
            <option value="B">Golongan B</option>
            <option value="C">Golongan C</option>
            <option value="D">Golongan D</option>
        </select><br><br>

        <input type="submit" value="Hitung Upah">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jam = $_POST['jam'];
        $golongan = $_POST['golongan'];
        $upah_lembur = 3000;
        $batas_jam_normal = 48;

        // Tentukan upah per jam berdasarkan golongan
        switch ($golongan) {
            case 'A':
                $upah_per_jam = 4000;
                break;
            case 'B':
                $upah_per_jam = 5000;
                break;
            case 'C':
                $upah_per_jam = 6000;
                break;
            case 'D':
                $upah_per_jam = 7500;
                break;
            default:
                $upah_per_jam = 0;
        }

        // Hitung total upah
        if ($jam <= $batas_jam_normal) {
            $total_upah = $jam * $upah_per_jam;
            $jam_lembur = 0;
        } else {
            $jam_lembur = $jam - $batas_jam_normal;
            $total_upah = ($batas_jam_normal * $upah_per_jam) + ($jam_lembur * $upah_lembur);
        }

        // Tampilkan hasil
        echo "<hr>";
        echo "<h2>Hasil Perhitungan</h2>";
        echo "<p>Golongan: <strong>$golongan</strong></p>";
        echo "<p>Jam kerja: <strong>$jam</strong> jam</p>";
        echo "<p>Jam lembur: <strong>$jam_lembur</strong> jam</p>";
        echo "<p>Upah per jam: <strong>Rp " . number_format($upah_per_jam, 0, ',', '.') . "</strong></p>";
        echo "<p>Upah lembur per jam: <strong>Rp " . number_format($upah_lembur, 0, ',', '.') . "</strong></p>";
        echo "<p>Total upah yang diterima: <strong>Rp " . number_format($total_upah, 0, ',', '.') . "</strong></p>";
    }
    ?>
</body>
</html>
