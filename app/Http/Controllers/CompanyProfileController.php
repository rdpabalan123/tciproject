<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function edit()
    {
        // Assuming you have only one profile record
        $profile = CompanyProfile::first();

        return view('company-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = CompanyProfile::first();

        // Validate inputs
        $request->validate([
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'core_values' => 'nullable|string',
            'history_text' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'history_image' => 'nullable|image|max:2048',
            'community_outreach' => 'nullable|image|max:2048',
            'tci_government_relations' => 'nullable|image|max:2048',
            'philippine_embassy_outreach' => 'nullable|image|max:2048',
            'awards_recognition' => 'nullable|image|max:2048',
        ]);

        // Prepare data for update
        $data = $request->only(['vision', 'mission', 'core_values', 'history_text']);

        // Handle file uploads for each image field
        $imageFields = [
            'logo',
            'history_image',
            'community_outreach',
            'tci_government_relations',
            'philippine_embassy_outreach',
            'awards_recognition'
        ];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old image if exists
                if ($profile && $profile->$field) {
                    Storage::delete($profile->$field);
                }
                // Store new image and save path
                $data[$field] = $request->file($field)->store('company_profiles', 'public');
            }
        }

        if ($profile) {
            $profile->update($data);
        } else {
            $profile = CompanyProfile::create($data);
        }

        return redirect()->route('company-profile.edit')->with('success', 'Company profile updated successfully.');
    }
}
