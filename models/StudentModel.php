<?php

class StudentModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM students ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($class_id, $name, $birth_date): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO students (class_id, name, birth_date) VALUES (:class_id, :name, :birth_date)"
        );
        $stmt->execute(['class_id' => $class_id, 'name' => $name, 'birth_date' => $birth_date]);
    }

    public function update($id, $class_id, $name, $birth_date): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE students SET class_id = :class_id, name = :name, birth_date = :birth_date WHERE id = :id"
        );
        $stmt->execute(['id' => $id, 'class_id' => $class_id, 'name' => $name, 'birth_date' => $birth_date]);
    }

    public function delete($id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function getStudentsWithAverages(int $classId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.id, s.name, s.birth_date, ROUND(AVG(m.mark), 2) AS overall_avg
             FROM students s
             LEFT JOIN Marks m ON m.student_id = s.id
             WHERE s.class_id = :class_id
             GROUP BY s.id, s.name, s.birth_date
             ORDER BY s.name ASC"
        );
        $stmt->execute(['class_id' => $classId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClassAverages(int $classId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT sub.name AS subject_name, ROUND(AVG(m.mark), 2) AS avg_mark
             FROM Marks m
             JOIN students s ON s.id = m.student_id
             JOIN subjects sub ON sub.id = m.subject_id
             WHERE s.class_id = :class_id
             GROUP BY sub.id, sub.name
             ORDER BY sub.name ASC"
        );
        $stmt->execute(['class_id' => $classId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentById(int $studentId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.id, s.name, s.birth_date, c.grade, c.letter, c.year
             FROM students s
             JOIN classes c ON c.id = s.class_id
             WHERE s.id = :id"
        );
        $stmt->execute(['id' => $studentId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
