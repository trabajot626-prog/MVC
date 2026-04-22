<!-- VIEW: libros/show.php -->
<!-- Variable disponible: $libro (array con todos los datos del libro) -->
<!-- REGLA DE ORO: Solo HTML + la variable $libro. Cero SQL. -->

<!-- TODO 31: Botón "← Volver al catálogo" que apunte a ?c=libro&a=index -->
<a href="index.php?c=libro&a=index" class="btn btn-outline-secondary btn-sm mb-4">← Volver al catalogo</a>

<div class="row g-4">
    <!-- TODO 32: Columna izquierda — portada visual.
         Crea un div con fondo usando $libro['color'] (con opacidad baja).
         Muestra un ícono grande fa-book con el color del libro. -->
    <div class="col-md-4">
        <div class="rounded-4 d-flex align-items-center justify-content-center shadow"
             style="height:260px;background:<?= e($libro['color']) ?>20;border:3px solid <?= e($libro['color']) ?>;">
            <i class="fas fa-book" style="font-size:5rem;color:<?= e($libro['color']) ?>;"></i>
        </div>
    </div>

    <!-- TODO 33: Columna derecha — información completa.
         Muestra (todo escapado con e()):
           - El género como badge con el color del libro
           - El título como h1
           - El autor con un ícono de usuario
           - El año con un ícono de calendario
           - La descripción completa
           - El precio formateado con Libro::formatearPrecio()
         Usa e() en TODOS los valores. -->
    <div class="col-md-8">
        <span class="badge mb-2" style="background:<?= e($libro['color']) ?>;color:#fff;"><?= e($libro['genero']) ?></span>
        <h1 class="fw-bold"><?= e($libro['titulo']) ?></h1>

        <div class="d-flex gap-3 mb-3 flex-wrap">
            <span class="text-muted"><i class="fas fa-user me-1"></i><?= e($libro['autor']) ?></span>
            <span class="text-muted"><i class="fas fa-calendar me-1"></i><?= e($libro['anio']) ?></span>
        </div>

        <p class="lead"><?= e($libro['descripcion']) ?></p>

        <div class="mt-4 p-3 rounded-3" style="background:<?= e($libro['color']) ?>15;">
            <strong class="fs-4" style="color:<?= e($libro['color']) ?>;"><?= Libro::formatearPrecio((int) $libro['precio']) ?></strong>
            <span class="text-muted ms-2">COP</span>
        </div>
    </div>
</div>

<hr class="mt-5">

<!-- TODO 34: Caja educativa del flujo MVC (como en la demo).
     Muestra en una caja oscura con fuente monoespaciada el flujo
     de esta petición específica, con el id real del libro:
       1. Navegador: GET index.php?c=libro&a=show&id={id}
       2. Router: instancia LibroController, llama show()
       3. Controller: $id = {id}; $libro = Libro::buscar({id});
       4. Model: busca en array, retorna "{titulo}"
       5. View: View::render('libros/show', $datos) → este HTML ✓ -->
<div class="bg-dark text-white rounded-4 p-4 mt-4" style="font-family:monospace;font-size:.83rem">
    <!-- TODO 34: tu flujo aquí -->
    <p class="text-muted mb-3 small">// Flujo de esta peticion</p>
    <p class="mb-1"><span style="color:#6c7086">1. Navegador:</span> <span style="color:#a6e3a1">GET index.php?c=libro&amp;a=show&amp;id=<?= e($libro['id']) ?></span></p>
    <p class="mb-1"><span style="color:#6c7086">2. Router:</span> <span style="color:#cba6f7">instancia LibroController, llama show()</span></p>
    <p class="mb-1"><span style="color:#6c7086">3. Controller:</span> <span style="color:#f38ba8">$id = <?= e($libro['id']) ?>; $libro = Libro::buscar(<?= e($libro['id']) ?>);</span></p>
    <p class="mb-1"><span style="color:#6c7086">4. Model:</span> <span style="color:#89b4fa">busca en array, retorna "<?= e($libro['titulo']) ?>"</span></p>
    <p class="mb-0"><span style="color:#6c7086">5. View:</span> <span style="color:#fab387">View::render('libros/show', $datos) -> este HTML ✓</span></p>
</div>
