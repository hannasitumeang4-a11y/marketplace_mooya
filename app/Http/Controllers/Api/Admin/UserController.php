<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $r)
    {
        return User::with('mitra:id,user_id,nama_usaha')
            ->when($r->role, fn ($q, $v) => $q->where('role', $v))
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))
            ->latest()->paginate(20);
    }

    public function toggleAktif(Request $r, User $user)
    {
        abort_if($user->id === $r->user()->id, 422, 'Anda tidak bisa menonaktifkan akun sendiri.');

        $user->update(['is_active' => ! $user->is_active]);
        if (! $user->is_active) {
            $user->tokens()->delete(); // paksa logout
        }

        return $user;
    }
}
