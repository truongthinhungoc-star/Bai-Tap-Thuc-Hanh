function doiDen(mau) {
    let cacDen = document.getElementsByClassName("bong-den");

    for (let i = 0; i < cacDen.length; i++) {
        cacDen[i].classList.remove("sang");
    }

    document.getElementById(mau).classList.add("sang");
}