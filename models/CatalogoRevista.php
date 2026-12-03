<?php

// Bloquea el acceso directo por URL; este archivo solo debe incluirse desde PHP.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit('No encontrado.');
}

final class CatalogoRevista
{
    /**
     * @return list<array{id:string,numero:string,categoria:string,tiempo_lectura:string,color_cabecera:string,titulo:string,resumen:string}>
     */
    public static function articulosPorDefecto(): array
    {
        return [
            [
                'id' => 'default-01',
                'numero' => '01',
                'categoria' => 'CRÓNICA',
                'tiempo_lectura' => '8 MIN',
                'color_cabecera' => 'lime',
                'titulo' => 'Bailar cuando todo arde',
                'resumen' => 'De Iztapalapa a Ecatepec: espacios autogestivos donde bailar también es defender el derecho a la ciudad.'
            ],
            [
                'id' => 'default-02',
                'numero' => '02',
                'categoria' => 'POLÍTICA CULTURAL',
                'tiempo_lectura' => '12 MIN',
                'color_cabecera' => 'blue',
                'titulo' => '¿Quién puede hacer ruido?',
                'resumen' => 'Presupuesto, censura y acceso: la música independiente frente a las instituciones que deciden qué cultura importa.'
            ],
            [
                'id' => 'default-03',
                'numero' => '03',
                'categoria' => 'ESCENA',
                'tiempo_lectura' => '6 MIN',
                'color_cabecera' => 'coral',
                'titulo' => 'El club de los que no piden permiso',
                'resumen' => 'Monterrey, Guadalajara y Tijuana: nuevos foros y sellos que operan bajo sus propias reglas.'
            ]
        ];
    }

    /**
     * @return array<string,array{id:string,genero:string,cancion:string,artista:string,imagen:string,clase_imagen:string,descripcion:string,busqueda:string}>
     */
    public static function canciones(): array
    {
        return [
            'tqm' => [
                'id' => 'tqm',
                'genero' => 'CORRIDOS TUMBADOS',
                'cancion' => 'TQM',
                'artista' => 'FUERZA REGIDA',
                'imagen' => 'assets/img/recomendacion-fuerza-regida.png',
                'clase_imagen' => 'recommendation-photo--portrait',
                'descripcion' => 'Un sonido actual y enérgico para abrir tu lista de reproducción.',
                'busqueda' => 'Fuerza Regida TQM'
            ],
            'sabor-fresa' => [
                'id' => 'sabor-fresa',
                'genero' => 'CORRIDOS TUMBADOS',
                'cancion' => 'Sabor Fresa',
                'artista' => 'FUERZA REGIDA',
                'imagen' => 'assets/img/cancion-sabor-fresa.png',
                'clase_imagen' => 'recommendation-photo--portrait',
                'descripcion' => 'Un corrido tumbado de ritmo pegajoso y sonido contemporáneo.',
                'busqueda' => 'Fuerza Regida Sabor Fresa'
            ],
            'harley-quinn' => [
                'id' => 'harley-quinn',
                'genero' => 'CORRIDOS TUMBADOS',
                'cancion' => 'Harley Quinn',
                'artista' => 'FUERZA REGIDA & MARSHMELLO',
                'imagen' => 'assets/img/cancion-harley-quinn.png',
                'clase_imagen' => 'recommendation-photo--portrait',
                'descripcion' => 'Una colaboración de corridos tumbados con producción electrónica.',
                'busqueda' => 'Fuerza Regida Marshmello Harley Quinn'
            ],
            'a-la-antiguita' => [
                'id' => 'a-la-antiguita',
                'genero' => 'NORTEÑO-BANDA',
                'cancion' => 'A la antigüita',
                'artista' => 'CALIBRE 50',
                'imagen' => 'assets/img/recomendacion-calibre-50.png',
                'clase_imagen' => '',
                'descripcion' => 'Ritmo alegre y sonido norteño-banda para cantar en grupo.',
                'busqueda' => 'Calibre 50 A la antigüita'
            ],
            'simplemente-gracias' => [
                'id' => 'simplemente-gracias',
                'genero' => 'NORTEÑO-BANDA',
                'cancion' => 'Simplemente Gracias',
                'artista' => 'CALIBRE 50',
                'imagen' => 'assets/img/cancion-simplemente-gracias.png',
                'clase_imagen' => '',
                'descripcion' => 'Una canción romántica con el sonido característico de la banda.',
                'busqueda' => 'Calibre 50 Simplemente Gracias'
            ],
            'siempre-te-voy-a-querer' => [
                'id' => 'siempre-te-voy-a-querer',
                'genero' => 'NORTEÑO-BANDA',
                'cancion' => 'Siempre Te Voy A Querer',
                'artista' => 'CALIBRE 50',
                'imagen' => 'assets/img/cancion-siempre-te-voy-a-querer.png',
                'clase_imagen' => '',
                'descripcion' => 'Una declaración de amor en clave norteño-banda.',
                'busqueda' => 'Calibre 50 Siempre Te Voy A Querer'
            ],
            'no-se-va' => [
                'id' => 'no-se-va',
                'genero' => 'CUMBIA NORTEÑA',
                'cancion' => 'No Se Va',
                'artista' => 'GRUPO FRONTERA',
                'imagen' => 'assets/img/recomendacion-grupo-frontera.png',
                'clase_imagen' => '',
                'descripcion' => 'Una melodía romántica con ritmo suave y bailable.',
                'busqueda' => 'Grupo Frontera No Se Va'
            ],
            'que-vuelvas' => [
                'id' => 'que-vuelvas',
                'genero' => 'CUMBIA NORTEÑA',
                'cancion' => 'Que Vuelvas',
                'artista' => 'GRUPO FRONTERA & CARIN LEÓN',
                'imagen' => 'assets/img/cancion-que-vuelvas.png',
                'clase_imagen' => '',
                'descripcion' => 'Una colaboración romántica que combina cumbia y música norteña.',
                'busqueda' => 'Grupo Frontera Carin Leon Que Vuelvas'
            ],
            'un-x100to' => [
                'id' => 'un-x100to',
                'genero' => 'CUMBIA NORTEÑA',
                'cancion' => 'un x100to',
                'artista' => 'GRUPO FRONTERA & BAD BUNNY',
                'imagen' => 'assets/img/cancion-un-x100to.png',
                'clase_imagen' => '',
                'descripcion' => 'Una cumbia norteña con una colaboración de alcance internacional.',
                'busqueda' => 'Grupo Frontera Bad Bunny un x100to'
            ]
        ];
    }

    /**
     * @return array{artistas:list<string>,generos:list<string>}
     */
    public static function preferenciasDisponibles(): array
    {
        return [
            'artistas' => ['FUERZA REGIDA', 'CALIBRE 50', 'GRUPO FRONTERA'],
            'generos' => ['CORRIDOS TUMBADOS', 'NORTEÑO-BANDA', 'CUMBIA NORTEÑA']
        ];
    }

    /**
     * @return array{id:string,titulo:string,resumen:string,artista:string,imagen:string,enlace:string}|null
     */
    public static function buscarCancion(string $id): ?array
    {
        $canciones = self::canciones();
        if (!isset($canciones[$id])) {
            return null;
        }

        $cancion = $canciones[$id];

        return [
            'id' => $cancion['id'],
            'titulo' => $cancion['cancion'],
            'resumen' => $cancion['descripcion'],
            'artista' => $cancion['artista'],
            'imagen' => $cancion['imagen'],
            'enlace' => 'https://music.youtube.com/search?q=' . rawurlencode($cancion['busqueda'])
        ];
    }

    /**
     * @return array{id:string,titulo:string,resumen:string,artista:string,imagen:string,enlace:string}|null
     */
    public static function buscarArticulo(string $id, PDO $conexion): ?array
    {
        foreach (self::articulosPorDefecto() as $articulo) {
            if ($articulo['id'] === $id) {
                return [
                    'id' => $articulo['id'],
                    'titulo' => $articulo['titulo'],
                    'resumen' => $articulo['resumen'],
                    'artista' => '',
                    'imagen' => '',
                    'enlace' => 'index.php?pagina=historias#historias'
                ];
            }
        }

        if (preg_match('/^articulo-(\d+)$/', $id, $coincidencias) !== 1) {
            return null;
        }

        $stmt = $conexion->prepare('SELECT id, titulo, resumen FROM articulos WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => (int) $coincidencias[1]]);
        $articulo = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($articulo)) {
            return null;
        }

        return [
            'id' => $id,
            'titulo' => (string) $articulo['titulo'],
            'resumen' => (string) $articulo['resumen'],
            'artista' => '',
            'imagen' => '',
            'enlace' => 'index.php?pagina=historias#historias'
        ];
    }
}
