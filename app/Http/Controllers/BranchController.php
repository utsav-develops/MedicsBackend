<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BranchController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('super-admin')) {
            $branches = Branch::with('manager')->get();
        } elseif ($user->hasRole('branch-admin')) {
            $branches = Branch::with('manager')->where('admin_id', $user->id)->get();
        } else {
            abort(403, 'Unauthorized');
        }

        return view('admin.branches_index', compact('branches'));
    }

    public function create()
    {
        return view('admin.branches_create');
    }

    public function store(Request $request)
    {
        $branch = Branch::create($request->all());
        return redirect()->route('admin.branches.index');
    }

    public function show($id)
    {
        $user = Auth::user();
        $branch = Branch::with('manager')->findOrFail($id);

        if ($user->hasRole('super-admin') || ($user->hasRole('branch-admin') && $branch->admin_id == $user->id)) {
            return view('admin.branches_show', compact('branch'));
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        $branch = Branch::findOrFail($id);

        if ($user->hasRole('super-admin') || ($user->hasRole('branch-admin') && $branch->admin_id == $user->id)) {
            return view('admin.branches_edit', compact('branch'));
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $branch = Branch::findOrFail($id);

        if ($user->hasRole('super-admin') || ($user->hasRole('branch-admin') && $branch->admin_id == $user->id)) {
            $branch->update($request->all());
            return redirect()->route('admin.branches.index');
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $branch = Branch::findOrFail($id);

        if ($user->hasRole('super-admin') || ($user->hasRole('branch-admin') && $branch->admin_id == $user->id)) {
            $branch->delete();
            return redirect()->route('admin.branches.index');
        } else {
            abort(403, 'Unauthorized');
        }
    }
}
