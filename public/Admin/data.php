<?php
    include "../../src/conn.php";
    include "../../src/session.php";
    if(!isset($_COOKIE["remember_meA"])){
        header("Location: logot.php");
    }
    $rows = mysqli_query($conn,"SELECT * from akun order by Level asc");
    $Token = $_COOKIE["remember_meA"];
    $row = mysqli_query($conn,"SELECT * from akun where Token='$Token'");
    $row = $row->fetch_assoc();
    ceklogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Page - Sertifikat Kita</title>
    <style>
        @font-face {
            font-family: "MyFont";
            src: url("../../src/IrishGrover-Regular.ttf") ;
            font-weight:normal;
            font-style:normal;
        }
        /* Styling untuk background */
        body,html {
            background:url("../../src/img/BG.jpg") no-repeat center center/cover;
            display: flex;
            font-family: Arial, sans-serif;
            flex-direction: column;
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
        /* Styling tabel */
        h2 {
            color: #2c3e50;
        }
        section{
            display:flex;
            justify-content:center;
            flex-direction:column;
            align-items:center;
            background:rgba(255,255,255,0.7);
            padding:20px 40px 20px 40px;
            margin:30px 0 100px 0;
            font-size:18px;
        }
        .account-cards {
            display: flex;
            flex-wrap: wrap; /* Allow wrapping to next line */
            justify-content: center; /* Center the cards */
            width: 100%;
            gap: 20px; /* Space between cards */
        }

        .account-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 250px; /* Set a maximum width for cards */
            flex: 1 1 200px; /* Allow cards to grow and shrink, but not smaller than 200px */
            text-align: center;
            transition: transform 0.2s ease-in-out;
        }

        .account-card:hover {
            transform: scale(1.05);
        }

        .profile-picture {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }

        .account-info {
            margin-bottom: 20px;
        }

        .username {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .status, .level {
            font-size: 14px;
            color: #777;
        }

        .account-actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        /* Improved Button Styles */
        .btn {
            padding: 10px;
            font-size: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            flex: 1;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .update {
            background-color: #3a8d47;
            color: white;
        }

        .update:hover {
            background-color: #35813d;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .delete {
            background-color: #e74c3c;
            color: white;
        }

        .delete:hover {
            background-color: #c0392b;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Tambah Akun Button */
        .add-account-btn {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .add-account-btn:hover {
            background-color: #2980b9;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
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
        @media (max-width: 480px) {
            .account-card {
                padding: 15px;
                max-width: 90%;
            }

            .btn, .add-account-btn {
                padding: 8px 12px;
                font-size: 14px;
            }

            footer {
                font-size: 16px;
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
            <li><a href="template.php">TEMPLATE</a></li>
            <li><a href="laporan.php">LAPORAN</a></li>
            <li><a href="acara.php">ACARA</a></li>
            <li><a href="logot.php">LOG OUT</a></li>
        </ul>
    </div>

    <!-- Container for table -->
    <section>
        <h2>Data Pengguna</h2>
        <div class="account-cards">
        <?php foreach($rows as $row): ?>
            <div class="account-card">
                <img src="../../src/img/<?= $row["Gambar"] ?>" alt="Profile Picture" class="profile-picture">
                <div class="account-info">
                    <h2 class="username"><?= $row["Username"] ?></h2>
                    <p class="status">Status: <?= $row["Status"] ?></p>
                    <p class="level">Level: <?= $row["Level"]?></p>
                </div>
                <div class="account-actions">
                    <a href="update.php?IDA=<?= $row['ID']?>">
                    <button class="btn update">Update</button>
                    </a>
                    <a href="delete.php?IDA=<?= $row['ID']?>">
                    <button onclick="return confirm('Yakin ingin menghapus ?');" class="btn delete">Delete</button>
                    </a>
                </div>
            </div>
            <?php endforeach;?>
        </div>
        <a href="register.php"><button class="add-account-btn">Tambah Akun</button></a>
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