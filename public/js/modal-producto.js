document.addEventListener("click", function (e) {

    const btn = e.target.closest(".btn-modal-producto");
    if (!btn) return;

    // Datos del botón
    const nombre = btn.dataset.nombre;
    const descripcion = btn.dataset.descripcion;
    const precio = parseFloat(btn.dataset.precio).toFixed(2);
    const imagen = btn.dataset.imagen;
    const categoria = btn.dataset.categoria;
    const etiquetas = JSON.parse(btn.dataset.etiquetas || "[]");

    // Insertar datos en el modal (IDs EXACTOS DE TU MODAL)
    document.getElementById("modalProductoNombre").textContent = nombre;
    document.getElementById("modalProductoDescripcion").textContent = descripcion;
    document.getElementById("modalProductoPrecio").textContent = precio;
    document.getElementById("modalProductoImagen").src = imagen;
    document.getElementById("modalProductoCategoria").textContent = categoria;

    const cont = document.getElementById("modalProductoEtiquetas");
    cont.innerHTML = "";
    etiquetas.forEach(et => {
        const span = document.createElement("span");
        span.className = "badge rounded-pill bg-lavanda-light text-brown";
        span.textContent = et;
        cont.appendChild(span);
    });

    // Abrir modal
    const modal = new bootstrap.Modal(document.getElementById("modalProducto"));
    modal.show();
});
