<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use App\Models\Account;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProjectController;


class AdminController extends Controller
{
    //para admin
    public function listUsers(Request $request)
    {
        $search_users = $request->input('search_users', '');
        $search_projects = $request->input('search_projects', '');
        $tab = $request->input('tab', 'users');

        $users = collect();
        $blocked_users = collect();
        $projects = collect();
        $search = '';
    
        if ($tab === 'users') {
            $projects = Project::orderBy('id', 'asc')->paginate(10);
            $search = $search_users; 
            $users = Account::where('id', '!=', 0)
                ->where(function ($query) use ($search_users) {
                    if ($search_users) {
                        $query->where('name', 'ILIKE', '%' . $search_users . '%');
                    }
                })
                ->with('accountImage')
                ->paginate(10, ['*'], 'all_users');
    
            $blocked_users = Account::where('id', '!=', 0)->where('blocked', true)
                ->where(function ($query) use ($search_users) {
                    if ($search_users) {
                        $query->where('name', 'ILIKE', '%' . $search_users . '%');
                    }
                })
                ->with('accountImage')
                ->paginate(10, ['*'], 'blocked_users');
        } elseif ($tab === 'projects') {
            $users = Account::where('id', '!=', 0)->with('accountImage')->orderBy('id', 'asc')->paginate(10, ['*'], 'all_users');
            $blocked_users = Account::where('id', '!=', 0)->where('blocked', true)->with('accountImage')->orderBy('id', 'asc')->paginate(10, ['*'], 'blocked_users');


            $search = $search_projects;
            $projects = Project::where(function ($query) use ($search_projects) {
                if ($search_projects) {
                    $query->where('name', 'ILIKE', '%' . $search_projects . '%')
                          ->orWhere('description', 'ILIKE', '%' . $search_projects . '%');
                }
            })
            ->paginate(10);
        }
    
        return view('pages.admin', compact('users', 'blocked_users', 'projects', 'tab', 'search_users', 'search_projects', 'search'));
    }
    



    public function searchAjax(Request $request)
    {
        if (!Auth::check()) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }
        else{
            $search = $request->input('search', '');
            $users = Account::where('id', '!=', 0)
                ->where(function ($query) use ($search) {
                    $query->where('name', 'ILIKE', '%' . $search . '%')
                        ->orWhere('email', 'ILIKE', '%' . $search . '%');
                })
                ->orderBy('name', 'asc')
                ->get();
            return response()->json(['users' => $users]);
        }
    }

    public function searchProjectsAjax(Request $request)
    {
        if (!Auth::check()) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }
        else{
            $search = $request->input('search', '');
            $projects = Project::where(function ($query) use ($search) {
                    $query->where('name', 'ILIKE', '%' . $search . '%')
                        ->orWhere('descriprion', 'ILIKE', '%' . $search . '%');
                })
                ->orderBy('name', 'asc')
                ->get();
            return response()->json(['projects' => $projects]);
        }
    }


    public function blockAccount($id)
    {
        try {
            $user = Account::findOrFail($id);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested user could not be found.',
            ]);
            return redirect()->back();
        }

        $user->blocked = !$user->blocked;
        $user->save();

        if ($user->blocked) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'User blocked successfully.',
            ]);
        }
        else {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'User unblocked successfully.',
            ]);
        }

        $message = $user->blocked ? 'User blocked successfully.' : 'User unblocked successfully.';

        return redirect()->back()->with('success', $message);
    } 
    
    public function changeCoordinator(Request $request, $projectId, $newCoordinatorId)
    {
        try {
            $project = Project::findOrFail($projectId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project could not be found.',
            ]);
            return redirect()->back()->with('error', 'The requested project could not be found');
        }
        try {
            $newCoordinator = Account::findOrFail($newCoordinatorId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested account could not be found.',
            ]);
            return redirect()->back()->with('error', 'The requested account could not be found');
        }
        try {
            $this->authorize('changeCoordinator', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back()->with('error', 'Failed changing project coordinator');
        }
        $project->update(['project_coordinator_id' => $newCoordinator->id]);
        session()->flash('message', [
            'type' => 'success',
            'text' => 'Project coordinator changed successfully.',
        ]);
        return redirect()->back()->with('success', 'Project coordinator changed successfully');
    }

    public function delete(Request $request, $id)
    {     

        $user = Account::findOrFail($id);

        // Proteger o usuário "Unknown" de ser deletado
        if ($user->email === 'unknown@example.com') {
            return redirect()->back()->with('error', 'Cannot delete the Unknown user.');
        }
        $unknownUser = Account::where('email', 'unknown@example.com')->first(); 

        $projects = Project::where('project_coordinator_id', $user->id)->get();
    
        // Caso o usuário seja coordenador de algum projeto, atribuir um novo coordenador
        foreach ($projects as $project) {
            // Aqui você pode determinar como escolher o novo coordenador, por exemplo, atribuindo o primeiro usuário disponível ou solicitando ao administrador.
            // Para este exemplo, vamos pegar o primeiro usuário que não seja o coordenador atual.
            $newCoordinator = Account::where('id', '!=', $user->id)->first(); // Substitua conforme a lógica do seu sistema
            
            // Se um novo coordenador foi encontrado, atribui-lo ao projeto
            if ($newCoordinator) {
                $this->changeCoordinator($request, $project->id, $newCoordinator->id);
            } else {
                session()->flash('message', [
                    'type' => 'error',
                    'text' => 'No available coordinator to replace.',
                ]);
                return redirect()->back()->with('error', 'No available coordinator to replace');
            }
        }
        

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted and tasks reassigned.');
    }
}
