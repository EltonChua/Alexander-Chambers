// Saiz lalai = 16px (100%)
let currentSize = parseInt(localStorage.getItem('ac_font_size')) || 16;

// Terapkan saiz yang disimpan sebaik sahaja halaman dimuatkan
document.documentElement.style.fontSize = currentSize + 'px';

function changeFontSize(step) {
    if (step === 0) {
        currentSize = 16; // Set semula ke asal
    } else {
        currentSize = Math.min(20, Math.max(13, currentSize + step)); // Had antara 13px hingga 20px
    }
    document.documentElement.style.fontSize = currentSize + 'px';
    localStorage.setItem('ac_font_size', currentSize);
}

// Buka / tutup menu Tetapan
function toggleSettings() {
    const menu = document.getElementById('settings-menu');
    if (menu) {
        menu.classList.toggle('show');
    }
}

// Tutup menu Tetapan apabila pengguna klik di luar kotak
window.addEventListener('click', function (e) {
    const dropdown = document.querySelector('.settings-dropdown');
    const menu = document.getElementById('settings-menu');
    if (dropdown && menu && !dropdown.contains(e.target)) {
        menu.classList.remove('show');
    }
});
