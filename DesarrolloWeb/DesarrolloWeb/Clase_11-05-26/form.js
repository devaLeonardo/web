function sumar() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let resultado = parseInt(num1) + parseInt(num2);
  //alert("El resultado es: " + resultado);

  if (isNaN(resultado)) {
    resultado = "Error: Uno o ambos valores no son números válidos.";
    document.getElementById("resultado").innerHTML = resultado;
  } else {
    document.getElementById("resultado").innerHTML =
      "El resultado es: " + resultado;
  }
}

function restar() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let resultado = parseInt(num1) - parseInt(num2);

  if (isNaN(resultado)) {
    resultado = "Error: Uno o ambos valores no son números válidos.";
    document.getElementById("resultado").innerHTML = resultado;
  } else {
    document.getElementById("resultado").innerHTML =
      "El resultado es: " + resultado;
  }
}

function multiplicar() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let resultado = parseInt(num1) * parseInt(num2);

  if (isNaN(resultado)) {
    resultado = "Error: Uno o ambos valores no son números válidos.";
    document.getElementById("resultado").innerHTML = resultado;
  } else {
    document.getElementById("resultado").innerHTML =
      "El resultado es: " + resultado;
  }
}

function dividir() {
  let num1 = document.getElementById("num1").value;
  let num2 = document.getElementById("num2").value;
  let resultado = parseInt(num1) / parseInt(num2);

  if (isNaN(resultado)) {
    resultado = "Error: Uno o ambos valores no son números válidos.";
    document.getElementById("resultado").innerHTML = resultado;
  } else {
    if (parseInt(num2) === 0) {
      resultado = "Error: No se puede dividir por cero.";
      document.getElementById("resultado").innerHTML = resultado;
      return;
    }else {
    document.getElementById("resultado").innerHTML =
      "El resultado es: " + resultado;
    }
  }

}
