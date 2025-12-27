<?php 
    include "src/conn.php";
    if (isset($_POST["submit2"])) {
        function ubahP($data){
            global $conn;

            $email = $_GET['email'];
            $Npassword = htmlspecialchars($data["new_password"]);
            $Rpassword = htmlspecialchars($data["re_password"]);
            var_dump($email);
            if($Npassword == $Rpassword){
                // Query untuk mengubah password
                $query2 = "UPDATE akun SET PW = '$Npassword' WHERE Email = '$email'";
                $hasil2 = mysqli_query($conn, $query2);

                if (!$hasil2) {
                    echo "<script>alert('Gagal Reset Password!'); document.location.href = 'index.php'; </script>";
                } else {
                    echo "<script>alert('Reset Password Berhasil!'); document.location.href = 'index.php';</script>";
                }
            }else{
                echo "<script>alert('New Password dan Re Password tidak sama');</script>";
            }
        }

        ubahP($_POST);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: url('src/img/BG.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .reset-container {
            background: rgba(255, 255, 255, 0.2);
            padding: 75px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .reset-box h2 {
            color: #000000;
            margin-bottom: 20px;
            font-size: 30px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 30px;
            font-size: 16px;
        }

        button {
            background-color: #0066FF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #0c4eca;
        }

</style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-box">
            <h2>Forgot Password?</h2>
            <form method="POST">
                <div class="input-group">
                    <input type="password" name="new_password" placeholder="New password" required>
                </div>
                <div class="input-group">
                    <input type="password" name="re_password" placeholder="Re-password" required>
                </div>
                <button type="submit" name="submit2">UPDATE</button>
            </form>
        </div>
    </div>
</body>
</html>
