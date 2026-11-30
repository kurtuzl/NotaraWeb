<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Note;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    /** Sample data so the dashboard looks alive during the demo. */
    public function run(): void
    {
        $cat = collect([
            ['name' => 'Personal', 'icon' => '🌤️'],
            ['name' => 'School',   'icon' => '📚'],
            ['name' => 'Work',     'icon' => '🧰'],
            ['name' => 'Travel',   'icon' => '🌏'],
            ['name' => 'Ideas',    'icon' => '💡'],
        ])->mapWithKeys(fn ($c) => [$c['name'] => Category::create($c)->id]);

        $notes = [
            [
                'title' => 'Capstone To-Do', 'category' => 'School', 'color' => 'rose', 'pinned' => true,
                'content' => "# This week\n- [x] Finalize ERD\n- [x] Set up Laravel project\n- [ ] Finish CRUD for notes\n- [ ] Record presentation video\n\n# Next week\n- [ ] Prepare PowerPoint\n- [ ] Q&A rehearsal",
            ],
            [
                'title' => 'Workout routine', 'category' => 'Personal', 'color' => 'white', 'pinned' => false,
                'content' => "# Monday\n- [ ] Yoga\n\n# Tuesday\n- [ ] Pilates\n- [ ] Walk home from school\n\n# Wednesday\n- [ ] Yoga",
            ],
            [
                'title' => 'Weekend Trip to Baguio', 'category' => 'Travel', 'color' => 'lemon', 'pinned' => true,
                'content' => "Hey everyone,\nSo excited for our Baguio adventure! Here's our rough plan for the weekend.\n\n# Friday Night (Arrival!)\nWe'll probably arrive late, so once we've dropped our bags at the transient house, let's grab dinner at Session Road.\n\n# Saturday\nStart the day at Burnham Park, then Mines View and the Strawberry Farm in La Trinidad.",
            ],
            [
                'title' => 'Museums to visit', 'category' => 'Travel', 'color' => 'sky', 'pinned' => false,
                'content' => "- National Museum of Fine Arts — Manila\n- Ayala Museum — Makati\n- Pinto Art Museum — Antipolo\n- BenCab Museum — Baguio",
            ],
            [
                'title' => 'Lecture Notes: Web Dev', 'category' => 'School', 'color' => 'mint', 'pinned' => false,
                'content' => "01. MVC Architecture\n02. Eloquent ORM\n03. Blade Templates\n04. Routing & Controllers\n\n# Tasks\n- [ ] Watch first 3 lessons\n- [ ] Practice migrations",
            ],
            [
                'title' => '16 November, 2026', 'category' => 'Personal', 'color' => 'indigo', 'pinned' => false,
                'content' => "This morning I sat by the window, watching the soft amber light creep across the room. There's something sacred about these early hours — before the jeepneys start honking, before my phone buzzes, before I remember all the ways I need to be productive.",
            ],
            [
                'title' => 'Reading list', 'category' => 'Personal', 'color' => 'lavender', 'pinned' => false,
                'content' => "- [x] Atomic Habits — James Clear\n- [ ] Noli Me Tangere — José Rizal\n- [ ] Deep Work — Cal Newport\n- [ ] Clean Code — Robert C. Martin",
            ],
            [
                'title' => 'Kitchen renovation', 'category' => 'Ideas', 'color' => 'peach', 'pinned' => false,
                'content' => "Paint swatches: warm sand, oat milk, eggshell.\n\n- Open shelves instead of upper cabinets\n- Warm LED strip under the counter\n- Wooden chopping board wall",
            ],
            [
                'title' => 'Client meeting notes', 'category' => 'Work', 'color' => 'white', 'pinned' => false,
                'content' => "Client wants a simpler dashboard.\n- Fewer clicks to add a record\n- Colors to group items\n- Search on top\n\nFollow up on Monday.",
            ],
            [
                'title' => 'App ideas', 'category' => 'Ideas', 'color' => 'mint', 'pinned' => false,
                'content' => "- Barangay event board\n- Jeepney route finder\n- Shared grocery list for dorms",
            ],
            [
                'title' => 'Grocery list', 'category' => null, 'color' => 'lemon', 'pinned' => false,
                'content' => "- [ ] Rice\n- [ ] Eggs\n- [x] Coffee\n- [ ] Pandesal",
            ],
            [
                'title' => 'Old semester schedule', 'category' => 'School', 'color' => 'sky', 'pinned' => false, 'archived' => true,
                'content' => "MWF 8:00 — Data Structures\nTTh 10:30 — Discrete Math\nSat 1:00 — PE",
            ],
        ];

        foreach ($notes as $i => $n) {
            $archived = $n['archived'] ?? false;
            $time = now()->subHours($i * 7);

            $note = new Note([
                'title'       => $n['title'],
                'content'     => $n['content'],
                'category_id' => $n['category'] ? $cat[$n['category']] : null,
                'color'       => $n['color'],
                'is_pinned'   => $n['pinned'],
                'is_archived' => $archived,
                'archived_at' => $archived ? $time : null,
            ]);
            $note->created_at = $time;
            $note->updated_at = $time;
            $note->save();
        }
    }
}
