document.querySelector("form").addEventListener("submit", function(e){
    let lozinka1 = document.querySelector("input[name='lozinka1']").value;
    let lozinka2 = document.querySelector("input[name='lozinka2']").value;

    if(lozinka1.length < 8){
        alert("Lozinka mora imati najmanje 8 karaktera.");
        e.preventDefault(); // sprečava slanje forme
        return;
    }

    if(lozinka1 !== lozinka2){
        alert("Lozinke se ne poklapaju.");
        e.preventDefault();
        return;
    }
});