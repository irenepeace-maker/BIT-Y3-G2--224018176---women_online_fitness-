<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private function returnWithFormErrors(string $form, array $errors, array $values = []): void {
        $_SESSION['form_errors'][$form] = $errors;
        $_SESSION['form_values'][$form] = $values;
        redirect('?page=' . $form);
    }

    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();

        $name = trim($_POST['username'] ?? '');
        $emailInput = trim($_POST['email'] ?? '');
        $email = filter_var($emailInput, FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? 'member';
        $errors = [];

        if (strlen($name) < 2 || strlen($name) > 100) {
            $errors['username'] = 'Username must be between 2 and 100 characters.';
        }
        if (!$email) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($confirmPassword === '') {
            $errors['confirm_password'] = 'Please confirm your password.';
        } elseif ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }
        if (!in_array($role, ['trainer', 'member'], true)) {
            $errors['role'] = 'Please select a valid account type.';
        }
        $values = [
            'username' => $name,
            'email' => $emailInput,
            'role' => in_array($role, ['trainer', 'member'], true) ? $role : 'member'
        ];
        if ($errors) {
            $this->returnWithFormErrors('register', $errors, $values);
            return;
        }
        if (User::findByEmail($email)) {
            $this->returnWithFormErrors('register', ['email' => 'That email is already registered.'], $values);
            return;
        }

        User::create($name, $email, $password, $role);
        flash('Account created. You can now log in.');
        redirect('?page=login');
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();

        $emailInput = trim($_POST['login_email'] ?? '');
        $email = filter_var($emailInput, FILTER_VALIDATE_EMAIL);
        $password = $_POST['login_password'] ?? '';
        $errors = [];
        if (!$email) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($password === '') {
            $errors['password'] = 'Please enter your password.';
        }
        if ($errors) {
            $this->returnWithFormErrors('login', $errors);
            return;
        }

        $user = User::findByEmail($email);
        if (!$user || !User::verifyPassword($user, $password)) {
            $this->returnWithFormErrors('login', [
                'email' => 'Email or password is incorrect.',
                'password' => 'Email or password is incorrect.'
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => (int)$user['user_id'],
            'username' => $user['username'],
            'role' => $user['role']
        ];
        redirect($user['role'] === 'admin' ? '?page=admin_dashboard' : '?page=dashboard');
    }

    public function logout(): void {
        verify_csrf();
        $_SESSION = [];
        session_destroy();
        header('Location: ?page=login');
        exit;
    }
}
