<?php
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function icon(string $name): string
{
    return '<svg class="icon" aria-hidden="true"><use href="/assets/lucide.svg#'.e($name).'"/></svg>';
}

function component(string $file, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require ROOT.'/views/components/'.$file.'.php';
}

function csrf(): string
{
    return '<input type="hidden" name="token" value="'.e($_SESSION['token']).'">';
}

function post(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function redirect(string $path, string $notice = ''): never
{
    if ($notice !== '') $_SESSION['notice'] = $notice;
    header('Location: '.$path, true, 303);
    exit;
}

function page(string $view, string $title, array $data = [], string $description = ''): never
{
    global $site, $user, $development, $path;
    $notice = $_SESSION['notice'] ?? '';
    unset($_SESSION['notice']);
    $layout = match (true) {
        str_starts_with($view, 'admin/') => 'admin',
        str_starts_with($view, 'auth/') => 'auth',
        in_array($view, ['dashboard','saved','notifications']) ||
          preg_match('~^(account|listings|chat)/~', $view) === 1 => 'dashboard',
        default => 'public',
    };
    $content = ROOT.'/views/pages/'.$view.'.php';
    extract($data, EXTR_SKIP);
    require ROOT.'/views/layouts/base.php';
    exit;
}

function problem(int $code = 404): never
{
    http_response_code($code);
    $message = [403=>'You don’t have access to this page',404=>'Page not found',
        405=>'Action unavailable',419=>'Session expired',503=>'Service unavailable'];
    page('error', $message[$code] ?? 'Unable to load this page', ['code'=>$code]);
}
