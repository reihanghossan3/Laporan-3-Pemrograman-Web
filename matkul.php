<?php
// Reihan Muhammad Ghossan - 202332084
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Mata Kuliah</title>
</head>
<body>
    <h3>Reihan Muhammad Ghossan | 202332084</h3>
    <form method="POST" action="">
        <label for="matkul">Masukkan Nama Mata Kuliah:</label><br><br>
        <input type="text" id="matkul" name="matkul" placeholder="Cari mata kuliah..." required>
        <button type="submit">Cari</button>
    </form>
    <br>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $input_matkul = strtolower(trim($_POST["matkul"]));

        $nama_lab = "";
        $nama_mk = "";
        $kode_mk = "";
        $sks = "";
        $deskripsi = "";
        $ditemukan = true;

        if ($input_matkul == "data warehouse") {
            $nama_lab = "Information Retrieval Laboratory";
            $nama_mk = "Data Warehouse";
            $kode_mk = "IR101"; $sks = 3;
            $deskripsi = "Mempelajari konsep dan implementasi gudang data.";
        } elseif ($input_matkul == "data mining") {
            $nama_lab = "Information Retrieval Laboratory";
            $nama_mk = "Data Mining";
            $kode_mk = "IR102"; $sks = 3;
            $deskripsi = "Penambangan informasi berharga dari kumpulan data yang besar.";
        } elseif ($input_matkul == "pengantar big data") {
            $nama_lab = "Information Retrieval Laboratory";
            $nama_mk = "Pengantar Big Data";
            $kode_mk = "IR103"; $sks = 2;
            $deskripsi = "Pengenalan teknologi dan ekosistem Big Data.";
        } elseif ($input_matkul == "pemrograman mobile") {
            $nama_lab = "Information Retrieval Laboratory";
            $nama_mk = "Pemrograman Mobile";
            $kode_mk = "IR104"; $sks = 3;
            $deskripsi = "Pengembangan aplikasi untuk perangkat bergerak.";
        } elseif ($input_matkul == "pemrograman visual") {
            $nama_lab = "Software Engineering Laboratory";
            $nama_mk = "Pemrograman Visual";
            $kode_mk = "SE201"; $sks = 3;
            $deskripsi = "Pemrograman menggunakan antarmuka grafis (GUI).";
        } elseif ($input_matkul == "rekayasa perangkat lunak") {
            $nama_lab = "Software Engineering Laboratory";
            $nama_mk = "Rekayasa Perangkat Lunak";
            $kode_mk = "SE202"; $sks = 3;
            $deskripsi = "Siklus hidup pengembangan sistem dan manajemen proyek software.";
        } elseif ($input_matkul == "pemrograman web") {
            $nama_lab = "Software Engineering Laboratory";
            $nama_mk = "Pemrograman Web";
            $kode_mk = "SE203"; $sks = 3;
            $deskripsi = "Mempelajari fundamental dan implementasi teknologi web.";
        } elseif ($input_matkul == "basis data") {
            $nama_lab = "Software Engineering Laboratory";
            $nama_mk = "Basis Data";
            $kode_mk = "SE204"; $sks = 3;
            $deskripsi = "Manajemen dan perancangan sistem basis data relasional.";
        } else {
            $ditemukan = false;
        }

        if ($ditemukan) {
            echo "<fieldset>";
            echo "<legend>Informasi Mata Kuliah</legend>";
            echo "<strong>Laboratorium:</strong> " . $nama_lab . "<br>";
            echo "<strong>Nama Mata Kuliah:</strong> " . $nama_mk . "<br>";
            echo "<strong>Kode Mata Kuliah:</strong> " . $kode_mk . "<br>";
            echo "<strong>Jumlah SKS:</strong> " . $sks . "<br>";
            echo "<strong>Deskripsi:</strong> " . $deskripsi . "<br>";
            echo "</fieldset>";
        } else {
            echo "<p>Mata kuliah \"<strong>" . htmlspecialchars($_POST["matkul"]) . "</strong>\" tidak ditemukan.</p>";
        }
    }
    ?>
</body>
</html>