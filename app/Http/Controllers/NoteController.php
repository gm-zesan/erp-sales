<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'noteable_type' => 'required',
            'noteable_id' => 'required|integer',
            'content' => 'required|string|max:1000',
        ]);
        Note::create($request->only(['noteable_id', 'noteable_type', 'content']));

        return back()->with('success', 'Note added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Note $note)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $note->update(['content' => $request->content]);

        return back()->with('success', 'Note updated successfully.');
    }

}
