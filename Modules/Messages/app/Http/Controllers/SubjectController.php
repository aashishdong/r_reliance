<?php

namespace Modules\Messages\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Messages\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('name')->paginate(10);
        return view('messages::subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('messages::subjects.form');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:subjects,name']);
        Subject::create($request->all());
        return redirect()->route('subjects.index')->with('success', 'Subject created successfully.');
    }

    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        return view('messages::subjects.form', compact('subject'));
    }

    public function update(Request $request, $id)
    {
         $request->validate(['name' => 'required|string|max:255|unique:subjects,name,'.$id]);
         $subject = Subject::findOrFail($id);
         $subject->update($request->all());
         return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully.');
    }
}
