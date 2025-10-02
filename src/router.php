<?php
declare(strict_types=1);

function route(string $method, string $path): string
{
    // Normalize path (strip trailing slash except for root)
    if ($path !== '/' && str_ends_with($path, '/')) {
        $path = rtrim($path, '/');
    }

    if ($method === 'GET' && $path === '/') {
        return view('home', [
            'title' => 'Coffee Shop',
            'coffees' => get_all_coffees(),
            'user' => current_user(),
        ]);
    }

    if ($method === 'GET' && $path === '/login') {
        if (current_user()) {
            header('Location: /');
            exit;
        }
        return view('login', ['title' => 'Login']);
    }
    if ($method === 'POST' && $path === '/login') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $ok = login($email, $password);
        if ($ok) {
            header('Location: /');
            exit;
        }
        return view('login', ['title' => 'Login', 'error' => 'Invalid credentials']);
    }

    if ($method === 'GET' && $path === '/register') {
        if (current_user()) {
            header('Location: /');
            exit;
        }
        return view('register', ['title' => 'Register']);
    }
    if ($method === 'POST' && $path === '/register') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';
        if ($password !== $confirm) {
            return view('register', ['title' => 'Register', 'error' => 'Passwords do not match']);
        }
        $ok = register($name, $email, $password);
        if ($ok) {
            header('Location: /login');
            exit;
        }
        return view('register', ['title' => 'Register', 'error' => 'Registration failed']);
    }

    if ($method === 'POST' && $path === '/logout') {
        logout();
        header('Location: /');
        exit;
    }

    http_response_code(404);
    return 'Not Found';
}


