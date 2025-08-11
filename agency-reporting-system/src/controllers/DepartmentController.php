<?php
namespace App\Controllers;

class DepartmentController
{
    private $departmentModel;
    private $ministryModel;
    
    public function __construct()
    {
        $this->departmentModel = new \App\Models\Department();
        $this->ministryModel = new \App\Models\Ministry();
    }

    public function index()
    {
        // Only admin can view departments
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can manage departments";
            exit();
        }

        require '../src/views/department_list.php';
    }

    public function create()
    {
        // Only admin can create departments
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can create departments";
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ministry_id' => intval($_POST['ministry_id'] ?? 0),
                'name' => trim($_POST['name'] ?? ''),
                'code' => trim($_POST['code'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'budget_code' => trim($_POST['budget_code'] ?? ''),
                'cost_center' => trim($_POST['cost_center'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'email' => trim($_POST['email'] ?? '')
            ];

            // Validation
            if (empty($data['ministry_id'])) {
                $error = "Please select a parent institution";
            } elseif (empty($data['name'])) {
                $error = "Department name is required";
            } elseif (empty($data['code'])) {
                $error = "Department code is required";
            } elseif (strlen($data['code']) < 2) {
                $error = "Department code must be at least 2 characters long";
            } else {
                // Check if code already exists within the same ministry
                if ($this->departmentModel->findByCodeInMinistry($data['code'], $data['ministry_id'])) {
                    $error = "Department code already exists in this institution";
                } else {
                    if ($this->departmentModel->create($data)) {
                        $_SESSION['success'] = "Department created successfully";
                        $redirectUrl = "https://raportet.rks-gov.net/departments";
                        if (!empty($data['ministry_id'])) {
                            $redirectUrl .= "?ministry_id=" . $data['ministry_id'];
                        }
                        header("Location: " . $redirectUrl);
                        exit;
                    } else {
                        $error = "Failed to create department";
                    }
                }
            }
        }

        require '../src/views/department_create.php';
    }

    public function view($id)
    {
        // Only admin can view department details
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can view department details";
            exit();
        }

        $department = $this->departmentModel->find($id);
        if (!$department) {
            $_SESSION['error'] = "Department not found";
            header("Location: https://raportet.rks-gov.net/departments");
            exit;
        }

        require '../src/views/department_detail.php';
    }

    public function edit($id)
    {
        // Only admin can edit departments
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo "Access Denied - Only administrators can edit departments";
            exit();
        }

        $department = $this->departmentModel->find($id);
        if (!$department) {
            $_SESSION['error'] = "Department not found";
            header("Location: https://raportet.rks-gov.net/departments");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ministry_id' => intval($_POST['ministry_id'] ?? 0),
                'name' => trim($_POST['name'] ?? ''),
                'code' => trim($_POST['code'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'budget_code' => trim($_POST['budget_code'] ?? ''),
                'cost_center' => trim($_POST['cost_center'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'email' => trim($_POST['email'] ?? '')
            ];

            // Validation
            if (empty($data['ministry_id'])) {
                $error = "Please select a parent institution";
            } elseif (empty($data['name'])) {
                $error = "Department name is required";
            } elseif (empty($data['code'])) {
                $error = "Department code is required";
            } elseif (strlen($data['code']) < 2) {
                $error = "Department code must be at least 2 characters long";
            } else {
                // Check if code already exists within the same ministry (excluding current department)
                $existingDept = $this->departmentModel->findByCodeInMinistry($data['code'], $data['ministry_id']);
                if ($existingDept && $existingDept['id'] != $id) {
                    $error = "Department code already exists in this institution";
                } else {
                    if ($this->departmentModel->update($id, $data)) {
                        $_SESSION['success'] = "Department updated successfully";
                        header("Location: https://raportet.rks-gov.net/departments/" . $id);
                        exit;
                    } else {
                        $error = "Failed to update department";
                    }
                }
            }
        }

        require '../src/views/department_edit.php';
    }

    public function delete($id)
    {
        // Only admin can delete departments
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check if department has users
            $userModel = new \App\Models\User();
            $users = $userModel->findByDepartment($id);
            
            if (!empty($users)) {
                $_SESSION['error'] = "Cannot delete department with existing employees";
            } else {
                if ($this->departmentModel->delete($id)) {
                    $_SESSION['success'] = "Department deleted successfully";
                } else {
                    $_SESSION['error'] = "Failed to delete department";
                }
            }
        }

        header("Location: https://raportet.rks-gov.net/departments");
        exit;
    }

    public function getByMinistry($ministryId)
    {
        // Get departments for a specific ministry (AJAX endpoint)
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Not authenticated']);
            exit();
        }

        $departments = $this->departmentModel->getByMinistry($ministryId);
        
        header('Content-Type: application/json');
        echo json_encode($departments);
    }

    public function assignDirector($id)
    {
        // Only admin can assign directors
        if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $directorId = intval($_POST['director_id'] ?? 0);
            
            if ($directorId) {
                // Verify the user exists and has appropriate role
                $userModel = new \App\Models\User();
                $director = $userModel->findById($directorId);
                
                if (!$director) {
                    $_SESSION['error'] = "Selected user not found";
                } elseif ($director['role_id'] != 3) { // Department Director role
                    $_SESSION['error'] = "Selected user must be a Department Director";
                } else {
                    if ($this->departmentModel->update($id, ['director_id' => $directorId])) {
                        $_SESSION['success'] = "Director assigned successfully";
                    } else {
                        $_SESSION['error'] = "Failed to assign director";
                    }
                }
            } else {
                // Remove director assignment
                if ($this->departmentModel->update($id, ['director_id' => null])) {
                    $_SESSION['success'] = "Director assignment removed";
                } else {
                    $_SESSION['error'] = "Failed to remove director assignment";
                }
            }
        }

        header("Location: https://raportet.rks-gov.net/departments/" . $id);
        exit;
    }
}
?>
