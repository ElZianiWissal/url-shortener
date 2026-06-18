<?php

namespace Wissal\UrlShortener\Models;

class Click
{
    public string $id;

    public string $link_id;

    public string $clicked_at;

    public string $ip;

    public string $browser;

    public function __construct(
        string $linkId,
        string $ip,
        string $browser
    ) {

        $this->id = uniqid();

        $this->link_id = $linkId;

        $this->clicked_at = date('Y-m-d H:i:s');

        $this->ip = $ip;

        $this->browser = $browser;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'link_id' => $this->link_id,
            'clicked_at' => $this->clicked_at,
            'ip' => $this->ip,
            'browser' => $this->browser,
        ];
    }
}