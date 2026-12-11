<?php

namespace App\Http\Controllers;

use App\Models\PartnerContact;
use App\Http\Requests\StorePartnerContactRequest;
use App\Http\Requests\UpdatePartnerContactRequest;
use Illuminate\Http\JsonResponse;

class PartnerContactController extends Controller
{
    /**
     * Get all partner contacts.
     */
    public function index(): JsonResponse
    {
        $contacts = PartnerContact::with('partner:id,partner_name,status')->get();

        return $this->respondOk($contacts, 'All Contacts');
    }

    /**
     * Create a partner contact.
     */
    public function create(StorePartnerContactRequest $request): JsonResponse
    {
        $data = $request->validated();

        $this->unsetOtherPrimaries($data['partner_id'], data_get($data, 'is_primary'));

        $contact = PartnerContact::create($data);

        return $this->respondCreated('Contact Created', $contact->load('partner:id,partner_name,status'));
    }

    /**
     * Show a specific contact.
     */
    public function show($id): JsonResponse
    {
        $contact = PartnerContact::with('partner:id,partner_name,status')->find($id);

        if (! $contact) {
            return $this->respondNotFound('Contact not found.');
        }

        return $this->respondOk($contact, 'Contact found');
    }

    /**
     * Update contact.
     */
    public function update(UpdatePartnerContactRequest $request, $id): JsonResponse
    {
        $contact = PartnerContact::find($id);

        if (! $contact) {
            return $this->respondNotFound('Contact not found.');
        }

        $data = $request->validated();

        $this->unsetOtherPrimaries($contact->partner_id, data_get($data, 'is_primary'), $contact->id);

        $contact->update($data);

        return $this->respondOk($contact->fresh()->load('partner:id,partner_name,status'), 'Updated Successfully');
    }

    /**
     * Delete contact.
     */
    public function destroy($id): JsonResponse
    {
        $contact = PartnerContact::withoutGlobalScope('not_deleted')->find($id);

        if (! $contact || $contact->is_deleted) {
            return $this->respondNotFound('Contact not found.');
        }

        $contact->update(['is_deleted' => true]);

        return $this->respondSuccess('Deleted Successfully');
    }

    /**
     * Set a contact as the primary contact for their partner.
     * Unsets any other primary contact for the same partner.
     */
    public function setPrimary($id): JsonResponse
    {
        $contact = PartnerContact::find($id);

        if (! $contact) {
            return $this->respondNotFound('Contact not found.');
        }

        $this->unsetOtherPrimaries($contact->partner_id, true, $contact->id);

        // Set this contact as primary
        $contact->update(['is_primary' => true]);

        return $this->respondOk($contact->fresh(), 'Primary contact set successfully');
    }

    /**
     * Unset primary flag on all other contacts for the same partner
     * if the given contact is being set as primary.
     */
    private function unsetOtherPrimaries(int $partnerId, mixed $isPrimary, ?int $excludeId = null): void
    {
        if (! $isPrimary) {
            return;
        }

        $query = PartnerContact::where('partner_id', $partnerId)
            ->where('is_primary', true);

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        $query->update(['is_primary' => false]);
    }
}

