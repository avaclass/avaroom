<?php
declare(strict_types=1);
namespace AVClass\Controllers;
use AVClass\Core\Auth; use AVClass\Core\Database; use AVClass\Core\View;
final class DashboardController {
    public function __construct(private Database $db, private View $view) {}
    public function index(): void {
        Auth::requireLogin(); $pdo=$this->db->pdo(); $counts=[];
        foreach (['users','courses','classes'] as $table) $counts[$table]=(int)$pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
        $this->view->render('dashboard/index.html.twig', ['user'=>Auth::user(), 'counts'=>$counts]);
    }
}
