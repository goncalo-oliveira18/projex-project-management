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
        $this->authorize('accept', $invitation);
        $invitation->update(['accepted' => true]);

        return redirect()->back()->with('success', 'Invitation accepted.');
    }

    /**
     * Decline an invitation.
     */
    public function decline(Invitation $invitation)
    {
        $this->authorize('decline', $invitation);
        // Delete the invitation
        $invitation->delete();

        return redirect()->back()->with('success', 'Invitation declined.');
    }

    /**
    * Send an invitation.
    */
    public function invite(Request $request, Project $project)
    {
        $this->authorize('sendInvite', $project);

        $request->validate([
            'email' => 'required|string|email',
        ]);

        $email = $request->input('email');
        $project_members = $project->members()->pluck('id')->toArray();

        $user = Account::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'errors' => [
                    'email' => ['No user found with this email.'],
                ]
            ], 422);
        }

        if (in_array($user->id, $project_members)) {
            return response()->json([
                'errors' => [
                    'email' => ['This user is already a member.'],
                ]
            ], 422);
        }

        $existingInvitation = Invitation::where('project', $project->id)
            ->where('account', $user->id)
            ->first();

        if ($existingInvitation) {
            return response()->json([
                'errors' => [
                    'email' => ['User has already been invited.'],
                ]
            ], 422);
        }
        $newInvite = new Invitation();
        $newInvite->project = $project->id;
        $newInvite->account = $user->id;
        $newInvite->accepted = false;
        $newInvite->save();
        return response()->json(['message' => 'Invitation sent successfully.'], 200);
    }

    public function show(Account $account, Project $project){
        $this->authorize('view', $project);
        return view('pages.invite', compact('account', 'project'));
    }

}
