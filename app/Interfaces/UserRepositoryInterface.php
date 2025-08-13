<?php

namespace App\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    public function create($data): User;
    public function findById(string $id): ?User;
    public function findByEmail(string $email): ?User;

    public function update(User $user, array $data): User;

    public function delete(User $user): bool;
}
