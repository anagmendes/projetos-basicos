<?php
class UserModel {
    public static function getAll(): array {
        return $_SESSION['users'] ?? [];
    }

    public static function create(string $name, string $email): array {
        $user = [
            'id'    => uniqid(),
            'name'  => $name,
            'email' => $email,
        ];
        $_SESSION['users'][] = $user;
        return $user;
    }

    public static function delete(string $id): bool {
        foreach ($_SESSION['users'] as $key => $user) {
            if ($user['id'] === $id) {
                unset($_SESSION['users'][$key]);
                $_SESSION['users'] = array_values($_SESSION['users']);
                return true;
            }
        }
        return false;
    }
}