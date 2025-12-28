<?php

class Router
{
    public static function handle(string $method, string $path): void
    {
        header('Content-Type: application/json');

        // AUTH (público)
        if ($method === 'POST' && $path === '/register') {
            (new AuthController())->register();
            return;
        }

        if ($method === 'POST' && $path === '/login') {
            (new AuthController())->login();
            return;
        }

        // TASKS (protegido por token)
        try {
            // Listar tareas + filtros
            if ($method === 'GET' && $path === '/tasks') {
                (new TaskController())->index();
                return;
            }

            // Crear tarea
            if ($method === 'POST' && $path === '/tasks') {
                (new TaskController())->store();
                return;
            }

            // Ver una tarea
            if ($method === 'GET' && preg_match('#^/tasks/(\d+)$#', $path, $m)) {
                (new TaskController())->show((int)$m[1]);
                return;
            }

            // Actualizar tarea
            if ($method === 'PUT' && preg_match('#^/tasks/(\d+)$#', $path, $m)) {
                (new TaskController())->update((int)$m[1]);
                return;
            }

            // Eliminar tarea
            if ($method === 'DELETE' && preg_match('#^/tasks/(\d+)$#', $path, $m)) {
                (new TaskController())->destroy((int)$m[1]);
                return;
            }

        } catch (UnauthorizedException $e) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        // No encontrado
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
}
