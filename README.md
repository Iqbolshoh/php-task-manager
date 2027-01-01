# 📋 PHP Task Manager

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![SweetAlert2](https://img.shields.io/badge/alerts-SweetAlert2-orange?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> ✅ A small personal to-do app in plain PHP and MySQL. Sign up, log in and keep your own list of tasks with a title, a note and a deadline. Every user sees only their own tasks.

The pages are plain PHP files with Bootstrap 5. The task board loads and saves tasks with `fetch()` calls to small JSON endpoints (`get_tasks.php`, `add_task.php`, `delete_task.php`), and the login and sign-up forms answer with SweetAlert2 dialogs. The interface text is in Uzbek.

![Task board](./screenshots/desktop-12-task-added.webp)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🔌 Endpoints](#-endpoints)
- [🗄 Database](#-database)
- [⚠️ Known Issues](#️-known-issues)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🔐 **Accounts** — sign up with full name, username and password; passwords are stored with `password_hash()` and checked with `password_verify()`.
- 🚪 **Sessions** — every task page and endpoint checks the session and sends guests to the login page; logout clears the session.
- 🧾 **Clear form feedback** — empty fields, wrong password, unknown user, mismatched passwords and a taken username each get their own dialog.
- 📋 **Personal task board** — tasks appear as cards with a deadline, a note and an "in progress" / "done" badge; only the signed-in user's rows are read.
- ➕ **Add tasks** — a floating **+** button opens a modal with title, note and date; the board reloads without a page refresh.
- 🗑 **Delete tasks** — after a confirm prompt; the delete query is scoped to the current user, so nobody can delete someone else's task by id.
- 🛡 **Prepared statements** — all queries go through one small `Database` class built on `mysqli` prepared statements.
- 📱 **Responsive** — Bootstrap grid: three columns on desktop, one on phones.

## 📸 Screenshots

### 🖥 Desktop

| Login | Empty fields |
| :---: | :---: |
| ![Login](./screenshots/desktop-01-login.webp) | ![Empty fields](./screenshots/desktop-02-login-empty-error.webp) |
| **Wrong password** | **Sign up** |
| ![Wrong password](./screenshots/desktop-03-login-wrong-password.webp) | ![Sign up](./screenshots/desktop-04-signup.webp) |
| **Passwords do not match** | **Username taken** |
| ![Passwords do not match](./screenshots/desktop-05-signup-password-mismatch.webp) | ![Username taken](./screenshots/desktop-06-signup-username-taken.webp) |
| **Signed up** | **New account, no tasks yet** |
| ![Signed up](./screenshots/desktop-07-signup-success.webp) | ![Empty board](./screenshots/desktop-08-empty-task-list.webp) |
| **Task board** | **Add a task** |
| ![Task board](./screenshots/desktop-10-task-list.webp) | ![Add task](./screenshots/desktop-11-add-task-modal.webp) |
| **Task added** | **Edit dialog** |
| ![Task added](./screenshots/desktop-12-task-added.webp) | ![Edit dialog](./screenshots/desktop-13-edit-task-modal.webp) |

### 📱 Mobile

| Login | Sign up | Passwords do not match |
| :---: | :---: | :---: |
| ![Login](./screenshots/mobile-01-login.webp) | ![Sign up](./screenshots/mobile-04-signup.webp) | ![Mismatch](./screenshots/mobile-05-signup-password-mismatch.webp) |
| **Task board** | **Add a task** | **Edit dialog** |
| ![Task board](./screenshots/mobile-10-task-list.webp) | ![Add task](./screenshots/mobile-11-add-task-modal.webp) | ![Edit dialog](./screenshots/mobile-13-edit-task-modal.webp) |

## 🧭 How to Use

1. 📝 Open `/signup/`, enter your full name, a username and the password twice.
2. 🔑 Or log in at `/login/` with an existing account.
3. ➕ On the board, press the blue **+** button, fill in the title, note and deadline, then **Saqlash**.
4. 🗑 Hover a card to show its buttons and press the bin icon to delete the task.
5. 🚪 Open `/logout/` to end the session.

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
| `get_tasks.php` | GET | JSON list of the current user's tasks |
| `add_task.php` | POST | Creates a task from `title`, `description`, `deadline` |
| `delete_task.php` | POST | Deletes task `id` if it belongs to the current user |

## 🗄 Database

`database.sql` creates two tables:

- **users** — `id`, `name`, `username` (unique), `password` (hash), timestamps.
- **tasks** — `id`, `user_id` → `users.id` (`ON DELETE CASCADE`), `title`, `description`, `deadline`, `is_completed`, timestamps.

It also inserts four sample users and seven sample tasks.

## ⚠️ Known Issues

Found while taking the screenshots above:

- ✏️ The edit dialog opens, but **Saqlash** calls `update_task.php`, which does not exist, so changes are never saved. The deadline field also opens empty.
- ☑️ Tasks cannot be marked as done from the UI, so every badge stays "Jarayonda".
- 📱 The edit and delete buttons appear only on mouse hover, so they are hidden on touch screens.

## 🗂 Structure

```
php-task-manager/
├── index.php          # task board (cards, add/edit modals, fetch calls)
├── config.php         # DB constants + Database class (mysqli prepared statements)
├── get_tasks.php      # JSON: current user's tasks
├── add_task.php       # JSON: create a task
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

Good first ideas: task filters (all / open / done), sorting by deadline, a search box.

## 📄 License

Released under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. Let's connect!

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
