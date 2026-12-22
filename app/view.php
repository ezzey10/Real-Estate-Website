<?php
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// The layout sets the base folder for links, including /jubba/ on XAMPP.
function url(string $path): string
{
    return e(ltrim($path, '/')) ?: './';
}

function icon(string $name): string
{
    return '<svg class="icon" aria-hidden="true"><use href="_inc/static/assets/images/lucide.svg#'.e($name).'"/></svg>';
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

function redirect(string $path, string $notice = ''): void
{
    if ($notice !== '') $_SESSION['notice'] = $notice;
    header('Location: '.BASE.$path, true, 303);
    exit;
}

function page(string $view, string $title, array $data = [], string $description = ''): void
{
    global $site, $user, $development, $path;
    $notice = $_SESSION['notice'] ?? '';
    unset($_SESSION['notice']);
    // The first folder in the page name selects the layout.
    $folder = explode('/', $view)[0];
    $layout = 'public';
    if ($folder === 'admin' || $folder === 'auth') {
        $layout = $folder;
    } elseif (in_array($folder, ['account','listings','chat','dashboard','saved','notifications'], true)) {
        $layout = 'dashboard';
    }
    $content = ROOT.'/views/pages/'.$view.'.php';
    extract($data, EXTR_SKIP);
    require ROOT.'/views/layouts/base.php';
    exit;
}

function problem(int $code = 404): void
{
    http_response_code($code);
    $message = [403=>'You don’t have access to this page',404=>'Page not found',
        405=>'Action unavailable',419=>'Session expired',503=>'Service unavailable'];
    page('error', $message[$code] ?? 'Unable to load this page', ['code'=>$code]);
}
