<?php
declare(strict_types=1);
namespace AVClass\Core;
final class PluginManager {
    public function __construct(private string $directory, private Router $router, private View $view, private Database $db) {}
    public function bootEnabled(): void {
        $file = dirname($this->directory) . '/config/enabled-plugins.php';
        $enabled = is_file($file) ? require $file : [];
        foreach ($enabled as $slug) {
            $base = $this->directory . '/' . basename((string)$slug);
            $manifest = $base . '/plugin.json';
            if (!is_file($manifest)) continue;
            $meta = json_decode((string)file_get_contents($manifest), true);
            if (!is_array($meta) || empty($meta['bootstrap'])) continue;
            $bootstrap = $base . '/' . $meta['bootstrap'];
            if (!is_file($bootstrap)) continue;
            require_once $bootstrap;
            $class = $meta['class'] ?? null;
            if ($class && class_exists($class)) (new $class($this->router, $this->view, $this->db))->register();
        }
    }
}
