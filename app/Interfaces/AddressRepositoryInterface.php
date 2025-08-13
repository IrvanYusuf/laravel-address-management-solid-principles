<?php

namespace App\Interfaces;

use App\Models\Address;
use Illuminate\Database\Eloquent\Collection;

interface AddressRepositoryInterface
{
    public function findByContactId(string $contactId): Collection;
    public function findById(string $addressId): ?Address;
    public function create(array $data): Address;
    public function update(Address $address, array $data): Address;
    public function delete(Address $address): bool;
}
