<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\AddressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    protected $addressService;
    public function __construct(AddressService $addressService)
    {
        $this->addressService = $addressService;
    }

    public function index(string $contactId)
    {
        $addresses = $this->addressService->getAddressByContactId($contactId);
        return response()->json([
            "data" => [
                "message" => "Success get addresses by contact id",
                "addresses" => $addresses
            ]
        ]);
    }

    public function store(CreateAddressRequest $createAddressRequest)
    {
        $validated = $createAddressRequest->validated();
        $user = Auth::user();
        $address = $this->addressService->createAddress($validated, $user);
        return response()->json([
            "data" => [
                "message" => 'Success create address',
                "address" => $address
            ]
        ], 201);
    }

    public function show(string $addressId)
    {
        $address = $this->addressService->getAddressById($addressId);
        return response()->json([
            "data" => [
                "message" => "Success get address",
                "address" => $address
            ]
        ]);
    }

    public function update(UpdateAddressRequest $updateAddressRequest, string $addressId)
    {
        $validate = $updateAddressRequest->validated();
        $address = $this->addressService->updateAddress($addressId, $validate);

        return response()->json([
            "data" => [
                "message" => "Success update address",
                "address" => $address
            ]
        ]);
    }

    public function destroy(string $addressId)
    {
        $this->addressService->deleteAddress($addressId);
        return response()->json([
            "data" => [
                "message" => "Success delete address"
            ]
        ]);
    }
}
