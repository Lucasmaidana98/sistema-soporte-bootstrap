<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $users = User::with('roles')->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $roles = Role::active()->get();

        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            if ($request->has('roles')) {
                foreach ($request->roles as $roleName) {
                    $user->assignRole($roleName);
                }
            } else {
                $user->assignRole('user');
            }

            return redirect()->route('users.index')
                ->with('success', 'Usuario creado exitosamente.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Ocurrió un error al crear el usuario. Por favor, inténtalo de nuevo.',
            ])->withInput($request->except(['password', 'password_confirmation']));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): View
    {
        $user->load('roles');

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        $roles = Role::active()->get();
        $userRoles = $user->roles->pluck('name')->toArray();

        return view('users.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        try {
            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            if ($request->has('roles') && auth()->user()->hasAnyRole(['admin', 'support'])) {
                $user->roles()->detach();
                foreach ($request->roles as $roleName) {
                    $user->assignRole($roleName);
                }
            }

            return redirect()->route('users.index')
                ->with('success', 'Usuario actualizado exitosamente.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Ocurrió un error al actualizar el usuario. Por favor, inténtalo de nuevo.',
            ])->withInput($request->except(['password', 'password_confirmation']));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('users.index')
                ->withErrors(['error' => 'No tienes permisos para eliminar usuarios.']);
        }

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->withErrors(['error' => 'No puedes eliminar tu propia cuenta.']);
        }

        try {
            $user->delete();

            return redirect()->route('users.index')
                ->with('success', 'Usuario eliminado exitosamente.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Ocurrió un error al eliminar el usuario. Por favor, inténtalo de nuevo.',
            ]);
        }
    }
}
