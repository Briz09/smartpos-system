<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class CashierAccountController extends Controller
{
    public function index()
    {
        $cashiers = User::where('role', 'cashier')
            ->orderBy('name')
            ->get();

        return view('cashiers.index', compact('cashiers'));
    }

    public function create()
    {
        return view('cashiers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $cashier = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'cashier',
            'status' => $request->status,
        ]);

        ActivityLogger::log(
            'cashier_accounts',
            'create',
            'Created cashier account: ' . $cashier->name,
            [
                'cashier_id' => $cashier->id,
                'cashier_email' => $cashier->email,
                'status' => $cashier->status,
            ]
        );

        return redirect()->route('cashiers.index')->with('success', 'Cashier account created successfully.');
    }

    public function edit(User $cashier)
    {
        abort_if($cashier->role !== 'cashier', 404);

        return view('cashiers.edit', compact('cashier'));
    }

    public function update(Request $request, User $cashier)
    {
        abort_if($cashier->role !== 'cashier', 404);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($cashier->id),
            ],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $oldStatus = $cashier->status;
        $oldEmail = $cashier->email;
        $oldName = $cashier->name;

        $cashier->name = $request->name;
        $cashier->email = $request->email;
        $cashier->status = $request->status;

        if ($request->filled('password')) {
            $cashier->password = Hash::make($request->password);
        }

        $cashier->save();

        ActivityLogger::log(
            'cashier_accounts',
            'update',
            'Updated cashier account: ' . $cashier->name,
            [
                'cashier_id' => $cashier->id,
                'old_name' => $oldName,
                'new_name' => $cashier->name,
                'old_email' => $oldEmail,
                'new_email' => $cashier->email,
                'old_status' => $oldStatus,
                'new_status' => $cashier->status,
                'password_changed' => $request->filled('password'),
            ]
        );

        return redirect()->route('cashiers.index')->with('success', 'Cashier account updated successfully.');
    }

    public function toggleStatus(User $cashier)
    {
        abort_if($cashier->role !== 'cashier', 404);

        $oldStatus = $cashier->status;
        $cashier->status = $cashier->status === 'active' ? 'inactive' : 'active';
        $cashier->save();

        ActivityLogger::log(
            'cashier_accounts',
            'toggle_status',
            'Changed cashier status for ' . $cashier->name,
            [
                'cashier_id' => $cashier->id,
                'old_status' => $oldStatus,
                'new_status' => $cashier->status,
            ]
        );

        return redirect()->route('cashiers.index')->with('success', 'Cashier account status updated successfully.');
    }

    public function destroy(User $cashier)
    {
        abort_if($cashier->role !== 'cashier', 404);

        ActivityLogger::log(
            'cashier_accounts',
            'delete',
            'Deleted cashier account: ' . $cashier->name,
            [
                'cashier_id' => $cashier->id,
                'cashier_email' => $cashier->email,
                'status' => $cashier->status,
            ]
        );

        $cashier->delete();

        return redirect()->route('cashiers.index')->with('success', 'Cashier account deleted successfully.');
    }
}