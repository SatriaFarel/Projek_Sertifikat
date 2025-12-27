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
        /* Custom Font */
        @font-face {
            font-family: "MyFont";
            src: url("../../src/IrishGrover-Regular.ttf");
            font-weight:normal;
            font-style:normal;
        }

        /* Global Styling */
        html, body {
            background: url("../../src/img/BG.jpg") no-repeat center center/cover;
            font-family: Arial, sans-serif;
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

        /* Section Styling */
        section {
            background: rgba(255,255,255,0.7);
            padding: 20px;
            margin: 30px 0 100px;
            font-size: 18px;
        }

        .center-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .slider-container {
            position: relative;
            width: 90%;
            max-width: 800px;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .slide {
            min-width: 100%;
        }

        .slide img {
            width: 100%;
            display: block;
            border-radius: 10px;
        }

        /* Slider Navigation Buttons */
        .prev, .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            font-size: 18px;
            border-radius: 50%;
        }

        .prev { left: 10px; }
        .next { right: 10px; }

        .prev:hover, .next:hover {
            background-color: rgba(0, 0, 0, 0.8);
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

        
        /* Responsive Styling */
        @media (max-width: 768px) {
            .navbar ul {
                display: none; /* Menyembunyikan menu di tampilan kecil */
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

    <!-- Section with Slider and Content -->
    <section>
        <div class="center-wrapper">
            <div class="slider-container">
                <div class="slider">
                    <div class="slide">
                        <img src="../../src/img/banner1.jpg" alt="Image 1">
                    </div>
                    <div class="slide">
                        <img src="../../src/img/banner2.jpg" alt="Image 2">
                    </div>
                    <div class="slide">
                        <img src="../../src/img/banner3.png" alt="Image 3">
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <button class="prev" onclick="prevSlide()">&#10094;</button>
                <button class="next" onclick="nextSlide()">&#10095;</button>
            </div>
        </div>

        <div class="content">
            <p>Sertifikat kita adalah solusi terpercaya dalam layanan sertifikasi yang menghadirkan profesionalisme, kualitas, dan kepercayaan. Kami berkomitmen untuk membantu Anda mencapai standar tertinggi dengan proses yang efisien, akurat, dan sesuai regulasi.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>Satria Farel Cipta Permata | XI RPL 1 | Kelompok 2 Sertifikat</p>
    </footer>

    <!-- JavaScript for Sidebar Toggle -->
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

        // Slider functionality
        let currentIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;

        function showSlide(index) {
            const slider = document.querySelector('.slider');
            slider.style.transform = `translateX(${-index * 100}%)`;
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            showSlide(currentIndex);
        }

        function prevSlide() {
            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            showSlide(currentIndex);
        }

        setInterval(() => {
            currentIndex = (currentIndex + 1) % totalSlides;
            showSlide(currentIndex);
        }, 2000);
    </script>
</body>
</html>
