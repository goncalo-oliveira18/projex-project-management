<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;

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

    /**
    * Send an invitation.
    */
    public function invite(Request $request, Project $project){
        if($project->project_coordinator_id !== Auth::id()){
            return redirect()->back();
        }

        $request->validate([
            'email' => 'required|string',
        ]);

        $email = $request->input('email');
        //$project_members = $project-> members()->get();
        $project_members = $project->members()->pluck('id')->toArray();

        $user = Account::where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'No user found.');
        }

        if (in_array($user->id, $project_members)) {
            return redirect()->back()->with('error', 'This user is already a member.');
        }

        $existingInvitation = Invitation::where('project', $project->id)
            ->where('account', $user->id)
            ->first();

        if ($existingInvitation) {
            return redirect()->back()->with('error', 'User has already been invited.');
        }

        $newInvite = New Invitation();
        $newInvite -> project = $project->id;
        $newInvite -> account = $user-> id;
        $newInvite ->accepted = False;

        $newInvite -> save();
        return redirect()->back()->with('success', 'Invitation sent.');
    }

    public function show(Account $account, Project $project){

        return view('pages.invite', compact('account', 'project'));
    }

}
