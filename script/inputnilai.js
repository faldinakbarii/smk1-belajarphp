function hitungRataRata() {
    var ipa = parseFloat(document.getElementById('ipa').value);
    var ips = parseFloat(document.getElementById('ips').value);
    var mm = parseFloat(document.getElementById('mm').value);

    if (isNaN(ipa) || isNaN(ips) || isNaN(mm)) {
        alert('Mohon isi semua nilai dengan angka yang valid!');
        return;
    }

    if (ipa < 0 || ipa > 100 || ips < 0 || ips > 100 || mm < 0 || mm > 100) {
        alert('Nilai harus antara 0-100!');
        return;
    }

    rataRataSekarang = ((ipa + ips + mm) / 3).toFixed(2);

    document.getElementById('nilaiRata').textContent = rataRataSekarang;
    document.getElementById('hasilRata').style.display = 'block';
}