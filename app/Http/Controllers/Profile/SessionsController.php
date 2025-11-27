<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SessionsController extends Controller
{
    public function index(Request $r)
    {
        $userId = $r->user()->id;
        $currentId = $r->session()->getId();

        $sessions = DB::table('sessions')
            ->where('user_id', $userId)
            ->orderByDesc('last_activity')
            ->get()
            ->map(function($s) use ($currentId) {
                return (object)[
                    'id'           => $s->id,
                    'ip'           => $s->ip_address,
                    'ua'           => $s->user_agent,
                    'is_current'   => $s->id === $currentId,
                    'last_activity'=> \Carbon\Carbon::createFromTimestamp($s->last_activity)->toDateTimeString(),
                ];
            });

        return view('profile.sessions', compact('sessions'));
    }

    // Cerrar todas menos la actual (requiere password por seguridad)
    public function logoutOthers(Request $r)
    {
        $r->validate(['password'=>['required','string','min:6']]);

        // Invalida otras sesiones (necesita el password del usuario)
        Auth::logoutOtherDevices($r->input('password'));

        // Opcional: limpia registros de otras sesiones en DB
        DB::table('sessions')
            ->where('user_id', $r->user()->id)
            ->where('id', '!=', $r->session()->getId())
            ->delete();

        return back()->with('ok','Sesiones cerradas (excepto esta).');
    }

    // Revocar una sesión específica (no la actual)
    public function destroy(Request $r, string $id)
    {
        if ($id === $r->session()->getId()) {
            return back()->withErrors(['me'=>'No puedes cerrar la sesión actual aquí.']);
        }
        DB::table('sessions')
            ->where('user_id', $r->user()->id)
            ->where('id', $id)
            ->delete();

        return back()->with('ok','Sesión revocada.');
    }
}
