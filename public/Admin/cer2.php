<?php 
include "../../src/conn.php";
if(isset($_GET["id"])){
    $id = $_GET["id"];
    $query = "SELECT ak.Username, s.Tanggal, a.Nama_Acara, s.Pelatih from sertificate s join akun ak ON s.ID_Peserta = ak.ID join acara a on s.ID_Acara = a.ID where ID_Sertificate = '$id'";
    $see = mysqli_query($conn,$query);
    $see = $see->fetch_assoc();
}
if(isset($_GET["IDS"])){
    $ids = $_GET["IDS"];
    $query = "SELECT ak.Username, s.Tanggal, a.Nama_Acara, s.Pelatih from sertificate s join akun ak ON s.ID_Peserta = ak.ID join acara a on s.ID_Acara = a.ID where ID_Sertificate = '$ids'";
    $see = mysqli_query($conn,$query);
    $see = $see->fetch_assoc();

}elseif (isset($_GET["CS"])) {
    $ids = intval($_GET["CS"]); // Pastikan hanya menerima angka
    $idt_query = mysqli_query($conn, "SELECT ID_Template FROM sertificate WHERE ID_Sertificate = '$ids'");
    
    if ($idt_query && $idt_query->num_rows > 0) {
        $idt = $idt_query->fetch_assoc();
        $idt = $idt['ID_Template'];
        
        // Debugging alert (hapus saat produksi)
        echo "<script>alert('ID Template: " . $idt . "');</script>";
        
        if ($idt == "2") {
            $query = "SELECT ak.Username, s.Tanggal, a.Nama_Acara, s.Pelatih 
                      FROM sertificate s 
                      JOIN akun ak ON s.ID_Peserta = ak.ID 
                      JOIN acara a ON s.ID_Acara = a.ID 
                      WHERE ID_Sertificate = '$ids'";
            $see_query = mysqli_query($conn, $query);
            
            if ($see_query && $see_query->num_rows > 0) {
                $see = $see_query->fetch_assoc();
                // Gunakan data $see sesuai kebutuhan
            } else {
                echo "<script>alert('Data tidak ditemukan.');</script>";
            }
        } else {
            echo "<script>document.location.href = 'cer2.php?IDS=$ids';</script>";
        }
    } else {
        echo "<script>alert('Template tidak ditemukan.');</script>";
    }
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Penghargaan</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
        }

        .certificate-container {
            max-width: 1022px; /* Ukuran lebar A4 landscape dalam piksel */
            max-height: 650px;  /* Ukuran tinggi A4 landscape dalam piksel */
            margin: 10px auto;
            padding: 40px;
            border: 10px solid #d4af37;
            background-color: Light Gray;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .certificate-header {
            text-align: center;
            padding-bottom: 20px;
        }

        .certificate-header h1 {
            font-size: 36px;
            font-weight: bold;
            color: #d4af37;
            margin: 0;
        }

        .certificate-body {
            text-align: center;
            margin-top: 30px;
        }

        .certificate-body h2 {
            font-size: 28px;
            margin: 10px 0;
        }

        .certificate-body h3, .certificate-body h4 {
            font-size: 22px;
            margin: 5px 0;
        }

        .certificate-footer {
            margin-top: 50px;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }

        .signature {
            text-align: center;
            width: 200px;
            margin-left:650px;
        }
        .buttons {
            margin-top: 30px;
            text-align: center;
        }
        .buttons button {
            padding: 10px 20px;
            margin: 5px;
            font-size: 1.2em;
            cursor: pointer;
            border: none;
            background-color: #4a4e69;
            color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <?php if(isset($idp)): ?>
    <div class="certificate-container">
        <div class="certificate-header">
            <h1>SERTIFIKAT PENGHARGAAN</h1>
        </div>
        <div class="certificate-body">
            <p>Diberikan kepada:</p>
            <h2><?= $name ?></h2>
            <p>Atas partisipasinya dalam:</p>
            <h3><?= $Nevent ?></h3>
            <p>Pada tanggal:</p>
            <h4><?= $date ?></h4>
        </div>
        <div class="certificate-footer">
            <div class="signatures">
                <div class="signature">
                    <p>________________________</p>
                    <p><strong ><?= $pj ?></strong></p>
                    <!-- <p></p> -->
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if(isset($_GET['id'])): ?>
    <div class="certificate-container">
        <div class="certificate-header">
            <h1>SERTIFIKAT PENGHARGAAN</h1>
        </div>
        <div class="certificate-body">
            <p>Diberikan kepada:</p>
            <h2><?= $see['Username'] ?></h2>
            <p>Atas partisipasinya dalam:</p>
            <h3><?= $see['Nama_Acara'] ?></h3>
            <p>Pada tanggal:</p>
            <h4><?= $see['Tanggal'] ?></h4>
        </div>
        <div class="certificate-footer">
            <div class="signatures">
                <div class="signature">
                    <p>________________________</p>
                    <p><strong ><?= $see['Penanggung_Jawab'] ?></strong></p>
                    <!-- <p></p> -->
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if(isset($_GET['IDS'])): ?>
    <div class="certificate-container">
        <div class="certificate-header">
            <h1>SERTIFIKAT PENGHARGAAN</h1>
        </div>
        <div class="certificate-body">
            <p>Diberikan kepada:</p>
            <h2><?= $see['Username'] ?></h2>
            <p>Atas partisipasinya dalam:</p>
            <h3><?= $see['Nama_Acara'] ?></h3>
            <p>Pada tanggal:</p>
            <h4><?= $see['Tanggal'] ?></h4>
        </div>
        <div class="certificate-footer">
            <div class="signatures">
                <div class="signature">
                    <p>________________________</p>
                    <p><strong ><?= $see['Pelatih'] ?></strong></p>
                    <!-- <p></p> -->
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if(isset($_GET['CS'])): ?>
    <div class="certificate-container">
        <div class="certificate-header">
            <h1>SERTIFIKAT PENGHARGAAN</h1>
        </div>
        <div class="certificate-body">
            <p>Diberikan kepada:</p>
            <h2><?= $see['Username'] ?></h2>
            <p>Atas partisipasinya dalam:</p>
            <h3><?= $see['Nama_Acara'] ?></h3>
            <p>Pada tanggal:</p>
            <h4><?= $see['Tanggal'] ?></h4>
        </div>
        <div class="certificate-footer">
            <div class="signatures">
                <div class="signature">
                    <p>________________________</p>
                    <p><strong ><?= $see['Pelatih'] ?></strong></p>
                    <!-- <p></p> -->
                </div>
            </div>
        </div>
    </div>
    <div class="buttons">
        <a href="generate-pdf.php?ID=<?=$ids?>"><button>Download PDF</button></a>
        <button onclick="window.history.back()">Kembali</button>
    </div>
    <?php endif; ?>
    <?php if(isset($_GET['IDE'])): ?>
    <div class="certificate-container">
        <div class="certificate-header">
            <h1>SERTIFIKAT PENGHARGAAN</h1>
        </div>
        <div class="certificate-body">
            <p>Diberikan kepada:</p>
            <h2><?= $name?></h2>
            <p>Atas partisipasinya dalam:</p>
            <h3><?= $eventName ?></h3>
            <p>Pada tanggal:</p>
            <h4><?= $date ?></h4>
        </div>
        <div class="certificate-footer">
            <div class="signatures">
                <div class="signature">
                    <p>________________________</p>
                    <p><strong ><?= $pj?></strong></p>
                    <!-- <p></p> -->
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>
