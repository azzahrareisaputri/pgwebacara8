<?php
// Koneksi ke MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kecamatan";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Cek apakah tabel penduduk kosong
$check = $conn->query("SELECT COUNT(*) AS total FROM penduduk");
$row = $check->fetch_assoc();

if ($row['total'] == 0) {
    // Tambahkan data contoh otomatis
    $sql_insert = "
        INSERT INTO penduduk (kecamatan, latitude, longitude, luas, jumlah_penduduk) VALUES
        ('Mantrijeron', -7.8206, 110.3648, 2.61, 21000),
        ('Kraton', -7.8099, 110.3651, 1.97, 17500),
        ('Mergangsan', -7.8134, 110.3737, 2.14, 23000),
        ('Gondokusuman', -7.7826, 110.3777, 3.31, 29000),
        ('Jetis', -7.7897, 110.3641, 2.87, 26000);
    ";

    if ($conn->query($sql_insert) === TRUE) {
        echo "✅ Data contoh berhasil ditambahkan!<br><br>";
    } else {
        echo "❌ Gagal menambah data: " . $conn->error . "<br><br>";
    }
}

// Ambil data dari tabel penduduk
$sql = "SELECT * FROM penduduk";
$result = $conn->query($sql);

// Tampilkan hasil
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='6' cellspacing='0'>
    <tr style='background-color:#eee;'>
        <th>Kecamatan</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Luas (km²)</th>
        <th>Jumlah Penduduk</th>
    </tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row["kecamatan"]."</td>
            <td>".$row["latitude"]."</td>
            <td>".$row["longitude"]."</td>
            <td align='right'>".$row["luas"]."</td>
            <td align='right'>".$row["jumlah_penduduk"]."</td>
        </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>