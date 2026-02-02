<?php

namespace App\Services;

abstract class BaseService
{
    /**
     * Run the constructor to automatically register repositories.
     */
    public function __construct()
    {
        $this->registerRepositories();
    }

    /**
     * @return void
     */
    abstract protected function registerRepositories(): void;
}
