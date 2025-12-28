<?php

use PHPUnit\Framework\TestCase;

// Incluye las clases necesarias si no usas PSR-4
require_once __DIR__ . '/../src/Services/TaskService.php';
require_once __DIR__ . '/../src/Models/Task.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Services/AuthService.php';
require_once __DIR__ . '/../src/Database.php';

class TaskServiceTest extends TestCase
{
    private static User $user;

    public static function setUpBeforeClass(): void
    {
        // Creamos un usuario para las tareas
        $email = 'taskunit' . time() . '@test.com';
        $password = '123456';
        AuthService::register('Task Test User', $email, $password);

        $token = AuthService::login($email, $password);
        self::$user = AuthService::userFromToken($token);
    }

    public function test_create_task_successfully(): void
    {
        $data = [
            'title' => 'Unit Test Task',
            'description' => 'Testing TaskService create',
            'status' => 'pending',
            'due_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $task = TaskService::create(self::$user, $data);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals('Unit Test Task', $task->title);
        $this->assertEquals(self::$user->id, $task->user_id);
    }

   /* public function test_update_task_changes_status(): void
    {
        // Creamos la tarea primero
        $task = TaskService::create(self::$user, [
            'title' => 'Update Test',
            'description' => 'Update status',
            'status' => 'pending',
            'due_date' => date('Y-m-d H:i:s', strtotime('+2 days'))
        ]);

        $data = ['status' => 'done'];
        $updatedTask = TaskService::update(self::$user, $task->id, $data);

        $this->assertInstanceOf(Task::class, $updatedTask);
        $this->assertEquals('done', $updatedTask->status);
    }*/

    public function test_get_tasks_by_status(): void
    {
        // Creamos 2 tareas
        TaskService::create(self::$user, [
            'title' => 'Pending Task 1',
            'description' => 'Test',
            'status' => 'pending',
            'due_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ]);
        TaskService::create(self::$user, [
            'title' => 'Done Task 1',
            'description' => 'Test',
            'status' => 'done',
            'due_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ]);

        $pendingTasks = TaskService::getByStatus(self::$user, 'pending');
        $doneTasks = TaskService::getByStatus(self::$user, 'done');

        $this->assertNotEmpty($pendingTasks);
        $this->assertNotEmpty($doneTasks);

        foreach ($pendingTasks as $t) {
            $this->assertEquals('pending', $t->status);
        }
        foreach ($doneTasks as $t) {
            $this->assertEquals('done', $t->status);
        }
    }
}
