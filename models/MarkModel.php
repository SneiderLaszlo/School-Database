<?php

class MarkModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query(
                "SELECT m.id, m.mark, m.date, m.student_id, m.subject_id,
                        s.name AS student_name, sub.name AS subject_name
                 FROM Marks m
                 JOIN students s ON s.id = m.student_id
                 JOIN subjects sub ON sub.id = m.subject_id
                 ORDER BY m.id DESC"
            )
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Marks WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($subject_id, $mark, $student_id, $date): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Marks (subject_id, mark, student_id, date) VALUES (:subject_id, :mark, :student_id, :date)"
        );
        $stmt->execute([
            'subject_id' => $subject_id,
            'mark' => $mark,
            'student_id' => $student_id,
            'date' => $date
        ]);
    }

    public function update($id, $subject_id, $mark, $student_id, $date): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Marks SET subject_id = :subject_id, mark = :mark, student_id = :student_id, date = :date WHERE id = :id"
        );
        $stmt->execute([
            'subject_id' => $subject_id,
            'mark' => $mark,
            'student_id' => $student_id,
            'date' => $date,
            'id' => $id
        ]);
    }

    public function delete($id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM Marks WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function getSubjectAveragesByStudent($studentId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT sub.name AS subject_name, ROUND(AVG(m.mark), 2) AS avg_mark
             FROM Marks m
             JOIN subjects sub ON sub.id = m.subject_id
             WHERE m.student_id = :student_id
             GROUP BY sub.id, sub.name
             ORDER BY sub.name ASC"
        );
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOverallAverageByStudent($studentId): float|null
    {
        $stmt = $this->pdo->prepare(
            "SELECT ROUND(AVG(mark), 2) AS overall_avg FROM Marks WHERE student_id = :student_id"
        );
        $stmt->execute(['student_id' => $studentId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['overall_avg'] : null;
    }
}
