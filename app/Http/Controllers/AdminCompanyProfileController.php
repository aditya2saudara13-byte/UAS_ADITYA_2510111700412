<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class AdminCompanyProfileController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfile::current();

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'about' => 'required|string',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'hours' => 'required|string|max:255',
            'instagram' => 'required|string|max:255',
            'gofood' => 'nullable|string|max:255',
            'grabfood' => 'nullable|string|max:255',
        ]);

        $profile = CompanyProfile::first();

        if ($profile) {
            $profile->update($validated);
        } else {
            CompanyProfile::create($validated);
        }

        return redirect()->route('admin.profile.edit')->with('success', 'Profil restoran berhasil disimpan.');
    }
}