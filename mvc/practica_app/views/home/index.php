<!-- VIEW: home/index.php -->
<!-- TODO 26: Crea la página de bienvenida de LibroStore.
     Debe incluir:
       - Un título principal usando $titulo (escapado con e())
       - Una descripción breve de la tienda
       - Un botón o enlace que lleve al catálogo: ?c=libro&a=index
       - Un bloque de código (estilo terminal) que muestre el flujo
         MVC de esta petición, como en la demo:
           Navegador → index.php?c=home&a=index
           Router    → HomeController::index()
           Controller→ View::render('home/index', [...])
           View      → HTML al navegador ✓
-->

<h1><?= e($titulo) ?></h1>

<!-- TODO 26: el resto de tu contenido aquí -->
<div class="row align-items-center py-4">
  <div class="col-lg-6">
    <p class="lead text-muted">
      Explora nuestro catalogo de libros por genero y consulta el detalle completo de cada titulo.
    </p>
    <a href="index.php?c=libro&a=index" class="btn btn-success btn-lg px-4 shadow-sm">
      <i class="fas fa-book me-2"></i>Ver catalogo
    </a>
  </div>
  <div class="col-lg-6 mt-4 mt-lg-0">
    <div class="bg-dark text-white rounded-4 p-4" style="font-family:monospace;font-size:.85rem">
      <p class="text-muted mb-2 small">// Flujo MVC de esta peticion:</p>
      <p class="mb-1"><span style="color:#f38ba8">Navegador</span>  ->  <span style="color:#a6e3a1">index.php?c=home&amp;a=index</span></p>
      <p class="mb-1"><span style="color:#a6e3a1">Router</span>     ->  <span style="color:#cba6f7">HomeController::index()</span></p>
      <p class="mb-1"><span style="color:#cba6f7">Controller</span> ->  <span style="color:#89b4fa">View::render('home/index', [...])</span></p>
      <p class="mb-0"><span style="color:#89b4fa">View</span>       ->  <span style="color:#fab387">HTML al navegador ✓</span></p>
    </div>
  </div>
</div>
