<?php
declare(strict_types=1);
namespace AVClass\Controllers;
use AVClass\Core\Auth; use AVClass\Core\Csrf; use AVClass\Core\Database; use AVClass\Core\View;
final class CourseController {
    public function __construct(private Database $db, private View $view) {}
    public function index(): void { Auth::requireRole(['admin','teacher']); $rows=$this->db->pdo()->query('SELECT c.*,u.name AS teacher_name FROM courses c LEFT JOIN users u ON u.id=c.teacher_id ORDER BY c.id DESC')->fetchAll(); $this->view->render('courses/index.html.twig',['courses'=>$rows,'user'=>Auth::user()]); }
    public function create(): void { Auth::requireRole(['admin','teacher']); $this->view->render('courses/create.html.twig',['user'=>Auth::user()]); }
    public function store(): void { Auth::requireRole(['admin','teacher']); if(!Csrf::verify($_POST['_token']??null)){http_response_code(419);exit('Invalid CSRF token');} $title=trim((string)($_POST['title']??'')); if($title===''){$_SESSION['flash_error']='Course title is required.';header('Location: /courses/create');return;} $q=$this->db->pdo()->prepare('INSERT INTO courses(title,description,teacher_id,created_at) VALUES(?,?,?,NOW())');$q->execute([$title,trim((string)($_POST['description']??'')),Auth::user()['role']==='teacher'?Auth::user()['id']:null]);header('Location: /courses'); }
}
