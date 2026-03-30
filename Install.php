<?php

const DB_HOST = "localhost";
const DB_USERNAME = "root";
const DB_PASSWORD = null;
const DB_NAME = "school";

const MARKS_COUNT = 5;
const MIN_CLASS_COUNT = 10;
const MAX_CLASS_COUNT = 15;
const SUBJECTS = ['math', 'history', 'biology', 'chemistry', 'physics', 'informatics', 'alchemy', 'astrology',];
const CLASSES = ['11A', '11B', '11C', '11D', '11E', '11F', '12A', '12B', '12C', '12D', '12E', '12F'];
const NAMES = [
    'lastnames' => [
            'Major',
            'Riz',
            'Kard',
            'Pum',
            'Víz',
            'Kandisz',
            'Patta',
            'Para',
            'Pop',
            'Remek',
            'Ének',
            'Szalmon',
            'Ultra',
            'Dil',
            'Git',
            'Har',
            'Külö',
            'Harm',
            'Zsíros B.',
            'Virra',
            'Kasza',
            'Budipa',
            'Bekre',
            'Fejet',
            'Minden',
            'Bármi',
            'Lapos',
            'Bor',
            'Mikorka',
            'Szikla',
            'Fekete',
            'Rabsz',
            'Kalim',
            'Békés',
            'Szenyo',
        ],
    'firstnames' => [
        'men' => ['Ottó', 'Pál', 'Elek', 'Simon', 'Ödön', 'Kálmán', 'Áron', 'Elemér', 'Szilárd', 'Csaba'],
        'women' => ['Anna', 'Virág', 'Nóra', 'Zita', 'Ella', 'Viola', 'Emma', 'Mónika', 'Dóra', 'Blanka',
            'Piroska', 'Lenke', 'Mercédesz', 'Olga', 'Rita',]
    ],
];

const YEARS = [2023, 2024, 2025];
const MIN_CLASSES_PER_YEAR = 4;
const MAX_CLASSES_PER_YEAR = 5;
const MIN_MARKS_PER_SUBJECT = 3;
const MAX_MARKS_PER_SUBJECT = 4;
const SUBJECTS_PER_STUDENT = 5;

class Install
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function generate(): string
    {
        $this->clearData();
        $this->insertSubjects();
        $subjectIds = $this->getSubjectIds();

        foreach (YEARS as $year) {
            $classCount = rand(MIN_CLASSES_PER_YEAR, MAX_CLASSES_PER_YEAR);
            $availableClasses = CLASSES;
            shuffle($availableClasses);
            $selectedClasses = array_slice($availableClasses, 0, $classCount);

            foreach ($selectedClasses as $classLabel) {
                $grade = (int) substr($classLabel, 0, 2);
                $letter = substr($classLabel, 2, 1);

                $this->pdo->prepare(
                    "INSERT INTO classes (grade, letter, year) VALUES (:grade, :letter, :year)"
                )->execute(['grade' => $grade, 'letter' => $letter, 'year' => $year]);

                $classId = $this->pdo->lastInsertId();

                $studentCount = rand(MIN_CLASS_COUNT, MAX_CLASS_COUNT);
                for ($j = 0; $j < $studentCount; $j++) {
                    $name = $this->generateName();
                    $birthDate = $this->generateBirthDate($year, $grade);

                    $this->pdo->prepare(
                        "INSERT INTO students (class_id, name, birth_date) VALUES (:class_id, :name, :birth_date)"
                    )->execute(['class_id' => $classId, 'name' => $name, 'birth_date' => $birthDate]);

                    $studentId = $this->pdo->lastInsertId();

                    $selectedSubjectKeys = array_rand($subjectIds, SUBJECTS_PER_STUDENT);
                    foreach ($selectedSubjectKeys as $subjectIndex) {
                        $subjectId = $subjectIds[$subjectIndex];
                        $markCount = rand(MIN_MARKS_PER_SUBJECT, MAX_MARKS_PER_SUBJECT);
                        for ($k = 0; $k < $markCount; $k++) {
                            $mark = rand(1, MARKS_COUNT);
                            $date = $this->generateMarkDate($year);
                            $this->pdo->prepare(
                                "INSERT INTO Marks (subject_id, mark, student_id, date) VALUES (:subject_id, :mark, :student_id, :date)"
                            )->execute([
                                'subject_id' => $subjectId,
                                'mark'       => $mark,
                                'student_id' => $studentId,
                                'date'       => $date,
                            ]);
                        }
                    }
                }
            }
        }

        return "Az adatokat legeneráltad!";
    }

    private function clearData(): void
    {
        $this->pdo->exec("DELETE FROM Marks");
        $this->pdo->exec("DELETE FROM students");
        $this->pdo->exec("DELETE FROM classes");
        $this->pdo->exec("DELETE FROM subjects");
    }

    private function insertSubjects(): void
    {
        foreach (SUBJECTS as $subject) {
            $this->pdo->prepare("INSERT INTO subjects (name) VALUES (:name)")
                ->execute(['name' => $subject]);
        }
    }

    private function getSubjectIds(): array
    {
        return $this->pdo->query("SELECT id FROM subjects")->fetchAll(PDO::FETCH_COLUMN);
    }

    private function generateName(): string
    {
        $lastName = NAMES['lastnames'][array_rand(NAMES['lastnames'])];
        $gender = rand(0, 1);
        if ($gender === 0) {
            $firstName = NAMES['firstnames']['men'][array_rand(NAMES['firstnames']['men'])];
        } else {
            $firstName = NAMES['firstnames']['women'][array_rand(NAMES['firstnames']['women'])];
        }
        return $lastName . ' ' . $firstName;
    }

    private function generateBirthDate(int $year, int $grade): string
    {
        $birthYear = $year - $grade - 6;
        $month = rand(1, 12);
        $day = rand(1, 28);
        return sprintf('%04d-%02d-%02d', $birthYear, $month, $day);
    }

    private function generateMarkDate(int $year): string
    {
        $month = rand(9, 12);
        $day = rand(1, 28);
        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }
}