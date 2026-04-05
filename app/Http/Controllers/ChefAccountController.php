<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class ChefAccountController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'chef')->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $chefs = $query->get();

        return view('chefs.index', compact('chefs'));
    }

    public function create()
    {
        return view('chefs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $chef = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'chef',
            'status' => $request->status,
        ]);

        ActivityLogger::log(
            'chef_accounts',
            'create',
            'Created chef account: ' . $chef->name,
            [
                'chef_id' => $chef->id,
                'chef_email' => $chef->email,
                'status' => $chef->status,
            ]
        );

        return redirect()->route('chefs.index')->with('success', 'Chef account created successfully.');
    }

    public function edit(User $chef)
    {
        abort_if($chef->role !== 'chef', 404);

        return view('chefs.edit', compact('chef'));
    }

    public function update(Request $request, User $chef)
    {
        abort_if($chef->role !== 'chef', 404);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($chef->id),
            ],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $oldStatus = $chef->status;
        $oldEmail = $chef->email;
        $oldName = $chef->name;

        $chef->name = $request->name;
        $chef->email = $request->email;
        $chef->status = $request->status;

        if ($request->filled('password')) {
            $chef->password = Hash::make($request->password);
        }

        $chef->save();

        ActivityLogger::log(
            'chef_accounts',
            'update',
            'Updated chef account: ' . $chef->name,
            [
                'chef_id' => $chef->id,
                'old_name' => $oldName,
                'new_name' => $chef->name,
                'old_email' => $oldEmail,
                'new_email' => $chef->email,
                'old_status' => $oldStatus,
                'new_status' => $chef->status,
                'password_changed' => $request->filled('password'),
            ]
        );

        return redirect()->route('chefs.index')->with('success', 'Chef account updated successfully.');
    }

    public function toggleStatus(User $chef)
    {
        abort_if($chef->role !== 'chef', 404);

        $oldStatus = $chef->status;
        $chef->status = $chef->status === 'active' ? 'inactive' : 'active';
        $chef->save();

        ActivityLogger::log(
            'chef_accounts',
            'toggle_status',
            'Changed chef status for ' . $chef->name,
            [
                'chef_id' => $chef->id,
                'old_status' => $oldStatus,
                'new_status' => $chef->status,
            ]
        );

        return redirect()->route('chefs.index')->with('success', 'Chef account status updated successfully.');
    }

    public function destroy(User $chef)
    {
        abort_if($chef->role !== 'chef', 404);

        ActivityLogger::log(
            'chef_accounts',
            'delete',
            'Deleted chef account: ' . $chef->name,
            [
                'chef_id' => $chef->id,
                'chef_email' => $chef->email,
                'status' => $chef->status,
            ]
        );

        $chef->delete();

        return redirect()->route('chefs.index')->with('success', 'Chef account deleted successfully.');
    }
}