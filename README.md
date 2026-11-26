# Library Book Borrowing Log

A Laravel web app that a school librarian can use to manage books and record borrowing and returning.
It tracks available copies, who borrowed a book, due dates, and whether a book is returned or overdue.

**Group members:**
- Leajane Escobilla
- Krishanen Mongaya
- Jorel Laurente

## Features
- Books: list, add, edit, delete, and view details with borrowing history
- Borrow a book (copies decrease by 1) and return a book (copies increase by 1)
- Borrowing log with status labels (Borrowed / Overdue / Returned) and a status filter
- Overdue records highlighted in red
- Validation errors under each field and success/error flash messages

## Business rules
1. A book cannot be borrowed if `copies_available` is 0
2. The due date must be after today
3. ISBN must be unique
4. A book cannot be deleted if it still has unreturned borrowings
5. A borrowing that was already returned cannot be returned again

## Setup
Requirements: PHP, Composer.

```bash
git clone <your-repository-url>
cd <repository-folder>
composer install
cp .env.example .env
php artisan key:generate
```

**Database (SQLite, the simplest option):** make sure `.env` has `DB_CONNECTION=sqlite`, then create the file:

```bash
touch database/database.sqlite
```

**Database (MySQL, optional):** create a database named `library_log`, then set these in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_log
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Open with [http://127.0.0.1:8000](http://127.0.0.1:8000/books)

## Screenshots

### Books List
![Books List](screenshots/books.png)

### Add Book
![Add Book](screenshots/add-book.png)

### Book Details
![Book Details](screenshots/book-details.png)

### Borrow a Book
![Borrow a Book](screenshots/borrow.png)

### Borrowing Log
![Borrowing Log](screenshots/borrowing-log.png)
