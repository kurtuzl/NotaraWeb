<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NoteController extends Controller
{
    /**
     * READ — Notes Dashboard.
     * Handles search, category / color filters, pinned & archive views and sorting.
     */
    public function index(Request $request): View
    {
        $view       = in_array($request->query('view'), ['pinned', 'archived']) ? $request->query('view') : 'all';
        $search     = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category');
        $color      = array_key_exists((string) $request->query('color'), Note::COLORS) ? $request->query('color') : null;
        $sort       = in_array($request->query('sort'), ['oldest', 'title', 'created']) ? $request->query('sort') : 'latest';

        $query = Note::with('category')
            ->search($search)
            ->when($categoryId === 'none', fn ($q) => $q->whereNull('category_id'))
            ->when($categoryId && $categoryId !== 'none', fn ($q) => $q->where('category_id', $categoryId))
            ->when($color, fn ($q) => $q->where('color', $color));

        if ($view === 'archived') {
            $query->archived();
        } else {
            $query->active();
            if ($view === 'pinned') {
                $query->where('is_pinned', true);
            }
        }

        match ($sort) {
            'oldest'  => $query->oldest('updated_at'),
            'title'   => $query->orderBy('title'),
            'created' => $query->latest('created_at'),
            default   => $query->latest('updated_at'),
        };

        $notes = $query->get();

        // On the main view, pinned notes get their own section at the top.
        $pinnedNotes = $view === 'all' ? $notes->where('is_pinned', true) : collect();
        $otherNotes  = $view === 'all' ? $notes->where('is_pinned', false) : $notes;

        $categories = Category::withCount(['notes' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $counts = [
            'all'           => Note::active()->count(),
            'pinned'        => Note::active()->where('is_pinned', true)->count(),
            'archived'      => Note::archived()->count(),
            'uncategorized' => Note::active()->whereNull('category_id')->count(),
        ];

        $activeCategory = $categoryId && $categoryId !== 'none' ? $categories->firstWhere('id', (int) $categoryId) : null;

        return view('notes.index', compact(
            'notes', 'pinnedNotes', 'otherNotes', 'categories', 'counts',
            'view', 'search', 'categoryId', 'activeCategory', 'color', 'sort'
        ));
    }

    /** CREATE — save a new note. */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Note::create($data);

        return back()->with('success', 'Note created.');
    }

    /** UPDATE — save changes to an existing note. */
    public function update(Request $request, Note $note): RedirectResponse
    {
        $data = $this->validated($request);

        $note->update($data);

        return back()->with('success', 'Note updated.');
    }

    /** DELETE — permanently remove a note. */
    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return back()->with('success', 'Note deleted.');
    }

    /** Pin / unpin a note. */
    public function togglePin(Note $note): RedirectResponse
    {
        $note->update(['is_pinned' => ! $note->is_pinned]);

        return back()->with('success', $note->is_pinned ? 'Note pinned.' : 'Note unpinned.');
    }

    /** Archive / restore a note. */
    public function toggleArchive(Note $note): RedirectResponse
    {
        $archive = ! $note->is_archived;

        $note->update([
            'is_archived' => $archive,
            'archived_at' => $archive ? now() : null,
        ]);

        return back()->with('success', $archive ? 'Note moved to archive.' : 'Note restored from archive.');
    }

    /** Shared validation for create & update. */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:120'],
            'content'     => ['nullable', 'string', 'max:20000'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'color'       => ['required', Rule::in(array_keys(Note::COLORS))],
            'is_pinned'   => ['nullable', 'boolean'],
        ]);

        $data['is_pinned'] = $request->boolean('is_pinned');

        return $data;
    }
}
