<?php

namespace Database\Factories\Common;

use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Models\IModelFactory;
use Illuminate\Support\Collection;

interface IFactory extends IModelFactory
{
    public function count(int $count): self;

    /**
     * @param array $attributes
     * @return Collection|IModel
     */
    public function make(array $attributes = []): mixed;

    /**
     * @param array $attributes
     * @return Collection|IModel
     */
    public function create($attributes = []): mixed;
}
