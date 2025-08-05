<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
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
        $roles = Role::withCount('users')->paginate(10);

        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        try {
            Role::create($request->validated());

            return redirect()->route('roles.index')
                ->with('success', 'Rol creado exitosamente.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Ocurrió un error al crear el rol. Por favor, inténtalo de nuevo.',
            ])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role): View
    {
        $role->loadCount('users');
        $users = $role->users()->paginate(10);

        return view('roles.show', compact('role', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role): View
    {
        return view('roles.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        try {
            $role->update($request->validated());

            return redirect()->route('roles.index')
                ->with('success', 'Rol actualizado exitosamente.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Ocurrió un error al actualizar el rol. Por favor, inténtalo de nuevo.',
            ])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role): RedirectResponse
    {
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('roles.index')
                ->withErrors(['error' => 'No tienes permisos para eliminar roles.']);
        }

        try {
            if ($role->users()->count() > 0) {
                return redirect()->route('roles.index')
                    ->withErrors(['error' => 'No se puede eliminar un rol que tiene usuarios asignados.']);
            }

            $role->delete();

            return redirect()->route('roles.index')
                ->with('success', 'Rol eliminado exitosamente.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Ocurrió un error al eliminar el rol. Por favor, inténtalo de nuevo.',
            ]);
        }
    }
}
