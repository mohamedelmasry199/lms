<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Subscription, User, Package};
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with('student', 'package')->latest()->paginate(20);
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $students = User::where('role', 'student')->get();
        $packages = Package::where('is_active', true)->get();
        return view('admin.subscriptions.create', compact('students', 'packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'  => 'required|exists:users,id',
            'package_id'  => 'required|exists:packages,id',
            'starts_at'   => 'required|date',
            'ends_at'     => 'required|date|after:starts_at',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        Subscription::create(array_merge($validated, ['status' => 'active']));

        return redirect()->route('admin.subscriptions.index')->with('success', 'تم إضافة الاشتراك');
    }

    public function show(Subscription $subscription)
    {
        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription)
    {
        $students = User::where('role', 'student')->get();
        $packages = Package::where('is_active', true)->get();
        return view('admin.subscriptions.edit', compact('subscription', 'students', 'packages'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'starts_at'   => 'required|date',
            'ends_at'     => 'required|date|after:starts_at',
            'status'      => 'required|in:active,expired,cancelled',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        $subscription->update($validated);

        return redirect()->route('admin.subscriptions.show', $subscription)->with('success', 'تم التحديث');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return redirect()->route('admin.subscriptions.index')->with('success', 'تم الحذف');
    }
}
