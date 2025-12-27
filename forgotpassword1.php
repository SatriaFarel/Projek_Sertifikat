<?php 
    include "src/conn.php";
    if (isset($_POST["submit"])) {
        function forget($data){
            global $conn;
    
            $email = htmlspecialchars($data['email']);
    
            // Query untuk memeriksa apakah email ada di database
            $query = "SELECT * FROM akun WHERE Email = '$email'";
            $hasil = mysqli_query($conn, $query);
    
            // Periksa apakah query berhasil
            if (!$hasil) {
                die("<script>alert('Query Error: " . mysqli_error($conn) . "');</script>");
            }
    
            // Jika email ditemukan
            if (mysqli_num_rows($hasil) > 0) {
                header("Location: ForgotPassword2.php?email=".$email);
            } else {
                echo "<script>alert('Akun tidak terdaftar');</script>";
            }
        }
    
        forget($_POST);
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,html {
            font-family: Arial, sans-serif;
            background: url('src/img/BG.jpg') no-repeat center center fixed;
            background-size: cover;
            height:100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .reset-container {
            background: rgba(255, 255, 255, 0.3);
            padding: 50px;
            border-radius: 20px;
            width: 500px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        h2 {
            color: #000000;
            margin-bottom: 20px;
            font-size: 24px;
        }

        p {
            margin-bottom: 20px;
            color: #333;
            font-size: 14px;
        }

        input[type="email"] {
            width: 300px;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 30px;
            font-size: 16px;
            color: #000; /* Dark text for visibility */
            margin-bottom:10px;
        }
        button {
            background-color: #0066FF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            width: 200px;
        }

        button:hover {
            background-color: #004db3;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <h2>Forgot Password?</h2>
        <p>Input your email and get your new password</p>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit" name="submit">Konfirmasi</button>
        </form>
    </div>
</body>
</html>
