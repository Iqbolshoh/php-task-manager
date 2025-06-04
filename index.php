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
    <title>My Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <h2 class="mb-4 text-center">📋 Mening vazifalarim</h2>
        <div id="task-list" class="row g-3"></div>
    </div>

    <script>
        fetch("get_tasks.php")
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById("task-list");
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
                <div class="card shadow-sm border-${task.is_completed == 1 ? 'success' : 'warning'}">
                  <div class="card-body">
                    <h5 class="card-title">${task.title}</h5>
                    ${deadline}
                    <p class="card-text">${task.description || 'Izoh yo‘q'}</p>
                    ${status}
                  </div>
                </div>
              </div>`;
                        container.innerHTML += card;
                    });
                }
            });
    </script>

</body>

</html>