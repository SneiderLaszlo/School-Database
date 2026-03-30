<?php

class SubjectModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM subjects ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM subjects WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO subjects (name) VALUES (:name)");
        $stmt->execute(['name' => $name]);
    }

    public function update($id, $name): void
    {
        $stmt = $this->pdo->prepare("UPDATE subjects SET name = :name WHERE id = :id");
        $stmt->execute(['name' => $name, 'id' => $id]);
    }

    public function delete($id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM subjects WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
