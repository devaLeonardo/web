let objNombre = {nombre: "Daniel", apellido: "Vazquez"}

console.log(objNombre);
console.log(objNombre.apellido);
let primos = [
    { nombre: "jorge", apellido: "poisson", edad: 20 },
    { nombre: "Raul", apellido: "compaired", edad: 25 },
    { nombre: "miguel", apellido: "ramos", edad: 20 },
    { nombre: "daniel", apellido: "vazquez", edad: 25 }
];

console.log(primos);//arreglo completo
console.log(primos[3].edad);//posicion del que quiero saber
console.log(primos.length);//tamañao del arreglo

let materiasC=[{ nombredDeMateria: "Sistemas operativos" },
    { nombredDeMateria:"Fundamentos de diseño digital"},
    { nombredDeMateria: "Teoría de la computación"},
    { nombredDeMateria: "Electronica Analógica"}
];

let objAlumno={boleta: "2025630271", nombre: "Leonardo", apellido: "Vargas",  edad: 20, materias: materiasC, tutor: "Tecla"};

console.log("El alumano "+ objAlumno.nombre +" "+ objAlumno.apellido + " con número de boleta: "+ objAlumno.boleta +" "+ "esta cursando "+ objAlumno.materias.length +" "+ "materias "+ "y su tutor se llama "+ objAlumno.tutor);
console.log(objAlumno.materias[0]);