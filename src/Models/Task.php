<?php

class Task
{
    public int $id;
    public int $user_id;
    public string $title;
    public ?string $description;
    public string $status;
    public ?string $due_date;
    public string $created_at;

    public function __construct(array $data)
    {
        $this->id          = (int)$data['id'];
        $this->user_id     = (int)$data['user_id'];
        $this->title       = $data['title'];
        $this->description = $data['description'] ?? null;
        $this->status      = $data['status'];
        $this->due_date    = $data['due_date'] ?? null;
        $this->created_at  = $data['created_at'];
    }
}
