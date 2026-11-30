<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    /** Available note colors: key => label shown in the color picker. */
    public const COLORS = [
        'white'    => 'Snow',
        'rose'     => 'Rose',
        'sky'      => 'Sky',
        'mint'     => 'Mint',
        'lemon'    => 'Lemon',
        'lavender' => 'Lavender',
        'peach'    => 'Peach',
        'indigo'   => 'Indigo',
    ];

    protected $fillable = [
        'title',
        'content',
        'category_id',
        'color',
        'is_pinned',
        'is_archived',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned'   => 'boolean',
            'is_archived' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    /** A note belongs to one (optional) category. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* ---------------- Query scopes (used by the controller) ---------------- */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_archived', false);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('is_archived', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('content', 'like', "%{$term}%");
        });
    }

    /**
     * Turns the plain-text content into lines the card can render nicely.
     * Supports a tiny markdown-like syntax:
     *   "- [ ] task" / "- [x] task"  -> checklist item
     *   "# Heading"                  -> small heading
     *   "- item"                     -> bullet
     */
    public function previewLines(int $limit = 16): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->content);
        $out = [];

        foreach ($lines as $raw) {
            $line = trim($raw);

            if ($line === '') {
                if ($out && end($out)['type'] !== 'space') {
                    $out[] = ['type' => 'space', 'text' => ''];
                }
                continue;
            }

            if (preg_match('/^[-*]\s*\[( |x|X)\]\s*(.*)$/', $line, $m)) {
                $out[] = ['type' => 'check', 'done' => strtolower($m[1]) === 'x', 'text' => $m[2]];
            } elseif (preg_match('/^#{1,3}\s+(.*)$/', $line, $m)) {
                $out[] = ['type' => 'heading', 'text' => $m[1]];
            } elseif (preg_match('/^[-*•]\s+(.*)$/', $line, $m)) {
                $out[] = ['type' => 'bullet', 'text' => $m[1]];
            } else {
                $out[] = ['type' => 'text', 'text' => $line];
            }

            if (count($out) >= $limit) {
                break;
            }
        }

        return $out;
    }

    /** Data handed to the edit modal (JSON in a data-attribute). */
    public function toEditorArray(): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'content'     => $this->content,
            'category_id' => $this->category_id,
            'color'       => $this->color,
            'is_pinned'   => $this->is_pinned,
            'is_archived' => $this->is_archived,
        ];
    }
}
