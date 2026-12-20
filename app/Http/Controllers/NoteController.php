<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $notes = Note::latest('updated_at');
        if ($request->has('search')){
            $notes->where(function($q) use ($request) {
                $q->where('title','like','%'.$request->search.'%')
                  ->orWhere('content','like','%'.$request->search.'%');
            });
        }
        if ($request->has('date')) {
            $this->applyDateFilter($notes, $request->date);
        }
        if ($request->has('created_at')) {
            $this->applyDateFilter($notes, $request->created_at);
        }
        if ($request->has('timestamp')) {
            $this->applyDateFilter($notes, $request->timestamp);
        }
        return response()->json($notes->get());
    }

    /**
     * Display notes by date/timestamp.
     */
    public function getByDate(Request $request, string $date)
    {
        $notes = Note::latest('updated_at');
        $this->applyDateFilter($notes, $date);
        return response()->json($notes->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string'
        ]);
        $note = Note::create([
            'title' => $request->title,
            'content' => $request->content
        ]);
        return response()->json([
            'message' => 'Note created successfully',
            'data' => $note
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        if (is_numeric($id)) {
            $note = Note::find($id);
            if ($note) {
                return response()->json($note);
            }
        }

        $notes = Note::latest('updated_at');
        $this->applyDateFilter($notes, $id);
        $results = $notes->get();

        if ($results->isNotEmpty() || in_array($id, ['today', 'yesterday']) || strtotime($id) !== false) {
            return response()->json($results);
        }

        $note = Note::findOrFail($id);
        return response()->json($note);
    }

    /**
     * Apply date/timestamp filter to query.
     */
    protected function applyDateFilter($query, $date)
    {
        if ($date === 'today') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($date === 'yesterday') {
            $query->whereDate('created_at', Carbon::yesterday());
        } elseif (is_numeric($date)) {
            try {
                $carbon = Carbon::createFromTimestamp($date);
                $query->whereDate('created_at', $carbon->toDateString());
            } catch (\Exception $e) {
                $query->whereDate('created_at', $date);
            }
        } else {
            try {
                $carbon = Carbon::parse($date);
                $query->whereDate('created_at', $carbon->toDateString());
            } catch (\Exception $e) {
                $query->whereDate('created_at', $date);
            }
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $note = Note::findOrFail($id);
        $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string'
        ]);
        $note->fill($request->only(['title', 'content']));
        $note->save();
        return response()->json([
            'message' => 'Note updated successfully',
            'data' => $note
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $note = Note::findOrFail($id);
        $note->delete();
        return response()->json([
            'message' => 'Note deleted successfully',
            'data' => $note
        ]);
    }
}
