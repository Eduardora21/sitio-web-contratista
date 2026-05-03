/**
 * Controla la expansión del texto en la descripción del proyecto
 */
function toggleDescripcion() {
    const contenedor = document.getElementById("wrapper-texto");
    const boton = document.getElementById("btn-expandir");
    const sombra = document.getElementById("fade-overlay");

    // Verificamos si está colapsado (160px es el límite inicial)
    if (contenedor.style.maxHeight === "160px" || !contenedor.style.maxHeight) {
        contenedor.style.maxHeight = "2000px"; // Se expande
        boton.innerHTML = '<i class="fas fa-minus-circle me-1"></i> LEER MENOS';
        sombra.style.opacity = "0"; // Quitamos el desvanecimiento
    } else {
        contenedor.style.maxHeight = "160px"; // Se encoge
        boton.innerHTML = '<i class="fas fa-plus-circle me-1"></i> LEER MÁS';
        sombra.style.opacity = "1"; // Ponemos el desvanecimiento
    }
}