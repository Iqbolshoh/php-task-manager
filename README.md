# 📋 PHP Task Manager

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![SweetAlert2](https://img.shields.io/badge/alerts-SweetAlert2-orange?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> ✅ A small personal to-do app in plain PHP and MySQL. Sign up, log in and keep your own list of tasks with a title, a note and a deadline. Every user sees only their own tasks.

The pages are plain PHP files with Bootstrap 5. The task board loads and saves tasks with `fetch()` calls to small JSON endpoints (`get_tasks.php`, `add_task.php`, `update_task.php`, `toggle_task.php`, `delete_task.php`), and the login and sign-up forms answer with SweetAlert2 dialogs. The interface text is in Uzbek.

![Task board](./screenshots/desktop-15-task-done.webp)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🔌 Endpoints](#-endpoints)
- [🗄 Database](#-database)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🔐 **Accounts** — sign up with full name, username and password; passwords are stored with `password_hash()` and checked with `password_verify()`.
- 🚪 **Sessions** — pages send guests to the login page, JSON endpoints answer `401`; the session id is renewed on login and the cookie is `HttpOnly` + `SameSite=Lax`. A **Çiqiş** button logs you out.
- 🧾 **Clear form feedback** — empty fields, wrong password, unknown user, mismatched passwords, a taken or invalid username (3–50 of `a–z 0–9 _`) and a short password (under 6) each get their own dialog.
- 📋 **Personal task board** — cards with deadline, note and an "in progress" / "done" badge; open tasks first, nearest deadline first.
- ➕ **Add tasks** — a floating **+** button opens a modal; only the title is required, the note and date are optional.
- ✏️ **Edit tasks** — the edit modal opens with the current title, note and date filled in and saves through `update_task.php`.
- ☑️ **Mark as done** — one click toggles a task between "Jarayonda" and "Bajarilgan"; done tasks are struck through and move to the end.
- 🗑 **Delete tasks** — after a confirm prompt.
- 🛡 **Safe by default** — `mysqli` prepared statements, every update/toggle/delete is scoped to the signed-in user, task text is drawn with `textContent` (no HTML injection), server-side validation with `422` answers.
- 📱 **Responsive** — three columns on desktop, one on phones; card buttons stay visible on touch screens.

## 📸 Screenshots

### 🖥 Desktop

| Login | Empty fields |
| :---: | :---: |
| ![Login](./screenshots/desktop-01-login.webp) | ![Empty fields](./screenshots/desktop-02-login-empty-error.webp) |
| **Wrong password** | **Sign up** |
| ![Wrong password](./screenshots/desktop-03-login-wrong-password.webp) | ![Sign up](./screenshots/desktop-04-signup.webp) |
| **Passwords do not match** | **Username taken** |
| ![Passwords do not match](./screenshots/desktop-05-signup-password-mismatch.webp) | ![Username taken](./screenshots/desktop-06-signup-username-taken.webp) |
| **Invalid username** | **Signed up** |
| ![Invalid username](./screenshots/desktop-07-signup-invalid-username.webp) | ![Signed up](./screenshots/desktop-08-signup-success.webp) |
| **New account, no tasks yet** | **Task board** |
| ![Empty board](./screenshots/desktop-09-empty-task-list.webp) | ![Task board](./screenshots/desktop-10-task-list.webp) |
| **Add a task** | **Task added** |
| ![Add task](./screenshots/desktop-11-add-task-modal.webp) | ![Task added](./screenshots/desktop-12-task-added.webp) |
| **Edit a task** | **Task edited** |
| ![Edit task](./screenshots/desktop-13-edit-task-modal.webp) | ![Task edited](./screenshots/desktop-14-task-edited.webp) |
| **Marked as done** | |
| ![Marked as done](./screenshots/desktop-15-task-done.webp) | |

### 📱 Mobile

| Login | Sign up | Passwords do not match | Invalid username |
| :---: | :---: | :---: | :---: |
| ![Login](./screenshots/mobile-01-login.webp) | ![Sign up](./screenshots/mobile-04-signup.webp) | ![Mismatch](./screenshots/mobile-05-signup-password-mismatch.webp) | ![Invalid username](./screenshots/mobile-07-signup-invalid-username.webp) |
| **Task board** | **Edit a task** | **Marked as done** | |
| ![Task board](./screenshots/mobile-10-task-list.webp) | ![Edit task](./screenshots/mobile-13-edit-task-modal.webp) | ![Done](./screenshots/mobile-15-task-done.webp) | |

## 🧭 How to Use

1. 📝 Open `/signup/`, enter your full name, a username and the password twice.
2. 🔑 Or log in at `/login/` with an existing account.
3. ➕ On the board, press the blue **+** button, enter a title (note and deadline are optional), then **Saqlash**.
4. ☑️ Use the card buttons: ✔ marks the task as done (↺ reopens it), ✏️ edits it, 🗑 deletes it. On a computer the buttons appear when you hover a card.
5. 🚪 Press **Çiqiş** in the top-right corner to log out.

## 🚀 Getting Started

**Requirements:** PHP 8.0+ with the `mysqli` extension, MySQL 5.7+ or MariaDB.

```bash
git clone https://github.com/Iqbolshoh/php-task-manager.git
cd php-task-manager

# creates task_manager_db with the users and tasks tables and sample rows
mysql -u root -p < database.sql

# adjust DB_SERVER / DB_USERNAME / DB_PASSWORD / DB_NAME if needed
nano config.php

php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000/> — you will be sent to the login page. Create your own account on the sign-up page.

## 🔌 Endpoints

| File | Method | What it does |
| --- | --- | --- |
| `login/` | GET / POST | Login form; POST checks the username and password and answers with JSON |
| `signup/` | GET / POST | Sign-up form; POST validates, creates the user and logs them in |
| `logout/` | GET | Destroys the session and redirects to the login page |
| `get_tasks.php` | GET | `{success, tasks}` — the current user's tasks, open first, then by deadline |
| `add_task.php` | POST | Creates a task from `title` (required), `description`, `deadline` (`YYYY-MM-DD`) |
| `update_task.php` | POST | Updates `title`, `description`, `deadline` of task `id` |
| `toggle_task.php` | POST | Flips `is_completed` of task `id` |
| `delete_task.php` | POST | Deletes task `id` |

The task endpoints accept form data or a JSON body, answer JSON, and only touch the signed-in user's tasks: `401` for guests, `405` for a wrong method, `404` for a task that is not yours, `422` for invalid input.

## 🗄 Database

`database.sql` creates two tables:

- **users** — `id`, `name`, `username` (unique), `password` (hash), timestamps.
- **tasks** — `id`, `user_id` → `users.id` (`ON DELETE CASCADE`), `title`, `description`, `deadline`, `is_completed`, timestamps.

It also inserts four sample users and seven sample tasks.

## 🗂 Structure

```
php-task-manager/
├── index.php          # task board (cards, add/edit modals, fetch calls)
├── config.php         # DB constants + Database class (mysqli prepared statements)
├── api.php            # shared helpers for the JSON endpoints (session, auth, validation)
├── get_tasks.php      # JSON: current user's tasks
├── add_task.php       # JSON: create a task
├── update_task.php    # JSON: edit a task
├── toggle_task.php    # JSON: mark done / reopen
├── delete_task.php    # JSON: delete a task
├── login/index.php    # login form + JSON handler
├── signup/index.php   # sign-up form + JSON handler
├── logout/index.php   # ends the session
├── database.sql       # schema + sample data
└── screenshots/       # README images
```

## 🛠 Tech Stack

- 🐘 **PHP** (no framework) with `mysqli` and native sessions
- 🐬 **MySQL / MariaDB**
- 🎨 **Bootstrap 5.3** and **Font Awesome 6** from CDN
- 💬 **SweetAlert2** for login and sign-up dialogs
- ⚡ Vanilla JavaScript `fetch()` for the task board

## 🤝 Contributing

Ideas and pull requests are welcome:

1. 🍴 Fork the repository and create a branch: `git checkout -b feature/my-idea`
2. 💾 Commit your changes: `git commit -m "feat: add my idea"`
3. 🚀 Push the branch and open a pull request

Good first ideas: task filters (all / open / done), a search box, overdue highlighting.

## 📄 License

Released under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
