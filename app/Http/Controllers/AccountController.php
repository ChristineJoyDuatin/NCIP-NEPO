<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('contact', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $accounts = $query->paginate(10);

        return view('admin.accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('admin.accounts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'email'            => 'required|email|unique:users',
            'password'         => 'required|string|min:8',
            'contact'          => 'nullable|string|max:20',
            'address'          => 'nullable|string|max:255',
            'role'             => 'nullable|string|in:staff,admin',
            'status'           => 'nullable|in:active,inactive',
            'profile_picture'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $profilePath = $request->hasFile('profile_picture') 
                       ? $request->file('profile_picture')->store('profiles', 'public') 
                       : null;

        // Ensure role defaults to staff
        $role = $request->role ?? 'staff';

        User::create([
            'first_name'      => $request->first_name,
            'last_name'       => $request->last_name,
            'name'            => $request->first_name . ' ' . $request->last_name,
            'email'           => $request->email,
            'contact'         => $request->contact,
            'address'         => $request->address,
            'role'            => $role,
            'status'          => $request->status ?? 'active',
            'profile_picture' => $profilePath,
            'password'        => bcrypt($request->password),
        ]);

        return redirect()->route('admin.accounts.index')->with('success', 'Account created successfully!');
    }

    public function edit(User $account)
    {
        return view('admin.accounts.edit', compact('account'));
    }

    public function update(Request $request, User $account)
    {
        $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'email'            => 'required|email|unique:users,email,' . $account->id,
            'contact'          => 'nullable|string|max:20',
            'address'          => 'nullable|string|max:255',
            'role'             => 'nullable|string|in:staff,admin',
            'status'           => 'nullable|in:active,inactive',
            'profile_picture'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            if ($account->profile_picture) {
                Storage::disk('public')->delete($account->profile_picture);
            }
            $account->profile_picture = $request->file('profile_picture')->store('profiles', 'public');
        }

        // Ensure role defaults to staff if empty
        $role = $request->role ?? 'staff';

        $account->update([
            'first_name'      => $request->first_name,
            'last_name'       => $request->last_name,
            'name'            => $request->first_name . ' ' . $request->last_name,
            'email'           => $request->email,
            'contact'         => $request->contact,
            'address'         => $request->address,
            'role'            => $role,
            'status'          => $request->status ?? 'active',
            'profile_picture' => $account->profile_picture,
        ]);

        return redirect()->route('admin.accounts.index')->with('success', 'Account updated successfully!');
    }

    public function destroy(User $account)
    {
        if ($account->profile_picture) {
            Storage::disk('public')->delete($account->profile_picture);
        }

        $account->delete();

        return redirect()->route('admin.accounts.index')->with('success', 'Account archived successfully!');
    }

    public function show(User $account)
    {
        return view('admin.accounts.show', compact('account'));
    }

    public function archive()
    {
        $accounts = User::onlyTrashed()->paginate(10);
        return view('admin.accounts.archive', compact('accounts'));
    }

    public function restore($id)
    {
        $account = User::onlyTrashed()->where('id', $id)->first();

        if (!$account) {
            return redirect()->route('ip_records.archive')
                ->with('error', 'Account not found or already active.');
        }

        $account->restore();

        return redirect()->route('ip_records.archive')->with('success', 'Account restored successfully!');
    }
}
