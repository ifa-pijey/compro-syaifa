<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        return view('profile.index', compact('profile'));
    }

    public function edit($id)
    {
        $profile = Profile::findOrFail($id);
        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);

        $request->validate([
            'company_name' => 'required|string|max:255',
            'about' => 'nullable|string',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:4096',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $data = $request->all();

        // upload logo
        if ($request->hasFile('logo')) {
            $filename = time() . '_' . $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move(public_path('image/company'), $filename);
            $data['logo'] = 'image/company/' . $filename;
        }

        // upload background image
        if ($request->hasFile('background_image')) {
            $filename = time() . '_' . $request->file('background_image')->getClientOriginalName();
            $request->file('background_image')->move(public_path('image/company'), $filename);
            $data['background_image'] = 'image/company/' . $filename;
        }

        $profile->update($data);

        return redirect()->route('profile.index')
            ->with('success', 'Profile updated successfully!');
    }
}
