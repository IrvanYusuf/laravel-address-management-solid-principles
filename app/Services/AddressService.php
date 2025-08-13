<?php

namespace App\Services;

use App\Exceptions\AddressNotFoundException;
use App\Interfaces\AddressRepositoryInterface;
use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AddressService
{
    /**
     * Create a new class instance.
     */
    protected $addressRepo;
    public function __construct(AddressRepositoryInterface $addressRepo)
    {
        $this->addressRepo = $addressRepo;
    }

    public function getAddressById(string $id): Address
    {
        $address = $this->addressRepo->findById($id);
        if (!$address) {
            throw new AddressNotFoundException();
        }
        return $address;
    }

    public function getAddressByContactId(string $contactId): Collection
    {
        return $this->addressRepo->findByContactId($contactId);
    }

    public function createAddress(array $data, User $user): Address
    {
        $data['user_id'] = $user->id;
        return $this->addressRepo->create($data);
    }

    public function updateAddress(string $addressId, array $data): Address
    {
        $address = $this->addressRepo->findById($addressId);
        if (!$address) {
            throw new AddressNotFoundException();
        }

        return $this->addressRepo->update($address, $data);
    }

    public function deleteAddress(string $addressId): bool
    {
        $address = $this->addressRepo->findById($addressId);
        if (!$address) {
            throw new AddressNotFoundException();
        }

        return $this->addressRepo->delete($address);
    }
}
