// Reihan Muhammad Ghossan - 202332084
function hitungNilaiAkhir(tugas, uts, uas) {
    return (tugas * 0.3) + (uts * 0.3) + (uas * 0.4);
}
function tentukanGrade(nilai) {
    if (nilai >= 80) return 'A';
    if (nilai >= 70) return 'B';
    if (nilai >= 60) return 'C';
    if (nilai >= 50) return 'D';
    return 'E';
}
function validasiInput(nilai, nama) {
    if (nilai === "" || isNaN(nilai)) {
        return `Nilai ${nama} tidak boleh kosong dan harus berupa angka.`;
    }
    const num = parseFloat(nilai);
    if (num < 0 || num > 100) {
        return `Nilai ${nama} harus berada dalam rentang 0 - 100.`;
    }
    return null;
}
document.getElementById('btnHitung').addEventListener('click', function() {
    const vTugas = document.getElementById('nilaiTugas').value;
    const vUts = document.getElementById('nilaiUts').value;
    const vUas = document.getElementById('nilaiUas').value;
    
    console.log(`Input Mentah - Tugas: ${vTugas}, UTS: ${vUts}, UAS: ${vUas}`);

    const errorDiv = document.getElementById('error-msg');
    const hasilDiv = document.getElementById('hasil-container');
    
    const errTugas = validasiInput(vTugas, "Tugas");
    const errUts = validasiInput(vUts, "UTS");
    const errUas = validasiInput(vUas, "UAS");

    if (errTugas || errUts || errUas) {
        errorDiv.textContent = errTugas || errUts || errUas;
        errorDiv.classList.remove('hidden');
        hasilDiv.classList.add('hidden');
        return;
    }

    errorDiv.classList.add('hidden');

    const nilaiAkhir = hitungNilaiAkhir(parseFloat(vTugas), parseFloat(vUts), parseFloat(vUas));
    const grade = tentukanGrade(nilaiAkhir);
    
    console.log(`Hasil Akhir - Nilai: ${nilaiAkhir}, Grade: ${grade}`);

    document.getElementById('skorAkhir').textContent = nilaiAkhir.toFixed(2);
    
    const gradeBox = document.getElementById('gradeAkhir');
    gradeBox.textContent = `Grade ${grade}`;
    gradeBox.className = `grade-box grade-${grade}`; 
    
    hasilDiv.classList.remove('hidden');
});