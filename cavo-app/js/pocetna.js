document.addEventListener("DOMContentLoaded", function () {

    let broj = 1;
    const min = 1;
    const max = 10; // po potrebi promeni

    const span = document.getElementById("brojOsoba");
    const input = document.getElementById("osobeInput");
    const plus = document.getElementById("plus");
    const minus = document.getElementById("minus");

    plus.addEventListener("click", function () {
        if (broj < max) {
            broj++;
            span.textContent = broj;
            input.value = broj;
        }
    });

    minus.addEventListener("click", function () {
        if (broj > min) {
            broj--;
            span.textContent = broj;
            input.value = broj;
        }
    })})