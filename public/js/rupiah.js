// Input uang: tampil dengan titik ribuan (1.500.000), dikirim sebagai angka biasa.
(function () {
    function format(el) {
        var digit = el.value.replace(/\D/g, '');
        el.value = digit.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    function semua(fn) { document.querySelectorAll('.input-rupiah').forEach(fn); }
    // nilai awal dari database berbentuk 100000.00: buang desimalnya sebelum diformat
    semua(function (el) { el.value = el.value.replace(/^(\d+)\.\d{1,2}$/, '$1'); format(el); });
    document.addEventListener('input', function (e) {
        if (e.target.classList && e.target.classList.contains('input-rupiah')) format(e.target);
    });
    document.addEventListener('submit', function () {
        semua(function (el) { el.value = el.value.replace(/\./g, ''); });
    }, true);
})();
