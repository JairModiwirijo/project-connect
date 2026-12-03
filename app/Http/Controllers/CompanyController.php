<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function saveProfile(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'email'       => 'required|email',
            'phone'       => 'required|string',
            'website'     => 'nullable|string',
            'location'    => 'nullable|string',
            'logo'        => 'nullable|image|max:2048'
        ]);

        $company = auth()->user()->company; // Adjust to match your DB relations

        if ($request->hasFile('logo')) {
            if ($company->logo && Storage::disk('public')->exists($company->logo)) {
                Storage::disk('public')->delete($company->logo);
            }
            $company->logo = $request->file('logo')->store('logos', 'public');
        }

        $company->name = $request->name;
        $company->description = $request->description;
        $company->email = $request->email;
        $company->phone = $request->phone;
        $company->website = $request->website;
        $company->location = $request->location;
        $company->save();

        return response()->json(['success' => true]);
    }

    public function uploadLogo(Request $request)
    {
        $request->validate(['logo' => 'required|image|max:2048']);
        $company = auth()->user()->company;

        if ($company->logo && Storage::disk('public')->exists($company->logo)) {
            Storage::disk('public')->delete($company->logo);
        }
        
        $company->logo = $request->file('logo')->store('logos', 'public');
        $company->save();

        return response()->json(['success' => true]);
    }

    public function uploadGallery(Request $request)
    {
        $request->validate(['gallery_images.*' => 'required|image|max:2048']);
        $company = auth()->user()->company;

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                // Assuming you have a separate table/model for gallery images
                $path = $file->store('gallery', 'public');
                $company->images()->create(['image_path' => $path]);
            }
        }

        return response()->json(['success' => true]);
    }
}