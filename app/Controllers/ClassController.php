<?php
declare(strict_types=1);
namespace AVClass\Controllers;
use AVClass\Core\Auth; use AVClass\Core\Csrf; use AVClass\Core\Database; use AVClass\Core\View;
final class ClassController {
    public function __construct(private Database $db, private View $view) {}
    public function index(): void { Auth::requireLogin(); $rows=$this->db->pdo()->query('SELECT cl.*,c.title AS course_title,u.name AS teacher_name FROM classes cl JOIN courses c ON c.id=cl.course_id LEFT JOIN users u ON u.id=cl.teacher_id ORDER BY cl.id DESC')->fetchAll(); $this->view->render('classes/index.html.twig',['classes'=>$rows,'user'=>Auth::user()]); }
    public function create(): void { Auth::requireRole(['admin','teacher']); $courses=$this->db->pdo()->query('SELECT id,title FROM courses ORDER BY title')->fetchAll(); $this->view->render('classes/create.html.twig',['courses'=>$courses,'user'=>Auth::user()]); }
    public function store(): void { Auth::requireRole(['admin','teacher']); if(!Csrf::verify($_POST['_token']??null)){http_response_code(419);exit('Invalid CSRF token');} $q=$this->db->pdo()->prepare('INSERT INTO classes(course_id,title,teacher_id,starts_at,created_at) VALUES(?,?,?,?,NOW())');$q->execute([(int)($_POST['course_id']??0),trim((string)($_POST['title']??'')),Auth::user()['role']==='teacher'?Auth::user()['id']:null,($_POST['starts_at']??'')?:null]);header('Location: /classes'); }
}
