<?php
require_once "Install.php";
require_once "models/ClassModel.php";
require_once "models/StudentModel.php";
require_once "models/SubjectModel.php";
require_once "models/MarkModel.php";
require_once "views/MaintenanceView.php";
 
class MaintenanceController
{
    private PDO $pdo;
 
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
 
    public function handleRequest(string $view): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
            if (isset($_POST['generate-data'])) {
                $install = new Install($this->pdo);
                $message = $install->generate();
                MaintenanceView::home($message);
                return;
            }
 
            if (isset($_POST['add-subject-maint'])) {
                $model = new SubjectModel($this->pdo);
                $model->create($_POST['name']);
                header("Location: index.php?view=maintenance-subjects");
                exit;
            }
 
            if (isset($_POST['update-subject-maint'])) {
                $model = new SubjectModel($this->pdo);
                $model->update($_POST['id'], $_POST['name']);
                header("Location: index.php?view=maintenance-subjects");
                exit;
            }
 
            if (isset($_POST['add-class-maint'])) {
                $model = new ClassModel($this->pdo);
                $model->create($_POST['grade'], $_POST['letter'], $_POST['year']);
                header("Location: index.php?view=maintenance-classes");
                exit;
            }
 
            if (isset($_POST['update-class-maint'])) {
                $model = new ClassModel($this->pdo);
                $model->update($_POST['id'], $_POST['grade'], $_POST['letter'], $_POST['year']);
                header("Location: index.php?view=maintenance-classes");
                exit;
            }
 
            if (isset($_POST['add-student-maint'])) {
                $model = new StudentModel($this->pdo);
                $model->create($_POST['class_id'], $_POST['name'], $_POST['birth_date']);
                header("Location: index.php?view=maintenance-students");
                exit;
            }
 
            if (isset($_POST['update-student-maint'])) {
                $model = new StudentModel($this->pdo);
                $model->update($_POST['id'], $_POST['class_id'], $_POST['name'], $_POST['birth_date']);
                header("Location: index.php?view=maintenance-students");
                exit;
            }
 
            if (isset($_POST['add-mark-maint'])) {
                $model = new MarkModel($this->pdo);
                $model->create($_POST['subject_id'], $_POST['mark'], $_POST['student_id'], $_POST['date']);
                header("Location: index.php?view=maintenance-marks");
                exit;
            }
 
            if (isset($_POST['update-mark-maint'])) {
                $model = new MarkModel($this->pdo);
                $model->update($_POST['id'], $_POST['subject_id'], $_POST['mark'], $_POST['student_id'], $_POST['date']);
                header("Location: index.php?view=maintenance-marks");
                exit;
            }
        }
 
        if (isset($_GET['delete-subject'])) {
            $model = new SubjectModel($this->pdo);
            $model->delete($_GET['delete-subject']);
            header("Location: index.php?view=maintenance-subjects");
            exit;
        }
 
        if (isset($_GET['delete-class'])) {
            $model = new ClassModel($this->pdo);
            $model->delete($_GET['delete-class']);
            header("Location: index.php?view=maintenance-classes");
            exit;
        }
 
        if (isset($_GET['delete-student'])) {
            $model = new StudentModel($this->pdo);
            $model->delete($_GET['delete-student']);
            header("Location: index.php?view=maintenance-students");
            exit;
        }
 
        if (isset($_GET['delete-mark'])) {
            $model = new MarkModel($this->pdo);
            $model->delete($_GET['delete-mark']);
            header("Location: index.php?view=maintenance-marks");
            exit;
        }
 
        switch ($view) {
 
            case 'maintenance':
                MaintenanceView::home();
                break;
 
            case 'maintenance-subjects':
                $subjects = (new SubjectModel($this->pdo))->getAll();
                SubjectView::list($subjects);
                break;
 
            case 'maintenance-add-subject':
                SubjectView::addForm();
                break;
 
            case 'maintenance-edit-subject':
                $subject = (new SubjectModel($this->pdo))->find($_GET['id']);
                SubjectView::editForm($subject);
                break;
 
            case 'maintenance-classes':
                $classes = (new ClassModel($this->pdo))->getAll();
                ClassView::list($classes);
                break;
 
            case 'maintenance-add-class':
                ClassView::addForm();
                break;
 
            case 'maintenance-edit-class':
                $class = (new ClassModel($this->pdo))->find($_GET['id']);
                ClassView::editForm($class);
                break;
 
            case 'maintenance-students':
                $students = (new StudentModel($this->pdo))->getAll();
                $classes = (new ClassModel($this->pdo))->getAll();
                StudentView::list($students, $classes);
                break;
 
            case 'maintenance-add-student':
                $classes = (new ClassModel($this->pdo))->getAll();
                StudentView::addForm($classes);
                break;
 
            case 'maintenance-edit-student':
                $student = (new StudentModel($this->pdo))->find($_GET['id']);
                $classes = (new ClassModel($this->pdo))->getAll();
                StudentView::editForm($student, $classes);
                break;
 
            case 'maintenance-marks':
                $marks = (new MarkModel($this->pdo))->getAll();
                $students = (new StudentModel($this->pdo))->getAll();
                $subjects = (new SubjectModel($this->pdo))->getAll();
                MarkView::list($marks, $students, $subjects);
                break;
 
            case 'maintenance-add-mark':
                $students = (new StudentModel($this->pdo))->getAll();
                $subjects = (new SubjectModel($this->pdo))->getAll();
                MarkView::addForm($students, $subjects);
                break;
 
            case 'maintenance-edit-mark':
                $mark = (new MarkModel($this->pdo))->find($_GET['id']);
                $students = (new StudentModel($this->pdo))->getAll();
                $subjects = (new SubjectModel($this->pdo))->getAll();
                MarkView::editForm($mark, $students, $subjects);
                break;
        }
    }
}
?>