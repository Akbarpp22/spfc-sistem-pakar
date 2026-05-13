<?php
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $pass = md5($_POST['pass']);

    $sql = "INSERT INTO users VALUES (NULL, '$username', '$pass')";
    if ($conn->query($sql) === TRUE) {
        header("Location:?page=users");
    }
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
    border-bottom: none;
}

label {
    color: #ffffff;
    font-weight: 500;
}

.form-control {
    background-color: #2c3e50;
    color: #ffffff;
    border: 1px solid #00ffc8;
    border-radius: 10px;
}

.form-control:focus {
    border-color: #00ffc8;
    box-shadow: 0 0 5px rgba(0, 255, 200, 0.4);
    background-color: #2c3e50;
    color: #fff;
}

.input-group-text {
    background-color: #00ffc8;
    border: none;
    color: #0f2027;
    cursor: pointer;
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
    margin-left: 8px;
}
.btn-custom-danger:hover {
    background-color: #c53030;
}

.form-group {
    margin-bottom: 1.25rem;
}
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Manajemen Data Users</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <div class="card">
        <div class="card-header"><strong>Tambah Data Users</strong></div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" name="username" maxlength="20" required>
                </div>
                <div class="form-group">
                    <label for="pass">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" name="pass" id="password" maxlength="20" required>
                        <div class="input-group-append">
                            <span class="input-group-text" onclick="togglePassword()">
                                <i class="fas fa-eye" id="icon-eye"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <button type="submit" name="simpan" class="btn btn-custom-blue">Simpan</button>
                <a href="?page=users" class="btn btn-custom-danger">Batal</a>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("icon-eye");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        password.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
