<?php
require_once "models/ClassModel.php";
require_once "models/StudentModel.php";
require_once "models/SubjectModel.php";
require_once "models/MarkModel.php";
require_once "views/ListView.php";

class ListController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function handleRequest(string $view): void
    {
        $classModel = new ClassModel($this->pdo);
        $subjectModel = new SubjectModel($this->pdo);
        $markModel = new MarkModel($this->pdo);

        switch ($view) {

            case 'lists':
                $years = $classModel->getYears();
                $selectedYear = $_GET['year'] ?? null;
                $classes = [];
                $selectedClassId = null;

                if ($selectedYear) {
                    $classes = $classModel->getClassesByYear($selectedYear);
                    $selectedClassId = $_GET['class_id'] ?? null;
                }

                if ($selectedYear && $selectedClassId) {
                    $studentModel= new StudentModel($this->pdo);
                    $students = $studentModel->getStudentsWithAverages($selectedClassId);
                    $classAverages = $studentModel->getClassAverages($selectedClassId);
                    $subjects = $subjectModel->getAll();
                    $selectedClass = $classModel->find($selectedClassId);
                    ListView::classDetail($years, $selectedYear, $classes, $selectedClass, $students, $classAverages, $subjects);
                } else {
                    ListView::selectForm($years, $selectedYear, $classes);
                }
                break;

            case 'lists-student':
                $studentId = $_GET['student_id'] ?? null;
                if (!$studentId) {
                    header("Location: index.php?view=lists");
                    exit;
                }
                $studentModel= new StudentModel($this->pdo);
                $student = $studentModel->getStudentById($studentId);
                $subjectAverages = $markModel->getSubjectAveragesByStudent($studentId);
                $overallAverage = $markModel->getOverallAverageByStudent($studentId);
                $subjects = $subjectModel->getAll();
                ListView::studentDetail($student, $subjectAverages, $overallAverage, $subjects);
                break;
        }
    }

   
}
