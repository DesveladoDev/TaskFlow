<?php

class TaskController
{
    private User $user;

    public function __construct()
    {
        $this->user = AuthService::user();
    }

    public function index(): void
    {
        $tasks = TaskService::getAll($this->user, $_GET);
        echo json_encode($tasks);
    }

    public function show(int $id): void
    {
        $task = TaskService::find($this->user, $id);

        if (!$task) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        echo json_encode($task);
    }

    public function store(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['title'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Title is required']);
            return;
        }

        $task = TaskService::create($this->user, $data);

        http_response_code(201);
        echo json_encode($task);
    }

    public function update(int $id): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['title']) || empty($data['status'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing fields']);
            return;
        }

        $task = TaskService::update($this->user, $id, $data);

        if (!$task) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        echo json_encode($task);
   } 


    public function destroy(int $id): void
    {
        TaskService::delete($this->user, $id);
        echo json_encode(['message' => 'Task deleted']);
    }
}
