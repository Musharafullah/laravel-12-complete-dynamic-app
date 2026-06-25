<?php

namespace App\Interfaces;

interface PasswordInterface
{
    public function change_password($request);
    public function get_email($email);
    public function reset_password($data);
}
