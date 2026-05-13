<?php
include_once "config.php";

if (isset($_POST['simpan'])) {
    $nmgejala = $conn->real_escape_string($_POST['nmgejala']);
    $idkategori = intval($_POST['idkategori']); // pastikan tipe integer untuk keamanan
    
    // Insert dengan memasukkan idkategori
    $sql = "INSERT INTO gejala (idgejala, nmgejala, idkategori) VALUES (NULL, '$nmgejala', $idkategori)";
    if ($conn->query($sql) === TRUE) {
        header("Location:?page=gejala");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// Ambil data kategori untuk dropdown
$sqlKategori = "SELECT idkategori, nmkategori FROM kategori_gejala ORDER BY nmkategori ASC";
$resultKategori = $conn->query($sqlKategori);
?>

<!-- Google Fonts, Bootstrap, FontAwesome, DataTables -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

.form-control, select.form-control {
    background-color: #f0f0f0;
    border-radius: 10px;
    border: none;
    padding: 10px;
    font-size: 1rem;
    color: #000;
}

.form-control:focus, select.form-control:focus {
    box-shadow: 0 0 5px #00ffc8;
    outline: none;
}

.btn-custom-blue {
    background-color: #00ffc8;
    color: #0f2027;
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    transition: 0.3s;
    border: none;
}

.btn-custom-blue:hover {
    background-color: #00cc9a;
    color: #fff;
}

.btn-custom-danger {
    background-color: #ff4d4d;
    color: white;
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    border: none;
    transition: 0.3s;
}

.btn-custom-danger:hover {
    background-color: #e60000;
}
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Tambah Data Gejala</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="" method="POST">
                <div class="card">
                    <div class="card-header"><strong>Form Tambah Gejala</strong></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nmgejala">Nama Gejala</label>
                            <input type="text" class="form-control" name="nmgejala" maxlength="255" required>
                        </div>
                        <div class="form-group">
                            <label for="idkategori">Kategori Gejala</label>
                            <select name="idkategori" class="form-control" required>
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                <?php while ($kat = $resultKategori->fetch_assoc()) { ?>
                                    <option value="<?= $kat['idkategori']; ?>"><?= htmlspecialchars($kat['nmkategori']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group mt-4">
                            <input class="btn btn-custom-blue" type="submit" name="simpan" value="Simpan">
                            <a class="btn btn-custom-danger" href="?page=gejala">Batal</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
