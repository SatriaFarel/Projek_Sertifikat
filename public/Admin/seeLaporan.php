<?php 
    // Menyertakan file koneksi dan sesi
    include "../../src/conn.php";
    include "../../src/session.php";
    if(!isset($_COOKIE["remember_meA"])){
        header("Location: logot.php");
    }
    // Mengambil data akun yang dipake saat ini
    $Token = $_COOKIE["remember_meA"];
    $akun = mysqli_query($conn,"SELECT * from akun where Token='$Token'");
    $akun = $akun->fetch_assoc();
    $id = $_GET['id'];
    if(!isset($_GET['id'])){
        header("Location: laporan.php");
    }
    
    // Fungsi untuk menjalankan query dan mengambil data dari database
    function query($query){
        // Mengambil koneksi global
        global $conn;
        // Menjalankan query database
        $result = mysqli_query($conn, $query);
        // Membuat array kosong untuk menampung hasil query
        $rows = [];
        // Memisahkan isi hasil query menjadi array per baris data
        while($row = mysqli_fetch_assoc($result)){
            $rows[]= $row;
        }
        // Mengembalikan hasil query berupa array
        return $rows;
    }

    // Menentukan jumlah data per halaman
    $dataPage = 5;
    // Mengambil semua data dari tabel sertificate
    $jumlahData = count(query("SELECT * FROM sertificate where ID_Acara = '$id'"));
    // Menghitung jumlah halaman yang diperlukan
    $jumlahPage = ceil($jumlahData / $dataPage);

    // Mengecek apakah ada parameter page yang dikirim, jika tidak, default ke halaman 1
    $page = isset($_GET["page"]) ? $_GET["page"] : 1;

    // Menghitung data awal untuk query limit
    $dataAwal = ($dataPage * $page) - $dataPage;
    $row=mysqli_query($conn,"SELECT s.ID_Sertificate, ak.Username, a.Nama_Acara, s.Tanggal, 
                        s.Pelatih, s.ID_Template 
                        FROM sertificate s 
                        JOIN akun ak ON s.ID_Peserta = ak.ID 
                        JOIN acara a ON s.ID_Acara = a.ID 
                        WHERE s.ID_Acara = '$id' 
                        ORDER BY s.ID_Sertificate ASC 
                        LIMIT $dataAwal, $dataPage;");
    // Memeriksa login session
    ceklogin();

    // Menangani pencarian jika tombol cari ditekan
    if(isset($_POST['cari'])){
        $keyword = $_POST['input'];
        $query = "SELECT s.ID_Sertificate, ak.Username, a.Nama_Acara, s.Tanggal, s.Pelatih , s.ID_Template 
                    FROM sertificate s 
                    JOIN akun ak ON s.ID_Peserta = ak.ID 
                    JOIN acara a ON s.ID_Acara = a.ID 
                    WHERE s.ID_Acara = '$id' 
                    AND (ak.Username LIKE '%$keyword%' OR a.Nama_Acara LIKE '%$keyword%' OR s.Pelatih LIKE '%$keyword%') 
                    ORDER BY s.ID_Sertificate ASC 
                    LIMIT $dataAwal, $dataPage;
                    ";
        $row = query($query);
    } else {
        // Query untuk mengambil data sertifikat berdasarkan pagination jika tidak ada pencarian
        $row = query("SELECT s.ID_Sertificate, ak.Username, a.Nama_Acara, s.Tanggal, s.Pelatih 
                    , s.ID_Template 
                    FROM sertificate s 
                    JOIN akun ak ON s.ID_Peserta = ak.ID 
                    JOIN acara a ON s.ID_Acara = a.ID 
                    WHERE s.ID_Acara = '$id' 
                    ORDER BY s.ID_Sertificate ASC 
                    LIMIT $dataAwal, $dataPage;
                    ");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Page - Sertifikat Kita</title>
    <style>
        /* Memuat font khusus */
        @font-face {
            font-family: "MyFont";
            src: url("../../src/IrishGrover-Regular.ttf");
            font-weight: normal;
            font-style: normal;
        }

        /* Styling background */
        body, html {
            background: url("../../src/img/BG.jpg") no-repeat center center/cover;
            display: flex;
            font-family: Arial, sans-serif;
            flex-direction: column;
        }

        /* Navbar and layout */
        nav {
            display: flex;
            background: white;
            align-items: center;
            justify-content:space-between;
            padding: 10px;
        }

        .nama {
            margin-left: 10px;
            color: skyblue;
            font-family: "MyFont";
        }

        /* Burger menu */
        .burger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 10px;
            z-index: 10;
            position: absolute; /* Position the burger icon */
            right: 20px; /* Adjust to move it to the far right */
        }

        .burger div {
            width: 25px;
            height: 3px;
            background-color: black;
            margin: 3px 0;
            right:0;
            transition: 0.3s;
        }

        /* Hide burger when sidebar is open */
        .hide-burger {
            display: none !important;
        }

         /* Desktop Menu Styling */
        .navbar ul {
            display: flex;
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .navbar ul li {
            margin-right: 20px;
        }

        .navbar ul li a {
            text-decoration: none;
            color: black;
            font-size: 1.1em;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            right: -100%;
            height: 100%;
            width: 250px;
            background-color: white;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.5);
            transition: right 0.3s;
            z-index: 5;
            padding-top: 20px;
        }

        .sidebar.open {
            right: 0;
        }

        .sidebar ul {
            padding: 0;
            margin: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            text-align: center;
        }

        .sidebar ul li {
            margin: 20px 0;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: black;
            font-size: 18px;
        }
        /* Account section inside sidebar */
        .account {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border-bottom: 1px solid #ccc;
            cursor: pointer;
        }
        .accountt {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            cursor: pointer;
        }
        .accountt p{
            margin-right:10px;
        }

        .account p {
            margin: 0;
            font-weight: bold;
        }

        .fotoA {
            width: 40px;
            height: 40px;
            border-radius: 10px;
        }

        .print-button {
        background-color: #4a90e2;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-bottom: 15px;
        }
        .print-button:hover {
            background-color: #357ab8;
        }
        /* Styling tabel */
        h2 {
            color: #2c3e50;
        }
        section {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            margin: 30px 0px 100px 0px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            font-size: 18px;
        }
        table {
            background-color: #f8faff;
            border-collapse: collapse;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 90%;
            margin-top: 20px;
        }
        th {
            background-color: #4a90e2;
            color: white;
            padding: 12px 15px;
            text-align: left;
        }
        td {
            padding: 12px 15px;
            color: black;
        }
        tr {
            transition: background-color 0.3s ease;
        }
        tr:nth-child(even) {
            background-color: #f0f8ff;
        }
        tr:hover {
            background-color: #d9e8f6;
        }

        /* Styling Form Pencarian */
        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        input[type="text"] {
            width: 300px;
            padding: 8px;
            border: 1px solid #4a90e2;
            border-radius: 5px;
            font-size: 16px;
        }
        button[name="cari"] {
            background-color: #4a90e2;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button[name="cari"]:hover {
            background-color: #357ab8;
        }

        /* Styling button */
        .button-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        button {
            background-color: #4a90e2;
            border: none;
            color: white;
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #357ab8;
        }
        button:active {
            transform: scale(0.95);
        }

        /* Styling Pagination */
        .indicator-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .indicator-container a {
            background-color: #4a90e2;
            color: white;
            padding: 10px 15px;
            margin: 0 5px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .indicator-container a:hover {
            background-color: #357ab8;
        }
        .indicator-container a.navAc {
            background-color: #357ab8;
        }
        /* Footer */
        footer {
            background-color: #4a90e2;
            color: white;
            padding: 20px 0px 20px 0px;
            text-align: center;
            font-size: 1em;
            font-famil y: "MyFont", sans-serif;
            box-shadow: 0 -4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            position: fixed;
            bottom: 0;
            left: 0;
        }

        footer p {
            margin: 0;
            line-height: 1.5;
        }

        
        /* Responsive Styling */
        @media (max-width: 768px) {
            .navbar ul {
                display: none; /* Menyembunyikan menu di tampilan kecil */
            }
            html, body{
                margin:0;
            }
            .accountt{display:none;}
            .burger {
                display: flex; /* Menampilkan ikon burger di tampilan kecil */
            }
        }


    </style>
</head>
<body>
    <!-- Navbar Section -->
    <nav>
        <h1 class="nama">SertifikatKita</h1>
        <!-- Burger Menu -->
        <div class="burger" id="burger" onclick="toggleSidebar()">
            <div></div>
            <div></div>
            <div></div>
        </div>

        <!-- Navbar Menu for Desktop View -->
        <div class="navbar">
            <ul>
                <li><a href="home.php">HOME</a></li>
                <li><a href="profil.php">PROFIL</a></li>
                <li><a href="data.php">DATA</a></li>
                <li><a href="template.php">CREATE SERTIFICATE</a></li>
                <li><a href="TabelSertificate.php">TABLE SERTIFICATE</a></li>
                <li><a href="laporan.php">LAPORAN</a></li>
                <li><a href="acara.php">ACARA</a></li>
            </ul>
        </div>

        <!-- Account Section -->
        <div class="accountt">
            <p><?= $akun["Username"]?></p>
            <img class="fotoA" src="../../src/img/<?= $akun['Gambar']?>">
        </div>
    </nav>

    <!-- Sidebar for Mobile View -->
    <div class="sidebar" id="sidebar">
        <!-- Account Info at top of sidebar with border separator -->
        <div class="account">
            <p><?= $akun["Username"] ?></p>
            <img class="fotoA" src="../../src/img/<?= $akun['Gambar']?>">
        </div>

        <ul>
            <li><a href="home.php">HOME</a></li>
            <li><a href="profil.php">PROFIL</a></li>
            <li><a href="data.php">DATA</a></li>
            <li><a href="template.php">TEMPLATE</a></li>
            <li><a href="laporan.php">LAPORAN</a></li>
            <li><a href="acara.php">ACARA</a></li>
            <li><a href="logot.php">LOG OUT</a></li>
        </ul>
    </div>

    <!-- Container untuk tabel -->
    <section>
        <h2>Laporan</h2>
        <!-- Pencarian -->
        <form method="post">
        <input placeholder="Masukkan Keyword...." name="input" type="text" autocomplete="off">
        <button name="cari">Cari</button>
        </form>
        <!-- Table Laporan -->
        <table class="table table-striped">
        <thead>
            <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Event</th>
            <th>Tanggal</th>
            <th>Operator</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php foreach($row as $data) : ?>
            <tr>
            <td><?= $i; ?></td>
            <td><?= $data['Username']; ?></td>
            <td><?= $data['Nama_Acara']; ?></td>
            <td><?= $data['Tanggal']; ?></td>
            <td>
                <div class="button-grid">
                    <a href="PDF.php?IDE=<?= $data['ID_Sertificate']?>"><button>Ekspor PDF</button></a>
                    <a href="cer1.php?IDS=<?= $data['ID_Sertificate']?>"><button>See Detail</button></a>
                </div>
            </td>
            </tr>
            <?php $i++;?>
            <?php endforeach;?>
        </tbody>
        </table>
        
        <!-- Pagination -->
        <div class="indicator-container">
        <?php if($page > 1) : ?>
            <a href="?page=<?= $page - 1; ?>">Previous</a>
        <?php endif; ?>

        <?php for($i = 1; $i <= $jumlahPage; $i++) : ?>
            <?php if($i == $page) : ?>
            <a href="?page=<?= $i; ?>" class="navAc"><?= $i; ?></a>
            <?php else : ?>
            <a href="?page=<?= $i; ?>"><?= $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if($page < $jumlahPage) : ?>
            <a href="?page=<?= $page + 1; ?>">Next</a>
        <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>Satria Farel Cipta Permata | XI RPL 1 | Kelompok 3 Sertifikat</p>
    </footer>

    
    <!-- Script untuk akun -->
    <script>
        let profil = document.querySelector(".accountt");
        profil.addEventListener('click', function(){
            // Tampilkan confirm dialog
            var confirmLogout = confirm("Apakah Anda yakin ingin logout?");
            if (confirmLogout) {
                // Jika pengguna setuju, arahkan ke halaman logout
                window.location.href = "logot.php";
            }
        });
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const burger = document.getElementById('burger');
            sidebar.classList.toggle('open');
            burger.classList.toggle('hide-burger');
        }

        // Close sidebar on click outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const burger = document.getElementById('burger');

            if (!sidebar.contains(event.target) && !burger.contains(event.target) && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                burger.classList.remove('hide-burger');
            }
        });
    </script>
</body>
</html>
