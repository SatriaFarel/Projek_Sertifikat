<?php 
    include "../../src/conn.php";
    if(!isset($_COOKIE["remember_meA"])){
        header("Location: logot.php");
    }
    if(isset($_POST['regis'])){
        function createA($data){
            global $conn;            

            $email = htmlspecialchars($data["email"]);
            $username = htmlspecialchars($data["username"]);
            $password = htmlspecialchars($data["password"]);
            $role = htmlspecialchars($data["role"]);
            $id = $conn->query("SELECT ID + 1 as idt FROM akun order by ID desc limit 1");
            $idt = $id->fetch_assoc();
            $ID = $idt['idt'];
            $status = "OFF";
            $token = null ;

            $gambar = upload();
            if (!$gambar) {
                gagal();
            }

            $sqlcek = "SELECT * FROM akun WHERE Email = '$email'";
            $sqlcek2 = "SELECT * FROM akun WHERE Username = '$username'";
            $hasilcek = $conn->query($sqlcek);   
            $hasilcek2 = $conn->query($sqlcek2);
            if($hasilcek->num_rows > 0 || $hasilcek2->num_rows > 0){
                echo "<script>alert('akun sudah ada');</script>";
            }else{
                //query untuk menambahkan data
                $query = "INSERT INTO akun VALUES ('$ID','$username','$email','$password', '$gambar','$role','$token','$status')";
                mysqli_query($conn, $query);
                return mysqli_affected_rows($conn);  
            }  
        }
        function upload(){
            $namafile = $_FILES['Img']['name'];
            $ukuranfile = $_FILES['Img']['size'];
            $error = $_FILES['Img']['error'];
            $tmp = $_FILES['Img']['tmp_name'];
            
            // Validasi jika tidak ada file yang diunggah
            if($error === 4){
                echo "<script>alert('Pilih gambar dulu');</script>";
                return false;
            }
    
            // Validasi ekstensi file
            $ekstensiFileValid = ['jpg', 'jpeg', 'png'];
            $ekstensifile = explode('.', $namafile);
            $ekstensifile = strtolower(end($ekstensifile));
            
            if(!in_array($ekstensifile, $ekstensiFileValid)){
                gagal();
                return false;
            }
    
            // Membuat nama file baru yang unik
            $namafilebaru = uniqid() . '.' . $ekstensifile;
    
            // Pindahkan file ke folder tujuan
            if(move_uploaded_file($tmp, '../../src/img/' . $namafilebaru)){
                return $namafilebaru;
            } else {
                gagal();
                return false;
            }
        }
        //output hasil akhir
        if(createA($_POST) > 0){
            echo "<script>alert('Akun berhasil dibuat!!'); document.location.href = 'data.php';</script>";
        }
    }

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
            background: url('../../src/img/BG.jpg') no-repeat center center fixed;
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

        .input-group input, select {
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
            <h2>REGISTER</h2>
            <form method="post" enctype="multipart/form-data">
                <div class="input-group">
                    <input type="text" placeholder="Username" name="username" required>
                </div>
                <div class="input-group">
                    <input type="email" placeholder="Email" name="email" required>
                </div>
                <div class="input-group">
                    <input type="password" placeholder="Password" name="password" required>
                </div>
                <div class="input-group">
                    <select name="role">
                        <option value="">Silahkan Pilih Level</option>
                        <option value="Admin">Admin</option>
                        <option value="User">User</option>
                    </select>
                </div>
                <div class="input-group">
                    <input type="file" name="Img" >
                </div>
                <div>
                    <button type="submit" name="regis">Register</button>
                </div>
            </form>
            <a href="data.php"><button type="submit" style="margin-top:10px;">Kembali</button></a>
        </div>
    </div>
</body>
</html>
