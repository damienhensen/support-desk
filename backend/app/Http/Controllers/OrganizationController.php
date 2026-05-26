<?php

namespace App\Http\Controllers;

use App\Enums\OrganizationIndustry;
use App\Enums\OrganizationSize;
use App\Http\Resources\OrganizationMiniResource;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OrganizationController extends Controller
{
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'website' => ['nullable', 'url'],
            'industry' => ['nullable', Rule::enum(OrganizationIndustry::class)],
            'size' => ['nullable', Rule::enum(OrganizationSize::class)],
            'description' => ['nullable'],
            'contact_name' => ['required'],
            'contact_email' => ['required', 'email'],
            'contact_phone' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^\+?[0-9\s().-]+$/',
            ],
            'contact_job' => ['nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Create the organization in the database.
        $org = Organization::create($data);

        return response()->json([
            'message' => 'Created organization',
            'organization_id' => $org->id,
        ]);
    }

    public function minimal()
    {
        return OrganizationMiniResource::collection(Organization::select('id', 'name')->get());
    }
}
