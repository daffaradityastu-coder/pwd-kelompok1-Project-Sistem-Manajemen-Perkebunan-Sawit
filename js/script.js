// js/script.js - Interaktivitas & Validasi SIM Perkebunan Sawit

function formatRupiah(angka) {
    const nilai = parseInt(angka, 10) || 0;
    return "Rp " + nilai.toLocaleString("id-ID");
}

// 1. Format otomatis elemen dengan class format-rupiah
const elemenRupiah = document.querySelectorAll(".format-rupiah");
elemenRupiah.forEach(function (el) {
    const angkaAsli = el.textContent.trim();
    el.textContent = formatRupiah(angkaAsli);
});

// 2. Logika Dinamis Transaksi Multi-Item
const bodyItemTransaksi = document.getElementById("body-item-transaksi");
const btnTambahBaris = document.getElementById("btn-tambah-baris");
const tampilTotalKeseluruhan = document.getElementById("tampil-total-keseluruhan");

function hitungUlangTransaksi() {
    if (!bodyItemTransaksi) {
        return;
    }

    let totalKeseluruhan = 0;
    const semuaBaris = bodyItemTransaksi.querySelectorAll(".baris-item");

    semuaBaris.forEach(function (baris) {
        const selectKomoditas = baris.querySelector(".pilih-komoditas");
        const opsiTerpilih = selectKomoditas.options[selectKomoditas.selectedIndex];

        const harga = parseInt(opsiTerpilih.getAttribute("data-harga"), 10) || 0;
        const stok = parseInt(opsiTerpilih.getAttribute("data-stok"), 10) || 0;
        const inputJumlah = baris.querySelector(".input-jumlah");
        const jumlah = parseInt(inputJumlah.value, 10) || 0;

        baris.querySelector(".tampil-harga").value = formatRupiah(harga);
        baris.querySelector(".tampil-stok").value = stok;

        if (stok > 0) {
            inputJumlah.setAttribute("max", stok);
        }

        const subtotal = harga * jumlah;
        baris.querySelector(".tampil-subtotal").value = formatRupiah(subtotal);
        totalKeseluruhan += subtotal;
    });

    if (tampilTotalKeseluruhan) {
        tampilTotalKeseluruhan.textContent = formatRupiah(totalKeseluruhan);
    }
}

if (bodyItemTransaksi && btnTambahBaris) {
    // Hitung saat ada perubahan pilihan komoditas atau jumlah
    bodyItemTransaksi.addEventListener("change", function (event) {
        if (event.target.classList.contains("pilih-komoditas") || event.target.classList.contains("input-jumlah")) {
            hitungUlangTransaksi();
        }
    });

    bodyItemTransaksi.addEventListener("input", function (event) {
        if (event.target.classList.contains("input-jumlah")) {
            hitungUlangTransaksi();
        }
    });

    // Tambah baris item baru
    btnTambahBaris.addEventListener("click", function () {
        const barisPertama = bodyItemTransaksi.querySelector(".baris-item");
        const barisBaru = barisPertama.cloneNode(true);

        barisBaru.querySelector(".pilih-komoditas").selectedIndex = 0;
        barisBaru.querySelector(".tampil-harga").value = "0";
        barisBaru.querySelector(".tampil-stok").value = "0";
        barisBaru.querySelector(".input-jumlah").value = "1";
        barisBaru.querySelector(".tampil-subtotal").value = "0";

        bodyItemTransaksi.appendChild(barisBaru);
        hitungUlangTransaksi();
    });

    // Hapus baris item
    bodyItemTransaksi.addEventListener("click", function (event) {
        if (event.target.classList.contains("btn-hapus-baris")) {
            const jumlahBaris = bodyItemTransaksi.querySelectorAll(".baris-item").length;
            if (jumlahBaris > 1) {
                event.target.closest(".baris-item").remove();
                hitungUlangTransaksi();
            } else {
                alert("Transaksi minimal harus memiliki 1 item komoditas.");
            }
        }
    });

    // Validasi Form Transaksi sebelum submit
    const formTransaksi = document.getElementById("form-transaksi");
    if (formTransaksi) {
        formTransaksi.addEventListener("submit", function (event) {
            const semuaBaris = bodyItemTransaksi.querySelectorAll(".baris-item");
            let valid = true;

            semuaBaris.forEach(function (baris) {
                const selectKomoditas = baris.querySelector(".pilih-komoditas");
                const opsiTerpilih = selectKomoditas.options[selectKomoditas.selectedIndex];
                const stok = parseInt(opsiTerpilih.getAttribute("data-stok"), 10) || 0;
                const jumlah = parseInt(baris.querySelector(".input-jumlah").value, 10) || 0;

                if (selectKomoditas.value === "") {
                    alert("Silakan pilih komoditas sawit pada setiap baris.");
                    valid = false;
                } else if (jumlah <= 0) {
                    alert("Jumlah kirim tidak boleh nol atau negatif.");
                    valid = false;
                } else if (jumlah > stok) {
                    alert("Jumlah kirim melebihi stok tersedia (" + stok + ").");
                    valid = false;
                }
            });

            if (!valid) {
                event.preventDefault();
            }
        });
    }
}

// 3. Validasi Form Master Komoditas
const formKomoditas = document.getElementById("form-komoditas");
if (formKomoditas) {
    formKomoditas.addEventListener("submit", function (event) {
        const harga = parseInt(document.getElementById("harga_satuan").value, 10) || 0;
        const stok = parseInt(document.getElementById("stok").value, 10);

        if (harga <= 0) {
            alert("Harga satuan harus lebih besar dari 0.");
            event.preventDefault();
        } else if (isNaN(stok) || stok < 0) {
            alert("Stok tidak boleh bernilai negatif.");
            event.preventDefault();
        }
    });
}

// 4. Tombol Cetak Nota
const btnCetakNota = document.getElementById("btn-cetak-nota");
if (btnCetakNota) {
    btnCetakNota.addEventListener("click", function () {
        window.print();
    });
}
