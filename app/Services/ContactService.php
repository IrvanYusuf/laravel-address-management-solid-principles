<?php

namespace App\Services;

use App\Constants\PaginationConstants;
use App\Exceptions\ErrorContactNotFoundException;
use App\Interfaces\ContactRepositoryInterface;
use App\Models\Contact;
use App\Models\User;

class ContactService
{
    protected $contactRepo;
    public function __construct(ContactRepositoryInterface $contactRepositoryInterface)
    {
        $this->contactRepo = $contactRepositoryInterface;
    }

    public function getContacts(User $user, int $perPage = PaginationConstants::DEFAULT_PER_PAGE)
    {
        return $this->contactRepo->index($user, $perPage);
    }


    public function createContact(array $data, User $user)
    {
        $data['user_id'] = $user->id;
        return $this->contactRepo->create($data);
    }

    public function findContactById(string $id)
    {
        $contact = $this->contactRepo->findById($id);
        if ($contact) {
            return $contact;
        }
        return throw new ErrorContactNotFoundException();
    }

    public function updateContact(string $id, array $data): Contact
    {
        $contact = $this->contactRepo->findById($id);

        if (!$contact) {
            throw new ErrorContactNotFoundException();
        }

        return $this->contactRepo->update($contact, $data);
    }

    public function deleteContact(string $id): bool
    {
        $contact = $this->contactRepo->findById($id);

        if (!$contact) {
            throw new ErrorContactNotFoundException();
        }

        return $this->contactRepo->delete($contact);
    }
}
