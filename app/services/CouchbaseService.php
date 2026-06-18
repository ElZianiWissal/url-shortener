<?php

namespace Wissal\UrlShortener\Services;

use Couchbase\Cluster;
use Couchbase\ClusterOptions;
use Couchbase\Bucket;
use Couchbase\Scope;

class CouchbaseService
{
    private array $config;
    private Cluster $cluster;
    private Bucket $bucket;
    private Scope $scope;

    public function __construct(array $config)
    {
        $this->config = $config['couchbase'];

        $options = new ClusterOptions();
        $options->credentials(
            $this->config['username'],
            $this->config['password']
        );

        $this->cluster = new Cluster(
            $this->config['connection_string'],
            $options
        );

        $this->bucket = $this->cluster->bucket($this->config['bucket']);
        $this->scope = $this->bucket->scope($this->config['scope']);
    }

    public function linksCollection()
    {
        return $this->scope->collection($this->config['collection_links']);
    }

    public function usersCollection()
    {
        return $this->scope->collection($this->config['collection_users']);
    }
    public function cluster()
    {
        return $this->cluster;
    }
    public function clicksCollection()
    {
        return $this->scope->collection(
            $this->config['collection_clicks']
        );
    }

}