<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    use HandlesImageUpload;

    public function index()
    {
        $profiles = CompanyProfile::latest()->paginate(10);

        return view('admin.company-profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.company-profiles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'founded_year' => ['nullable', 'string', 'max:10'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $this->storeImage($request->file('logo'), 'logo');
        }

        CompanyProfile::create($validated);

        return redirect()->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $companyProfile)
    {
        return view('admin.company-profiles.edit', compact('companyProfile'));
    }

    public function update(Request $request, CompanyProfile $companyProfile)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'founded_year' => ['nullable', 'string', 'max:10'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if ($request->hasFile('logo')) {
            $this->deleteImage($companyProfile->logo);
            $validated['logo'] = $this->storeImage($request->file('logo'), 'logo');
        } else {
            unset($validated['logo']);
        }

        $companyProfile->update($validated);

        return redirect()->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $companyProfile)
    {
        $this->deleteImage($companyProfile->logo);
        $companyProfile->delete();

        return redirect()->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
