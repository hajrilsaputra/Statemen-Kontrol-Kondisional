<html>
    <head>
        <title>Jumlah Hari dalam Bulan</title>
    </head>
    <body>
        <h1>Jumlah Hari dalam Bulan</h1>

        <?php
        $bulan = $_POST['bulan'];
        $namaBulan = "";
        $jumlahHari = 0;

        switch ($bulan) {
            case 1:
                $namaBulan = "Januari";
                $jumlahHari = 31;
                break;
            case 2:
                $namaBulan = "Februari";
                $jumlahHari = "28 atau 29 (tahun kabisat)";
                break;
            case 3:
                $namaBulan = "Maret";
                $jumlahHari = 31;
                break;
            case 4:
                $namaBulan = "April";
                $jumlahHari = 30;
                break;
            case 5:
                $namaBulan = "Mei";
                $jumlahHari = 31;
                break;
            case 6:
                $namaBulan = "Juni";
                $jumlahHari = 30;
                break;
            case 7:
                $namaBulan = "Juli";
                $jumlahHari = 31;
                break;
            case 8:
                $namaBulan = "Agustus";
                $jumlahHari = 31;
                break;
            case 9:
                $namaBulan = "September";
                $jumlahHari = 30;
                break;
            case 10:
                $namaBulan = "Oktober";
                $jumlahHari = 31;
                break;
            case 11:
                $namaBulan = "November";
                $jumlahHari = 30;
                break;
            case 12:
                $namaBulan = "Desember";
                $jumlahHari = 31;
                break;
            default:
                $namaBulan = "Tidak valid";
                $jumlahHari = "-";
                break;
        }

        echo "Bulan: $namaBulan <br>";
        echo "Jumlah hari: $jumlahHari";
        ?>
    </body>
</html>