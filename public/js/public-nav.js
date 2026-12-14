(function () {
    var menu = document.getElementById('navMenu');
    var indicator = document.getElementById('navIndicator');
    if (!menu || !indicator) return;

    var links = menu.querySelectorAll('.nav-link-anim');
    var activeLink = menu.querySelector('.nav-link-anim.active');
    var firstMove = true;

    // Pindahkan garis bawah ke bawah teks sebuah menu
    function moveTo(link) {
        var m = menu.getBoundingClientRect();
        var l = link.getBoundingClientRect();
        var cs = getComputedStyle(link);
        var padL = parseFloat(cs.paddingLeft);
        var padR = parseFloat(cs.paddingRight);
        var padB = parseFloat(cs.paddingBottom);

        // Tampilan pertama kali: langsung di tempat, tanpa meluncur dari kiri
        if (firstMove) indicator.style.transition = 'none';

        indicator.style.left = (l.left - m.left + padL) + 'px';
        indicator.style.width = (l.width - padL - padR) + 'px';
        indicator.style.top = (l.bottom - m.top - padB + 2) + 'px';
        indicator.style.opacity = '1';

        if (firstMove) {
            indicator.offsetWidth; // paksa browser menerapkan posisi awal
            indicator.style.transition = '';
            firstMove = false;
        }
    }

    // Kembali ke menu yang sedang aktif (atau sembunyi bila tidak ada)
    function reset() {
        if (activeLink) {
            moveTo(activeLink);
        } else {
            indicator.style.opacity = '0';
        }
    }

    links.forEach(function (link) {
        link.addEventListener('mouseenter', function () { moveTo(link); });
        link.addEventListener('focus', function () { moveTo(link); });
        link.addEventListener('blur', reset);
    });

    menu.addEventListener('mouseleave', reset);
    window.addEventListener('resize', reset);
    window.addEventListener('load', reset);

    // Menu di layar kecil: hitung ulang setelah dibuka/ditutup
    var collapse = document.getElementById('publicNav');
    if (collapse) {
        collapse.addEventListener('shown.bs.collapse', reset);
        collapse.addEventListener('hidden.bs.collapse', reset);
    }

    reset();
})();