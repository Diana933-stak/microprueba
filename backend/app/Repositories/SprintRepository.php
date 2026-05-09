<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

class SprintRepository
{
    public function __construct(private PDO $pdo) {}

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO sprints (nombre, fecha_inicio, fecha_fin) VALUES (:nombre,:fi,:ff)');
        $stmt->execute(['nombre' => $data['nombre'], 'fi' => $data['fecha_inicio'], 'ff' => $data['fecha_fin']]);
        return (int)$this->pdo->lastInsertId();
    }
    public function all(): array { return $this->pdo->query('SELECT * FROM sprints ORDER BY id DESC')->fetchAll(); }
    public function find(int $id): ?array {
        $stmt=$this->pdo->prepare('SELECT * FROM sprints WHERE id=:id');$stmt->execute(['id'=>$id]);
        return $stmt->fetch() ?: null;
    }
    public function update(int $id,array $d): bool {
        return $this->pdo->prepare('UPDATE sprints SET nombre=:nombre,fecha_inicio=:fi,fecha_fin=:ff WHERE id=:id')
            ->execute(['id'=>$id,'nombre'=>$d['nombre'],'fi'=>$d['fecha_inicio'],'ff'=>$d['fecha_fin']]);
    }
    public function delete(int $id): bool { return $this->pdo->prepare('DELETE FROM sprints WHERE id=:id')->execute(['id'=>$id]); }
}
