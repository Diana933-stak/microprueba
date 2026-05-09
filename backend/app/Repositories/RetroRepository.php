<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

class RetroRepository
{
    public function __construct(private PDO $pdo) {}
    public function create(array $d): int {
        $stmt=$this->pdo->prepare('INSERT INTO retro_items (sprint_id,categoria,descripcion,cumplida,fecha_revision) VALUES (:sid,:cat,:des,:cum,:fr)');
        $stmt->execute(['sid'=>$d['sprint_id'],'cat'=>$d['categoria'],'des'=>$d['descripcion'],'cum'=>$d['cumplida'] ?? null,'fr'=>$d['fecha_revision'] ?? null]);
        return (int)$this->pdo->lastInsertId();
    }
    public function bySprint(int $id): array { $s=$this->pdo->prepare('SELECT * FROM retro_items WHERE sprint_id=:id ORDER BY id DESC');$s->execute(['id'=>$id]);return $s->fetchAll(); }
    public function pendingActions(): array { return $this->pdo->query("SELECT * FROM retro_items WHERE categoria='accion' AND (cumplida IS NULL OR cumplida=0) ORDER BY id DESC")->fetchAll(); }
    public function update(int $id,array $d): bool { return $this->pdo->prepare('UPDATE retro_items SET categoria=:c,descripcion=:d,cumplida=:cu,fecha_revision=:fr WHERE id=:id')->execute(['id'=>$id,'c'=>$d['categoria'],'d'=>$d['descripcion'],'cu'=>$d['cumplida'] ?? null,'fr'=>$d['fecha_revision'] ?? null]); }
    public function complete(int $id): bool { return $this->pdo->prepare('UPDATE retro_items SET cumplida=1, fecha_revision=CURDATE() WHERE id=:id')->execute(['id'=>$id]); }
    public function delete(int $id): bool { return $this->pdo->prepare('DELETE FROM retro_items WHERE id=:id')->execute(['id'=>$id]); }
    public function statistics(): array {
        return [
            'total_sprints' => (int)$this->pdo->query('SELECT COUNT(*) FROM sprints')->fetchColumn(),
            'total_acciones' => (int)$this->pdo->query("SELECT COUNT(*) FROM retro_items WHERE categoria='accion'")->fetchColumn(),
            'acciones_cumplidas' => (int)$this->pdo->query("SELECT COUNT(*) FROM retro_items WHERE categoria='accion' AND cumplida=1")->fetchColumn(),
            'acciones_pendientes' => (int)$this->pdo->query("SELECT COUNT(*) FROM retro_items WHERE categoria='accion' AND (cumplida IS NULL OR cumplida=0)")->fetchColumn(),
        ];
    }
}
