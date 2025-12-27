<?php
    include "src/conn.php";
    include "src/session.php";
    cekudahlogin();
    if (isset($_POST['login'])) {
        // Check if all required fields are set
        if (isset($_POST['username'], $_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Prepare the statement to check username and email
            $stmt = $conn->prepare('SELECT * FROM akun WHERE PW = ? AND Username = ?');
            $stmt->bind_param('ss', $password, $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            if ($row) {
                // Compare the password directly (no hashing)
                if ($password == $row["PW"]) {
                    $role = $row["Level"];
                    user($username,$role,$conn);
                    // Redirect to home page 
                    exit; // Ensure no further code is executed
                } else {
                    echo "<script>alert('Password Salah');</script>" ;
                }
            } else {
                echo "<script>alert('Username atau Email Salah');</script>";
            }

            // Close the statement
            $stmt->close();
        }
    }

    // Close the connection
    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: verdana;
            background: url('src/img/BG.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.2);
            padding: 75px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .login-box h2 {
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
            margin-left: 0px;
            margin-right: 60px;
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

        .forgot-password {
            display: block;
            margin-top: 20px;
            font-size: 14px;
            color: #0017e2;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>LOGIN</h2>
            <form method="post">
                <div class="input-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" name="login">SIGN IN</button>
            </form>
            <a href="forgotpassword1.php" class="forgot-password">Forgot your password?</a>
        </div>
    </div>
</body>
</html>
