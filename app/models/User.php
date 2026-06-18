<?php

namespace Wissal\UrlShortener\Models;

class User
{
    public string $id;
    public string $name;
    public string $email;
    public string $password;
    public string $created_at;
    public bool $is_admin;

    public function __construct(string $name, string $email, string $password)
    {
        $this->id = uniqid('user_', true);
        $this->name = $name;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        $this->created_at = date('Y-m-d H:i:s');
        $this->is_admin = false;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'created_at' => $this->created_at,
            'is_admin' => $this->is_admin,
        ];
    }
}