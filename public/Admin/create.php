<?php 
// Menghubungkan dengan database
include "../../src/conn.php";
if(!isset($_COOKIE["remember_meA"])){
    header("Location: logot.php");
}
if(isset($_GET["cer"])){
    // Mengambil ID sertifikat dari parameter GET
    $IDC = $_GET['cer'];

    // Mengambil data akun dengan level 'User'
    $rows = mysqli_query($conn, "SELECT * FROM akun WHERE Level = 'User'");

    // Mengambil data acara dari tabel acara
    $event = mysqli_query($conn, "SELECT * FROM acara");

}elseif(isset($_GET["IDA"])){
    if (isset($_POST["submit"])) {
        // Fetch the highest ID from the acara table
        $result = mysqli_query($conn, "SELECT MAX(ID) AS max_id FROM acara");
        $row = $result->fetch_assoc();
        $new_id = $row['max_id'] + 1;
    
        // Sanitize the input
        $acara = htmlspecialchars($_POST["Nama_Acara"]);
    
        // Prepare and execute the insert query
        $stmt = $conn->prepare("INSERT INTO acara (ID, Nama_Acara) VALUES (?, ?)");
        $stmt->bind_param("is", $new_id, $acara); // "i" for integer and "s" for string
    
        // Execute and provide feedback
        if ($stmt->execute()) {
            echo "<script>alert('Acara berhasil ditambahkan'); document.location.href='acara.php';</script>";
        } else {
            echo "<script>alert('Acara gagal ditambahkan'); document.location.href='acara.php';</script>";
        }
    
        // Close the statement
        $stmt->close();
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Create Page</title>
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
        .Form-container {
            background: rgba(255, 255, 255, 0.2);
            padding: 40px; /* Dikurangi untuk mengecilkan ukuran */
            border-radius: 10px;
            backdrop-filter: blur(10px);
            text-align: center;
            width: 400px; /* Ukuran lebar form */
        }

        .Form-box h2 {
            color: #000000;
            margin-bottom: 15px; /* Dikurangi untuk mengecilkan ukuran */
            font-size: 24px; /* Ukuran font judul */
        }

        .input-group {
            margin-bottom: 15px; /* Dikurangi untuk mengecilkan ukuran */
        }

        .input-group input, .input-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 30px;
            font-size: 14px; /* Ukuran font input */
        }

        button {
            background-color: #0066FF;
            color: white;
            padding: 8px 16px; /* Dikurangi untuk mengecilkan ukuran */
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 14px; /* Ukuran font tombol */
        }

        button:hover {
            background-color: #0c4eca;
        }

        .forgot-password {
            display: block;
            margin-top: 15px; /* Dikurangi untuk mengecilkan ukuran */
            font-size: 12px; /* Ukuran font link */
            color: #0017e2;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?php if(isset($_GET["cer"])):?>
    <div class="Form-container">
        <div class="Form-box">
            <h2>Create Certificate</h2>
            <form action="generate-pdf.php" method="post">
                <input type="text" name="idc" hidden value="<?= $IDC ?>">
                
                <!-- Dropdown untuk memilih peserta -->
                <div class="input-group">
                    <select name="idp" required>
                        <option value="">Pilih Peserta</option>
                        <?php foreach($rows as $row) :?>
                            <option value="<?= $row['ID']?>"><?= $row['Username']?></option>
                        <?php endforeach;?>
                    </select>
                </div>
                
                <!-- Dropdown untuk memilih acara -->
                <div class="input-group">
                    <select name="event" required>
                        <option value="">Pilih Acara</option>
                        <?php foreach($event as $row) :?>
                            <option value="<?= $row['Nama_Acara']?>"><?= $row['Nama_Acara']?></option>
                        <?php endforeach;?>
                    </select>
                </div>

                <!-- Input untuk penanggung jawab -->
                <div class="input-group">
                    <input type="text" name="pj" placeholder="Pelatih" required>
                </div>

                <!-- Input untuk tanggal acara -->
                <div class="input-group">
                    <input type="date" name="date" required>
                </div>
                
                <!-- Tombol untuk mengirim formulir -->
                <button type="submit">Create Certificate</button>
            </form>
            <a href="template.php" class="forgot-password"><button>Kembali</button></a>
        </div>
    </div>
    <?php endif;?>
    <?php if(isset($_GET["IDA"])):?>
        <div class="Form-container">
            <div class="Form-box">
                <h2>Membuat Acara</h2>
                <form method="post">
                    <!-- Input untuk penanggung jawab -->
                    <div class="input-group">
                        <input type="text" name="Nama_Acara" placeholder="Nama_Acara...." required>
                    </div>
                    
                    <!-- Tombol untuk mengirim formulir -->
                    <button type="submit" name="submit">Membuat Acara</button>
                </form>
                <a href="acara.php" class="forgot-password"><button>Kembali</button></a>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>
