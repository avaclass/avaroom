<?php
declare(strict_types=1);
namespace AVClass\Core;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;
final class View {
    private Environment $twig;
    public function __construct(string $path, string $cache) {
        $loader = new FilesystemLoader($path);
        $this->twig = new Environment($loader, ['cache'=>false, 'autoescape'=>'html', 'strict_variables'=>true]);
        $this->twig->addFunction(new TwigFunction('trans', fn(string $key) => Translator::get($key)));
        $this->twig->addFunction(new TwigFunction('csrf_field', fn() => Csrf::field(), ['is_safe'=>['html']]));
    }
    public function render(string $template, array $data=[]): void { echo $this->twig->render($template, $data); }
    public function environment(): Environment { return $this->twig; }
}
