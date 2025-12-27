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
    $idt = mysqli_query($conn,"SELECT ID_Template FROM sertificate where ID_Sertificate= '$ids'");
    $idt = $idt->fetch_assoc();
    if($idt["ID_Template"] == "1"){
        $query = "SELECT ak.Username, s.Tanggal, a.Nama_Acara, s.Pelatih from sertificate s join akun ak ON s.ID_Peserta = ak.ID join acara a on s.ID_Acara = a.ID where ID_Sertificate = '$ids'";
        $see = mysqli_query($conn,$query);
        $see = $see->fetch_assoc();
    }else{
        echo"<script>document.location.href = 'cer2.php?IDS=$ids'</script>";
    
    }
}elseif(isset($_GET["CS"])){
    $ids = $_GET["CS"];
    $idt = mysqli_query($conn,"SELECT ID_Template FROM sertificate where ID_Sertificate= '$ids'");
    $idt = $idt->fetch_assoc();
    if($idt["ID_Template"] == "1"){
        $query = "SELECT ak.Username, s.Tanggal, a.Nama_Acara, s.Pelatih from sertificate s join akun ak ON s.ID_Peserta = ak.ID join acara a on s.ID_Acara = a.ID where ID_Sertificate = '$ids'";
        $see = mysqli_query($conn,$query);
        $see = $see->fetch_assoc();
    }else{
        echo"<script>document.location.href = 'cer2.php?CS=$ids'</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Penghargaan</title>

    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 0;
        }
        .certificate-container {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f0f4f8;
        }
        .certificate {
            width: 100%;
            height: 100%;
            max-width: 1022px; /* Ukuran lebar A4 landscape dalam piksel */
            max-height: 650px;  /* Ukuran tinggi A4 landscape dalam piksel */
            border: 15px solid #4a4e69;
            background-color: skyblue;
            text-align: center;
            box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.15);
            position: relative;
            padding-top:10px;
        }
        .certificate h1 {
            font-size: 3em;
            color: #4a4e69;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .certificate h2 {
            font-size: 2.2em;
            margin-top: 40px;
            color: #22223b;
            font-weight: bold;
        }
        .certificate h3 {
            font-size: 1.5em;
            color: #4a4e69;
            margin-top: 25px; 
            font-weight: normal;
            text-transform: capitalize;
        }
        .certificate h4 {
            font-size: 1.3em;
            margin-top: 10px;
            color: #4a4e69;
        } 
        .certificate p {
            font-size: 1.2em;
            color: #555;
            margin-top: 20px;
            letter-spacing: 1px;
        }
        .border-decor {
            width: 500px;
            height: 2px;
            background-color: #4a4e69;
            margin: 30px auto;
        }
        .signature {
            text-align: right;
            padding-right: 80px;
        }
        .signature p {
            margin-top:-10px;
            font-size: 1.2em;
        }
        .signature .line {
            border-top: 2px solid #333;
            width: 220px;
            margin: 0 auto;
        }
        canvas{
            margin-top:-10px;
            margin-bottom:5px;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 400px;
            height: 400px;
            background-color: rgba(74, 78, 105, 0.05);
            border-radius: 50%;
            transform: translate(-50%, -50%);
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
        @media print {
            body, html {
                margin: 0;
                padding: 0;
                width: 100%;
                height: 100%;
            }
            .certificate-container {
                width: 100%;
                height: auto;
                display: block;
            }
            .certificate {
                width: 297mm; /* Lebar A4 landscape dalam mm */
                height: 100mm; /* Tinggi A4 landscape dalam mm */
                max-width: 100%;
                max-height: 100%;
                box-shadow: none;
                page-break-inside: avoid;
            }
            @page {
                size: A4 landscape;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <?php if(isset($_POST['idp'])): ?>
        <div class="certificate-container">
            <div class="certificate">
                <div class="watermark"></div>
                <h1>Sertifikat Penghargaan</h1>
                <p>Diberikan Kepada</p>
                <div class="border-decor"></div>
                <h2><?= $name ?></h2>
                <p>Atas dedikasi dan kontribusi dalam acara</p>
                <h3><?= $Nevent?></h3>
                <p>Diselenggarakan pada</p>
                <h4><?= $date ?></h4>
                
                <div class="signature">
                    <p>Penyelenggara</p>
                    <p style="margin-top:100px;"><strong><?= $pj ?></strong></p>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php if(isset($_GET['ID'])): ?>
        <div class="certificate-container">
            <div class="certificate">
                <div class="watermark"></div>
                <h1>Sertifikat Penghargaan</h1>
                <p>Diberikan Kepada</p>
                <div class="border-decor"></div>
                <h2><?= $name ?></h2>
                <p>Atas dedikasi dan kontribusi dalam acara</p>
                <h3><?= $Nevent?></h3>
                <p>Diselenggarakan pada</p>
                <h4><?= $date ?></h4>
                
                <div class="signature">
                    <p>Penyelenggara</p>
                    <p style="margin-top:100px;"><strong><?= $pj ?></strong></p>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php if(isset($_GET["id"])) :?>
    <div class="certificate-container">
        <div class="certificate">
            <div class="watermark"></div>
            <h1>Sertifikat Penghargaan</h1>
            <p>Diberikan Kepada</p>
            <div class="border-decor"></div>
            <h2><?= $see["Username"] ?></h2>
            <p>Atas dedikasi dan kontribusi dalam acara</p>
            <h3><?= $see["Nama_Acara"] ?></h3>
            <p>Diselenggarakan pada</p>
            
            <h4><?= $see["Tanggal"] ?></h4>
            
            <div class="signature">
                <p>Penyelenggara</p>
                <p style="margin-top:100px;"><strong><?= $see["Penanggung_Jawab"] ?></strong></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if(isset($_GET["IDS"])) :?>
    <div class="certificate-container">
        <div class="certificate">
            <div class="watermark"></div>
            <h1>Sertifikat Penghargaan</h1>
            <p>Diberikan Kepada</p>
            <div class="border-decor"></div>
            <h2><?= $see["Username"] ?></h2>
            <p>Atas dedikasi dan kontribusi dalam acara</p>
            <h3><?= $see["Nama_Acara"] ?></h3>
            <p>Diselenggarakan pada</p>
            
            <h4><?= $see["Tanggal"] ?></h4>
            
            <div class="signature">
                <p>Penyelenggara</p>
                <p style="margin-top:100px;"><strong><?= $see["Pelatih"] ?></strong></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if(isset($_GET["CS"])) :?>
    <div class="certificate-container">
        <div class="certificate">
            <div class="watermark"></div>
            <h1>Sertifikat Penghargaan</h1>
            <p>Diberikan Kepada</p>
            <div class="border-decor"></div>
            <h2><?= $see["Username"] ?></h2>
            <p>Atas dedikasi dan kontribusi dalam acara</p>
            <h3><?= $see["Nama_Acara"] ?></h3>
            <p>Diselenggarakan pada</p>
            
            <h4><?= $see["Tanggal"] ?></h4>
            
            <div class="signature">
                <p>Penyelenggara</p>
                <p style="margin-top:100px;"><strong><?= $see["Pelatih"] ?></strong></p>
            </div>
        </div>
        <div class="buttons">
            <a href="generate-pdf.php?ID=<?=$ids?>"><button>Download PDF</button></a>
            <button onclick="window.history.back()">Kembali</button>
        </div>
    </div>
    <?php endif; ?>
    <?php if(isset($_GET["IDE"])) :?>
    <div class="certificate-container">
        <div class="certificate">
            <div class="watermark"></div>
            <h1>Sertifikat Penghargaan</h1>
            <p>Diberikan Kepada</p>
            <div class="border-decor"></div>
            <h2><?= $name ?></h2>
            <p>Atas dedikasi dan kontribusi dalam acara</p>
            <h3><?= $eventName ?></h3>
            <p>Diselenggarakan pada</p>
            
            <h4><?= $date ?></h4>
            
            <div class="signature">
                <p>Penyelenggara</p>
                <p style="margin-top:100px;"><strong><?= $pj ?></strong></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</html>