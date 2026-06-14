<!-- Galatia Siregar / 202432064 -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Informasi Mata Kuliah Laboratorium</title>
</head>
<body>

    <h2>Informasi Mata Kuliah Laboratorium</h2>

    <p><b>Nama :</b> Galatia Siregar</p>
    <p><b>NIM :</b> 202432064</p>

    <form method="POST">

        <label><b>Nama Mata Kuliah :</b></label><br>

        <input
            type="text"
            name="matkul"
            placeholder="Contoh: Data Warehouse"
            required>

        <br><br>

        <button type="submit">
            Cari
        </button>

    </form>

    <br>

<?php

if(isset($_POST['matkul'])){

    $matkul = strtolower(trim($_POST['matkul']));

    $lab = "";
    $nama = "";
    $kode = "";
    $sks = "";
    $deskripsi = "";

    if($matkul == "data warehouse"){

        $lab = "Information Retrieval Laboratory";
        $nama = "Data Warehouse";
        $kode = "IRL-101";
        $sks = "3 SKS";
        $deskripsi = "Mempelajari konsep data warehouse dan pengelolaan data dalam skala besar.";
    }

    elseif($matkul == "data mining"){

        $lab = "Information Retrieval Laboratory";
        $nama = "Data Mining";
        $kode = "IRL-102";
        $sks = "3 SKS";
        $deskripsi = "Mempelajari teknik penggalian informasi dan pola dari data.";
    }

    elseif($matkul == "pengantar big data"){

        $lab = "Information Retrieval Laboratory";
        $nama = "Pengantar Big Data";
        $kode = "IRL-103";
        $sks = "3 SKS";
        $deskripsi = "Mempelajari konsep, karakteristik, dan teknologi Big Data.";
    }

    elseif($matkul == "pemrograman mobile"){

        $lab = "Information Retrieval Laboratory";
        $nama = "Pemrograman Mobile";
        $kode = "IRL-104";
        $sks = "3 SKS";
        $deskripsi = "Mempelajari pengembangan aplikasi mobile berbasis Android.";
    }

    elseif($matkul == "pemrograman visual"){

        $lab = "Software Engineering Laboratory";
        $nama = "Pemrograman Visual";
        $kode = "SEL-101";
        $sks = "3 SKS";
        $deskripsi = "Mempelajari pembuatan aplikasi desktop dengan antarmuka grafis.";
    }

    elseif($matkul == "rekayasa perangkat lunak"){

        $lab = "Software Engineering Laboratory";
        $nama = "Rekayasa Perangkat Lunak";
        $kode = "SEL-102";
        $sks = "3 SKS";
        $deskripsi = "Mempelajari metode dan proses pengembangan perangkat lunak.";
    }

    elseif($matkul == "pemrograman web"){

        $lab = "Software Engineering Laboratory";
        $nama = "Pemrograman Web";
        $kode = "SEL-103";
        $sks = "3 SKS";
        $deskripsi = "Mempelajari pengembangan aplikasi berbasis web, mencakup HTML, CSS, PHP, dan database.";
    }

    elseif($matkul == "basis data"){

        $lab = "Software Engineering Laboratory";
        $nama = "Basis Data";
        $kode = "SEL-104";
        $sks = "3 SKS";
        $deskripsi = "Mempelajari konsep basis data, SQL, dan manajemen database.";
    }

    echo "<fieldset>";
    echo "<legend><b>Hasil Pencarian</b></legend>";

    if($nama != ""){

        echo "Laboratorium : $lab <br>";
        echo "Nama Mata Kuliah : $nama <br>";
        echo "Kode : $kode <br>";
        echo "SKS : $sks <br>";
        echo "Deskripsi : $deskripsi";
    }

    else{

        echo "Mata kuliah \"$matkul\" tidak ditemukan.";
    }

    echo "</fieldset>";
}

?>

</body>
</html>