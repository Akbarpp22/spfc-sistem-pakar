<?php
// Proses simpan aturan (kode kamu tetap)
if (isset($_POST['simpan'])) {
    $nmpenyakit = $_POST['nmpenyakit'];

    // Cek apakah basis aturan dengan nama penyakit tersebut sudah ada
    $sql = "SELECT basis_aturan.idaturan, basis_aturan.idpenyakit, penyakit.nmpenyakit
            FROM basis_aturan 
            INNER JOIN penyakit ON basis_aturan.idpenyakit = penyakit.idpenyakit 
            WHERE penyakit.nmpenyakit = '$nmpenyakit'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        echo '
        <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Data Basis Aturan Sudah Ada, Silahkan Pilih Nama Penyakit Lain</strong>
        </div>';
    } else {
        // Ambil ID penyakit berdasarkan nama penyakit
        $sql = "SELECT * FROM penyakit WHERE nmpenyakit = '$nmpenyakit'";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $idpenyakit = $row['idpenyakit'];

            // Simpan ke basis_aturan
            $sql = "INSERT INTO basis_aturan VALUES (NULL, '$idpenyakit')";
            mysqli_query($conn, $sql);

            // Ambil ID aturan terakhir
            $sql = "SELECT * FROM basis_aturan ORDER BY idaturan DESC LIMIT 1";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $idaturan = $row['idaturan'];

                // Simpan ke detail_basis_aturan
                if (isset($_POST['idgejala'])) {
                    $idgejala = $_POST['idgejala'];
                    foreach ($idgejala as $idgejalane) {
                        $sql = "INSERT INTO detail_basis_aturan VALUES ('$idaturan', '$idgejalane')";
                        mysqli_query($conn, $sql);
                    }
                    header("Location:?page=aturan");
                    exit;
                } else {
                    echo '
                    <div class="alert alert-danger alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <strong>Silakan pilih minimal satu gejala.</strong>
                    </div>';
                }
            } else {
                echo "<div class='alert alert-danger'>Gagal mendapatkan ID aturan terakhir.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Data penyakit tidak ditemukan.</div>";
        }
    }
}
?>

<!-- Import CSS sama seperti halaman users -->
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

/* Card styling yang membungkus tabel gejala */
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


/* Tombol simpan / tambah */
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

/* Tombol batal */
.btn-custom-danger {
    background-color: #e53e3e;
    color: #fff;
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    border: none;
    transition: background-color 0.3s ease;
}
.btn-custom-danger:hover {
    background-color: #b02a2a;
    color: #fff;
}

/* Tabel styling */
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
.table tbody tr td {
    color: #000 !important;
    vertical-align: middle;
    text-align: center;
    border-color: rgba(0, 0, 0, 0.9) !important;
}
.table tbody tr td:nth-child(2) {
    text-align: left;
    padding-left: 15px;
}
.table tbody tr:hover {
    background-color: rgba(0, 255, 200, 0.2);
    cursor: pointer;
}
.table tbody tr td:first-child {
    width: 40px;
}

/* Alert close button */
.alert .close {
    color: #000;
    opacity: 0.7;
}
.table tbody tr td:nth-child(3) {
    text-align: left;
    padding-left: 15px;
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

</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Tambah Data Basis Aturan</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 180px; margin-bottom: 30px;"></div>

    <div class="card">
        <form action="" method="POST" name="Form" onsubmit="return validasiForm()">
            <div class="card-header"><strong>Tambah Data Basis Aturan</strong></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="nmpenyakit">Nama Penyakit</label>
                    <select class="form-control chosen" data-placeholder="Pilih Nama Penyakit" name="nmpenyakit" required>
                        <option value=""></option>
                        <?php
                        // Menampilkan opsi penyakit dari tabel penyakit
                        $sql = "SELECT * FROM penyakit ORDER BY nmpenyakit ASC";
                        $result = $conn->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($row['nmpenyakit']) . '">' . htmlspecialchars($row['nmpenyakit']) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="idgejala">Pilih Gejala berdasarkan Kategori:</label>

                    <?php
                    // Ambil data kategori dan gejalanya untuk ditampilkan dalam tabel terpisah per kategori
                    $sqlKategori = "SELECT * FROM kategori_gejala ORDER BY nmkategori ASC";
                    $resultKategori = $conn->query($sqlKategori);

                    if ($resultKategori->num_rows > 0) {
                        while ($kat = $resultKategori->fetch_assoc()) {
                            echo '<h5 class="nmkategori-heading">' . htmlspecialchars($kat['nmkategori']) . '</h5>';
                            echo '<table class="table table-bordered">';
                            echo '<thead><tr><th width="30px"></th><th width="30px">No.</th><th>Nama Gejala</th></tr></thead>';
                            echo '<tbody>';

                            // Ambil gejala berdasarkan kategori ini
                            $idkategori = $kat['idkategori'];
                            $sqlGejala = "SELECT * FROM gejala WHERE idkategori = ? ORDER BY nmgejala ASC";
                            $stmtGejala = $conn->prepare($sqlGejala);
                            $stmtGejala->bind_param("i", $idkategori);
                            $stmtGejala->execute();
                            $resultGejala = $stmtGejala->get_result();

                            $no = 1;
                            while ($g = $resultGejala->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td align="center"><input type="checkbox" name="idgejala[]" value="' . $g['idgejala'] . '"></td>';
                                echo '<td>' . $no++ . '</td>';
                                echo '<td>' . htmlspecialchars($g['nmgejala']) . '</td>';
                                echo '</tr>';
                            }

                            echo '</tbody></table>';
                        }
                    } else {
                        echo '<div class="alert alert-warning">Kategori gejala belum tersedia.</div>';
                    }
                    ?>
                </div>

                <button type="submit" name="simpan" class="btn btn-custom-blue">Simpan</button>
                <a href="?page=aturan" class="btn btn-custom-danger">Batal</a>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">
    // Fungsi validasi form untuk memastikan nama penyakit dan minimal satu gejala dipilih
    function validasiForm() {
        var nmpenyakit = document.forms["Form"]["nmpenyakit"].value;
        if (nmpenyakit === "") {
            alert("Nama Penyakit belum diisi. Mohon diisi terlebih dahulu.");
            return false;
        }

        var checkboxes = document.querySelectorAll('input[name="idgejala[]"]:checked');
        if (checkboxes.length === 0) {
            alert("Gejala belum dipilih.");
            return false;
        }
        return true;
    }
</script>