<?php
    include "../../src/conn.php";
    require '../../src/dompdf/autoload.inc.php';
    
    if(!isset($_COOKIE["remember_meA"])){
        header("Location: logot.php");
    }

    use Dompdf\Dompdf;
    use Dompdf\Options;

    session_start();
    if(isset($_GET["IDE"])){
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

        header("Location: seeLaporan.php");
    }elseif(isset($_GET["Lapor"])){
        // Mengambil data sertifikat
        function query($query){
            global $conn;
            $result = mysqli_query($conn, $query);
            $rows = [];
            while($row = mysqli_fetch_assoc($result)){
                $rows[]= $row;
            }
            return $rows;
        }


        $certificates = query("SELECT s.ID_Sertificate, ak.Username, a.Nama_Acara, s.Tanggal, s.Pelatih 
                            FROM sertificate s 
                            JOIN akun ak ON s.ID_Peserta = ak.ID 
                            JOIN acara a ON s.ID_Acara = a.ID 
                            ORDER BY s.ID_Sertificate ASC");

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // Membuat HTML untuk PDF
        $html = '
        <!DOCTYPE html>
        <html lang="en">
        <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; }
            h2 { color: #2c3e50; text-align: center; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #4a90e2; color: white; }
            tr:nth-child(even) { background-color: #f0f8ff; }
        </style>
        </head>
        <body>
            <h2>Laporan Sertifikat</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Event</th>
                        <th>Pelatih</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>';
        $i = 1;
        foreach ($certificates as $data) {
            $html .= "<tr>
                        <td>{$i}</td>
                        <td>{$data['Username']}</td>
                        <td>{$data['Nama_Acara']}</td>
                        <td>{$data['Pelatih']}</td>
                        <td>{$data['Tanggal']}</td>
                    </tr>";
            $i++;
        }
        $html .= '
                </tbody>
            </table>
        </body>
        </html>';

        // Menyusun HTML ke Dompdf dan merender
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output file PDF
        $dompdf->stream("Laporan_Sertifikat.pdf", ["Attachment" => false]);
        header("Location: seeLaporan.php");
    }

    // Hapus session setelah streaming PDF
    session_destroy();
    session_unset();
?>