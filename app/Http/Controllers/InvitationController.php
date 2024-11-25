<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use Illuminate\Support\Facades\Validator;

class InvitationController extends Controller
{
    /**
     * Accept an invitation.
     */
    public function accept(Invitation $invitation)
    {
        // Ensure the logged-in user owns the invitation
        if (Auth::user()->id != $invitation->account){
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            abort(403, 'Unauthorized action.');
        }

        $invitation->update(['accepted' => true]);

        session()->flash('message', [
            'type' => 'success',
            'text' => 'Invitation accepted.',
        ]);
        return redirect()->back();
    }

    /**
     * Decline an invitation.
     */
    public function decline(Invitation $invitation)
    {
        // Ensure the logged-in user owns the invitation
        if (Auth::user()->id != $invitation->account){
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            abort(403, 'Unauthorized action.');
        }
        // Delete the invitation
        $invitation->delete();

        session()->flash('message', [
            'type' => 'success',
            'text' => 'Invitation declined.',
        ]);
        return redirect()->back()->with('success', 'Invitation declined.');
    }

    /**
    * Send an invitation.
    */
    public function invite(Request $request, Project $project){
        if($project->project_coordinator_id !== Auth::id()){
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back();
        }

        $validator = Validator::make($request->all(),[
            'email' => 'required|string',
        ]);
        if ($validator->fails()) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Invalid data.',
            ]);
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('activeTab', 'invite-user-form');
        }

        $email = $request->input('email');
        $project_members = $project->members()->pluck('id')->toArray();

        $user = Account::where('email', $email)->first();

        if (!$user) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'No user found.',
            ]);
            return redirect()->back();
        }

        if (in_array($user->id, $project_members)) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'User is already a member.',
            ]);
            return redirect()->back();
        }

        $existingInvitation = Invitation::where('project', $project->id)
            ->where('account', $user->id)
            ->first();

        if ($existingInvitation) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'User has already been invited.',
            ]);
            return redirect()->back();
        }

        $newInvite = New Invitation();
        $newInvite -> project = $project->id;
        $newInvite -> account = $user-> id;
        $newInvite ->accepted = False;

        $newInvite -> save();
        session()->flash('message', [
            'type' => 'success',
            'text' => 'Invitation sent successfully.',
        ]);
        return redirect()->back();
    }

    public function show(Account $account, Project $project){

        return view('pages.invite', compact('account', 'project'));
    }

}
