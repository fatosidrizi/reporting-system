<?php
namespace App\Controllers;
use App\Models\User;
use App\Models\Role;

class UserController
{
    public function handleUserRequest($uri)
    {
        echo "User handler (placeholder)";
    }

    public function listUsers()
    {
        // Only admin can view users
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can view users";
            exit();
        }
        
        $user = new \App\Models\User();
        $users = $user->getAll();
        require '../src/views/user_list.php';
    }

    public function viewUser($id)
    {
        // Only admin can view users
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can view users";
            exit();
        }
        
        $user = new \App\Models\User();
        $userData = $user->find($id);
        require '../src/views/user_detail.php';
    }

    public function editUser($id)
    {
        // Only admin can edit users
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can edit users";
            exit();
        }
        
        $user = new \App\Models\User();
        $userData = $user->find($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle form submission
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'role_id' => $_POST['role_id'] ?? 1,
                'ministry_id' => !empty($_POST['ministry_id']) ? $_POST['ministry_id'] : null,
                'department_id' => !empty($_POST['department_id']) ? $_POST['department_id'] : null,
                'employee_id' => $_POST['employee_id'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'is_active' => $_POST['is_active'] ?? 1
            ];
            
            // Check if password change is requested
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            if (!empty($newPassword)) {
                // Validate password
                if (strlen($newPassword) < 6) {
                    $error = "Password must be at least 6 characters long";
                } elseif ($newPassword !== $confirmPassword) {
                    $error = "Passwords do not match";
                } else {
                    // Hash and include password in update
                    $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                }
            }
            
            if (!isset($error)) {
                if ($user->update($id, $data)) {
                    $_SESSION['success'] = "User updated successfully" . (!empty($newPassword) ? " with new password" : "");
                    header("Location: https://raportet.rks-gov.net/users/$id");
                    exit;
                } else {
                    $error = "Failed to update user";
                }
            }
        }
        
        require '../src/views/user_edit.php';
    }

    public function createUser($data = null)
    {
        // Only admin can create users
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can create users";
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle form submission for creating user
            $userData = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'role_id' => $_POST['role_id'] ?? 5,
                'ministry_id' => $_POST['ministry_id'] ?? 1,
                'department_id' => $_POST['department_id'] ?? null,
                'employee_id' => $_POST['employee_id'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'is_active' => 1
            ];
            
            $user = new \App\Models\User();
            if ($user->create($userData)) {
                $_SESSION['success'] = "User created successfully";
                header("Location: https://raportet.rks-gov.net/users");
                exit;
            } else {
                $error = "Failed to create user";
            }
        }
        
        // Show create form
        require '../src/views/user_create.php';
    }

    public function updateUser($id, $data)
    {
        // Validate and update user information
        $user = new \App\Models\User();
        return $user->update($id, $data);
    }

    public function deleteUser($id)
    {
        // Delete a user by ID
        $user = new \App\Models\User();
        return $user->delete($id);
    }

    public function getUser($id)
    {
        // Retrieve a specific user by ID
        $user = new \App\Models\User();
        return $user->find($id);
    }

    public function assignRole($userId, $roleId)
    {
        // Assign a role to a user
        $user = new \App\Models\User();
        return $user->assignRole($userId, $roleId);
    }

    public function removeRole($userId, $roleId)
    {
        // Remove a role from a user
        $user = new \App\Models\User();
        return $user->removeRole($userId, $roleId);
    }
}