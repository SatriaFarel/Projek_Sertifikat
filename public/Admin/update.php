<?php 
    include "../../src/conn.php";
    if(!isset($_COOKIE["remember_meA"])){
        header("Location: logot.php");
    }
    if(isset($_GET["IDA"])){
        $id = $_GET['IDA'];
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
                $result = mysqli_query($conn, $query);
                if(boolval($result) === true){
                    echo "<script>alert('Akun berhasil di update');document.location.href='data.php';</script>";
                }else{
                    echo "<script>alert('Akun gagal di update');document.location.href='data.php';</script>";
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
            if(update($_POST) > 0){
                echo "<script>alert('Update akun berhasil!'); window.history.back();</script>";
            }
        }
    }elseif(isset($_GET["IDS"])){
        $id=$_GET['IDS'];

        $query = "SELECT ak.Username, ak.ID as ID_Peserta , a.Nama_Acara, a.ID as ID_Acara , s.iD_Sertificate, s.Tanggal,s.Pelatih, s.ID_Sertificate from sertificate s join akun ak ON s.ID_Peserta = ak.ID join acara a on s.ID_Acara = a.ID where s.ID_Sertificate = '$id'";
        $rows = mysqli_query($conn,$query);
        $dataK = $rows->fetch_assoc();

        $acara = mysqli_query($conn,"SELECT * FROM acara");
        $akun = mysqli_query($conn,"SELECT * FROM akun where Level ='User'");

        if(isset($_POST['submit'])){
            function update($data){
                global $conn;
                $idp = $_POST['name'];
                $name = mysqli_query($conn,"SELECT Username from akun where ID = '$idp'");
                $name = $name->fetch_assoc();
                $name = $name['Username'];
                $event = $_POST['event'];
                $date = $_POST['tanggal'];
                $pj = $_POST['Pelatih'];
                $id= $_POST['ID']; 
                $result=mysqli_query($conn,"UPDATE sertificate set ID_Peserta='$idp', Nama='$name',ID_Acara='$event',Tanggal='$date',Pelatih='$pj' where ID_Sertificate = '$id'");
                if(boolval($result) === true){
                    echo "<script>alert('Sertificate berhasil di update');window.history.go(-2);</script>";
                    exit;
                }else{
                    echo "<script>alert('Sertificate gagal di update');window.history.go(-2);</script>";
                    exit;
                }
            }
            update($_POST);

        }
    }elseif(isset($_GET["IDE"])){
        $ID = $_GET["IDE"];
        $query=mysqli_query($conn,"SELECT * from acara where ID = '$ID'");
        $row = $query->fetch_assoc();
        if(isset($_POST["submit"])){
            $id = htmlspecialchars($_POST["id"]);
            $acara = htmlspecialchars($_POST["nama_acara"]);
            $query2 = mysqli_query($conn,"UPDATE acara set Nama_Acara = '$acara' where ID = '$id'");
            if(boolval($result) === true){
                echo "<script>alert('Acara berhasil di update');document.location.href='acara.php';</script>";
            }else{
                echo "<script>alert('Acara gagal di update');document.location.href='acara.php';</script>";
            }
        }
    }else{
        header("Location: home.php");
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

        form{
            margin-bottom:10px;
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
    <?php if(isset($_GET["IDA"])):?>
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
                        <select name="role">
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
                        <button type="submit" name="submit">Ubah Akun</button>
                    </div>
                </form>
                <button type="submit" onclick="window.location.href='data.php';" formonvalidate>Kembali</button>
            </div>
        </div>
    <?php endif;?>
    <?php if(isset($_GET["IDS"])):?>
        <div class="login-container">
            <div class="login-box">
                <h2>Update Sertificate</h2>
                <form method="post">
                    <div class="input-group">
                        <input type="text" value="<?= $dataK['ID_Sertificate']?>" name="ID" hidden required>
                    </div>
                    <div class="input-group">
                        <select name="name">
                            <option value="<?= $dataK['ID_Peserta']?>"><?= $dataK['Username']?></option>
                            <?php while($row = mysqli_fetch_assoc($akun)) :?>
                            <option value="<?= $row['ID']?>"><?= $row['Username'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="event">
                            <option value="<?= $dataK['ID_Acara']?>"><?= $dataK['Nama_Acara']?></option>
                            <?php while($data = mysqli_fetch_assoc($acara)) :?>
                            <option value="<?= $data['ID']?>"><?= $data['Nama_Acara'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <input type="text" value="<?= $dataK['Pelatih']?>" name="Pelatih" required>
                    </div>
                    <div class="input-group">
                        <input type="date" value="<?= $dataK['Tanggal']?>" name="tanggal" required>
                    </div>
                    <button type="submit" name="submit">Ubah Sertificate</button>
                </form>
                <a href="template.php" class="forgot-password"><button>Kembali</button></a>
            </div>
        </div>
    <?php endif;?>
    <?php if(isset($_GET["IDE"])):?>
        <div class="login-container">
            <div class="login-box">
                <h2>Update Acara</h2>
                <form method="post">
                    <div class="input-group">
                        <input type="text" hidden name="id" value="<?= $row['ID']?>">
                    </div>
                    <div class="input-group">
                        <input type="text" name="nama_acara" value="<?= $row['Nama_Acara']?>" required>
                    </div>
                    <div>
                        <button type="submit" name="submit">Ubah Acara</button>
                    </div>
                </form>
                <button type="submit" onclick="window.location.href='acara.php';" formonvalidate>Kembali</button>
            </div>
        </div>
    <?php endif;?>
</body>
</html>
