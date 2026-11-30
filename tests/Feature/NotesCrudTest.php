<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotesCrudTest extends TestCase
{
    use RefreshDatabase; // runs on in-memory SQLite (see phpunit.xml)

    public function test_full_note_crud_flow(): void
    {
        $cat = Category::create(['name' => 'School', 'icon' => '📚']);

        // Create
        $this->post('/notes', ['title' => 'Exam', 'content' => '- [ ] Review', 'category_id' => $cat->id, 'color' => 'mint', 'is_pinned' => 1])
            ->assertRedirect()->assertSessionHas('success');
        $note = Note::firstOrFail();
        $this->assertTrue($note->is_pinned);

        // Read
        $this->get('/')->assertOk()->assertSee('Exam')->assertSee('Review');
        $this->get('/?search=exam')->assertSee('Exam');
        $this->get('/?search=zzz')->assertDontSee('note--mint', false);

        // Update
        $this->put("/notes/{$note->id}", ['title' => 'Final Exam', 'content' => 'x', 'category_id' => '', 'color' => 'rose'])->assertRedirect();
        $note->refresh();
        $this->assertSame('Final Exam', $note->title);
        $this->assertFalse($note->is_pinned);
        $this->assertNull($note->category_id);

        // Pin + archive
        $this->patch("/notes/{$note->id}/pin");
        $this->patch("/notes/{$note->id}/archive");
        $note->refresh();
        $this->assertTrue($note->is_pinned && $note->is_archived);
        $this->get('/')->assertDontSee('Final Exam');
        $this->get('/?view=archived')->assertSee('Final Exam');

        // Delete
        $this->delete("/notes/{$note->id}")->assertRedirect();
        $this->assertDatabaseCount('notes', 0);
    }

    public function test_validation_rejects_bad_input(): void
    {
        $this->post('/notes', ['title' => '', 'color' => 'neon'])
            ->assertSessionHasErrors(['title', 'color']);
    }

    public function test_category_crud_keeps_notes_when_deleted(): void
    {
        $this->post('/categories', ['name' => 'Work', 'icon' => '🧰'])->assertRedirect();
        $cat = Category::firstOrFail();

        $this->put("/categories/{$cat->id}", ['name' => 'Office', 'icon' => '💼']);
        $this->assertSame('Office', $cat->fresh()->name);

        $note = Note::create(['title' => 'Memo', 'color' => 'white', 'category_id' => $cat->id]);
        $this->delete("/categories/{$cat->id}")->assertRedirect('/');

        $this->assertDatabaseCount('categories', 0);
        $this->assertNull($note->fresh()->category_id);
    }
}
