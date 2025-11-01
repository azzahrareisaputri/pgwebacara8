<?php
// Cek apakah form dikirim (method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Cegah error Undefined array key
    $kecamatan = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : '';
    $luas = isset($_POST['luas']) ? $_POST['luas'] : '';
    $jumlah_penduduk = isset($_POST['jumlah_penduduk']) ? $_POST['jumlah_penduduk'] : '';
    $latitude = isset($_POST['latitude']) ? $_POST['latitude'] : '';
    $longitude = isset($_POST['longitude']) ? $_POST['longitude'] : '';

    // Koneksi database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "jmlpddk";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Cek koneksi
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Pastikan semua kolom terisi
    if ($kecamatan && $luas && $jumlah_penduduk && $latitude && $longitude) {

        // Gunakan tanda kutip agar SQL tidak error
        $sql = "INSERT INTO jmlpddk (kecamatan, luas, jumlah_penduduk, latitude, longitude)
                VALUES ('$kecamatan', '$luas', '$jumlah_penduduk', '$latitude', '$longitude')";

        if ($conn->query($sql) === TRUE) {
            echo "<h3>✅ Data berhasil disimpan!</h3>";
            echo "<a href='index.html'>Kembali ke Form</a>";
        } else {
            echo "<h3>❌ Terjadi kesalahan:</h3> " . $conn->error;
        }

    } else {
        echo "<h3 style='color:red;'>⚠️ Semua kolom harus diisi!</h3>";
        echo "<a href='index.html'>Kembali ke Form</a>";
    }

    $conn->close();
    
} else {
    echo "<h3>⚠️ Akses langsung tidak diperbolehkan.</h3>";
    echo "<a href='index.html'>Kembali ke Form</a>";
}
?>