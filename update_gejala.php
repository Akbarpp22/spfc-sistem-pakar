<?php 
include_once "config.php";

$idgejala = $_GET['id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $nmgejala = $_POST['nmgejala'];
    $idkategori = intval($_POST['idkategori']);

    $stmt = $conn->prepare("UPDATE gejala SET nmgejala = ?, idkategori = ? WHERE idgejala = ?");
    $stmt->bind_param("sis", $nmgejala, $idkategori, $idgejala);
    if ($stmt->execute()) {
        header("Location: ?page=gejala");
        exit;
    }
}

// Ambil data gejala
$stmt = $conn->prepare("SELECT * FROM gejala WHERE idgejala = ?");
$stmt->bind_param("s", $idgejala);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Ambil semua kategori untuk dropdown
$sqlKategori = "SELECT idkategori, nmkategori FROM kategori_gejala ORDER BY nmkategori ASC";
$resultKategori = $conn->query($sqlKategori);
?>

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
}
.btn-custom-blue, .btn-custom-danger {
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    border: none;
    transition: background-color 0.3s ease;
}
.btn-custom-blue {
    background-color: #00ffc8;
    color: #0f2027;
}
.btn-custom-blue:hover {
    background-color: #00cc9a;
    color: #fff;
}
.btn-custom-danger {
    background-color: #e53e3e;
    color: #fff;
}
.btn-custom-danger:hover {
    background-color: #c82333;
}
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Update Data Gejala</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <form method="POST">
                <div class="card border-dark">
                    <div class="card-header">
                        <strong>Form Update Gejala</strong>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Nama Gejala</label>
                            <input type="text" class="form-control" name="nmgejala" value="<?= htmlspecialchars($row['nmgejala']) ?>" maxlength="255" required>
                        </div>
                        <div class="form-group">
                            <label>Kategori Gejala</label>
                            <select name="idkategori" class="form-control" required>
                                <option value="" disabled>Pilih Kategori</option>
                                <?php while ($kat = $resultKategori->fetch_assoc()) { ?>
                                    <option value="<?= $kat['idkategori']; ?>" <?= ($kat['idkategori'] == $row['idkategori']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kat['nmkategori']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <button type="submit" name="update" class="btn btn-custom-blue">Update</button>
                        <a href="?page=gejala" class="btn btn-custom-danger">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
