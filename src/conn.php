<?php
    $conn = mysqli_connect("localhost","root","","sertificate");
    $query = "SELECT * from akun";
    $result = $conn->query($query);
    $rows = [];
    if($result->num_rows>0){
        while($row=$result->fetch_assoc()){
            $rows[]=$row;
        }
    }
    
?>