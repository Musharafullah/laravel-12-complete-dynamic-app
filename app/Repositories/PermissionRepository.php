<?php

namespace App\Repositories;

use App\Interfaces\PermissionInterface;
use App\Models\Permission;

class PermissionRepository extends BaseRepository implements PermissionInterface
{
    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Permission $model)
    {
        $this->setModel($model);
    }

    public function index($relation = null)
    {
        return $this->all();
    }
}
