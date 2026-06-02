<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureProfileAndApproved
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect('/login');
        }

        // Semua role langsung bisa akses — tidak ada approval/verifikasi
        return $next($request);
    }
}
