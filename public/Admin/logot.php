<?php
    include "../../src/conn.php";
    include "../../src/session.php";
    $username = $_SESSION['username'];
    logot($username);
?>