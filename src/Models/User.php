<?php

class User
{
    public int $id;
    public string $name;
    public string $email;
    public ?string $token;

    public function __construct(array $data)
    {
        $this->id    = (int)$data['id'];
        $this->name  = $data['name'];
        $this->email = $data['email'];
        $this->token = $data['token'] ?? null;
    }
}
