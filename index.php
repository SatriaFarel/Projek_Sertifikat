<?php
    include "src/session.php";
    cekudahlogin();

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

        /* Global Styling */
        html, body {
            height: 100%;
            font-family: Arial, sans-serif;
            color: #333;
            display: flex;
            background: url("src/img/BG.jpg") no-repeat center center / cover;
            flex-direction: column;
            margin: 0;
            padding: 0;
        }

        /* Styling Navbar */
        nav {
            background: white;
            height: 60px;
            display: flex;
            align-items: center;
            padding: 0 20px;
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            width: 100%;
        }

        .nama {
            margin-left: 10px;
            color: skyblue;
            font-family: "MyFont";
            font-size: 1.5em;
        }

        ul {
            display: flex;
            list-style: none;
            padding: 0;
            align-items: center;
        }

        ul li {
            margin-left: 20px;
        }

        ul li a {
            color: black;
            text-decoration: none;
            padding: 14px 16px;
            transition: background-color 0.3s;
        }

        ul li a:hover {
            background-color: blue;
        }

        .login-link {
            margin-left: auto;
            background-color: skyblue;
            color: white;
            border-radius: 5px;
            padding: 10px 15px;
        }

        /* Hero Section */
        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: calc(100vh - 80px); /* Full height minus navbar and footer */
            text-align: center;
            color: white;
            padding: 20px;
        }

        .hero h1 {
            font-size: 4em;
            margin: 10px 0;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
        }

        .hero p {
            font-size: 2em;
            margin-bottom: 20px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
        }

        .hero button {
            padding: 15px 30px;
            font-size: 1.2em;
            color: white;
            background-color: #4a90e2;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .hero button:hover {
            background-color: #357abd;
        }

        /* Footer */
        footer {
            background-color: #4a90e2;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 1em;
            font-family: "MyFont", sans-serif;
            box-shadow: 0 -4px 8px rgba(0, 0, 0, 0.2);
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        footer p {
            margin: 10px 0;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5em;
            }

            .hero p {
                font-size: 1.5em;
            }

            .hero button {
                font-size: 1em;
                padding: 10px 20px;
            }

            nav {
                height: 50px;
                padding: 0 10px;
            }

            .nama {
                font-size: 1.2em;
            }

            ul li {
                margin-left: 10px;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2em;
            }

            .hero p {
                font-size: 1.2em;
            }

            .hero button {
                font-size: 0.9em;
                padding: 8px 15px;
            }

            .nama {
                font-size: 1em;
            }

            .login-link {
                padding: 8px 12px;
            }

            footer {
                font-size: 0.8em;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <nav>
        <div class="navbar-content">
            <h1 class="nama">SertifikatKita</h1>
            <ul>
                <li><a href="login.php" class="login-link">Login</a></li>
            </ul>
        </div>
    </nav>
    <!-- Hero Section -->
    <div class="hero">
        <h1>Welcome to SertifikatKita</h1>
        <p>Get your certification today!</p>
        <button>Learn More</button>
    </div>
    <!-- Footer -->
    <footer>
        <p>&copy; 2024 SertifikatKita. All rights reserved.</p>
    </footer>
</body>
</html>
