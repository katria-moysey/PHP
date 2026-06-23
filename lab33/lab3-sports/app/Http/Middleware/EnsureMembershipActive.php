<?php

namespace App\Http\Middleware;

use App\Models\Member;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMembershipActive
{
    /**
     * Before middleware — перевіряє is_active перед передачею запиту далі.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $memberId = $request->route('member') ?? $request->input('member_id');

        if ($memberId) {
            $member = Member::find($memberId);

            if (!$member || !$member->is_active) {
                if ($request->expectsJson()) {
                    return response()->json(
                        ['error' => 'Членство неактивне або не існує.'],
                        403
                    );
                }

                return redirect()->back()->withErrors([
                    'membership' => 'Членство неактивне або не існує.',
                ]);
            }
        }

        return $next($request);
    }
}
