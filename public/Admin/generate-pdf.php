<?php
    include "../../src/conn.php";
    require "../../src/dompdf/autoload.inc.php";
    if(!isset($_COOKIE["remember_meA"])){
        header("Location: logot.php");
    }
    use Dompdf\Dompdf;
    use Dompdf\Options;
    session_start();

    if (isset($_GET['ID'])) {
        $id = $_GET['ID'];
        $row = mysqli_query($conn, "SELECT * from sertificate where ID_Sertificate = '$id'");
        $row = $row->fetch_assoc();
        $name = $row['Nama'];
        $acara = $row['ID_Acara'];
        $acara = mysqli_query($conn, "SELECT Nama_Acara from acara where ID = '$acara'");
        $Nevent = $acara->fetch_assoc();
        $Nevent = $Nevent['Nama_Acara'];
        $date = $row['Tanggal'];
        $pj = $row['Pelatih'];
        $idc = $row['ID_Template'];
        $idp = $row["ID_Peserta"];

        // Definisikan opsi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        // Buat instance Dompdf
        $dompdf = new Dompdf($options);

        // Tentukan path ke template yang sesuai berdasarkan $id
        $template_path = '';

        if($idc == 1) {
            $template_path = 'cer1.php';
        } elseif ($idc == 2) {
            $template_path = 'cer2.php';
        } elseif ($idc == 3) {
            $template_path = 'cer3.php';
        }

        // Load HTML dari file template
        ob_start(); // Mulai output buffering
        include($template_path); // Masukkan template
        $html = ob_get_clean(); // Get the content of the buffer and clean it

        // Load HTML ke Dompdf
        $dompdf->loadHtml($html);

        // Set ukuran kertas (opsional)
        $dompdf->setPaper('A4', 'landscape');

        // Render PDF
        $dompdf->render();
        // Ambil nilai ID_Sertificate terbesar
        $result = mysqli_query($conn, "SELECT MAX(ID_Sertificate) as max_id FROM sertificate");

        // Cek apakah ada hasil
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $id = intval($row['max_id']) + 1; // Ambil ID terbesar, lalu tambah 1
        } else {
            $id = 1; // Jika tidak ada data, mulai dari 1
        }
        // Tampilkan PDF di browser
        $dompdf->stream("output.pdf", array("Attachment" => true));
        header("Location: template.php");
    } elseif (isset($_POST['idp'])) {
        // Ambil data dari form
        $id = $_POST['idp'];
        $name = mysqli_query($conn,"SELECT Username from akun where ID = '$id'");
        $name = $name->fetch_assoc();
        $name = $name["Username"];
        $Nevent = $_POST['event'];
        $acara = mysqli_query($conn, "SELECT ID from acara where Nama_Acara = '$Nevent'");
        $acara = $acara->fetch_assoc();
        $acara = $acara['ID'];
        $acara = (int)$acara;
        $date = $_POST['date'];
        $pj = $_POST['pj'];
        $idc = $_POST['idc'];
        $idp = $_POST['idp'];

        // Ambil nilai ID_Sertificate terbesar
        $result = mysqli_query($conn, "SELECT MAX(ID_Sertificate) as max_id FROM sertificate");

        // Cek apakah ada hasil
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $id = intval($row['max_id']) + 1; // Ambil ID terbesar, lalu tambah 1
        } else {
            $id = 1; // Jika tidak ada data, mulai dari 1
        }

        // Lakukan query INSERT, pastikan variabel lain ($idc, $name, $event, $pj, $date) sudah terdefinisi
        $hasil = mysqli_query($conn, "INSERT INTO sertificate VALUES ('$id', '$idc','$idp' , '$acara', '$name', '$pj', '$date')");
        if($hasil){
            echo "<script>alert('Sertificate berhasil dibuat!');document.location.href = 'cer1.php?CS=" . $id . "'</script>";
            exit;
        }else{
            echo "<script>alert('Sertificate gagal dibuat!');document.location.href = 'home.php'</script>";
        }
        } else {
            header("Location: template.php");
        }

    // Definisikan opsi Dompdf
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    // Buat instance Dompdf
    $dompdf = new Dompdf($options);

    // Tentukan path ke template yang sesuai berdasarkan $id
    $template_path = '';

    if($idc == 1) {
        $template_path = 'cer1.php';
    } elseif ($idc == 2) {
        $template_path = 'cer2.php';
    } elseif ($idc == 3) {
        $template_path = 'cer3.php';
    }

    // Load HTML dari file template
    ob_start(); // Mulai output buffering
    include($template_path); // Masukkan template
    $html = ob_get_clean(); // Get the content of the buffer and clean it

    // Load HTML ke Dompdf
    $dompdf->loadHtml($html);

    // Set ukuran kertas (opsional)
    $dompdf->setPaper('A4', 'landscape');

    // Render PDF
    $dompdf->render();

    // Ambil nilai ID_Sertificate terbesar
    $result = mysqli_query($conn, "SELECT MAX(ID_Sertificate) as max_id FROM sertificate");

    // Cek apakah ada hasil
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id = intval($row['max_id']) + 1; // Ambil ID terbesar, lalu tambah 1
    } else {
        $id = 1; // Jika tidak ada data, mulai dari 1
    }

    // Lakukan query INSERT, pastikan variabel lain ($idc, $name, $event, $pj, $date) sudah terdefinisi
    mysqli_query($conn, "INSERT INTO sertificate VALUES ('$id', '$idc','$idp' , '$acara', '$name', '$pj', '$date')");

    // Tampilkan PDF di browser
    $dompdf->stream("output.pdf", array("Attachment" => false));
    header("Location: template.php");

    session_destroy();
    session_unset();
?>
