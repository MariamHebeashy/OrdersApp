<?php

namespace App\Repositories;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    /**
     * @var Model|null
     */
    private ?Model $model = null;


    public function __construct()
    {
        $this->model = app($this->setModel());
    }

    /**
     * @return mixed
     */
    abstract protected function setModel(): string;


    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return $this->model->newQuery();
    }
}
