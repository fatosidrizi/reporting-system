<?php
namespace App\Controllers;
use App\Models\Role;

class RoleController
{
    public function index()
    {
        // Only admin can manage roles
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can manage roles";
            exit();
        }
        
        $role = new \App\Models\Role();
        $roles = $role->getAll();
        require '../src/views/role_list.php';
    }

    public function edit($id)
    {
        // Only admin can edit roles
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can edit roles";
            exit();
        }
        
        $role = new \App\Models\Role();
        $roleData = $role->find($id);
        
        if (!$roleData) {
            $_SESSION['error'] = "Role not found";
            header("Location: https://raportet.rks-gov.net/roles");
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roleName = trim($_POST['name'] ?? '');
            
            if (empty($roleName)) {
                $error = "Role name is required";
            } else {
                if ($role->update($id, $roleName)) {
                    $_SESSION['success'] = "Role updated successfully";
                    header("Location: https://raportet.rks-gov.net/roles");
                    exit();
                } else {
                    $error = "Failed to update role";
                }
            }
        }
        
        require '../src/views/role_edit.php';
    }

    public function create()
    {
        // Only admin can create roles
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can create roles";
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roleName = trim($_POST['name'] ?? '');
            
            if (empty($roleName)) {
                $error = "Role name is required";
            } else {
                $role = new \App\Models\Role();
                if ($role->create($roleName)) {
                    $_SESSION['success'] = "Role created successfully";
                    header("Location: https://raportet.rks-gov.net/roles");
                    exit();
                } else {
                    $error = "Failed to create role";
                }
            }
        }
        
        require '../src/views/role_create.php';
    }

    public function delete($id)
    {
        // Only admin can delete roles
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can delete roles";
            exit();
        }
        
        // Check if role is in use by any users
        $userModel = new \App\Models\User();
        $usersWithRole = $userModel->getAll(['role_id' => $id]);
        
        if (!empty($usersWithRole)) {
            $_SESSION['error'] = "Cannot delete role: It is currently assigned to " . count($usersWithRole) . " user(s)";
            header("Location: https://raportet.rks-gov.net/roles");
            exit();
        }
        
        $role = new \App\Models\Role();
        if ($role->delete($id)) {
            $_SESSION['success'] = "Role deleted successfully";
        } else {
            $_SESSION['error'] = "Failed to delete role";
        }
        
        header("Location: https://raportet.rks-gov.net/roles");
        exit();
    }
}
