<?php
namespace App\Controllers;
use App\Models\Report;
use App\Models\User;

class ReportController
{
    public function handleReportRequest($uri)
    {
        echo "Report handler (placeholder)";
    }

    public function listReports()
    {
        $report = new \App\Models\Report();
        $userRole = $_SESSION['role_id'];
        $userId = $_SESSION['user_id'];
        
        // Role-based filtering
        switch ($userRole) {
            case 1: // Admin
            case 2: // General Director
                // See all reports
                $reports = $report->getAll();
                break;
                
            case 3: // Department Director
                // See reports from their department
                $reports = $report->getByDepartment($_SESSION['department_id'] ?? null);
                break;
                
            case 4: // Team Leader
                // See reports from their team
                $reports = $report->getByTeam($_SESSION['team_id'] ?? null);
                break;
                
            case 5: // Employee
            default:
                // See only their own reports
                $reports = $report->getByUser($userId);
                break;
        }
        
        // Apply status filter if provided
        if (isset($_GET['status'])) {
            $statusFilter = $_GET['status'];
            $reports = array_filter($reports, function($report) use ($statusFilter) {
                return $report['status'] === $statusFilter;
            });
        }
        
        require '../src/views/report_list.php';
    }

    public function createReport()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check if user is logged in
            if (!isset($_SESSION['user_id'])) {
                // For testing, use a default user ID, or redirect to login
                $userId = 1; // Use admin user for testing
            } else {
                $userId = $_SESSION['user_id'];
            }
            
            // Handle form submission
            $reportType = $_POST['type'] ?? 'daily';
            
            $data = [
                'title' => $_POST['title'] ?? '',
                'content' => $_POST['content'] ?? '',
                'type' => $reportType,
                'user_id' => $userId,
                'status' => ($reportType === 'daily') ? 'approved' : 'submitted', // Auto-approve daily reports
                'team_id' => $_SESSION['team_id'] ?? 1, // Default to team 1 for testing
                'department_id' => $_SESSION['department_id'] ?? 1 // Default to department 1 for testing
            ];
            
            $report = new \App\Models\Report();
            if ($report->create($data)) {
                header('Location: https://raportet.rks-gov.net/reports');
                exit;
            } else {
                $error = "Failed to create report";
            }
        }
        
        // Show create form
        require '../src/views/report_create.php';
    }

    public function viewReport($id)
    {
        $report = new \App\Models\Report();
        $reportData = $report->find($id);
        require '../src/views/report_detail.php';
    }

    public function editReport($id)
    {
        $report = new \App\Models\Report();
        $reportData = $report->find($id);
        
        // Check permissions - users can only edit their own reports unless they're admin/director
        $userRole = $_SESSION['role_id'];
        $userId = $_SESSION['user_id'];
        
        if ($userRole >= 4 && $reportData['user_id'] != $userId) {
            // Team leaders and employees can only edit their own reports
            http_response_code(403);
            echo "Access Denied - You can only edit your own reports";
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle form submission
            $data = [
                'title' => $_POST['title'] ?? '',
                'content' => $_POST['content'] ?? '',
                'type' => $_POST['type'] ?? 'daily'
            ];
            
            if ($report->update($id, $data)) {
                header("Location: https://raportet.rks-gov.net/reports/$id");
                exit;
            } else {
                $error = "Failed to update report";
            }
        }
        
        require '../src/views/report_edit.php';
    }

    public function reviewReport($id)
    {
        $report = new \App\Models\Report();
        $reportData = $report->find($id);
        
        // Check if report exists and is not a daily report
        if (!$reportData || $reportData['type'] === 'daily') {
            http_response_code(400);
            echo "Error - Daily reports do not require review";
            exit();
        }
        
        // Check permissions - only team leaders can review
        $userRole = $_SESSION['role_id'];
        if ($userRole != 4) {
            http_response_code(403);
            echo "Access Denied - Only Team Leaders can review reports";
            exit();
        }
        
        // Check if report is in correct status
        if ($reportData && $reportData['status'] != 'submitted') {
            http_response_code(400);
            echo "Error - Only submitted reports can be reviewed";
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $comments = $_POST['review_comments'] ?? '';
            
            $data = [
                'status' => $action,
                'reviewed_by' => $_SESSION['user_id'],
                'reviewed_at' => date('Y-m-d H:i:s'),
                'review_comments' => $comments
            ];
            
            // If Team Leader approves directly, also set approval fields
            if ($action === 'approved') {
                $data['approved_by'] = $_SESSION['user_id'];
                $data['approved_at'] = date('Y-m-d H:i:s');
                $data['approval_comments'] = $comments; // Use same comments for approval
            }
            
            if ($report->updateStatus($id, $data)) {
                if ($action === 'approved') {
                    $message = "Report has been approved";
                } elseif ($action === 'reviewed') {
                    $message = "Report has been reviewed and forwarded to Director";
                } else {
                    $message = "Report has been returned for revision";
                }
                $messageType = 'success';
            } else {
                $message = "Failed to review report";
                $messageType = 'error';
            }
        }
        
        // Pass the report data to the view (make it available as $report)
        $report = $reportData;
        require '../src/views/report_review.php';
    }

    public function approveReport($id)
    {
        $report = new \App\Models\Report();
        $reportData = $report->find($id);
        
        // Check if report exists and is not a daily report
        if (!$reportData || $reportData['type'] === 'daily') {
            http_response_code(400);
            echo "Error - Daily reports do not require approval";
            exit();
        }
        
        // Check permissions - only department directors can approve
        $userRole = $_SESSION['role_id'];
        if ($userRole != 3) {
            http_response_code(403);
            echo "Access Denied - Only Department Directors can approve reports";
            exit();
        }
        
        // Check if report is in correct status
        if ($reportData && $reportData['status'] != 'reviewed') {
            http_response_code(400);
            echo "Error - Only reviewed reports can be approved";
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $comments = $_POST['approval_comments'] ?? '';
            
            $data = [
                'status' => $action,
                'approved_by' => $_SESSION['user_id'],
                'approved_at' => date('Y-m-d H:i:s'),
                'approval_comments' => $comments
            ];
            
            if ($report->updateStatus($id, $data)) {
                $message = "Report has been " . ($action === 'approved' ? 'approved' : 'handled');
                $messageType = 'success';
            } else {
                $message = "Failed to process report";
                $messageType = 'error';
            }
        }
        
        // Pass the report data to the view (make it available as $report)
        $report = $reportData;
        require '../src/views/report_approve.php';
    }

    public function submitReport($data)
    {
        $report = new \App\Models\Report();
        return $report->create($data);
    }

    public function getReports($filters = [])
    {
        $report = new \App\Models\Report();
        return $report->getAll($filters);
    }

    public function getReportDetail($reportId)
    {
        $report = new \App\Models\Report();
        return $report->find($reportId);
    }

    public function deleteReport($reportId)
    {
        $report = new \App\Models\Report();
        return $report->delete($reportId);
    }
}