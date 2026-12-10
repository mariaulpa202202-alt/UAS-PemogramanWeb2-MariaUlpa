// MENU RADIAL
function toggleMenu() {
    const menu = document.querySelector(".radial-menu");
    menu.classList.toggle("active");
}

// SCROLL PROGRESS
window.onscroll = function () {
    const scrollTop = document.documentElement.scrollTop;
    const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;

    const progress = scrollHeight > 0
        ? (scrollTop / scrollHeight) * 100
        : 0;

    document.getElementById("scrollProgress").style.width = progress + "%";
};