@php use App\Models\Note; @endphp

{{-- ============ ADD / EDIT NOTE (Screen 2) ============ --}}
<div class="modal" id="noteModal" aria-hidden="true" role="dialog" aria-labelledby="noteModalLabel">
    <div class="modal-backdrop" data-close></div>

    <form class="modal-panel editor note--white" id="noteForm" method="POST"
          action="{{ route('notes.store') }}"
          data-store-url="{{ route('notes.store') }}"
          data-base-url="{{ url('/notes') }}"
          data-default-category="{{ $activeCategory?->id }}">
        @csrf
        <input type="hidden" name="_method" id="noteMethod" value="POST">
        <input type="hidden" name="_form" value="note">
        <input type="hidden" name="_note_id" id="noteId" value="">

        <div class="editor-top">
            <span class="editor-label" id="noteModalLabel">New note</span>
            <div class="editor-top-actions">
                <button type="button" class="icon-btn sm danger" id="noteDeleteBtn" hidden title="Delete note"
                        data-delete="" data-delete-title="Delete this note?" data-delete-text="">
                    @include('partials.icon', ['name' => 'trash', 'size' => 18])
                </button>
                <button type="button" class="icon-btn sm" data-close title="Close (Esc)">
                    @include('partials.icon', ['name' => 'close', 'size' => 20])
                </button>
            </div>
        </div>

        <input type="text" name="title" id="noteTitle" class="editor-title" placeholder="Note title"
               maxlength="120" required autocomplete="off">

        <textarea name="content" id="noteContent" class="editor-content" rows="9"
                  placeholder="Start writing…"></textarea>
        <p class="hint">
            Tip: <code>- [ ]</code> checklist &nbsp;·&nbsp; <code>- [x]</code> done &nbsp;·&nbsp; <code>-</code> bullet &nbsp;·&nbsp; <code>#</code> heading
            <span class="hint-right"><span class="kbd">Ctrl</span>+<span class="kbd">Enter</span> to save</span>
        </p>

        <div class="editor-grid">
            <label class="field">
                <span class="field-label">Category</span>
                <select name="category_id" id="noteCategory">
                    <option value="">No category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->icon }} {{ $category->name }}</option>
                    @endforeach
                </select>
            </label>

            <div class="field">
                <span class="field-label">Color</span>
                <div class="swatches" role="radiogroup" aria-label="Note color">
                    @foreach (Note::COLORS as $key => $label)
                        <label class="swatch" title="{{ $label }}">
                            <input type="radio" name="color" value="{{ $key }}" @checked($key === 'white')>
                            <span class="sw sw--{{ $key }}"></span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <label class="toggle">
            <input type="checkbox" name="is_pinned" value="1" id="notePinned">
            <span class="track"><span class="thumb"></span></span>
            <span>@include('partials.icon', ['name' => 'pin', 'size' => 16]) Pin this note to the top</span>
        </label>

        @if ($errors->any() && old('_form') === 'note')
            <ul class="form-errors">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif

        <div class="editor-actions">
            <button type="button" class="btn ghost" data-close>Cancel</button>
            <button type="submit" class="btn primary" id="noteSubmit">Create note</button>
        </div>
    </form>
</div>

{{-- ============ ADD / EDIT CATEGORY ============ --}}
<div class="modal" id="categoryModal" aria-hidden="true" role="dialog" aria-labelledby="categoryModalLabel">
    <div class="modal-backdrop" data-close></div>

    <form class="modal-panel small" id="categoryForm" method="POST"
          action="{{ route('categories.store') }}"
          data-store-url="{{ route('categories.store') }}"
          data-base-url="{{ url('/categories') }}">
        @csrf
        <input type="hidden" name="_method" id="categoryMethod" value="POST">
        <input type="hidden" name="_form" value="category">
        <input type="hidden" name="_category_id" id="categoryId" value="">

        <div class="editor-top">
            <span class="editor-label" id="categoryModalLabel">New category</span>
            <button type="button" class="icon-btn sm" data-close title="Close">@include('partials.icon', ['name' => 'close', 'size' => 20])</button>
        </div>

        <div class="cat-form-row">
            <label class="field emoji-field">
                <span class="field-label">Icon</span>
                <input type="text" name="icon" id="categoryIcon" maxlength="16" value="📁" autocomplete="off">
            </label>
            <label class="field grow">
                <span class="field-label">Name</span>
                <input type="text" name="name" id="categoryName" maxlength="50" required placeholder="e.g. School" autocomplete="off">
            </label>
        </div>

        <div class="emoji-picks">
            @foreach (['📁','📚','🧰','🌏','💡','🌤️','🎯','💰','🍳','🎵','🏋️','❤️','🛒','✈️','🧪','🎨'] as $e)
                <button type="button" class="emoji-pick" data-emoji="{{ $e }}">{{ $e }}</button>
            @endforeach
        </div>

        @if ($errors->any() && old('_form') === 'category')
            <ul class="form-errors">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif

        <div class="editor-actions">
            <button type="button" class="btn ghost" data-close>Cancel</button>
            <button type="submit" class="btn primary" id="categorySubmit">Create category</button>
        </div>
    </form>
</div>

{{-- ============ DELETE CONFIRMATION ============ --}}
<div class="modal" id="confirmModal" aria-hidden="true" role="alertdialog" aria-labelledby="confirmTitle">
    <div class="modal-backdrop" data-close></div>
    <form class="modal-panel small confirm" id="confirmForm" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="confirm-icon">@include('partials.icon', ['name' => 'trash', 'size' => 26])</div>
        <h3 id="confirmTitle">Delete?</h3>
        <p id="confirmText"></p>
        <div class="editor-actions center">
            <button type="button" class="btn ghost" data-close>Cancel</button>
            <button type="submit" class="btn danger">Delete</button>
        </div>
    </form>
</div>
