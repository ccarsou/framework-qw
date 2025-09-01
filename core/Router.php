<?php
class Router
{
    public function route($url)
    {
        $p = explode('/', $url ?: 'home/index');
        $c = ucfirst($p[0] ?? 'Home') . 'Controller';
        $m = $p[1] ?? 'index';
        $a = array_slice($p, 2);

        $f = __DIR__ . "/../controllers/$c.php";

        if (file_exists($f)) {
            require_once $f;
            if (class_exists($c)) {
                $ctrl = new $c();
                if (method_exists($ctrl, $m)) {
                    call_user_func_array([$ctrl, $m], $a);
                } else {
                    $this->e("Método '$m' não encontrado em $c");
                }
            } else {
                $this->e("Controller '$c' não encontrado");
            }
        } else {
            $this->e("Página não encontrada: $c");
        }
    }

    private function e($msg)
    {
        http_response_code(404);
        require_once __DIR__ . '/../views/errors/404.php';
    }
}
