<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ./login/');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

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

        .task-card:hover .task-actions {
            opacity: 1;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <h2 class="mb-4 text-center text-dark fw-bold">📋 Mening vazifalarim</h2>
        <div id="task-list" class="row g-3"></div>
    </div>

    <!-- Add Task Button -->
    <button class="btn btn-primary add-task-btn" data-bs-toggle="modal" data-bs-target="#addTaskModal">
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
                            <input type="text" class="form-control" id="taskTitle" name="title" required>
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
                            <input type="text" class="form-control" id="editTaskTitle" required>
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
                    <button type="button" class="btn btn-primary" onclick="updateTask()">Saqlash</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fetch and display tasks
        function loadTasks() {
            fetch("get_tasks.php")
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById("task-list");
                    container.innerHTML = "";
                    if (data.length === 0) {
                        container.innerHTML = "<div class='text-center text-muted'>Vazifalar mavjud emas 😊</div>";
                    } else {
                        data.forEach(task => {
                            const status = task.is_completed == 1
                                ? '<span class="badge bg-success">Bajarilgan</span>'
                                : '<span class="badge bg-warning text-dark">Jarayonda</span>';

                            const deadline = task.deadline
                                ? `<small class="text-muted">Muddati: ${task.deadline}</small><br>`
                                : "";

                            const card = `
                    <div class="col-md-6 col-lg-4">
                        <div class="card task-card shadow-sm border-${task.is_completed == 1 ? 'success' : 'warning'}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">${task.title}</h5>
                                    <div class="task-actions">
                                        <button class="btn btn-sm btn-outline-primary me-1" onclick="editTask(${task.id}, '${task.title}', '${task.description || ''}', '${task.deadline || ''}')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteTask(${task.id})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                ${deadline}
                                <p class="card-text mt-2">${task.description || 'Izoh yöq'}</p>
                                ${status}
                            </div>
                        </div>
                    </div>`;
                            container.innerHTML += card;
                        });
                    }
                });
        }

        // Add new task
        const form = document.getElementById('addTaskForm');
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(form);

            fetch("add_task.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById("addTaskModal")).hide();
                        form.reset();
                        loadTasks();
                    } else {
                        alert("❌ Xatolik yuz berdi!");
                    }
                })
                .catch(() => alert("❌ Tarmoq yoki server bilan muammo yuz berdi!"));
        });

        // Edit task
        function editTask(id, title, description, deadline) {
            document.getElementById("editTaskId").value = id;
            document.getElementById("editTaskTitle").value = title;
            document.getElementById("editTaskDescription").value = description;
            document.getElementById("editTaskDeadline").value = deadline;
            new bootstrap.Modal(document.getElementById("editTaskModal")).show();
        }

        // Update task
        function updateTask() {
            const id = document.getElementById("editTaskId").value;
            const title = document.getElementById("editTaskTitle").value;
            const description = document.getElementById("editTaskDescription").value;
            const deadline = document.getElementById("editTaskDeadline").value;

            fetch("update_task.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id, title, description, deadline })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById("editTaskModal")).hide();
                        loadTasks();
                    } else {
                        alert("Xatolik yuz berdi!");
                    }
                });
        }

        // Delete task
        function deleteTask(id) {
            if (confirm("Vazifani öçirişni xohlaysizmi?")) {
                const formData = new FormData();
                formData.append('id', id);

                fetch("delete_task.php", {
                    method: "POST",
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            loadTasks();
                        } else {
                            alert("Xatolik yuz berdi!");
                        }
                    })
                    .catch(() => alert("Tarmoq yoki server bilan muammo yuz berdi!"));
            }
        }

        // Load tasks on page load
        loadTasks();
    </script>
</body>

</html>