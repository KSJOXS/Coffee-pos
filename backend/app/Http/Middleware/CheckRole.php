<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // ກວດສອບວ່າ User ທີ່ Login ເຂົ້າມາມີ Role ກົງກັບທີ່ກຳນົດຫຼືບໍ່
        if ($request->user() && $request->user()->role !== $role) {
            return response()->json([
                'message' => 'ຂໍອະໄພ, ທ່ານບໍ່ມີສິດເຂົ້າເຖິງຂໍ້ມູນສ່ວນນີ້.'
            ], 403);
        }

        return $next($request);
    }
}
