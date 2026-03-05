<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::withCount('subscriptions')->latest()->paginate(20);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'type'        => 'required|in:basic,advanced,online,foundation',
        ]);

        Package::create($validated);

        return redirect()->route('admin.packages.index')->with('success', 'تم إضافة الباقة');
    }

    public function show(Package $package)
    {
        $package->load('subscriptions.student');
        return view('admin.packages.show', compact('package'));
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'type'        => 'required|in:basic,advanced,online,foundation',
        ]);

        $package->update($validated);

        return redirect()->route('admin.packages.show', $package)->with('success', 'تم التحديث');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'تم الحذف');
    }
}
