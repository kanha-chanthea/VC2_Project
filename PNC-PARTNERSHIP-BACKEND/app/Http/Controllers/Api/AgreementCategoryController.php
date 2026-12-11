<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAgreementCategoryRequest;
use App\Http\Requests\UpdateAgreementCategoryRequest;
use App\Models\AgreementCategory;
use Illuminate\Http\JsonResponse;

class AgreementCategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = AgreementCategory::withCount('agreements')->latest()->get();

        return $this->respondOk($categories, 'Agreement categories retrieved successfully.');
    }

    public function store(StoreAgreementCategoryRequest $request): JsonResponse
    {
        $category = AgreementCategory::create($request->validated());
        $category->loadCount('agreements');

        return $this->respondCreated('Agreement category created successfully.', $category);
    }

    public function show(AgreementCategory $agreementCategory): JsonResponse
    {
        $agreementCategory->loadCount('agreements');

        return $this->respondOk($agreementCategory, 'Agreement category retrieved successfully.');
    }

    public function update(UpdateAgreementCategoryRequest $request, AgreementCategory $agreementCategory): JsonResponse
    {
        $agreementCategory->update($request->validated());
        $agreementCategory->loadCount('agreements');

        return $this->respondOk($agreementCategory, 'Agreement category updated successfully.');
    }

    public function destroy(AgreementCategory $agreementCategory): JsonResponse
    {
        $agreementCategory = AgreementCategory::withoutGlobalScope('not_deleted')->find($agreementCategory->id);

        if (! $agreementCategory || $agreementCategory->is_deleted) {
            return $this->respondNotFound('Agreement category not found.');
        }

        if ($agreementCategory->agreements()->exists()) {
            return $this->respondConflict('Agreement category cannot be deleted because it is still in use by agreements.');
        }

        $agreementCategory->update(['is_deleted' => true]);

        return $this->respondSuccess('Agreement category deleted successfully.');
    }
}
