<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: ../');
    exit;
}

require_once "../config.php";
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    header('Content-Type: application/json');

    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty(trim($username)) || empty(trim($password))) {
        echo json_encode([
            'success' => false,
            'title' => '⚠️ Diqqat!',
            'message' => "Iltimos, login va parol maydonlarini töldiring!"
        ]);
        exit;
    }

    $user = $db->select('users', '*', 'username = ?', [$username], 's');

    if ($user && isset($user[0])) {
        $id = $user[0]['id'];
        $name = $user[0]['name'];
        $hashedPassword = $user[0]['password'];

        if (password_verify($password, $hashedPassword)) {
            session_regenerate_id(true);
        $_SESSION['loggedin'] = true;
            $_SESSION['user'] = [
                'id' => $id,
                'name' => $name,
                'username' => $username
            ];

            echo json_encode([
                'success' => true,
                'title' => '✅ Muvaffaqiyat!',
                'message' => 'Tizimga kirdingiz!',
            ]);
            exit;
        } else {
            echo json_encode([
                'success' => false,
                'title' => '❌ Xato parol!',
                'message' => 'Notöğri parol, qayta urinib köring.'
            ]);
            exit;
        }
    } else {
        echo json_encode([
            'success' => false,
            'title' => '❌ Foydalanuvçi topilmadi!',
            'message' => "Bunday foydalanuvçi topilmadi."
        ]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login · PHP Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">Login</h2>
                        <form id="loginForm" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" id="username"
                                    placeholder="Enter username" />
                            </div>
                            <div class="mb-3 position-relative">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" id="password" class="form-control" name="password"
                                        placeholder="Enter password" />
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <p class="text-center mt-3">Don't have an account? <a href="../signup/">Sign Up</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const button = input.nextElementSibling;
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        Swal.fire({
                            icon: 'success',
                            title: result.title,
                            text: result.message,
                            confirmButtonText: 'OK',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.href = '../';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: result.title,
                            text: result.message
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: '❌ Tarmoq xatosi',
                        text: 'Server bilan boğlanişda muammo yuz berdi.'
                    });
                    console.error('Fetch error:', error);
                });
        });
    </script>
</body>

</html>