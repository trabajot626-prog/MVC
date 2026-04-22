<?php
// ============================================================
// MODEL — Libro
// ============================================================
// REGLA DE ORO: Este archivo NO genera HTML, NO hace echo,
// NO conoce $_GET ni $_POST.
// Su único trabajo: gestionar los datos de los libros.
// ============================================================

class Libro
{
    // TODO 11: Define el array estático $catalogo con al menos 5 libros.
    // Cada libro debe tener estas claves:
    //   'id'          → entero único
    //   'titulo'      → string
    //   'autor'       → string
    //   'genero'      → string  (ej: 'Novela', 'Ciencia', 'Historia', 'Tecnología')
    //   'anio'        → entero
    //   'precio'      → entero (en pesos colombianos)
    //   'descripcion' → string
    //   'color'       → string hex (ej: '#16a085') — para el estilo de la tarjeta
    //
    // Sugerencias de libros:
    //   Cien años de soledad (García Márquez), Cosmos (Sagan),
    //   Sapiens (Harari), Clean Code (Martin), El principito (Saint-Exupéry)
    private static array $catalogo = [
        [
            'id' => 1,
            'titulo' => 'Cien anos de soledad',
            'autor' => 'Gabriel Garcia Marquez',
            'genero' => 'Novela',
            'anio' => 1967,
            'precio' => 45000,
            'descripcion' => 'Saga familiar que recorre varias generaciones en Macondo.',
            'color' => '#16a085',
        ],
        [
            'id' => 2,
            'titulo' => 'Cosmos',
            'autor' => 'Carl Sagan',
            'genero' => 'Ciencia',
            'anio' => 1980,
            'precio' => 52000,
            'descripcion' => 'Viaje por el universo, la evolucion y el metodo cientifico.',
            'color' => '#2980b9',
        ],
        [
            'id' => 3,
            'titulo' => 'Sapiens',
            'autor' => 'Yuval Noah Harari',
            'genero' => 'Historia',
            'anio' => 2011,
            'precio' => 58000,
            'descripcion' => 'Resumen de la historia de la humanidad desde sus origenes.',
            'color' => '#d35400',
        ],
        [
            'id' => 4,
            'titulo' => 'Clean Code',
            'autor' => 'Robert C. Martin',
            'genero' => 'Tecnologia',
            'anio' => 2008,
            'precio' => 99000,
            'descripcion' => 'Buenas practicas para escribir codigo limpio y mantenible.',
            'color' => '#2c3e50',
        ],
        [
            'id' => 5,
            'titulo' => 'El principito',
            'autor' => 'Antoine de Saint-Exupery',
            'genero' => 'Novela',
            'anio' => 1943,
            'precio' => 36000,
            'descripcion' => 'Relato poetico sobre amistad, imaginacion y sentido de vida.',
            'color' => '#8e44ad',
        ],
    ];

    // TODO 12: Implementa todos() — retorna todo el array $catalogo
    public static function todos(): array
    {
        return self::$catalogo;
    }

    // TODO 13: Implementa buscar($id) — retorna el libro con ese id,
    //          o null si no existe.
    //          Recorre $catalogo con foreach y compara $libro['id'] === $id
    public static function buscar(int $id): ?array
    {
        foreach (self::$catalogo as $libro) {
            if ($libro['id'] === $id) {
                return $libro;
            }
        }

        return null;
    }

    // TODO 14: Implementa porGenero($genero) — retorna solo los libros
    //          cuyo 'genero' coincida con $genero.
    //          Pista: array_filter() + array_values()
    public static function porGenero(string $genero): array
    {
        return array_values(
            array_filter(self::$catalogo, fn($libro) => $libro['genero'] === $genero)
        );
    }

    // TODO 15: Implementa generos() — retorna la lista de géneros únicos.
    //          Pista: array_unique() + array_column()
    public static function generos(): array
    {
        return array_unique(array_column(self::$catalogo, 'genero'));
    }

    // Helper: formatea precio como "$ 45.000"
    public static function formatearPrecio(int $precio): string
    {
        return '$ ' . number_format($precio, 0, ',', '.');
    }
}
