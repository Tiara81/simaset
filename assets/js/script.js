// ===== Kapital otomatis di awal setiap kata (field nama pengguna) =====
/**
 * 
 * @param {"budi sasno"} teks: string
 * @returns {"Budi Sasno"}
 */
function kapitalAwalKata(teks) {
    return teks
        .toLowerCase()
        .replace(/(^|\s)(\p{L})/gu, function (cocok, spasi, huruf) {
            return spasi + huruf.toUpperCase();
        });
}

document.querySelectorAll('.input-nama').forEach(function (input) {
    input.addEventListener('input', function () {
        var posisi = input.selectionStart;
        var sebelum = input.value;

        // Buang semua karakter selain huruf dan spasi (angka, simbol)
        var bersih = sebelum.replace(/[^\p{L}\s.'-]/gu, '');
        bersih = kapitalAwalKata(bersih);

        if (bersih !== sebelum) {
            posisi = Math.max(0, posisi - (sebelum.length - bersih.length));
            input.value = bersih;
            input.setSelectionRange(posisi, posisi);
        }
    });
});

// ===== Konfirmasi hapus (SweetAlert2) =====
document.querySelectorAll('.form-hapus').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        var nama = form.dataset.nama || 'yang dipilih';

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Data ' + nama + ' akan dihapus. Hapus?',
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then(function (hasil) {
            if (hasil.isConfirmed) {
                form.submit(); // baru dikirim ke hapus.php setelah dikonfirmasi
            }
        });
    });
});