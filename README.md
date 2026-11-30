<p align="center">
  <img src=".github/cover.jpg" alt="Notara Web: notes, neatly organized" width="100%">
</p>

# Notara Web

A notes web application for creating, organizing, and finding notes.

<p>
  <img src="https://img.shields.io/badge/Laravel_12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=111111" alt="JavaScript">
  <img src="https://img.shields.io/badge/CSS-1572B6?style=for-the-badge&logo=css&logoColor=white" alt="CSS">
</p>

## About

Notara Web is a notes app we made as a team.

Most of us keep notes in many places: in notebooks, on sticky notes, and in different apps on our phones. When we need something, it takes time to find it. We wanted one simple place where notes are easy to write, sort, and find again.

In Notara, you can write a note and give it a category, a color, and a pin. Pinned notes stay at the top, so the important ones are always easy to see. You can search by title or content, filter your notes, and move old ones to the archive instead of deleting them. You can also view your notes as a board, a grid, or a list, whichever you like best.

We built it with Laravel and MySQL using the MVC pattern, so each part of the app has a clear job. There is no login, so everyone who opens the app shares the same workspace. Checklists and keyboard shortcuts make it quicker to use every day.

**Team:** Alpuerto · Pabellosa · Padolina

## Features

- **Notes:** create, view, edit, and delete notes. The app asks for confirmation before deleting.
- **Categories:** add, rename, change the emoji, and delete categories. When a category is deleted, its notes become *Uncategorized*.
- **Pin:** keep important notes in their own section at the top.
- **Colors:** choose from 8 note colors. The editor shows the chosen color while you write.
- **Search and filter:** search by title or content, and filter by category, color, pinned, or archived.
- **Archive:** move old notes out of the way and restore them later.
- **Sort and layout:** sort by last edited, newest, oldest, or title, and view notes as a board, a grid, or a list.
- **Checklists:** type `- [ ] task`, `- [x] done`, `- bullet`, or `# heading` inside a note.
- **Shortcuts:** `N` for a new note, `/` to search, `Ctrl+Enter` to save, and `Esc` to close.

## Tech Stack

| Part | Tools |
|---|---|
| Framework | Laravel 12 (PHP), MVC pattern |
| Database | MySQL |
| Pages | Blade templates, CSS, JavaScript |

## Getting Started

### Requirements

- PHP 8.2 or newer and Composer
- MySQL (for example, through XAMPP)

### Setup

1. Start **MySQL** in the XAMPP Control Panel.
2. Create a database named `notes_manager` in phpMyAdmin.
3. Run these commands in the project folder:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   Check that `DB_PORT` in `.env` matches your XAMPP MySQL port (3306 or 3307).
4. Open http://127.0.0.1:8000 in your browser.

To reset the sample notes, run `php artisan migrate:fresh --seed`. To run the tests, run `php artisan test`.

## Project Structure

| Layer | Files |
|---|---|
| Model | `app/Models/Note.php`, `app/Models/Category.php` |
| View | `resources/views/notes/index.blade.php`, `_modals.blade.php`, `_card.blade.php` |
| Controller | `app/Http/Controllers/NoteController.php`, `CategoryController.php` |
| Routes | `routes/web.php` |
| Database | `database/migrations/` (categories and notes tables) |
| Styles and scripts | `public/css/notes.css`, `public/js/notes.js` |

## Database

- `categories`: id, name, icon, timestamps
- `notes`: id, title, content, category_id, color, is_pinned, is_archived, archived_at, timestamps

Each note belongs to one category, and a category can have many notes.
