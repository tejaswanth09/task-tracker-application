# Task Tracker (PHP + MySQL)

## Included features
- Registration, login and logout
- Password hashing with `password_hash()` and verification with `password_verify()`
- Add, view, edit, update and delete tasks
- Statuses: Pending, In Progress, Completed
- Search by task title and filter by status
- Server-side validation
- PDO prepared statements
- Output escaping with `htmlspecialchars`
- CSRF tokens on state-changing forms
- Task ownership enforced on the server

## Setup (XAMPP)
1. Copy the `task_tracker` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database.sql` (or open its SQL tab and run the contents).
5. Check `db.php`. The defaults are host `localhost`, database `task_tracker_db_complete`, user `root`, empty password. Change them if your MySQL setup differs.
6. Visit `http://localhost/task_tracker/register.php`.
7. Register a new account, then log in. There is no default test account.

## Test checklist
- Register with a valid email and password of at least 8 characters.
- Try registering the same email again.
- Log in with correct and incorrect credentials.
- Add a task with a title; try an empty title.
- Edit title, description and status.
- Search by title and filter each status.
- Delete a task and confirm the browser prompt.
- Log out and try opening `index.php` directly.
- Register a second user and verify that the first user's tasks are not visible or editable by the second user.

## Backup and restore
In phpMyAdmin, select `task_tracker_db_complete` > Export to save a SQL backup. To restore, create/select the database and import that SQL file.

## Notes
- This is a beginner-friendly local assignment implementation. Use HTTPS, secure cookie settings, rate limiting and stronger deployment configuration before public hosting.
- Do not submit real credentials. The local XAMPP defaults in `db.php` are development settings.
- AI assistance: ChatGPT was used to help review and update the starter code. Review the code and be prepared to explain the ownership checks, password hashing and CSRF protection.
