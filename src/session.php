<?php 
    session_start();
    $conn = mysqli_connect("localhost","root","","sertificate");
    function ceklogin(){
        if(isset($_COOKIE['remember_meA'])){
            global $conn;
            $token = $_COOKIE['remember_meA'];
            $stmt = $conn->prepare("SELECT Username from akun where Token = ?");
            $stmt->bind_param("s",$token);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->num_rows>0){
                $row = mysqli_fetch_assoc($result);
                $_SESSION['username'] = $row['Username'];
            }
        }elseif(isset($_COOKIE['remember_meU'])){
            global $conn;
            $token = $_COOKIE['remember_meU'];
            $stmt = $conn->prepare("SELECT Username from akun where Token = ?");
            $stmt->bind_param("s",$token);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->num_rows>0){
                $row = mysqli_fetch_assoc($result);
                $_SESSION['username'] = $row['Username'];
            }
        }else{
            header("Location: ../../index.php");
        }
    }
    function cekudahlogin(){
        if(isset($_COOKIE['remember_meA'])){
            header("Location: public/Admin/home.php");
            exit();
        }elseif(isset($_COOKIE['remember_meU'])){
            header("Location: public/User/home.php");
            exit();
        }
    }
    function user($username,$role,$conn){
        $token = bin2hex(random_bytes(16));
        $status="ON";
        $stmt = $conn->prepare("UPDATE akun set Token = ?,Status=? where Username = ?");
        $stmt->bind_param("sss", $token,$status,$username);
        $stmt->execute();
        if($stmt->affected_rows>0){
            $_SESSION['username'] = $username;
            if($role == "Admin"){
                $_SESSION['role'] = $role;
                $_SESSION['login_success'] = true;
                setcookie('remember_meA',$token,time()+(24*60*60),"/");
                echo"<script>alert('Login berhasil!');document.location.href='public/Admin/home.php';</script>";
            }elseif($role == "User"){
                $_SESSION['role'] = $role;
                $_SESSION['login_success'] = true;
                setcookie('remember_meU',$token,time()+(24*60*60),"/");
                echo"<script>alert('Login Berhasil!');document.location.href='public/User/home.php';</script>";
            }
        }else{
            echo"<script>alert('Login Gagal!');document.location.href='index.php';</script>";
        }
    }
    function logot($username){
        global $conn;
        session_unset();
        session_destroy();
        $query = "UPDATE akun set Token = NULL,Status = 'OFF' where Username = '$username'";
        mysqli_query($conn,$query);
        if(isset($_COOKIE['remember_meA'])){
            setcookie('remember_meA','',time()-3600,"/");
        }elseif(isset($_COOKIE['remember_meU'])){
            setcookie('remember_meU','',time()-3600,"/");
        }
        header("Location: ../../index.php");
        exit();
    }
    function ambildata(){
        global $conn;
        $username = $_SESSION['username'];
        $query = "SELECT * FROM akun WHERE Username = '$username'";
        $row = mysqli_query($conn,$query);
        $row=$row->fetch_assoc();
        return $row;
    }
    

?>