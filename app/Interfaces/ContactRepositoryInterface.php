<?php

namespace App\Interfaces;

use App\Constants\PaginationConstants;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContactRepositoryInterface
{

    public function index(User $user, int $perPage = PaginationConstants::DEFAULT_PER_PAGE): LengthAwarePaginator;
    public function create(array $data): Contact;
    public function update(Contact $contact, array $data): Contact;
    public function delete(Contact $contact): bool;
    public function findById(string $id): ?Contact;
}
