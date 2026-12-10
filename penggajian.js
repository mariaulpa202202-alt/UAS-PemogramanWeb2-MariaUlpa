
/* ==========================================
   1. MENU RADIAL
========================================== */

function toggleMenu() {
    const menu = document.querySelector(".radial-menu");
    const tombol = document.querySelector(".radial-toggle");

    // Mencegah menu terbuka saat tombol selesai digeser
    if (tombol && tombol.dataset.selesaiGeser === "ya") {
        delete tombol.dataset.selesaiGeser;
        return;
    }

    if (menu) {
        menu.classList.toggle("active");
    }
}


/* ==========================================
   2. SCROLL PROGRESS
========================================== */

window.onscroll = function () {
    const progressBar = document.getElementById("scrollProgress");

    if (!progressBar) return;

    const scrollTop = document.documentElement.scrollTop;
    const scrollHeight =
        document.documentElement.scrollHeight -
        document.documentElement.clientHeight;

    const progress = scrollHeight > 0
        ? (scrollTop / scrollHeight) * 100
        : 0;

    progressBar.style.width = progress + "%";
};


/* ==========================================
   3. FILTER BERDASARKAN JABATAN
========================================== */

function terapkanFilterJabatan() {
    const filter = document.getElementById("filterJabatan");

    if (!filter) return;

    const pilihan = filter.value;
    const baris = document.querySelectorAll("#penggajian tbody tr");

    baris.forEach(function (row) {
        if (row.cells.length < 3) return;

        const jabatan = row.cells[2].textContent.trim();

        row.style.display =
            pilihan === "" || jabatan === pilihan ? "" : "none";
    });
}


/* ==========================================
   4. PENANDA MENU YANG DIPILIH
========================================== */

function pilihMenu(item) {
    const semuaMenu = document.querySelectorAll(".radial-item");
    const menu = document.querySelector(".radial-menu");

    semuaMenu.forEach(function (link) {
        link.classList.remove("active");
    });

    if (item) {
        item.classList.add("active");
    }

    if (menu) {
        menu.classList.remove("active");
    }
}


/* ==========================================
   5. MENU RADIAL BISA DIGESER
========================================== */

const radialMenu = document.querySelector(".radial-menu");
const tombolRadial = document.querySelector(".radial-toggle");

let sedangDigeser = false;
let sudahBergerak = false;

let posisiX = 0;
let posisiY = 0;
let awalX = 0;
let awalY = 0;


if (radialMenu && tombolRadial) {

    // Saat tombol mulai ditekan
    tombolRadial.addEventListener("pointerdown", function (e) {
        sedangDigeser = true;
        sudahBergerak = false;

        const posisi = radialMenu.getBoundingClientRect();

        awalX = e.clientX;
        awalY = e.clientY;

        posisiX = posisi.left;
        posisiY = posisi.top;

        radialMenu.style.position = "fixed";
        radialMenu.style.transform = "none";
        radialMenu.style.left = posisiX + "px";
        radialMenu.style.top = posisiY + "px";
        radialMenu.style.right = "auto";
        radialMenu.style.bottom = "auto";

        tombolRadial.setPointerCapture(e.pointerId);
    });


    // Saat tombol digeser
    tombolRadial.addEventListener("pointermove", function (e) {
        if (!sedangDigeser) return;

        const selisihX = e.clientX - awalX;
        const selisihY = e.clientY - awalY;

        if (Math.abs(selisihX) > 5 || Math.abs(selisihY) > 5) {
            sudahBergerak = true;
        }

        if (sudahBergerak) {
            const batasX = window.innerWidth - radialMenu.offsetWidth;
            const batasY = window.innerHeight - radialMenu.offsetHeight;

            const kiri = Math.max(
                0,
                Math.min(posisiX + selisihX, batasX)
            );

            const atas = Math.max(
                0,
                Math.min(posisiY + selisihY, batasY)
            );

            radialMenu.style.left = kiri + "px";
            radialMenu.style.top = atas + "px";
        }
    });


    // Saat tombol dilepaskan
    tombolRadial.addEventListener("pointerup", function () {
        sedangDigeser = false;

        if (sudahBergerak) {
            tombolRadial.dataset.selesaiGeser = "ya";
        }
    });


    // Jika proses geser dibatalkan
    tombolRadial.addEventListener("pointercancel", function () {
        sedangDigeser = false;
    });
}
