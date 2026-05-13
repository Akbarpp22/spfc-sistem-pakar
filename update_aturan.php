<?php
include_once "config.php";

// Ambil ID aturan dari parameter
$idaturan = $_GET['id'];
$sql = "SELECT basis_aturan.idaturan, basis_aturan.idpenyakit, penyakit.nmpenyakit
        FROM basis_aturan 
        INNER JOIN penyakit ON basis_aturan.idpenyakit = penyakit.idpenyakit 
        WHERE idaturan = '$idaturan'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

// Proses update gejala
if (isset($_POST['update'])) {
    $idgejala = $_POST['idgejala'];
    if ($idgejala != NULL) {
        $jumlah = count($idgejala);
        for ($i = 0; $i < $jumlah; $i++) {
            $idgejalane = $idgejala[$i];
            $sql = "INSERT INTO detail_basis_aturan VALUES ($idaturan, '$idgejalane')";
            mysqli_query($conn, $sql);
        }
    }
    header("Location:?page=aturan");
}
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
    background-color: #dc3545;
    color: #fff;
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    border: none;
}
.btn-custom-danger:hover {
    background-color: #b52a37;
}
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
    text-align: left;
    border: none !important;
}
.table tbody td {
    color: #000 !important;
    vertical-align: middle;
    text-align: left;
    border-color: rgba(0, 0, 0, 0.9) !important;
}
.table tbody tr:hover {
    background-color: rgba(0, 255, 200, 0.2);
    cursor: pointer;
}

.nmkategori-heading {
    background-color: #00ffc8; /* hijau toska */
    color: #0f2027; /* warna teks gelap untuk kontras */
    text-align: center;
    padding: 10px;
    border-radius: 8px;
    margin-top: 30px;
    font-weight: bold;
}

@media (max-width: 768px) {
    .table th, .table td {
        font-size: 14px;
        padding: 6px;
    }
}
/* Tambahan responsif agar card tidak overflow di layar kecil */
@media (max-width: 576px) {
    .card {
        margin: 0 -10px;
    }

    .dashboard-container {
        padding: 30px 0px;
    }

    .table {
        font-size: 14px;
    }

    .btn-custom-blue {
        padding: 4px 10px;
        font-size: 0.9rem;
    }
}
.table-fixed {
    table-layout: fixed;
    width: 100%;
}
.table-fixed th,
.table-fixed td {
    overflow-wrap: break-word;
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
}
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Update Basis Aturan</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 180px; margin-bottom: 30px;"></div>

    <div class="card">
        <form action="" method="POST">
            <div class="card-header"><strong>Update Data Basis Aturan</strong></div>
            <div class="card-body">
                <div class="form-group">
                    <label>Nama Penyakit</label>
                    <input type="text" class="form-control" value="<?= $row['nmpenyakit']; ?>" readonly>
                </div>

                <?php
                // Ambil semua kategori gejala
                $sql_kat = "SELECT * FROM kategori_gejala ORDER BY nmkategori ASC";
                $res_kat = $conn->query($sql_kat);
                while ($kat = $res_kat->fetch_assoc()) {
                    $idkategori = $kat['idkategori'];
                    echo '<h5 class="nmkategori-heading">' . htmlspecialchars($kat['nmkategori']) . '</h5>';

                    $sql_g = "SELECT * FROM gejala WHERE idkategori = '$idkategori' ORDER BY nmgejala ASC";
                    $res_g = $conn->query($sql_g);
                    if ($res_g->num_rows > 0) {
                        echo "<div class='table-responsive'>";
                        echo "<table class='table table-bordered'>";
                        echo "<thead>
                                <tr>
                                    <th style='width: 20px;'>Pilih</th>
                                    <th style='width: 20px;'>No</th>
                                    <th style='width: 300px;'>Nama Gejala</th>
                                    <th style='width: 30px;'>Aksi</th>
                                </tr>
                            </thead><tbody>";
                        
                        $no = 1;
                        while ($rowg = $res_g->fetch_assoc()) {
                            $idgejala = $rowg['idgejala'];
                            $cek = $conn->query("SELECT * FROM detail_basis_aturan WHERE idaturan='$idaturan' AND idgejala='$idgejala'");
                            echo "<tr>";
                            if ($cek->num_rows > 0) {
                                echo "<td><input type='checkbox' disabled></td>";
                                echo "<td>$no</td>";
                                echo "<td>{$rowg['nmgejala']}</td>";
                                echo "<td><a class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin menghapus data ini?')\" href='?page=aturan&action=hapus_gejala&idaturan=$idaturan&idgejala=$idgejala'><i class='fas fa-trash-alt'></i></a></td>";
                            } else {
                                echo "<td><input type='checkbox' name='idgejala[]' value='$idgejala'></td>";
                                echo "<td>$no</td>";
                                echo "<td>{$rowg['nmgejala']}</td>";
                                echo "<td><i class='fas fa-minus-circle text-muted'></i></td>";
                            }
                            echo "</tr>";
                            $no++;
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "<p class='text-warning'>Tidak ada gejala di kategori ini.</p>";
                    }
                }
                ?>

                <div class="text-center mt-4">
                    <button type="submit" name="update" class="btn btn-custom-blue">Update</button>
                    <a href="?page=aturan" class="btn btn-custom-danger ml-2">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
