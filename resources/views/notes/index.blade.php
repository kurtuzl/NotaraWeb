@extends('layouts.app')

@php
    use App\Models\Note;

    // Heading shown above the notes, based on the current filter.
    $heading = match (true) {
        $view === 'archived'     => 'Archive',
        $view === 'pinned'       => 'Pinned',
        (bool) $activeCategory   => $activeCategory->name,
        $categoryId === 'none'   => 'Uncategorized',
        (bool) $color            => Note::COLORS[$color] . ' notes',
        default                  => 'All Notes',
    };
    $headingIcon = match (true) {
        $view === 'archived'   => '🗃️',
        $view === 'pinned'     => '📌',
        (bool) $activeCategory => $activeCategory->icon,
        default                => null,
    };

    $hasFilters = $search !== '' || $categoryId || $color || $view !== 'all';

    // Re-open a modal with the old input if validation failed.
    $reopen = null;
    if ($errors->any() && in_array(old('_form'), ['note', 'category'])) {
        $reopen = old('_form') === 'note'
            ? ['form' => 'note', 'id' => old('_note_id'), 'title' => old('title'), 'content' => old('content'),
               'category_id' => old('category_id'), 'color' => old('color', 'white'), 'is_pinned' => (bool) old('is_pinned')]
            : ['form' => 'category', 'id' => old('_category_id'), 'name' => old('name'), 'icon' => old('icon')];
    }
@endphp

@section('title', $heading . ' · ' . config('app.name'))

@section('content')
<div class="app" id="app">

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="sidebar" id="sidebar">
        <div class="side-top">
            <div class="traffic"><i></i><i></i><i></i></div>
            <button type="button" class="icon-btn" data-toggle-sidebar title="Toggle sidebar">
                @include('partials.icon', ['name' => 'sidebar', 'size' => 22])
            </button>
        </div>

        <div class="workspace">
            <span class="ws-logo">☀️</span>
            <div class="ws-text">
                <strong>{{ config('app.name') }}</strong>
                <small>Shared workspace</small>
            </div>
        </div>

        <nav class="side-nav">
            <a href="{{ route('notes.index') }}" class="nav-item {{ $view === 'all' && ! $categoryId && ! $color ? 'is-active' : '' }}">
                @include('partials.icon', ['name' => 'docs', 'size' => 20])
                <span>All Notes</span>
                <em>{{ $counts['all'] }}</em>
            </a>
            <a href="{{ route('notes.index', ['view' => 'pinned']) }}" class="nav-item {{ $view === 'pinned' ? 'is-active' : '' }}">
                @include('partials.icon', ['name' => 'pin', 'size' => 20])
                <span>Pinned</span>
                <em>{{ $counts['pinned'] }}</em>
            </a>
            <a href="{{ route('notes.index', ['view' => 'archived']) }}" class="nav-item {{ $view === 'archived' ? 'is-active' : '' }}">
                @include('partials.icon', ['name' => 'archive', 'size' => 20])
                <span>Archive</span>
                <em>{{ $counts['archived'] }}</em>
            </a>
        </nav>

        <div class="side-section">
            <div class="side-head">
                <span>Categories</span>
                <button type="button" class="icon-btn sm" data-new-category title="New category">
                    @include('partials.icon', ['name' => 'plus', 'size' => 18])
                </button>
            </div>

            <ul class="cat-list">
                @forelse ($categories as $category)
                    <li class="cat-item {{ $activeCategory && $activeCategory->id === $category->id ? 'is-active' : '' }}">
                        <a href="{{ route('notes.index', ['category' => $category->id]) }}">
                            <span class="cat-emoji">{{ $category->icon }}</span>
                            <span class="cat-name">{{ $category->name }}</span>
                            <em>{{ $category->notes_count }}</em>
                        </a>
                        <div class="cat-tools">
                            <button type="button" class="icon-btn xs" title="Edit category"
                                    data-edit-category="{{ json_encode(['id' => $category->id, 'name' => $category->name, 'icon' => $category->icon]) }}">
                                @include('partials.icon', ['name' => 'edit', 'size' => 14])
                            </button>
                            <button type="button" class="icon-btn xs danger" title="Delete category"
                                    data-delete="{{ route('categories.destroy', $category) }}"
                                    data-delete-title="Delete “{{ $category->name }}”?"
                                    data-delete-text="The category will be removed. Its {{ $category->notes_count }} note(s) will be kept as uncategorized.">
                                @include('partials.icon', ['name' => 'trash', 'size' => 14])
                            </button>
                        </div>
                    </li>
                @empty
                    <li class="cat-empty">No categories yet.</li>
                @endforelse
                @if ($counts['uncategorized'] > 0)
                    <li class="cat-item {{ $categoryId === 'none' ? 'is-active' : '' }}">
                        <a href="{{ route('notes.index', ['category' => 'none']) }}">
                            <span class="cat-emoji">🗂️</span>
                            <span class="cat-name">Uncategorized</span>
                            <em>{{ $counts['uncategorized'] }}</em>
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        <div class="side-section">
            <div class="side-head"><span>Colors</span></div>
            <div class="color-filter">
                @foreach (Note::COLORS as $key => $label)
                    <a href="{{ $color === $key ? route('notes.index') : route('notes.index', ['color' => $key]) }}"
                       class="cf-dot sw--{{ $key }} {{ $color === $key ? 'is-active' : '' }}"
                       title="{{ $label }}"></a>
                @endforeach
            </div>
        </div>

        <div class="side-foot">
            <span class="kbd">N</span> new note
            <span class="kbd">/</span> search
        </div>
    </aside>

    {{-- ===================== MAIN ===================== --}}
    <main class="main">
        <div class="topbar">
            <button type="button" class="icon-btn only-mobile" data-toggle-sidebar title="Menu">
                @include('partials.icon', ['name' => 'sidebar', 'size' => 22])
            </button>

            <form class="search" method="GET" action="{{ route('notes.index') }}" id="searchForm" role="search">
                @include('partials.icon', ['name' => 'search', 'size' => 18])
                <input type="search" name="search" id="searchInput" value="{{ $search }}"
                       placeholder="Search notes…" autocomplete="off" aria-label="Search notes">
                @foreach (['view' => $view !== 'all' ? $view : null, 'category' => $categoryId, 'color' => $color, 'sort' => $sort !== 'latest' ? $sort : null] as $k => $v)
                    @if ($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                @endforeach
                <span class="kbd">/</span>
            </form>

            <button type="button" class="btn primary" data-new-note>
                @include('partials.icon', ['name' => 'plus', 'size' => 18, 'stroke' => 2.2])
                <span>New note</span>
            </button>
        </div>

        <div class="scroll" id="scrollArea">
            <div class="page-head">
                <button type="button" class="circle-btn" data-new-note title="New note">
                    @include('partials.icon', ['name' => 'plus', 'size' => 20])
                </button>
                <div class="page-title">
                    <h1>@if($headingIcon)<span class="h-emoji">{{ $headingIcon }}</span>@endif{{ $heading }}</h1>
                    <p>
                        {{ $notes->count() }} {{ Str::plural('note', $notes->count()) }}
                        @if ($search !== '') matching “<strong>{{ $search }}</strong>”@endif
                        @if ($hasFilters)
                            · <a href="{{ route('notes.index') }}" class="clear-link">Clear filters</a>
                        @endif
                    </p>
                </div>

                <div class="page-tools">
                    <div class="seg" role="group" aria-label="Layout">
                        <button type="button" class="seg-btn is-active" data-layout="masonry" title="Board">@include('partials.icon', ['name' => 'masonry', 'size' => 18])</button>
                        <button type="button" class="seg-btn" data-layout="grid" title="Grid">@include('partials.icon', ['name' => 'grid', 'size' => 18])</button>
                        <button type="button" class="seg-btn" data-layout="list" title="List">@include('partials.icon', ['name' => 'list', 'size' => 18])</button>
                    </div>
                    <form method="GET" action="{{ route('notes.index') }}" class="sort">
                        @foreach (['search' => $search ?: null, 'view' => $view !== 'all' ? $view : null, 'category' => $categoryId, 'color' => $color] as $k => $v)
                            @if ($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                        @endforeach
                        @include('partials.icon', ['name' => 'sort', 'size' => 18])
                        <select name="sort" data-autosubmit aria-label="Sort notes">
                            <option value="latest"  @selected($sort === 'latest')>Last edited</option>
                            <option value="created" @selected($sort === 'created')>Newest</option>
                            <option value="oldest"  @selected($sort === 'oldest')>Oldest</option>
                            <option value="title"   @selected($sort === 'title')>Title A–Z</option>
                        </select>
                    </form>
                </div>
            </div>

            @if ($notes->isEmpty())
                <div class="empty">
                    <div class="empty-art">{{ $view === 'archived' ? '🗃️' : ($search !== '' ? '🔍' : '📝') }}</div>
                    <h2>
                        @if ($search !== '') No notes match your search
                        @elseif ($view === 'archived') Archive is empty
                        @elseif ($view === 'pinned') No pinned notes yet
                        @else Nothing here yet
                        @endif
                    </h2>
                    <p>
                        @if ($view === 'archived') Notes you archive will rest here, out of the way.
                        @elseif ($view === 'pinned') Pin your important notes to keep them on top.
                        @else Capture your first thought — it only takes a second.
                        @endif
                    </p>
                    @if ($view !== 'archived')
                        <button type="button" class="btn primary" data-new-note>@include('partials.icon', ['name' => 'plus', 'size' => 18, 'stroke' => 2.2]) New note</button>
                    @endif
                </div>
            @else
                @if ($pinnedNotes->isNotEmpty())
                    <h2 class="section-label">@include('partials.icon', ['name' => 'pin', 'size' => 15]) Pinned</h2>
                    <div class="notes-board" data-board>
                        @foreach ($pinnedNotes as $note)
                            @include('notes._card')
                        @endforeach
                    </div>
                    @if ($otherNotes->isNotEmpty())
                        <h2 class="section-label">Others</h2>
                    @endif
                @endif

                @if ($otherNotes->isNotEmpty())
                    <div class="notes-board" data-board>
                        @foreach ($otherNotes as $note)
                            @include('notes._card')
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </main>
</div>

@include('notes._modals')

@if (session('success'))
    <div class="toast" role="status" id="toast">
        @include('partials.icon', ['name' => 'check', 'size' => 16, 'stroke' => 2.6])
        {{ session('success') }}
    </div>
@endif

<script>
    window.NOTES_REOPEN = @json($reopen);
</script>
@endsection
