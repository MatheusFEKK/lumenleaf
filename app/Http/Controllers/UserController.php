<?php

namespace App\Http\Controllers;

use App\Http\Requests\userNote;
use App\Models\Notes;
use App\Models\NotesCategories;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function Home ()
    {
        $notes = Notes::where('idUser', Auth::user()->idUser)->get();

        return view ('welcome', [
            'title' => 'Home - LumenLeaf',
            'username' => Auth::user()->nameUser,
            'useremail' => Auth::user()->emailUser,
            'tasksUser' => $notes,
        ]);
    }

    public function Tasks ()
    {
        $notes = Notes::where('idUser', Auth::user()->idUser)->get();

        return view('tasks', [
            'title' => 'Your Tasks - LumenLeaf',
            'username' => Auth::user()->nameUser,
            'useremail' => Auth::user()->emailUser,
            'tasksUser' => $notes,
            'categories' => NotesCategories::where('idUser', AUth::user()->idUser)->get(),
        ]);
    }

    public function Signup()
    {
        return view('sign-up', [
            'title' => 'Sign up - LumenLeaf'
        ]);
    }

    public function Login()
    {
        return view('login', [
            'title' => 'Login - LumenLeaf' 
        ]);
    }

    public function CreateTask(userNote $request)
    {
        $data = [
            'idNoteCategories' => $request->idNoteCategories,
            'noteTitle' => $request->noteTitle,
            'noteDescription' => $request->noteDescription,
            'idUser' => Auth::user()->idUser,
        ];

        if (Notes::create($data))
        {
            return redirect ('/tasks');
        }else{
            return redirect ('/tasks')
                ->withErrors($data);
        }
    }

    public function createCategorie(Request $request)
    {
        $data = [
            'nameNoteCategories' => $request->newCategorieName,
            'idUser' => Auth::user()->idUser,
        ];

        if (NotesCategories::create($data))
        {
            return redirect ('/tasks');
        }else{
            return redirect('/tasks')
            ->withErrors($data);
        }
    }

    public function taskDone($noteId)
    {
        if ($noteId)
        {
            Notes::where('idNote', $noteId)->update(['noteFinished' => 1]);

            return redirect ('/tasks');
        }
    }

    public function undoneTask($noteId)
    {
        if ($noteId)
        {
            Notes::where('idNote', $noteId)->update(['noteFinished' => 0]);

            return redirect('/tasks');
        }
    }

    public function GetTaskDetails($noteId)
    {
        $note = Notes::where('idNote', $noteId)->get();

        return json_encode($note);
    }
}
