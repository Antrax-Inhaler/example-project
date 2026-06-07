<?php

namespace App\Modules\<%= moduleName %>s\Contracts\Repositories;

use App\Modules\<%= moduleName %>s\Contracts\Models\I<%= modelName %>;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Illuminate\Support\Collection;

interface I<%= modelName %>Repository
{
    public function getById(int $id, array $attributes = []): I<%= modelName %>;

    public function get(array $attributes = [], array $conditions = [], array $orderBy = ['attribute' => 'id', 'order' => 'desc'], array $pagination = ['page' => 1, 'perPage' => 20]): Collection;

    public function store(IModel $<%= modelName %>): I<%= modelName %>;

    public function deleteById(int $id, bool $permanentDelete = false): int;

    public function patchById(IModel $model, array $selectedAttributes): int;
}
