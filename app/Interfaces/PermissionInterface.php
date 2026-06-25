<?php

namespace App\Interfaces;

interface PermissionInterface
{
    public function index($relation = null);
    public function all($relation = null);
    public function show($id);
    public function destroy($id);
}
