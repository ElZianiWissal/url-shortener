<?php

namespace Wissal\UrlShortener\Models;

class Link
{
    public string $short_code;
    public string $long_url;
    public int $clicks;
    public string $created_at;
    public ?string $last_accessed_at;

    public bool $is_anonymous;
    public ?string $user_id;
    public ?string $expires_at;
    public ?string $password;

    public function __construct(
        string $shortCode,
        string $longUrl,
        bool $isAnonymous,
        ?string $userId,
        int $expirationDays = 30,
        ?string $password = null
    ) {
        $this->short_code = $shortCode;
        $this->long_url = $longUrl;
        $this->clicks = 0;
        $this->created_at = date('Y-m-d H:i:s');
        $this->last_accessed_at = null;

        $this->is_anonymous = $isAnonymous;
        $this->user_id = $userId;

        if ($isAnonymous) {
            $this->expires_at = date('Y-m-d H:i:s', strtotime('+30 days'));
        } elseif ($expirationDays > 0) {
            $this->expires_at = date('Y-m-d H:i:s', strtotime("+{$expirationDays} days"));
        } else {
            $this->expires_at = null;
        }

        $this->password = !empty($password)
            ? password_hash($password, PASSWORD_DEFAULT)
            : null;
    }

    public function toArray(): array
    {
        return [
            'short_code' => $this->short_code,
            'long_url' => $this->long_url,
            'clicks' => $this->clicks,
            'created_at' => $this->created_at,
            'last_accessed_at' => $this->last_accessed_at,
            'is_anonymous' => $this->is_anonymous,
            'user_id' => $this->user_id,
            'expires_at' => $this->expires_at,
            'password' => $this->password,
        ];
    }
}