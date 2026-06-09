document.getElementById('laundryForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Ambil data
    const nama = document.getElementById('nama').value;
    const layanan = document.getElementById('layanan').value;

    // Alert sederhana sebagai konfirmasi
    alert(`Terima kasih ${nama}, pesanan ${layanan} Anda telah kami terima. Kurir akan segera meluncur!`);

    // Reset form
    this.reset();
});
// Tambahkan fungsi ini di file script.js atau di dalam tag <script>
function logoutKonfirmasi() {
    let yakin = confirm("Apakah Anda ingin keluar dari Dashboard Admin?");
    if (yakin) {
        window.location.href = "index.html";
    }
}

// Opsional: Otomatis memberikan class 'active' pada menu yang sedang dibuka
document.querySelectorAll('.sidebar-nav li a').forEach(link => {
    if (link.href === window.location.href) {
        link.parentElement.classList.add('active');
    }
});
