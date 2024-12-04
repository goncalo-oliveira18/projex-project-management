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

        session()->flash('message', [
            'type' => 'success',
            'text' => 'Invitation accepted.',
        ]);
        return redirect()->back()->with('success', 'Invitation accepted.');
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
        return response()->json(['success' => true, 'message' => 'Invitation sent successfully.']);
    }

    public function sendInviteMail(Request $request, Project $project)
    {
        try {
            // Verifica se o usuário tem permissão para enviar convite (somente coordenador pode)
            $this->authorize('sendInvite', $project);
        } catch (\Exception $e) {
            return response()->json([
                'errors' => [
                    'email' => ['Unauthorized action.'],
                ]
            ], 422);
        }

        // Validação do e-mail do convidado
        $request->validate([
            'email' => 'required|string|email',
        ]);

        $email = $request->input('email');
        $project_members = $project->members()->pluck('id')->toArray();

        // Verifica se o usuário existe
        $user = Account::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'errors' => [
                    'email' => ['No user found with this email.'],
                ]
            ], 422);
        }

        // Verifica se o usuário já é membro do projeto
        if (in_array($user->id, $project_members)) {
            return response()->json([
                'errors' => [
                    'email' => ['This user is already a member of the project.'],
                ]
            ], 422);
        }

        // Verifica se o convite já foi enviado anteriormente
        $existingInvitation = Invitation::where('project', $project->id)
            ->where('account', $user->id)
            ->first();

        /*if ($existingInvitation) {
            return response()->json([
                'errors' => [
                    'email' => ['User has already been invited.'],
                ]
            ], 422);
        }*/ 

        // Cria um novo convite
        $newInvite = new Invitation();
        $newInvite->project = $project->id;
        $newInvite->account = $user->id;
        $newInvite->accepted = false;
        $newInvite->save();

        // Envia o convite por e-mail (aqui você pode personalizar o conteúdo do convite)
        Mail::to($email)->send(new ProjectInviteMail($newInvite));

        

        return response()->json([
            'success' => true,
            'message' => 'Invitation sent successfully.',
        ]);
    }
}
