<?php
include_once "config.php";

if (isset($_POST['simpan'])) {
    $nmpenyakit = $_POST['nmpenyakit'];
    $ket = $_POST['ket'];
    $solusi = $_POST['solusi'];

    $sql = "INSERT INTO penyakit VALUES (NULL, '$nmpenyakit', '$ket', '$solusi')";
    if ($conn->query($sql) === TRUE) {
        header("Location:?page=penyakit");
    }
}
?>

<!-- Include Google Fonts, Bootstrap, FontAwesome, dan DataTables CSS -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- Style sama persis seperti halaman users -->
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
    color: white;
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
    <h4 class="text-info mb-4 text-center">Tambah Data Penyakit</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <div class="card">
        <div class="card-header"><strong>Form Tambah Penyakit</strong></div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="nmpenyakit">Nama Penyakit</label>
                    <input type="text" class="form-control" name="nmpenyakit" id="nmpenyakit" maxlength="100" required>
                </div>
                <div class="form-group">
                    <label for="ket">Keterangan</label>
                    <textarea class="form-control" name="ket" id="ket" rows="4" required></textarea>
                    <small class="form-text text-muted">Gunakan tanda ** untuk teks tebal, misalnya: **teks tebal**.</small>
                </div>
                <div class="form-group">
                    <label for="solusi">Solusi</label>
                    <textarea class="form-control" name="solusi" id="solusi" rows="4" required></textarea>
                    <small class="form-text text-muted">Gunakan tanda ** untuk teks tebal, misalnya: **teks tebal**.</small>
                </div>
                <button type="submit" name="simpan" class="btn btn-custom-blue">Simpan</button>
                <a href="?page=penyakit" class="btn btn-custom-danger">Batal</a>
            </form>
        </div>
    </div>
</div>

<!-- Include JS (jika dibutuhkan untuk DataTables atau interaksi lainnya) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
