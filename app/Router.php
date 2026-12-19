<?php
final class Router
{
    private $routes = [];

    public function add(string $method, string $address, callable $action, string $access = 'public'): void
    {
        $this->routes[$address][$method] = [$action, $access];
    }

    public function pages(array $pages, string $access = 'public'): void
    {
        foreach ($pages as $address => [$file, $title, $description]) {
            $this->add('GET', $address, function () use ($file, $title, $description) {
                page($file, $title, [], $description);
            }, $access);
        }
    }

    public function open(string $method, string $path): void
    {
        if (isset($this->routes[$path])) {
            $this->dispatch($this->routes[$path], $method, []);
        }

        foreach ($this->routes as $address => $handlers) {
            if (strpos($address, '{') === false) continue;
            $pattern = preg_replace('/\{\w+\}/', '([a-zA-Z0-9_-]+)', $address);
            if (preg_match('~^'.$pattern.'$~D', $path, $parts)) {
                $this->dispatch($handlers, $method, array_slice($parts, 1));
            }
        }
        problem();
    }

    private function dispatch(array $handlers, string $method, array $params): void
    {
        if (!isset($handlers[$method])) {
            header('Allow: '.implode(', ', array_keys($handlers)));
            problem(405);
        }
        [$action, $access] = $handlers[$method];
        if ($access !== 'public') requireAccess($access);
        $action(...$params);
        throw new LogicException('A route must render a page or redirect.');
    }
}
