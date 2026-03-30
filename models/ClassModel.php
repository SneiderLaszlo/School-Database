<?php

class ClassModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM classes ORDER BY year DESC, grade ASC, letter ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM classes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($grade, $letter, $year): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO classes (grade, letter, year) VALUES (:grade, :letter, :year)"
        );
        $stmt->execute(['grade' => $grade, 'letter' => $letter, 'year' => $year]);
    }

    public function update($id, $grade, $letter, $year): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE classes SET grade = :grade, letter = :letter, year = :year WHERE id = :id"
        );
        $stmt->execute(['grade' => $grade, 'letter' => $letter, 'year' => $year, 'id' => $id]);
    }

    public function delete($id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM classes WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function getYears(): array
    {
        return $this->pdo
            ->query("SELECT DISTINCT year FROM classes ORDER BY year DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClassesByYear($year): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM classes WHERE year = :year ORDER BY grade ASC, letter ASC"
        );
        $stmt->execute(['year' => $year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
