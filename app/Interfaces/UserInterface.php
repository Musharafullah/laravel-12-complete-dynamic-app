<?php

namespace App\Interfaces;

use App\Dto\UserDto;

interface UserInterface
{
    public function index($relation = null);
    public function all($relation = null);
    public function show($id);
    public function destroy($id);
    public function get_all_users();
    public function getStaff($user);
    public function store(UserDto $data);
    public function update($id, UserDto $data);
    public function validateEmail($email);
}
