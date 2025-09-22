<?php

namespace App\Http\Controllers;   // 👈 ADD THIS LINE


use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        
        if ($request->ajax()) {
            $users = User::withCount('blogs')->get();
             dd($users->get());
            return datatables()->of($users)
                ->addColumn('action', function($row){
                    return '<a href="'.route('users.edit',$row->id).'" class="btn btn-sm btn-primary">Edit</a>
                            <form action="'.route('users.destroy',$row->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>';
                })
                ->make(true);
        }
        return view('users.index');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $user->update($request->all());
        return redirect()->route('users.index')->with('success', 'Updated');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success','Deleted');
    }
}
