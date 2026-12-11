<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public function __construct(
        private string $viewsDir,
        private array $shared = []
    ) {
        $this->viewsDir = rtrim($this->viewsDir, '/');
    }

    public static function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function render(string $template, array $data = [], ?string $layout = 'app'): string
    {
        $merged = array_merge($this->shared, $data, ['view' => $this]);
        $content = $this->capture($this->viewsDir . '/' . $template . '.php', $merged);
        if ($layout === null) {
            return $content;
        }
        $merged['content'] = $content;
        return $this->capture($this->viewsDir . '/layouts/' . $layout . '.php', $merged);
    }

    public function partial(string $name, array $data = []): string
    {
        return $this->capture(
            $this->viewsDir . '/partials/' . $name . '.php',
            array_merge($this->shared, $data, ['view' => $this])
        );
    }

    private function capture(string $file, array $vars): string
    {
        if (!is_file($file)) {
            return '';
        }
        extract($vars, EXTR_SKIP);
        ob_start();
        require $file;
        return (string)ob_get_clean();
    }
}
