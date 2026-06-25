<?php

namespace App\Interfaces;

use App\Dto\Permission\RoleDto;
use App\Dto\Permission\RoleUpdateDto;

interface RoleInterface
{
    public function index($relation = null);
    public function all($relation = null);
    public function show($id);
    public function destroy($id);
    public function get_all_roles();
    public function get_staff_roles();
    public function store(RoleDto $data);
    public function update($id, RoleUpdateDto $data);
    public function assign_permission($data);
}
