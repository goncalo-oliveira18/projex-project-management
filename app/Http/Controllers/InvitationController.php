<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    /**
     * Accept an invitation.
     */
    public function accept(Invitation $invitation)
    {
        // Ensure the logged-in user owns the invitation
        if (Auth::user()->id != $invitation->account){
            abort(403, 'Unauthorized action.');
        }

        $invitation->update(['accepted' => true]);

        return redirect()->back()->with('success', 'Invitation accepted.');
    }

    /**
     * Decline an invitation.
     */
    public function decline(Invitation $invitation)
    {
        // Ensure the logged-in user owns the invitation
        if (Auth::user()->id != $invitation->account){
            abort(403, 'Unauthorized action.');
        }
        // Delete the invitation
        $invitation->delete();

        return redirect()->back()->with('success', 'Invitation declined.');
    }
}
