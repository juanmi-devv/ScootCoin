function login ()  {
    let usuario = document.getElementById("user").value;
    let contraseña = document.getElementById("pass").value; // .value se usa para devolver el valor que ingresa el usuario.

    if (usuario == "juanmi@gmail.com" && contraseña == "231222") {
        window.location.href = "../index.html";
    } else {
        alert("Los datos que se han introducido son incorrectos");
    }
};