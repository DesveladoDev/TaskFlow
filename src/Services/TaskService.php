<?php

class TaskService
{
    public static function getAll(User $user, array $filters = []): array
    {
        $db = Database::connection();

        $sql = "SELECT * FROM tasks WHERE user_id = ?";
        $params = [$user->id];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['due_date'])) {
            $sql .= " AND due_date = ?";
            $params[] = $filters['due_date'];
        }

        $order = ($filters['order'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY created_at $order";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return array_map(
            fn($row) => new Task($row),
            $stmt->fetchAll()
        );
    }

    public static function find(User $user, int $taskId): ?Task
    {
        $db = Database::connection();

        $stmt = $db->prepare(
            "SELECT * FROM tasks WHERE id = ? AND user_id = ?"
        );
        $stmt->execute([$taskId, $user->id]);

        $data = $stmt->fetch();

        return $data ? new Task($data) : null;
    }

    public static function create(User $user, array $data): Task
    {
        $db = Database::connection();

        $stmt = $db->prepare(
            "INSERT INTO tasks (user_id, title, description, status, due_date)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $user->id,
            $data['title'],
            $data['description'] ?? null,
            $data['status'] ?? 'pending',
            $data['due_date'] ?? null
        ]);

        return self::find($user, (int)$db->lastInsertId());
    }

    public static function update(User $user, int $taskId, array $data): ?array
    {
        $db = Database::connection();

        // Obtener estado actual
        $stmt = $db->prepare(
            "SELECT status FROM tasks WHERE id = ? AND user_id = ?"
        );
        $stmt->execute([$taskId, $user->id]);
        $current = $stmt->fetch();

        if (!$current) {
            return false;
        }

        // Update
        $update = $db->prepare(
            "UPDATE tasks
            SET title = ?, description = ?, status = ?, due_date = ?
            WHERE id = ? AND user_id = ?"
        );

        $update->execute([
            $data['title'],
            $data['description'] ?? null,
            $data['status'],
            $data['due_date'] ?? null,
            $taskId,
            $user->id
        ]);

        // Auditoría solo si cambia status
        if ($current['status'] !== $data['status']) {
            $audit = $db->prepare(
                "INSERT INTO task_audits
                (task_id, user_id, old_status, new_status)
                VALUES (?, ?, ?, ?)"
            );

            $audit->execute([
                $taskId,
                $user->id,
                $current['status'],
                $data['status']
            ]);
        }

          // Regresar la tarea actualizada
          $stmt = $db->prepare(
                "SELECT * FROM tasks WHERE id = ? AND user_id = ?"
            );
          $stmt->execute([$taskId, $user->id]);

          return $stmt->fetch();
    }

    public static function delete(User $user, int $taskId): bool
    {
        $db = Database::connection();

        $stmt = $db->prepare(
            "DELETE FROM tasks WHERE id = ? AND user_id = ?"
        );

        return $stmt->execute([$taskId, $user->id]);
    }

    public static function getByStatus(User $user, string $status): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT * FROM tasks WHERE user_id = ? AND status = ? ORDER BY created_at ASC"
        );
        $stmt->execute([$user->id, $status]);

        $tasks = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tasks[] = new Task($row);
        }

        return $tasks;
    }

    public static function findById(User $user, int $id): ?Task
    {
        $stmt = Database::connection()->prepare(
            "SELECT * FROM tasks WHERE id = ? AND user_id = ? LIMIT 1"
        );
        $stmt->execute([$id, $user->id]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? new Task($data) : null;
    }

}
