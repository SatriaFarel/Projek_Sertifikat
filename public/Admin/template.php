<?php 
    include "../../src/conn.php";
    include "../../src/session.php";
    if(!isset($_COOKIE["remember_meA"])){
        header("Location: logot.php");
    }
    $Token = $_COOKIE["remember_meA"];
    $row = mysqli_query($conn,"SELECT * from akun where Token='$Token'");
    $row = $row->fetch_assoc();
    ceklogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SertifikatKita</title>
    <style>
        /* Font Custom */
        @font-face {
            font-family: "MyFont";
            src: url("../../src/IrishGrover-Regular.ttf");
            font-weight: normal;
            font-style: normal;
        }

        /* Background halaman */
        html, body {
            background: url("../../src/img/BG.jpg") no-repeat center center / cover;
            font-family: Arial, sans-serif;
            color: #333;
        }

        /* Navbar and layout */
        nav {
            display: flex;
            background: white;
            align-items: center;
            justify-content: space-between;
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
        }

        .burger div {
            width: 25px;
            height: 3px;
            background-color: black;
            margin: 3px 0;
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

        .account p {
            margin: 0;
            font-weight: bold;
        }
        .accountt p{
            margin-right:10px;
        }

        .fotoA {
            width: 40px;
            height: 40px;
            border-radius: 10px;
        }

        /* Section Sertifikat */
        section {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            margin: 30px auto 100px auto;
            max-width: 900px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        section h1 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 25px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Grid Galeri Sertifikat */
        .certificate-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            justify-items: center;
        }

        /* Card Sertifikat */
        .certificate {
            text-align: center;
            width: 250px;
            text-decoration: none;
            color: #333;
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .certificate img {
            width: 250px;
            height: 150px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .certificate p {
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #34495e;
        }

        /* Hover Effect on Certificate */
        .certificate:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        /* Footer */
        footer {
            background-color: #4a90e2;
            color: white;
            padding: 20px 0px 20px 0px;
            text-align: center;
            font-size: 1em;
            font-family: "MyFont", sans-serif;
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

        /* Improved Responsiveness */
      @media (max-width: 768px) {
        nav .navbar { display: none; }
        .accountt{display:none;}
        .burger { display: flex; }
        body,html{margin:0;}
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
            <p><?= $row["Username"]?></p>
            <img class="fotoA" src="../../src/img/<?= $row['Gambar']?>">
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <!-- Account Info at top of sidebar with border separator -->
        <div class="account">
            <p><?= $row["Username"] ?></p>
            <img class="fotoA" src="../../src/img/<?= $row['Gambar']?>">
        </div>

        <!-- Sidebar navigation links -->
        <ul>
            <li><a href="home.php">HOME</a></li>
            <li><a href="profil.php">PROFIL</a></li>
            <li><a href="data.php">DATA</a></li>
            <li><a href="template.php">CREATE SERTIFICATE</a></li>
            <li><a href="TabelSertificate.php">TABLE SERTIFICATE</a></li>
            <li><a href="laporan.php">LAPORAN</a></li>
            <li><a href="acara.php">ACARA</a></li>
            <li><a href="logot.php">LOG OUT</a></li>
        </ul>
    </div>

    <section>
        <h1>Template Sertifikat</h1>
        <div class="certificate-gallery">
            <a href="create.php?cer=1" class="certificate">
                <img src="../../src/img/sertif1.png" alt="Template Sertifikat 1">
                <p>Template 1</p>
            </a>
            <a href="create.php?cer=2" class="certificate">
                <img src="../../src/img/sertif2.png" alt="Template Sertifikat 2">
                <p>Template 2</p>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>Satria Farel Cipta Permata | XI RPL 1 | Kelompok 2 Sertifikat</p>
    </footer>

    <script>
        let profil = document.querySelector(".accountt")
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
