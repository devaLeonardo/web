function sumar() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let res = parseInt(num1) + parseInt(num2);
  if (isNaN(res)) {
    res = "No ingresaste numeros";
    document.getElementById("resultado").innerHTML = res;
  } else {
    document.getElementById("resultado").innerHTML = "El resultado es: " + res;
  }
}

function restar() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let res = parseInt(num1) - parseInt(num2);
  if (isNaN(res)) {
    res = "No ingresaste numeros";
    document.getElementById("resultado").innerHTML = res;
  } else {
    document.getElementById("resultado").innerHTML = "El resultado es: " + res;
  }
}

function multiplicar() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let res = parseInt(num1) * parseInt(num2);
  if (isNaN(res)) {
    res = "No ingresaste numeros";
    document.getElementById("resultado").innerHTML = res;
  } else {
    document.getElementById("resultado").innerHTML = "El resultado es: " + res;
  }
}

function dividir() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let res = parseInt(num1) / parseInt(num2);
  if (isNaN(res)) {
    res = "No ingresaste numeros";
    document.getElementById("resultado").innerHTML = res;
  } else {
    if (parseInt(num2) == 0) {
      res = "La división entre 0 esta indefinida";
      document.getElementById("resultado").innerHTML = res;
    } else {
      document.getElementById("resultado").innerHTML =
        "El resultado es: " + res;
    }
  }
}

function modulo() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let res = parseInt(num1) / parseInt(num2);

  if (isNaN(res)) {
    res = "No ingresaste numeros validos";
    document.getElementById("resultado").innerHTML = res;
  } else {
    res = parseInt(num1) % parseInt(num2);
    if (parseInt(num2) == 0) {
      res = "No es posible sacar el módulo si el 2do numero es 0";
      document.getElementById("resultado").innerHTML = res;
    } else {
      document.getElementById("resultado").innerHTML =
        "El resultado es: " + res;
    }
  }
}
