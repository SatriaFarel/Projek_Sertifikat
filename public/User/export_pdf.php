<?php
    include "../../src/conn.php";
    require '../../src/dompdf/autoload.inc.php';
    if(!isset($_COOKIE["remember_meU"])){
        header("Location: logot.php");
    }

    use Dompdf\Dompdf;

    session_start();

    // Ambil ID sertifikat dari parameter GET
    $id = $_GET['IDE'];

    // Ambil data sertifikat dari database
    $row = mysqli_query($conn, "SELECT * FROM sertificate WHERE ID_Sertificate = '$id'");
    $row = $row->fetch_assoc();

    // Periksa apakah data sertifikat ditemukan
    if (!$row) {
        die('Data sertifikat tidak ditemukan.');
    }

    // Ambil data yang diperlukan dari baris sertifikat
    $name = $row['Nama'];
    $eventId = $row['ID_Acara'];
    $eventQuery = mysqli_query($conn, "SELECT Nama_Acara FROM acara WHERE ID = '$eventId'");
    $event = $eventQuery->fetch_assoc();
    $eventName = $event["Nama_Acara"];
    $date = $row['Tanggal'];
    $pj = $row['Pelatih'];
    $templateId = $row['ID_Template'];

    // Memuat Dompdf
    $dompdf = new Dompdf();

    // Tampilan sertifikat diambil dari template
    ob_start();
    switch ($templateId) {
        case 1:
            include 'cer1.php';
            break;
        case 2:
            include 'cer2.php';
            break;
        case 3:
            include 'cer3.php';
            break;
        default:
            die('Template sertifikat tidak valid.');
    }
    $html = ob_get_clean();

    // Debug: Tampilkan isi HTML
    if (empty($html)) {
        die('Output HTML kosong');
    }

    // Simpan output HTML ke file untuk diperiksa
    file_put_contents('debug_output.html', $html);

    // Load HTML ke Dompdf
    $dompdf->loadHtml($html);

    // Set orientasi dan ukuran kertas
    $dompdf->setPaper('A4', 'landscape');

    // Render menjadi PDF
    $dompdf->render();

    // Kirim hasil PDF ke browser untuk download
    $dompdf->stream("sertif.pdf", array("Attachment" => true));

    // Hapus session setelah streaming PDF
    session_destroy();
    session_unset();
?>