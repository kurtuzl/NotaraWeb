{{-- A single note card on the dashboard --}}
<article class="note-card note--{{ $note->color }} {{ $note->is_archived ? 'is-archived' : '' }}"
         data-note="{{ json_encode($note->toEditorArray()) }}"
         tabindex="0"
         aria-label="Open note {{ $note->title }}">

    <header class="note-head">
        <h3>{{ $note->title }}</h3>
        @if ($note->is_pinned)
            <span class="pin-badge" title="Pinned">@include('partials.icon', ['name' => 'pin', 'size' => 15, 'stroke' => 2])</span>
        @endif
    </header>

    <div class="note-body">
        @forelse ($note->previewLines() as $line)
            @switch($line['type'])
                @case('heading')<p class="ln-heading">{{ $line['text'] }}</p>@break
                @case('check')
                    <p class="ln-check {{ $line['done'] ? 'is-done' : '' }}">
                        <span class="box">@if($line['done'])@include('partials.icon', ['name' => 'check', 'size' => 10, 'stroke' => 3])@endif</span>
                        <span>{{ $line['text'] }}</span>
                    </p>
                    @break
                @case('bullet')<p class="ln-bullet">{{ $line['text'] }}</p>@break
                @case('space')<span class="ln-space"></span>@break
                @default<p class="ln-text">{{ $line['text'] }}</p>
            @endswitch
        @empty
            <p class="ln-empty">No content yet — click to start writing.</p>
        @endforelse
    </div>

    <footer class="note-foot">
        @if ($note->category)
            <span class="chip">{{ $note->category->icon }} {{ $note->category->name }}</span>
        @endif
        <time datetime="{{ $note->updated_at->toIso8601String() }}" title="{{ $note->updated_at->format('M d, Y h:i A') }}">
            {{ $note->is_archived && $note->archived_at ? 'Archived ' . $note->archived_at->diffForHumans() : $note->updated_at->diffForHumans() }}
        </time>
    </footer>

    {{-- Quick actions (shown on hover) --}}
    <div class="note-actions">
        @unless ($note->is_archived)
            <form method="POST" action="{{ route('notes.pin', $note) }}">
                @csrf @method('PATCH')
                <button type="submit" class="act {{ $note->is_pinned ? 'is-on' : '' }}" title="{{ $note->is_pinned ? 'Unpin' : 'Pin' }}">
                    @include('partials.icon', ['name' => 'pin', 'size' => 16])
                </button>
            </form>
        @endunless
        <form method="POST" action="{{ route('notes.archive', $note) }}">
            @csrf @method('PATCH')
            <button type="submit" class="act" title="{{ $note->is_archived ? 'Restore' : 'Archive' }}">
                @include('partials.icon', ['name' => $note->is_archived ? 'unarchive' : 'archive', 'size' => 16])
            </button>
        </form>
        <button type="button" class="act" data-edit title="Edit">@include('partials.icon', ['name' => 'edit', 'size' => 16])</button>
        <button type="button" class="act act-danger" title="Delete"
                data-delete="{{ route('notes.destroy', $note) }}"
                data-delete-title="Delete this note?"
                data-delete-text="“{{ $note->title }}” will be permanently deleted. This can't be undone.">
            @include('partials.icon', ['name' => 'trash', 'size' => 16])
        </button>
    </div>
</article>
