<?php
declare(strict_types=1);

namespace AppCore;

class Controller
{
	protected function view(string $view, array $data = [], ?string $layout = 'default'): void
    {
        extract($data);
        $viewFile = BASE_PATH . '/app/views/' . $view . '.php';
		if ($layout === 'default') {
			require BASE_PATH . '/app/views/layouts/header.php';
			require $viewFile;
			require BASE_PATH . '/app/views/layouts/footer.php';
		} elseif ($layout === 'public') {
			require BASE_PATH . '/app/views/layouts/public_header.php';
			require $viewFile;
			require BASE_PATH . '/app/views/layouts/public_footer.php';
		} elseif ($layout === 'auth') {
			require BASE_PATH . '/app/views/layouts/auth_header.php';
			require $viewFile;
			require BASE_PATH . '/app/views/layouts/auth_footer.php';
		} else {
			// No layout
			require $viewFile;
		}
    }

    protected function model(string $model): object
    {
        $modelFile = BASE_PATH . '/app/models/' . $model . '.php';
        require_once $modelFile;
        $fqcn = '\\AppModels\\' . $model;
        return new $fqcn();
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . base_url($path));
        exit;
    }
}


