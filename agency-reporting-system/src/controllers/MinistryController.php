<?php
namespace App\Controllers;

class MinistryController
{
    private $ministryModel;
    
    public function __construct()
    {
        $this->ministryModel = new \App\Models\Ministry();
    }

    public function index()
    {
        // Only admin can view ministries
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can manage institutions";
            exit();
        }

        require '../src/views/ministry_list.php';
    }

    public function create()
    {
        // Only admin can create ministries
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can create institutions";
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'code' => trim($_POST['code'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'website' => trim($_POST['website'] ?? '')
            ];

            // Validation
            if (empty($data['name'])) {
                $error = "Institution name is required";
            } elseif (empty($data['code'])) {
                $error = "Institution code is required";
            } elseif (strlen($data['code']) < 2) {
                $error = "Institution code must be at least 2 characters long";
            } else {
                // Check if code already exists
                if ($this->ministryModel->findByCode($data['code'])) {
                    $error = "Institution code already exists";
                } else {
                    if ($this->ministryModel->create($data)) {
                        $_SESSION['success'] = "Institution created successfully";
                        header("Location: https://raportet.rks-gov.net/ministries");
                        exit;
                    } else {
                        $error = "Failed to create institution";
                    }
                }
            }
        }

        require '../src/views/ministry_create.php';
    }

    public function view($id)
    {
        // Only admin can view ministry details
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can view institution details";
            exit();
        }

        $ministry = $this->ministryModel->find($id);
        if (!$ministry) {
            $_SESSION['error'] = "Institution not found";
            header("Location: https://raportet.rks-gov.net/ministries");
            exit;
        }

        require '../src/views/ministry_detail.php';
    }

    public function edit($id)
    {
        // Only admin can edit ministries
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can edit institutions";
            exit();
        }

        $ministry = $this->ministryModel->find($id);
        if (!$ministry) {
            $_SESSION['error'] = "Institution not found";
            header("Location: https://raportet.rks-gov.net/ministries");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'code' => trim($_POST['code'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'website' => trim($_POST['website'] ?? '')
            ];

            // Validation
            if (empty($data['name'])) {
                $error = "Institution name is required";
            } elseif (empty($data['code'])) {
                $error = "Institution code is required";
            } elseif (strlen($data['code']) < 2) {
                $error = "Institution code must be at least 2 characters long";
            } else {
                // Check if code already exists (excluding current ministry)
                $existingMinistry = $this->ministryModel->findByCode($data['code']);
                if ($existingMinistry && $existingMinistry['id'] != $id) {
                    $error = "Institution code already exists";
                } else {
                    if ($this->ministryModel->update($id, $data)) {
                        $_SESSION['success'] = "Institution updated successfully";
                        header("Location: https://raportet.rks-gov.net/ministries/" . $id);
                        exit;
                    } else {
                        $error = "Failed to update institution";
                    }
                }
            }
        }

        require '../src/views/ministry_edit.php';
    }

    public function delete($id)
    {
        // Only admin can delete ministries
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check if ministry has departments or users
            $departmentModel = new \App\Models\Department();
            $userModel = new \App\Models\User();
            
            $departments = $departmentModel->getByMinistry($id);
            $users = $userModel->findByMinistry($id);
            
            if (!empty($departments)) {
                $_SESSION['error'] = "Cannot delete institution with existing departments";
            } elseif (!empty($users)) {
                $_SESSION['error'] = "Cannot delete institution with existing employees";
            } else {
                if ($this->ministryModel->delete($id)) {
                    $_SESSION['success'] = "Institution deleted successfully";
                } else {
                    $_SESSION['error'] = "Failed to delete institution";
                }
            }
        }

        header("Location: https://raportet.rks-gov.net/ministries");
        exit;
    }

    public function getDepartments($id)
    {
        // Get departments for a specific ministry (AJAX endpoint)
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo json_encode(['error' => 'Access denied']);
            exit();
        }

        $departmentModel = new \App\Models\Department();
        $departments = $departmentModel->getByMinistry($id);
        
        header('Content-Type: application/json');
        echo json_encode($departments);
    }
}
?>
