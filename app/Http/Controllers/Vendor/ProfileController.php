<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show the vendor profile edit form.
     */
    public function edit(Request $request)
    {
        $vendor = $request->user()->vendor;

        if (! $vendor) {
            return redirect()->route('vendor.register');
        }

        return view('vendor.profile.edit', compact('vendor'));
    }

    /**
     * Update the vendor profile.
     */
    public function update(Request $request)
    {
        $vendor = $request->user()->vendor;

        if (! $vendor) {
            return redirect()->route('vendor.register');
        }

        $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required', 
                'string', 
                'max:255', 
                'alpha_dash',
                Rule::unique('vendors', 'slug')->ignore($vendor->id)
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $vendor->update([
            'store_name' => $request->store_name,
            'slug' => $request->slug,
            'description' => $request->description,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('vendor.profile')
            ->with('success', 'Store profile updated successfully!');
    }
}
