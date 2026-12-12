<?php

namespace App\Http\Controllers;

use App\Models\Signee;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        $opensGuestbookForm = $this->opensGuestbookForm($request);

        if ($opensGuestbookForm && ! app()->isLocal() && ! $this->ownsRequestedSignee($request)) {
            return redirect()->route('home');
        }

        return view('welcome', [
            'guestbookSigneeId' => $this->guestbookSigneeId($request),
            'opensGuestbookForm' => $opensGuestbookForm,
        ]);
    }

    /**
     * The sign-in callback lands here with ?guestbook and the signee's id, asking for the form to open.
     */
    private function opensGuestbookForm(Request $request): bool
    {
        return $request->has('guestbook') && ($request->has('alt_id') || $request->has('user_id'));
    }

    /**
     * Whether the signed-in visitor is the signee the query names, so nobody opens another signee's form.
     */
    private function ownsRequestedSignee(Request $request): bool
    {
        $guard = Auth::guard('signee');
        $signee = Signee::where('alt_id', $request->query('alt_id') ?? $request->query('user_id'))->first();

        return $guard->check() && $signee && $guard->id() === $signee->id;
    }

    /**
     * The signee the guestbook form is for: the signed-in visitor, or locally the one the query names.
     */
    private function guestbookSigneeId(Request $request): ?string
    {
        $signee = Auth::guard('signee')->user();

        if ($signee instanceof Signee) {
            return $signee->alt_id ?? (string) $signee->id;
        }

        if (! $this->opensGuestbookForm($request)) {
            return null;
        }

        $requestedId = $request->query('alt_id') ?? $request->query('user_id');

        return is_string($requestedId) ? $requestedId : null;
    }
}
