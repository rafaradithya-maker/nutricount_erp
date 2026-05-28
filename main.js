/**
 * Fungsi untuk mengatur tampilan form secara dinamis berdasarkan mode aktif.
 * Menggunakan utility classes dari Tailwind CSS untuk konsistensi desain.
 * @param {string} currentMode - Status mode saat ini ('login' atau 'register')
 */
function renderForm(currentMode) {
    const fieldsContainer = document.getElementById('formFields');
    const submitButton = document.getElementById('submitBtn');
    const toggleTextLink = document.getElementById('toggleText');
    
    // Spesifikasi kelas Tailwind untuk elemen input dan label agar seragam
    const labelClass = "block text-[11px] text-[#8da2bb] uppercase tracking-wider mb-1.5";
    const inputClass = "w-full p-3 bg-[#0d1b2a] border border-[#1e3d59] text-white rounded-md outline-none transition duration-300 focus:border-[#0084ff] focus:shadow-[0_0_8px_rgba(0,119,255,0.4)]";

    if (currentMode === "register") {
        fieldsContainer.innerHTML = `
            <div class="text-left mb-4">
                <label class="${labelClass}">Username</label>
                <input type="text" name="username" class="${inputClass}" required autocomplete="off">
            </div>
            <div class="text-left mb-4">
                <label class="${labelClass}">Email</label>
                <input type="email" name="email" id="emailInput" class="${inputClass}" required autocomplete="off">
            </div>
            <div class="text-left mb-4">
                <label class="${labelClass}">Kata Sandi</label>
                <input type="password" name="password" class="${inputClass}" required>
            </div>
        `;
        submitButton.name = "register";
        submitButton.innerText = "DAFTAR SEKARANG";
        toggleTextLink.innerText = "Sudah punya akun? Masuk di sini";
    } else {
        fieldsContainer.innerHTML = `
            <div class="text-left mb-4">
                <label class="${labelClass}">Username</label>
                <input type="text" name="username" class="${inputClass}" required autocomplete="off">
            </div>
            <div class="text-left mb-4">
                <label class="${labelClass}">Kata Sandi</label>
                <input type="password" name="password" class="${inputClass}" required>
            </div>
        `;
        submitButton.name = "login";
        submitButton.innerText = "MASUK SISTEM";
        toggleTextLink.innerText = "Belum punya akun? Registrasi di sini";
    }
}

/**
 * Fungsi untuk memindahkan mode form (Login <-> Register)
 * Sekaligus membersihkan kotak notifikasi bawaan PHP agar antarmuka tetap rapi.
 */
function switchForm() {
    window.authMode = (window.authMode === "login") ? "register" : "login";
    
    // Menghapus elemen notifikasi sukses/gagal dari PHP yang menggunakan class text-center
    const msgBoxes = document.querySelectorAll('.text-center.text-sm');
    msgBoxes.forEach(box => box.remove());
    
    renderForm(window.authMode);
}

/**
 * Event Listener untuk validasi keamanan tambahan di sisi klien sebelum data dikirim.
 */
document.getElementById('authForm').addEventListener('submit', function(e) {
    if (window.authMode === "register") {
        const email = document.getElementById('emailInput').value;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (!emailPattern.test(email)) {
            e.preventDefault(); // Menghentikan pengiriman data ke server PHP
            alert("Format email tidak valid! Silakan periksa kembali susunan email Anda.");
        }
    }
});