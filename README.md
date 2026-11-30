# Notara — Notes Management System

A Laravel 12 web application for creating, organizing, and finding notes, with categories, pinning, colors, search, and an archive. It has no login: everyone shares one workspace.

**Team:** Alpuerto · Pabellosa · Padolina

## Features
- **CRUD for notes:** create, view, edit, and delete (with a confirmation step)
- **Categories:** create, rename, change the emoji, and delete. Deleting a category keeps its notes as *Uncategorized*.
- **Pin** important notes. Pinned notes appear in their own section at the top.
- **8 note colors.** The editor takes on the selected color while you write.
- **Search** by title or content, and **filter** by category, color, pinned, or archived
- **Archive** old notes and restore them later
- **Sort** by last edited, newest, oldest, or title
- **Layouts:** board (masonry), grid, or list
- **Checklist syntax:** `- [ ] task`, `- [x] done`, `- bullet`, `# heading`
- **Keyboard shortcuts:** `N` new note, `/` search, `Ctrl+Enter` save, `Esc` close

## MVC structure
| Layer | Files |
|---|---|
| **Model** | `app/Models/Note.php`, `app/Models/Category.php` |
| **View** | `resources/views/notes/index.blade.php` (Dashboard), `notes/_modals.blade.php` (Add/Edit modal), `notes/_card.blade.php` |
| **Controller** | `app/Http/Controllers/NoteController.php`, `CategoryController.php` |
| Routes | `routes/web.php` |
| Database | `database/migrations/*_create_categories_table.php`, `*_create_notes_table.php` |
| Styles / JS | `public/css/notes.css`, `public/js/notes.js` |

## Database
- `categories` (id, name, icon, timestamps)
- `notes` (id, title, content, category_id → categories, color, is_pinned, is_archived, archived_at, timestamps)

A note belongs to one category. A category has many notes.

## Setup (XAMPP)
1. Start **MySQL** in the XAMPP Control Panel.
2. Create the database `notes_manager` in phpMyAdmin.
3. In this folder, run:
   ```bash
   composer install
   cp .env.example .env        # then check DB_PORT (3306 or 3307) matches your XAMPP
   php artisan key:generate
   php artisan migrate --seed  # creates tables and sample notes
   php artisan serve
   ```
4. Open http://127.0.0.1:8000

To reset the sample data, run `php artisan migrate:fresh --seed`.
To run the automated CRUD tests, run `php artisan test`.
