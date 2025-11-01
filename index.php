<html>
    <body>
        <?php
            // ======== PERINTAH DASAR ========
            echo "<h3>Hallo semuanya!</h3>";

            // ======== VARIABEL ========
            $kata = "Ini Tes";
            $angka = 88;
            echo "Isi variabel kata: $kata<br>";
            echo "Isi variabel angka: $angka<br><br>";

            // ======== STRING DAN OPERATOR PENGGABUNGAN ========
            $teks = "Hallo semuanya!";
            $teks2 = "12345";
            echo $teks . " " . $teks2 . "<br><br>";

            // ======== PANJANG STRING ========
            echo "Panjang string adalah: " . strlen("Hallo semuanya!") . "<br><br>";

            // ======== POSISI STRING ========
            echo "Posisi kata 'semua' adalah: " . strpos("Hallo semuanya!", "semua") . "<br><br>";

            // ======== ARRAY NUMERIK ========
            $nama = array("Joko","Parto","Jono");
            echo $nama[1]." dan ".$nama[2]." adalah tetangga Pak ".$nama[0]."<br><br>";

            // ======== ARRAY ASOSIATIF ========
            $umur = array("Joko"=>33, "Parto"=>35, "Jono"=>29);
            echo "Umur Parto adalah ".$umur["Parto"]." tahun.<br><br>";

            // ======== ARRAY MULTIDIMENSI ========
            $keluarga = array(
                "Joko"=>array("Jojon","Joni","Joana"),
                "Parto"=>array("Parmi"),
                "Warto"=>array("Warman","Warno","Warmin")
            );
            echo $keluarga["Joko"][2]." adalah anggota keluarga Joko.<br><br>";

            // ======== PENGGUNAAN IF ELSE ========
            $d = date("D");
            if ($d == "Sat") {
                echo "Selamat berakhir pekan!<br><br>";
            } else {
                echo "Semoga hari anda menyenangkan!<br><br>";
            }

            // ======== SWITCH CASE ========
            $x = 2;
            switch ($x) {
                case 1: echo "Angka 1<br><br>"; break;
                case 2: echo "Angka 2<br><br>"; break;
                case 3: echo "Angka 3<br><br>"; break;
                default: echo "Bukan angka antara 1 sampai 3<br><br>";
            }

            // ======== PERULANGAN WHILE ========
            $i = 1;
            while($i <= 3) {
                echo "While loop ke-$i<br>";
                $i++;
            }
            echo "<br>";

            // ======== PERULANGAN DO WHILE ========
            $i = 0;
            do {
                $i++;
                echo "Do-while loop ke-$i<br>";
            } while($i < 3);
            echo "<br>";

            // ======== PERULANGAN FOR ========
            for ($i=1; $i<=3; $i++) {
                echo "For loop ke-$i<br>";
            }
            echo "<br>";

            // ======== FOREACH UNTUK ARRAY ========
            $arr = array("satu", "dua", "tiga");
            foreach ($arr as $nilai) {
                echo "Nilai: $nilai<br>";
            }
            echo "<br>";

            // ======== FUNCTION ========
            function tulisNama() {
                echo "Merapi<br><br>";
            }
            tulisNama();

            // ======== INCLUDE FILE (simulasi tanpa file eksternal) ========
            $buah = "apel";
            $warna = "hijau";
            echo "Sebuah $buah $warna<br><br>";
        ?>

        <!-- ======== FORM SEDERHANA ======== -->
        <form action="" method="post">
            Nama: <input type="text" name="nama"><br>
            Umur: <input type="text" name="umur"><br>
            <input type="submit" value="Kirim">
        </form>

        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nama = $_POST["nama"];
                $umur = $_POST["umur"];
                echo "<br>Selamat datang $nama.<br>";
                echo "Umur anda $umur tahun.<br><br>";
            }
        ?>
    </body>
</html>
