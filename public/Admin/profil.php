<?php 
    include "../../src/conn.php";
    include "../../src/session.php";
    if(!isset($_COOKIE["remember_meA"])){
        header("Location: logot.php");
    }
    ceklogin();
    $row = ambildata();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Kita</title>
    <style>
        @font-face {
            font-family: "MyFont";
            src: url("../../src/IrishGrover-Regular.ttf") ;
            font-weight:normal;
            font-style:normal;
        }
        html, body{
            background:url("../../src/img/BG.jpg") no-repeat center center/cover;
            font-family: Arial, sans-serif;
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

        section {
            background: rgba(255, 255, 255, 0.8);
            padding: 30px 40px;
            margin: 30px 0 100px 0;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            font-family: Verdana, sans-serif;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .profil {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 22px;
            color: #333;
        }
        .fotoP {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            object-fit: cover;
        }
        .Mdata {
            display: flex;
            justify-content: space-around;
            flex-direction: row;
            gap: 20px;
            margin-top: 20px;
        }
        .data {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
            width: 100%; 
            margin-right:10px;
        }
        .data label {
            font-size: 14px;
            color: #555;
            margin-bottom: 5px;
        }
        .data input {
            width: 100%;
            height: 35px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 16px;
            color: #333;
            background: #f9f9f9;
        }
        .data input:disabled {
            background: #f0f0f0;
            color: #777;
        }
        .operator {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .ubah {
            width: 150px;
            height: 45px;
            font-size: 16px;
            font-weight: bold;
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .ubah:hover {
            background-color: #3a78c2;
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

        /* Show burger and hide navbar on mobile */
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

    <!-- Sidebar for Mobile View -->
    <div class="sidebar" id="sidebar">
        <!-- Account Info at top of sidebar with border separator -->
        <div class="account">
            <p><?= $row["Username"] ?></p>
            <img class="fotoA" src="../../src/img/<?= $row['Gambar']?>">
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

    <section>
        <div>
            <div class="profil">
                <img class="fotoP" src="../../src/img/<?= $row['Gambar']?>">
                <p><?= $row['Username']; ?></p>
            </div>
            <div class="Mdata">
                <div class="data">
                    <label for="">Username</label><input disabled type="text" value="<?= $row['Username'] ?>">
                    <label for="">Password</label><input disabled type="password" value="<?= $row['PW'] ?>">
                </div>
                <div class="data">
                    <label for="">Email</label><input disabled type="text" value="<?= $row['Email']?>">
                    <label for="">Level</label><input disabled type="text" value="<?= $row['Level'] ?>">
                </div>
            </div>
            <div class="operator">
                <a href="update.php?IDA=<?= $row['ID']?>"><button class="ubah">Ubah Akun</button></a>
            </div>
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