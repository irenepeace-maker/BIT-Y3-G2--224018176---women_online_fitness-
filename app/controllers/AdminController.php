<?php
require_once __DIR__ . '/../models/Admin.php';

class AdminController {
    public function updateUserRole(): void {
        require_role('admin');
        verify_csrf();

        $userId = (int)($_POST['user_id'] ?? 0);
        $role = $_POST['role'] ?? '';
        if ($userId < 1 || !in_array($role, ['admin', 'trainer', 'member'], true)) {
            flash('Please select a valid user and role.', 'error');
            redirect('?page=admin_users');
        }

        $user = Admin::findUser($userId);
        if (!$user) {
            flash('User not found.', 'error');
            redirect('?page=admin_users');
        }
        if ($userId === (int)$_SESSION['user']['user_id'] && $role !== 'admin') {
            flash('You cannot remove your own admin access.', 'error');
            redirect('?page=admin_users');
        }
        if ($user['role'] === 'admin' && $role !== 'admin' && Admin::countAdmins() < 2) {
            flash('The system must keep at least one admin account.', 'error');
            redirect('?page=admin_users');
        }

        Admin::updateRole($userId, $role);
        flash('User role updated.');
        redirect('?page=admin_users');
    }
}
