<?php

return [
    'app_name' => 'URL Shortener',
    'base_url' => 'http://localhost/url-shortener/public',

    'couchbase' => [
        'connection_string' => 'couchbase://localhost',
        'username' => 'Admin',
        'password' => '123456',
        'bucket' => 'url_shortener',
        'scope' => 'app',
        'collection_links' => 'links',
        'collection_users' => 'users',
        'collection_clicks' => 'clicks',
    ],
];

