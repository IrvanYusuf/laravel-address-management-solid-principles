<?php

namespace App\Http\Controllers;

use App\Constants\PaginationConstants;
use App\Http\Requests\CreactContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * @var ContactService
     */
    protected $contactService;
    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display all contacts by user.
     *
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->query("per_page", PaginationConstants::DEFAULT_PER_PAGE);
        $contacts = $this->contactService->getContacts($user, (int)$perPage);
        return response()->json([
            "data" => [
                "message" => "Contacts retrieved successfully",
                "contacts" => $contacts
            ]
        ]);
    }

    /**
     * store resource to storage.
     *
     * @param CreactContactRequest $request
     * @return JsonResponse
     */
    public function store(CreactContactRequest $createContactRequest)
    {
        $validated = $createContactRequest->validated();
        $user = Auth::user();
        $contact = $this->contactService->createContact($validated, $user);
        return response()->json([
            "data" => [
                "message" => "Contact created successfully",
                "contact" => $contact
            ]
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $contact = $this->contactService->findContactById($id);
        return response()->json([
            "data" => [
                "message" => "Successfully get contact",
                "contact" => $contact
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateContactRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateContactRequest $request, string $id): JsonResponse
    {
        $updatedContact = $this->contactService->updateContact($id, $request->validated());
        return response()->json([
            "data" => [
                "message" => "Successfully update contact",
                "contact" => $updatedContact
            ]
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->contactService->deleteContact($id);
        return response()->json(['message' => 'Contact deleted successfully'], 200);
    }
}
