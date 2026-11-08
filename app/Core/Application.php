<?php
declare(strict_types=1);
namespace AVClass\Core;
final class Application {
    public function __construct(private string $root, private array $config, private Database $db, private View $view, private Router $router, private PluginManager $plugins) {}
    public function run(): void { $this->router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/'); }
    public function db(): Database { return $this->db; }
    public function view(): View { return $this->view; }
}
