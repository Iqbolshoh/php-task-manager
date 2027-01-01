<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ./login/');
    exit;
}

$userName = htmlspecialchars($_SESSION['user']['name'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks · PHP Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .task-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .task-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .add-task-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .task-actions {
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .task-card:hover .task-actions,
        .task-card:focus-within .task-actions {
            opacity: 1;
        }

        /* Touch screens have no hover: keep the buttons visible. */
        @media (hover: none) {
            .task-actions {
                opacity: 1;
            }
        }

        .task-card.is-done .card-title {
            text-decoration: line-through;
            color: #6c757d;
        }

        .task-card .card-title,
        .task-card .card-text {
            white-space: pre-line;
            word-break: break-word;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
            <span class="text-muted small"><i class="fas fa-user me-1"></i><?= $userName ?></span>
            <a href="./logout/" class="btn btn-sm btn-outline-secondary"><i class="fas fa-right-from-bracket me-1"></i>Çiqiş</a>
        </div>
        <h2 class="mb-4 text-center text-dark fw-bold">📋 Mening vazifalarim</h2>
        <div id="task-list" class="row g-3"></div>
    </div>

    <!-- Add Task Button -->
    <button class="btn btn-primary add-task-btn" data-bs-toggle="modal" data-bs-target="#addTaskModal" aria-label="Yangi vazifa">
        <i class="fas fa-plus"></i>
    </button>

    <!-- Add Task Modal -->
    <div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTaskModalLabel">Yangi vazifa qöşiş</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addTaskForm">
                        <div class="mb-3">
                            <label for="taskTitle" class="form-label">Vazifa nomi</label>
                            <input type="text" class="form-control" id="taskTitle" name="title" maxlength="255" required>
                        </div>
                        <div class="mb-3">
                            <label for="taskDescription" class="form-label">Izoh</label>
                            <textarea class="form-control" id="taskDescription" name="description" rows="4"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="taskDeadline" class="form-label">Muddati</label>
                            <input type="date" class="form-control" id="taskDeadline" name="deadline">
                        </div>
                        <div class="modal-footer">
                            <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Yopish</button>
                            <button type="submit" class="btn btn-primary">Saqlash</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTaskModalLabel">Vazifani tahrirlash</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editTaskForm">
                        <input type="hidden" id="editTaskId">
                        <div class="mb-3">
                            <label for="editTaskTitle" class="form-label">Vazifa nomi</label>
                            <input type="text" class="form-control" id="editTaskTitle" maxlength="255" required>
                        </div>
                        <div class="mb-3">
                            <label for="editTaskDescription" class="form-label">Izoh</label>
                            <textarea class="form-control" id="editTaskDescription" rows="4"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editTaskDeadline" class="form-label">Muddati</label>
                            <input type="date" class="form-control" id="editTaskDeadline">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Yopish</button>
                    <button type="submit" form="editTaskForm" class="btn btn-primary">Saqlash</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const taskList = document.getElementById("task-list");
        const addForm = document.getElementById("addTaskForm");
        const editForm = document.getElementById("editTaskForm");
        const addModal = bootstrap.Modal.getOrCreateInstance(document.getElementById("addTaskModal"));
        const editModal = bootstrap.Modal.getOrCreateInstance(document.getElementById("editTaskModal"));
        const NETWORK_ERROR = "❌ Tarmoq yoki server bilan muammo yuz berdi!";

        // POST/GET helper: parses JSON, sends guests to the login page.
        async function api(url, body) {
            const options = body ? {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(body)
            } : {};
            const res = await fetch(url, options);
            if (res.status === 401) {
                window.location.href = "./login/";
                throw new Error("unauthorized");
            }
            let data;
            try {
                data = await res.json();
            } catch (e) {
                throw new Error(NETWORK_ERROR);
            }
            if (!res.ok || !data.success) {
                throw new Error(data.message || "❌ Xatolik yuz berdi!");
            }
            return data;
        }

        function showError(error) {
            if (error.message !== "unauthorized") {
                alert(error.message || NETWORK_ERROR);
            }
        }

        // "2025-06-10 18:00:00" -> "10.06.2025 18:00" (time hidden when it is midnight)
        function formatDeadline(value) {
            const [date, time = ""] = value.split(" ");
            const [y, m, d] = date.split("-");
            const hm = time.slice(0, 5);
            return `${d}.${m}.${y}` + (hm && hm !== "00:00" ? ` ${hm}` : "");
        }

        function el(tag, className, text) {
            const node = document.createElement(tag);
            if (className) node.className = className;
            if (text !== undefined) node.textContent = text;
            return node;
        }

        function iconButton(className, icon, label, onClick) {
            const button = el("button", `btn btn-sm ${className}`);
            button.type = "button";
            button.title = label;
            button.setAttribute("aria-label", label);
            button.appendChild(el("i", `fas ${icon}`));
            button.addEventListener("click", onClick);
            return button;
        }

        // Builds one card with textContent only, so task text is never parsed as HTML.
        function renderTask(task) {
            const done = Number(task.is_completed) === 1;
            const col = el("div", "col-md-6 col-lg-4");
            const card = el("div", `card task-card shadow-sm h-100 border-${done ? "success" : "warning"}${done ? " is-done" : ""}`);
            const body = el("div", "card-body");

            const head = el("div", "d-flex justify-content-between align-items-start gap-2");
            head.appendChild(el("h5", "card-title mb-0", task.title));
            const actions = el("div", "task-actions d-flex gap-1 flex-shrink-0");
            actions.appendChild(iconButton(done ? "btn-outline-secondary" : "btn-outline-success",
                done ? "fa-rotate-left" : "fa-check",
                done ? "Qayta oçiş" : "Bajarildi deb belgilaş",
                () => toggleTask(task.id)));
            actions.appendChild(iconButton("btn-outline-primary", "fa-edit", "Tahrirlaş", () => editTask(task)));
            actions.appendChild(iconButton("btn-outline-danger", "fa-trash", "Öçiriş", () => deleteTask(task.id)));
            head.appendChild(actions);
            body.appendChild(head);

            if (task.deadline) {
                body.appendChild(el("small", "text-muted d-block mt-1", `Muddati: ${formatDeadline(task.deadline)}`));
            }
            body.appendChild(el("p", "card-text mt-2", task.description || "Izoh yöq"));
            body.appendChild(done
                ? el("span", "badge bg-success", "Bajarilgan")
                : el("span", "badge bg-warning text-dark", "Jarayonda"));

            card.appendChild(body);
            col.appendChild(card);
            return col;
        }

        async function loadTasks() {
            try {
                const { tasks } = await api("get_tasks.php");
                taskList.replaceChildren();
                if (tasks.length === 0) {
                    taskList.appendChild(el("div", "text-center text-muted", "Vazifalar mavjud emas 😊"));
                    return;
                }
                tasks.forEach(task => taskList.appendChild(renderTask(task)));
            } catch (error) {
                taskList.replaceChildren(el("div", "text-center text-danger", error.message === "unauthorized" ? "" : "Vazifalarni yuklab bölmadi."));
            }
        }

        addForm.addEventListener("submit", async e => {
            e.preventDefault();
            try {
                await api("add_task.php", Object.fromEntries(new FormData(addForm)));
                addModal.hide();
                addForm.reset();
                loadTasks();
            } catch (error) {
                showError(error);
            }
        });

        function editTask(task) {
            document.getElementById("editTaskId").value = task.id;
            document.getElementById("editTaskTitle").value = task.title;
            document.getElementById("editTaskDescription").value = task.description || "";
            // <input type="date"> only accepts YYYY-MM-DD
            document.getElementById("editTaskDeadline").value = (task.deadline || "").slice(0, 10);
            editModal.show();
        }

        editForm.addEventListener("submit", async e => {
            e.preventDefault();
            try {
                await api("update_task.php", {
                    id: document.getElementById("editTaskId").value,
                    title: document.getElementById("editTaskTitle").value,
                    description: document.getElementById("editTaskDescription").value,
                    deadline: document.getElementById("editTaskDeadline").value
                });
                editModal.hide();
                loadTasks();
            } catch (error) {
                showError(error);
            }
        });

        async function toggleTask(id) {
            try {
                await api("toggle_task.php", { id });
                loadTasks();
            } catch (error) {
                showError(error);
            }
        }

        async function deleteTask(id) {
            if (!confirm("Vazifani öçirişni xohlaysizmi?")) return;
            try {
                await api("delete_task.php", { id });
                loadTasks();
            } catch (error) {
                showError(error);
            }
        }

        loadTasks();
    </script>
</body>

</html>