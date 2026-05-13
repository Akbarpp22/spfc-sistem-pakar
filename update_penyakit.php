<?php
include_once "config.php";

// Fungsi untuk ubah **teks** jadi <strong>teks</strong>
function convertToBold($text) {
    return preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
}

// Mengambil id dari parameter
$idpenyakit = $_GET['id'];

// Proses update
if (isset($_POST['update'])) {
    $nmpenyakit = $_POST['nmpenyakit'];
    $ket = $_POST['ket'];
    $solusi = $_POST['solusi'];

    $sql = "UPDATE penyakit SET nmpenyakit='$nmpenyakit', keterangan='$ket', solusi='$solusi' WHERE idpenyakit='$idpenyakit'";
    if ($conn->query($sql) === TRUE) {
        header("Location:?page=penyakit");
    }
}

// Ambil data penyakit berdasarkan ID
$sql = "SELECT * FROM penyakit WHERE idpenyakit='$idpenyakit'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!-- Link dan style agar konsisten dengan halaman users -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #f8f9fa;
    min-height: 100vh;
    margin: 0;
    padding: 0;
}
h1, h4 {
    font-family: 'Orbitron', sans-serif;
}
.dashboard-container {
    padding: 60px 20px;
}
.card {
    background-color: #1e2a38;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0, 255, 204, 0.1);
}
.card-header {
    background-color: #00ffc8;
    color: #0f2027;
    font-family: 'Orbitron', sans-serif;
    font-weight: 700;
    font-size: 1.25rem;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
    border-bottom: none;
}
.btn-custom-blue {
    background-color: #00ffc8;
    color: #0f2027;
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    transition: background-color 0.3s ease;
    border: none;
}
.btn-custom-blue:hover {
    background-color: #00cc9a;
    color: #fff;
}
.btn-custom-danger {
    background-color: #e53e3e;
    color: #fff;
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    border: none;
}
.btn-custom-danger:hover {
    background-color: #c53030;
}
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Update Data Penyakit</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <div class="card">
        <div class="card-header"><strong>Form Update Penyakit</strong></div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="nmpenyakit">Nama Penyakit</label>
                    <input type="text" class="form-control" name="nmpenyakit" value="<?= $row['nmpenyakit']; ?>" maxlength="100" required>
                </div>

                <div class="form-group">
                    <label for="ket">Keterangan</label>
                    <textarea class="form-control" name="ket" id="ket" rows="4" required><?= $row['keterangan']; ?></textarea>
                    <small class="form-text text-muted">Gunakan <code>**teks**</code> untuk membuat tulisan tebal.</small>
                </div>

                <div class="form-group">
                    <label for="solusi">Solusi</label>
                    <textarea class="form-control" name="solusi" id="solusi" rows="4" required><?= $row['solusi']; ?></textarea>
                    <small class="form-text text-muted">Gunakan <code>**teks**</code> untuk membuat tulisan tebal.</small>
                </div>

                <button type="submit" name="update" class="btn btn-custom-blue">Update</button>
                <a href="?page=penyakit" class="btn btn-custom-danger">Batal</a>
            </form>
        </div>
    </div>
</div>
