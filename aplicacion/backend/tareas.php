<?php

declare(strict_types=1);

const COLUMNAS = ['por_hacer' => 'Por hacer', 'en_progreso' => 'En progreso', 'hecho' => 'Hecho'];

function leerTareas(string $json): array
{
    $datos = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($datos)) {
        throw new UnexpectedValueException('Formato de tareas inválido.');
    }
    if (array_is_list($datos)) {
        return $datos;
    }

    $tareas = [];
    foreach (['Por_hacer' => 'por_hacer', 'Haciendo' => 'en_progreso', 'Hecho' => 'hecho'] as $clave => $estado) {
        foreach ($datos[$clave] ?? [] as $indice => $tarea) {
            $tareas[] = [
                'id' => 'legado-' . hash('sha256', $clave . ':' . $indice),
                'nombre' => $tarea['T_tulo'] ?? '',
                'notas' => $tarea['Notas'] ?? '',
                'estado' => $estado,
            ];
        }
    }
    return $tareas;
}

function abrirProyecto(PDO $pdo, int $usuario, int $id, bool $bloquear = false): ?array
{
    $sql = 'SELECT `Título` AS titulo, Estado AS estado, Tareas AS tareas
            FROM proyectos WHERE ID = :id AND Usuario_ID = :usuario';
    $consulta = $pdo->prepare($bloquear ? $sql . ' FOR UPDATE' : $sql);
    $consulta->execute(['id' => $id, 'usuario' => $usuario]);
    return $consulta->fetch(PDO::FETCH_ASSOC) ?: null;
}

function guardarTablero(PDO $pdo, int $usuario, int $id, array $proyecto, array $tareas): void
{
    $consulta = $pdo->prepare(
        'UPDATE proyectos SET `Título` = :titulo, Estado = :estado, Tareas = :tareas
         WHERE ID = :id AND Usuario_ID = :usuario'
    );
    $consulta->execute([
        'titulo' => $proyecto['titulo'],
        'estado' => $proyecto['estado'],
        'tareas' => json_encode($tareas, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
        'id' => $id,
        'usuario' => $usuario,
    ]);
}
