<?php

namespace App\Repositories;

use App\Constants\PaginationConstants;
use App\Interfaces\ContactRepositoryInterface;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactRepository implements ContactRepositoryInterface
{

    public function index(User $user, int $perPage = PaginationConstants::DEFAULT_PER_PAGE): LengthAwarePaginator
    {
        return Contact::where("user_id", $user->id)->paginate($perPage);
    }

    public function create(array $data): Contact
    {
        return Contact::create($data);
    }

    public function update(Contact $contact, array $data): Contact
    {
        $contact->update($data);
        return $contact;
    }

    public function delete(Contact $contact): bool
    {
        return $contact->delete();
    }

    public function findById(string $id): ?Contact
    {
        return Contact::find($id);
    }
}
