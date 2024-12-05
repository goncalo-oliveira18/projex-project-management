<?php

namespace App\Http\Controllers;

use App\Events\InvitedToProject;
use App\Models\Account;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProjectInviteMail;

class InvitationController extends Controller
{
    /**
     * Accept an invitation.
     */
    public function accept(Invitation $invitation)
    {
        try {
            $this->authorize('accept', $invitation);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back()->with('error', 'Unauthorized action.');
        }
        $invitation->update(['accepted' => true]);

        $user = $user = Account::find($invitation->account);
        Auth::login($user);

        session()->flash('message', [
            'type' => 'success',
            'text' => 'Invitation accepted.',
        ]);
        return redirect()->route('project.show', ['project' => $invitation->project])
        ->with('success', 'Invitation accepted. Welcome to the project!');
    }

    public function acceptByLink(Invitation $invitation)
    {
        try {
            $this->authorize('accept', $invitation);

            if ($invitation->accepted) {
                return redirect()->route('projects')->with('info', 'Invitation has already been accepted.');
            }

            $invitation->update(['accepted' => true]);

            return redirect()->route('projects')->with('success', 'Invitation accepted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('projects')->with('error', 'Unauthorized or invalid invitation.');
        }
    }


    /**
     * Decline an invitation.
     */
    public function decline(Invitation $invitation)
    {
        try {
            $this->authorize('decline', $invitation);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back();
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
    public function invite(Request $request, Project $project)
    {
        try {
            $this->authorize('sendInvite', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return response()->json([
                'errors' => [
                    'email' => ['Unauthorized action.'],
                ]
            ], 422);
        }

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

        $newInvite = New Invitation();
        $newInvite -> project = $project->id;
        $newInvite -> account = $user-> id;
        $newInvite ->accepted = False;

        $newInvite -> save();
        // Dispatch the event after saving the invitation
        event(new InvitedToProject($newInvite->id));
        Mail::to($email)->send(new ProjectInviteMail($newInvite));
        return response()->json(['success' => true, 'message' => 'Invitation sent successfully.']);
    }


}
