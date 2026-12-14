<?php

declare(strict_types=1);

function listarProyectos(PDO $pdo, int $usuarioId): array
{
    $consulta = $pdo->prepare(
        'SELECT ID AS id, `Título` AS titulo FROM proyectos WHERE Usuario_ID = :usuario_id ORDER BY ID DESC'
    );
    $consulta->execute(['usuario_id' => $usuarioId]);
    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

function crearProyecto(
    PDO $pdo,
    int $usuarioId,
    string $titulo,
    string $fechaInicio,
    string $fechaFin
): void {
    $consulta = $pdo->prepare(
        'INSERT INTO proyectos (Usuario_ID, `Título`, Estado, Fecha_inicio, Fecha_fin, Tareas)
         VALUES (:usuario_id, :titulo, :estado, :fecha_inicio, :fecha_fin, JSON_ARRAY())'
    );
    $consulta->execute([
        'usuario_id' => $usuarioId,
        'titulo' => $titulo,
        'estado' => 'por_hacer',
        'fecha_inicio' => $fechaInicio,
        'fecha_fin' => $fechaFin,
    ]);
}

function copiarProyecto(PDO $pdo, int $usuarioId, int $proyectoId, string $titulo): bool
{
    $consulta = $pdo->prepare(
        'INSERT INTO proyectos (Usuario_ID, `Título`, Estado, Fecha_inicio, Fecha_fin, Tareas)
         SELECT Usuario_ID, :titulo, Estado, Fecha_inicio, Fecha_fin, Tareas
         FROM proyectos WHERE ID = :id AND Usuario_ID = :usuario_id'
    );
    $consulta->execute(['titulo' => $titulo, 'id' => $proyectoId, 'usuario_id' => $usuarioId]);
    return $consulta->rowCount() === 1;
}

function borrarProyecto(PDO $pdo, int $usuarioId, int $proyectoId): bool
{
    $consulta = $pdo->prepare('DELETE FROM proyectos WHERE id = :id AND usuario_id = :usuario_id');
    $consulta->execute(['id' => $proyectoId, 'usuario_id' => $usuarioId]);
    return $consulta->rowCount() === 1;
}
