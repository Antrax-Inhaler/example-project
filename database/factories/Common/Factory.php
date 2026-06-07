<?php

namespace Database\Factories\Common;

use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\ModelMaps\IModelMap;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Models\IModelFactory;
use Cyberma\LayerFrame\DBMappers\DBMapper;
use Cyberma\LayerFrame\DBStorage\DBStorage;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Support\Collection;

abstract class Factory
{
    private int $count = 1;
    private IModelMap $modelMap;
    private IModelFactory $modelFactory;
    private IDBStorage $db;
    private IDBMapper $mapper;
    protected Generator $faker;

    protected function __construct()
    {
        $this->faker = FakerFactory::create();
        $this->modelMap = $this->modelMap();
        $this->modelFactory = $this->modelFactory();
        $this->mapper = new DBMapper($this->modelMap, $this->modelFactory);
        $this->db = new DBStorage($this->modelMap);
    }

    public static function new(): static
    {
        return new static();
    }

    protected abstract function definition(): array;

    protected abstract function modelMap(): IModelMap;

    protected abstract function modelFactory(): IModelFactory;

    public function count(int $count): self
    {
        $this->count = $count;
        return $this;
    }

    public function make(array $attributes = []): Collection|IModel
    {
        if ($this->count === 1) {
            return $this->makeModel($attributes);
        }

        $models = [];
        for ($i = 0; $i < $this->count; $i++) {
            $models[] = $this->makeModel($attributes);
        }
        return collect($models);
    }

    public function create($attributes = []): Collection|IModel
    {
        if ($this->count === 1) {
            return $this->makeModel($attributes, true);
        }

        $models = [];
        for ($i = 0; $i < $this->count; $i++) {
            $models[] = $this->makeModel($attributes, true);
        }
        return collect($models);
    }

    private function makeModel(array $attributes = [], $persist = false): IModel
    {
        $model = $this->modelFactory->createModel(array_merge($this->definition(), $attributes));
        if ($persist) {
            $model = $this->save($model);
        }
        return $model;
    }

    private function save(IModel $model): IModel
    {
        $columns = $this->mapper->map($model);
        $columns = $this->db->store($columns);
        $model->{$this->modelMap->getPrimaryKeyColumn()} = $columns[$this->modelMap->getPrimaryKeyColumn()];
        return $model;
    }
}
