/* Pesanan Baru — baris rincian dinamis. Pratinjau saja: perhitungan resmi dilakukan server. */
(function () {
    'use strict';

    var daftar = document.getElementById('daftar-rincian');
    var tombolTambah = document.getElementById('tambah-rincian');
    var totalEl = document.getElementById('total-pratinjau');
    var dataLayanan = window.LAYANAN || [];
    var urutan = 0;

    function layananById(id) {
        return dataLayanan.find(function (l) { return l.id === Number(id); }) || null;
    }

    function formatRp(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID', { maximumFractionDigits: 0 });
    }

    function barisRincian(lama) {
        var data = lama || {};
        var i = urutan++;
        var div = document.createElement('div');
        div.className = 'rincian-baris';
        div.innerHTML =
            '<input type="hidden" name="rincian[' + i + '][id_baris]" value="1">' +
            '<div class="rincian-utama">' +
                '<div class="form-grup" style="flex:2 1 240px"><label>Layanan *</label>' +
                    '<select name="rincian[' + i + '][id_layanan]" class="pilih-layanan" required>' +
                        '<option value="">— pilih layanan —</option>' +
                        dataLayanan.map(function (l) {
                            return '<option value="' + l.id + '">' + l.nama + ' (' + l.kategori + ')</option>';
                        }).join('') +
                    '</select>' +
                '</div>' +
                '<div class="form-grup"><label>Jumlah *</label>' +
                    '<input type="number" name="rincian[' + i + '][jumlah]" class="input-jumlah" min="1" step="1" value="' + (data.jumlah || 1) + '" required>' +
                '</div>' +
            '</div>' +
            '<div class="rincian-ukuran blok-ukuran">' +
                '<div class="form-grup"><label>Panjang (m)</label><input type="number" name="rincian[' + i + '][panjang_m]" class="input-panjang" min="0.01" step="0.01" value="' + (data.panjang_m || '') + '"></div>' +
                '<div class="form-grup"><label>Lebar (m)</label><input type="number" name="rincian[' + i + '][lebar_m]" class="input-lebar" min="0.01" step="0.01" value="' + (data.lebar_m || '') + '"></div>' +
            '</div>' +
            '<div class="panel-nisan" hidden>' +
                '<div class="form-grup"><label>Ukuran batu nisan *</label><select name="rincian[' + i + '][ukuran_nisan]" class="pilih-ukuran-nisan"><option value="">— pilih ukuran —</option><option value="20x30">20 × 30 cm — Rp400.000</option><option value="30x40">30 × 40 cm — Rp600.000</option><option value="40x60">40 × 60 cm — Rp900.000</option><option value="custom">Custom — isi ukuran dan harga</option></select></div>' +
                '<div class="baris dua isian-custom-nisan" hidden><div class="form-grup"><label>Panjang (cm) *</label><input type="number" name="rincian[' + i + '][panjang_custom_cm]" class="nisan-panjang" min="1" step="0.1"></div><div class="form-grup"><label>Lebar (cm) *</label><input type="number" name="rincian[' + i + '][lebar_custom_cm]" class="nisan-lebar" min="1" step="0.1"></div><div class="form-grup"><label>Harga custom (Rp) *</label><input type="number" name="rincian[' + i + '][harga_nisan_manual]" class="nisan-harga" min="1" step="1"></div></div>' +
                '<p class="petunjuk">Harga ukuran standar ditetapkan sistem. Untuk custom, kasir mengisi ukuran dan harga sesuai kesepakatan.</p>' +
            '</div>' +
            '<div class="rincian-utama">' +
                '<div class="form-grup"><label>Biaya desain (Rp)</label><input type="text" inputmode="numeric" autocomplete="off" name="rincian[' + i + '][biaya_desain]" class="input-desain input-rupiah" value="' + (data.biaya_desain || 0) + '">' +
                    '<p class="petunjuk">Termasuk biaya revisi ke-4 dst. (aturan revisi berbayar)</p>' +
                '</div>' +
                '<div class="form-grup"><label>Jumlah revisi</label><input type="number" name="rincian[' + i + '][jumlah_revisi]" min="0" step="1" value="' + (data.jumlah_revisi || 0) + '">' +
                    '<p class="petunjuk">Hanya pencatatan; biayanya masuk kolom biaya desain</p>' +
                '</div>' +
                '<div class="form-grup"><label>Keterangan</label><input type="text" name="rincian[' + i + '][keterangan]" maxlength="255" value="' + (data.keterangan || '') + '"></div>' +
            '</div>' +
            '<div class="rincian-harga"><span class="label-harga">Subtotal</span><strong class="subtotal">Rp 0</strong></div>' +
            '<div class="aksi"><button type="button" class="tombol danger hapus-rincian">Hapus rincian ini</button></div>';

        div.querySelector('.pilih-layanan').value = data.id_layanan || '';
        div.querySelector('.hapus-rincian').addEventListener('click', function () {
            div.remove();
            if (!daftar.querySelector('.rincian-baris')) tambah();
            hitung();
        });
        div.addEventListener('input', hitung);
        div.querySelector('.pilih-layanan').addEventListener('change', sesuaikanUkuran);
        div.querySelector('.pilih-ukuran-nisan').addEventListener('change', function () {
            var custom = this.value === 'custom';
            div.querySelector('.isian-custom-nisan').hidden = !custom;
            div.querySelectorAll('.isian-custom-nisan input').forEach(function (input) { input.disabled = !custom; if (!custom) input.value = ''; });
            hitung();
        });

        daftar.appendChild(div);
        sesuaikanUkuran.call(div.querySelector('.pilih-layanan'));
        hitung();
    }

    function sesuaikanUkuran() {
        var div = this.closest('.rincian-baris');
        var layanan = layananById(this.value);
        var blok = div.querySelector('.blok-ukuran');
        var panelNisan = div.querySelector('.panel-nisan');
        var isNisan = layanan && layanan.kategori === 'nisan';
        var terkunci = layanan && layanan.cara_hitung === 'tetap';
        panelNisan.hidden = !isNisan;
        blok.hidden = isNisan || terkunci;
        blok.querySelectorAll('input').forEach(function (input) {
            input.disabled = isNisan || terkunci;
            if (isNisan || terkunci) input.value = '';
        });
        div.querySelector('.pilih-ukuran-nisan').disabled = !isNisan;
        if (!isNisan) div.querySelector('.pilih-ukuran-nisan').value = '';
        var label = div.querySelector('.label-harga');
        if (layanan) {
            label.textContent = isNisan ? 'Subtotal berdasarkan ukuran nisan' : (layanan.cara_hitung === 'per_m2'
                ? 'Subtotal (luas × jumlah × ' + formatRp(layanan.harga) + '/m² + biaya desain)'
                : 'Subtotal (jumlah ' + layanan.satuan + ' × ' + formatRp(layanan.harga) + ' + biaya desain)');
        }
        var sizeSelect = div.querySelector('.pilih-ukuran-nisan');
        var custom = sizeSelect.value === 'custom';
        div.querySelector('.isian-custom-nisan').hidden = !custom;
        div.querySelectorAll('.isian-custom-nisan input').forEach(function (input) { input.disabled = !custom; });
    }

    function hitung() {
        var total = 0;
        daftar.querySelectorAll('.rincian-baris').forEach(function (div) {
            var layanan = layananById(div.querySelector('.pilih-layanan').value);
            var subtotalEl = div.querySelector('.subtotal');
            if (!layanan) { subtotalEl.textContent = 'Rp 0'; return; }
            var jumlah = Number(div.querySelector('.input-jumlah').value) || 0;
            var desain = Number(div.querySelector('.input-desain').value.replace(/\./g, '')) || 0;
            var subtotal;
            if (layanan.kategori === 'nisan') {
                var ukuran = div.querySelector('.pilih-ukuran-nisan').value;
                var hargaNisan = {'20x30': 400000, '30x40': 600000, '40x60': 900000};
                if (ukuran === 'custom') hargaNisan.custom = Number(div.querySelector('.nisan-harga').value) || 0;
                subtotal = jumlah * (hargaNisan[ukuran] || 0) + desain;
            } else if (layanan.cara_hitung === 'per_m2') {
                var p = Number(div.querySelector('.input-panjang').value) || 0;
                var w = Number(div.querySelector('.input-lebar').value) || 0;
                subtotal = p * w * jumlah * layanan.harga + desain;
            } else {
                subtotal = jumlah * layanan.harga + desain;
            }
            subtotal = Math.round(subtotal * 100) / 100;
            subtotalEl.textContent = formatRp(subtotal);
            total += subtotal;
        });
        totalEl.textContent = formatRp(Math.round(total * 100) / 100);
    }

    function togglePelanggan() {
        var modeBaru = document.getElementById('mode-baru').checked;
        document.getElementById('blok-pelanggan-baru').hidden = !modeBaru;
        document.getElementById('blok-pelanggan-lama').hidden = modeBaru;
        document.getElementById('id_pelanggan').disabled = modeBaru;
    }

    tombolTambah.addEventListener('click', function () { barisRincian(); });
    document.getElementById('mode-lama').addEventListener('change', togglePelanggan);
    document.getElementById('mode-baru').addEventListener('change', togglePelanggan);

    (window.LAMA_RINCIAN && window.LAMA_RINCIAN.length ? window.LAMA_RINCIAN : [null]).forEach(barisRincian);
    togglePelanggan();
})();
