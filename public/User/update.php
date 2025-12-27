<?php 
    include "../../src/conn.php";
    include "../../src/session.php";
    if(!isset($_COOKIE["remember_meU"])){
        header("Location: logot.php");
    }
    $id = $_GET['ID'];
    $row = mysqli_query($conn,"SELECT * from akun where ID = '$id'");
    $row = $row->fetch_assoc();
    if(isset($_POST['submit'])){
        function update($data) {
            global $conn;
        
            $email = htmlspecialchars($data["email"]);
            $username = htmlspecialchars($data["username"]);
            $password = htmlspecialchars($data["password"]);
            $role = htmlspecialchars($data["role"]);
            $id = htmlspecialchars($data['id']);
        
            // Periksa apakah ada gambar yang diupload
            if ($_FILES['Img']['error'] === 4) {
                // Jika tidak ada gambar baru, tetap gunakan gambar lama
                $gambar = $data['gambar_lama'];
            } else {
                // Jika ada gambar baru, upload gambar
                $gambar = upload();
                if (!$gambar) {
                    gagal();
                }
            }
        
            // Query untuk memperbarui data
            $query = "UPDATE akun SET Username='$username', Email='$email', PW='$password', Level='$role', Gambar='$gambar' WHERE ID='$id'";
            mysqli_query($conn, $query);
        
            return mysqli_affected_rows($conn);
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
        if(update($_POST) > 0){
            echo "<script>alert('Update akun berhasil!'); document.location.href = 'profil.php';</script>";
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
            <h2>Update Akun</h2>
            <form method="post" enctype="multipart/form-data">
                <div class="input-group">
                    <input type="text" hidden name="id" value="<?= $row['ID']?>">
                </div>
                <div class="input-group">
                    <input type="text" name="username" value="<?= $row['Username']?>" required>
                </div>
                <div class="input-group">
                    <input type="email" value="<?= $row['Email']?>"  name="email" required>
                </div>
                <div class="input-group">
                    <input type="password" value="<?= $row['PW']?>" name="password" required>
                </div>
                <div class="input-group">
                    <select name="role" hidden>
                        <option value="<?= $row['Level']?>"><?= $row['Level']?></option>
                        <option value="Admin">Admin</option>
                        <option value="User">User</option>
                    </select>
                </div>
                <div class="input-group">
                    <input type="file" name="Img">
                    <input type="hidden" name="gambar_lama" value="<?= $row['Gambar'] ?>">
                </div>
                <div>
                    <button type="submit" name="submit">Register</button>
                    <button type="submit" onclick="window.location.href='data.php';" formonvalidate>Kembali</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
