<?php 
include "../../src/conn.php";
if(!isset($_COOKIE["remember_meA"])){
    header("Location: logot.php");
}
if(isset($_GET["IDS"])){
    $id = $_GET['IDS'];
    $result = mysqli_query($conn,"DELETE from sertificate where ID_Sertificate = '$id'");
    if(boolval($result) === true){
        echo "<script>alert('Data Berhasil Dihapus!');window.history.go(-1);</script>";
    }else{
        echo "<script>alert('Data Gagal Dihapus!');window.history.go(-1);</script>";
    }
}elseif(isset($_GET["IDA"])){
    $ID = $_GET['IDA'];
    $result = mysqli_query($conn,"DELETE from akun where ID='$ID'");
    if(boolval($result) === true){
        echo "<script>alert('Data Berhasil Dihapus!');document.location.href = 'data.php';</script>";
    }else{
        echo "<script>alert('Data Gagal Dihapus!');document.location.href = 'data.php';</script>";
    }
}elseif(isset($_GET["IDE"])){
    $ID = $_GET["IDE"];
    $result = mysqli_query($conn,"DELETE from acara where ID='$ID'");
    if(boolval($result) === true){
        echo "<script>alert('Data Berhasil Dihapus!');document.location.href = 'acara.php';</script>";
    }else{
        echo "<script>alert('Data Gagal Dihapus!');document.location.href = 'acara.php';</script>";
    }
}else{
    header("Location: home.php");
}
?>