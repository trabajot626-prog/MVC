</div><!-- /container -->

<!-- TODO 25: Agrega el indicador de capa MVC (igual que en la demo).
     Muestra en una cajita fija (position:fixed) qué Controller,
     Model y View se está usando en esta petición.
     Pista: usa $_GET['c'] y $_GET['a'] para construir el texto. -->
<div style="position:fixed;bottom:16px;right:16px;background:#1e1e2e;color:#cdd6f4;border-radius:12px;padding:10px 14px;font-family:monospace;font-size:.78rem;box-shadow:0 4px 16px rgba(0,0,0,.3);z-index:9999;max-width:320px;">
    <div style="margin-bottom:3px;"><span style="color:#f38ba8">● Controller:</span> <?= e(ucfirst($_GET['c'] ?? 'home') . 'Controller') ?></div>
    <div style="margin-bottom:3px;"><span style="color:#89b4fa">● Model:</span> Libro.php</div>
    <div><span style="color:#cba6f7">● View:</span> <?= e(($_GET['c'] ?? 'home') . '/' . ($_GET['a'] ?? 'index')) ?>.php</div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0 small">
        LibroStore · ADSO PHP MVC 2026 &nbsp;|&nbsp;
        <a href="../enunciado.html" class="text-info text-decoration-none">Enunciado</a> &nbsp;|&nbsp;
        <a href="../teoria.html" class="text-info text-decoration-none">Teoría</a>
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
