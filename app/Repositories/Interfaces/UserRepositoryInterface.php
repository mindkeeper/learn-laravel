<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface{
    public function findByEmail(string $email);
    public function createUser(array $data);
}
