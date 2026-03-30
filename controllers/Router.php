<?php
require_once "controllers/SubjectController.php";
require_once "controllers/ClassController.php";
require_once "controllers/StudentController.php";
require_once "controllers/MarkController.php";
require_once "controllers/MaintenanceController.php";
require_once "controllers/ListController.php";
require_once "views/HomeView.php";
 
 
class Router
{
    private PDO $pdo;
 
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
 
    public function handle(string $view): void
    {
        switch ($view) {
 
            case 'subjects':
            case 'add-subject':
            case 'edit-subject':
                (new SubjectController($this->pdo))->handleRequest($view);
                break;
 
            case 'classes':
            case 'add-class':
            case 'edit-class':
                (new ClassController($this->pdo))->handleRequest($view);
                break;
 
            case 'students':
            case 'add-student':
            case 'edit-student':
                (new StudentController($this->pdo))->handleRequest($view);
                break;
 
            case 'marks':
            case 'add-mark':
            case 'edit-mark':
                (new MarkController($this->pdo))->handleRequest($view);
                break;
 
            case 'maintenance':
                (new MaintenanceController($this->pdo))->handleRequest($view);
                break;
 
            case 'lists':
            case 'lists-student':
                (new ListController($this->pdo))->handleRequest($view);
                break;
 
            default:
                HomeView::render();
        }
    }
}
 