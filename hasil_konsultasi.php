<?php
include_once "config.php";

$idkonsultasi = $_GET['idkonsultasi'];
$sql = "SELECT * FROM konsultasi WHERE idkonsultasi = '$idkonsultasi'";
$result = $conn->query($sql);
$Row = $result->fetch_assoc();

// Fungsi ubah **teks** jadi <strong>teks</strong>
function convertToBold($text) {
    return preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
}
?>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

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

/* Card styling sama seperti welcome */
.card {
    background-color: #1e2a38;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0, 255, 204, 0.1);
}

/* Card header hijau toska */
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

/* Input readonly style */
input[readonly] {
    background-color: #e9ecef;
    color: #000;
}

/* Table styling for data */
.table {
    background-color: #f0f0f0 !important;
    border-radius: 10px;
    overflow: hidden;
}
.table thead {
    background-color: #00ffc8 !important;
}
.table thead th {
    color: #0f2027 !important;
    font-family: 'Orbitron', sans-serif;
    text-align: center;
    border: none !important;
}
.table tbody tr td {
    color: #000 !important;
    vertical-align: middle;
    text-align: center;
    border-color: rgba(0, 0, 0, 0.9) !important;
}
.table tbody tr td:nth-child(2), 
.table tbody tr td:nth-child(4) {
    text-align: left;
    padding-left: 15px;
}
.table tbody tr:hover {
    background-color: rgba(0, 255, 200, 0.2);
    cursor: default;
}
.table tbody tr td:first-child {
    width: 40px;
}
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Hasil Konsultasi</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 150px; margin-bottom: 30px;"></div>

    <div class="card">
        <div class="card-header"><strong>Hasil Konsultasi</strong></div>
        <div class="card-body">

            <!-- Informasi Kambing -->
            <div class="form-group">
                <label>Nama Kambing</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($Row['nama']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Umur</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($Row['umur']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($Row['jenis_kelamin']) ?>" readonly>
            </div>

            <!-- Tabel Gejala -->
            <label class="mt-3">Tabel Gejala-Gejala Penyakit yang Dipilih:</label>
            <div style="overflow-x: auto;">
                <table class="table table-bordered table-sm" style="min-width: 400px;">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Gejala</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT detail_konsultasi.idkonsultasi, detail_konsultasi.idgejala, gejala.nmgejala
                            FROM detail_konsultasi
                            INNER JOIN gejala ON detail_konsultasi.idgejala = gejala.idgejala
                            WHERE idkonsultasi = '$idkonsultasi'";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nmgejala']); ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Tabel Hasil Konsultasi Penyakit -->
            <label class="mt-4">Hasil Konsultasi Penyakit:</label>
            <div style="overflow-x: auto;">
                <table class="table table-bordered table-sm" style="min-width: 768px;">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Penyakit</th>
                            <th>Persentase</th>
                            <th>Solusi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT detail_penyakit.idkonsultasi, detail_penyakit.idpenyakit, penyakit.nmpenyakit,
                                    penyakit.solusi, detail_penyakit.persentase
                            FROM detail_penyakit
                            INNER JOIN penyakit ON detail_penyakit.idpenyakit = penyakit.idpenyakit
                            WHERE idkonsultasi = '$idkonsultasi'
                            ORDER BY persentase DESC";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                        $solusiFormatted = nl2br(convertToBold($row['solusi']));
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nmpenyakit']); ?></td>
                            <td><?= $row['persentase'] . "%"; ?></td>
                            <td style="word-break: break-word;"><?= $solusiFormatted; ?></td>
                        </tr>
                    <?php } $conn->close(); ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
