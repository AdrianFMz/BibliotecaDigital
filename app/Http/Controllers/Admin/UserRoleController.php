<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index(Request $request)
    {
        $q = User::query()->with('roles');
        if ($s = $request->string('search')->toString()) {
            $q->where(function($qq) use ($s){
                $qq->where('email','like',"%$s%")
                   ->orWhere('name','like',"%$s%");
            });
        }
        $users = $q->orderBy('id')->paginate(20)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->pluck('name');  // ['admin','librarian','reader', ...]
        return view('admin.users.edit', compact('user','roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'roles'   => ['array'],
            'roles.*' => ['string','exists:roles,name'],
        ]);

        $roles = $request->input('roles', []); // array de nombres de rol

        // Salvaguarda: evitar quedar sin admins si se está quitando el último
        $remueveAdmin = ! in_array('admin', $roles, true) && $user->hasRole('admin');
        if ($remueveAdmin) {
            $adminsRestantes = User::role('admin')->where('id','!=',$user->id)->count();
            if ($adminsRestantes === 0) {
                return back()->withErrors(['roles' => 'No puedes quitar el último admin del sistema.'])->withInput();
            }
        }

        // Evitar que se quite el propio admin 
        if (auth()->id() === $user->id && ! in_array('admin', $roles, true)) {
            return back()->withErrors(['roles' => 'No puedes quitarte el rol admin a ti mismo.'])->withInput();
        }

        // Asignación: reemplaza roles actuales por los seleccionados
        $user->syncRoles($roles);

        return redirect()
            ->route('admin.users.index')
            ->with('ok', "Roles de {$user->email} actualizados.");
    }
}
