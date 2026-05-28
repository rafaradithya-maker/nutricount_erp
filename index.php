<?php
include 'config.php';
session_start();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'register') {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];
        $role = 'user';

        $check_user = $conn->query("SELECT * FROM users WHERE username='$username' OR email='$email'");
        if ($check_user->num_rows > 0) {
            $error = "Username atau Email sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', '$role')";
            if ($conn->query($query)) {
                $success = "Registrasi Berhasil! Silakan klik login.";
            } else {
                $error = "Gagal mendaftarkan akun: " . $conn->error;
            }
        }
    }
    else if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = $_POST['password'];

        $result = $conn->query("SELECT * FROM users WHERE username='$username'");
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Kata sandi salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerbang Masuk — NutriCount ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fcfcfc;
            background-image: radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.05) 0px, transparent 50%), radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.05) 0px, transparent 50%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white/80 border border-slate-200 p-8 rounded-3xl shadow-xl backdrop-blur-md">
        <div class="text-center mb-8">
            <h2 id="titleText" class="text-2xl font-extrabold text-slate-900 tracking-tight">Selamat Datang Kembali</h2>
            <p id="descText" class="text-slate-400 text-xs mt-1">Masukkan kredensial sistem Anda untuk mengakses panel ERP.</p>
        </div>

        <?php if($error): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-600 p-3.5 rounded-xl text-xs mb-5 text-center font-medium"><?= $error ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 p-3.5 rounded-xl text-xs mb-5 text-center font-medium"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="action" id="formAction" value="login">
            <div class="space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Username</label>
                    <input type="text" name="username" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 outline-none focus:border-blue-500 text-sm transition">
                </div>
                <div id="emailField" class="hidden">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Alamat Email</label>
                    <input type="email" name="email" id="emailInput" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 outline-none focus:border-blue-500 text-sm transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 outline-none focus:border-blue-500 text-sm transition">
                </div>
                <button type="submit" id="submitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all text-xs tracking-wider uppercase mt-4 shadow-lg shadow-blue-600/10">Masuk Sistem</button>
            </div>
        </form>

        <div class="text-center mt-6">
            <button onclick="toggleMode()" id="toggleText" class="text-xs font-semibold text-slate-400 hover:text-slate-900 transition">Belum punya akses? Daftar Akun Baru</button>
        </div>
    </div>

    <script>
        function toggleMode() {
            const action = document.getElementById('formAction');
            const emailField = document.getElementById('emailField');
            const emailInput = document.getElementById('emailInput');
            const submitBtn = document.getElementById('submitBtn');
            const toggleText = document.getElementById('toggleText');
            const titleText = document.getElementById('titleText');
            const descText = document.getElementById('descText');

            if (action.value === 'login') {
                action.value = 'register';
                emailField.classList.remove('hidden');
                emailInput.setAttribute('required', 'required');
                titleText.innerText = 'Daftar Akun Baru';
                descText.innerText = 'Buat akun operator baru untuk mengakses ekosistem ERP.';
                submitBtn.innerText = 'Daftar Akun Baru';
                submitBtn.className = "w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3.5 rounded-xl transition-all text-xs tracking-wider uppercase mt-4 shadow-lg shadow-pink-600/10";
                toggleText.innerText = 'Sudah punya akun? Masuk saja';
            } else {
                action.value = 'login';
                emailField.classList.add('hidden');
                emailInput.removeAttribute('required');
                titleText.innerText = 'Selamat Datang Kembali';
                descText.innerText = 'Masukkan kredensial sistem Anda untuk mengakses panel ERP.';
                submitBtn.innerText = 'Masuk Sistem';
                submitBtn.className = "w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all text-xs tracking-wider uppercase mt-4 shadow-lg shadow-blue-600/10";
                toggleText.innerText = 'Belum punya akses? Daftar Akun Baru';
            }
        }
    </script>
</body>
</html>