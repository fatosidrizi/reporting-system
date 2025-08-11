<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Agency Reporting System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-blue-600 text-white p-4">
            <div class="container mx-auto flex justify-between items-center">
                <h1 class="text-xl font-bold">Agency Reporting System</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">
                        Welcome, <?php 
                        echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); 
                        $roleNames = [1 => 'Admin', 2 => 'General Director', 3 => 'Department Director', 4 => 'Team Leader', 5 => 'Employee'];
                        echo ' (' . ($roleNames[$_SESSION['role_id']] ?? 'Unknown') . ')';
                        ?>
                    </span>
                    <div class="space-x-2">
                        <a href="https://raportet.rks-gov.net/" class="hover:underline">Dashboard</a>
                        <a href="https://raportet.rks-gov.net/reports" class="hover:underline">Reports</a>
                        <?php if ($_SESSION['role_id'] == 1): // Only admin can see users ?>
                            <a href="https://raportet.rks-gov.net/users" class="hover:underline">Users</a>
                        <?php endif; ?>
                        <a href="https://raportet.rks-gov.net/logout" class="bg-blue-800 px-4 py-2 rounded">Logout</a>
                    </div>
                </div>
            </div>
        </nav>
        
        <div class="container mx-auto p-6">
            <?php
            $userRole = $_SESSION['role_id'];
            $roleNames = [1 => 'Admin', 2 => 'General Director', 3 => 'Department Director', 4 => 'Team Leader', 5 => 'Employee'];
            ?>
            
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">
                    <?php if ($userRole <= 2): ?>
                        All Reports
                    <?php elseif ($userRole == 3): ?>
                        Department Reports
                    <?php elseif ($userRole == 4): ?>
                        Team Reports
                    <?php else: ?>
                        My Reports
                    <?php endif; ?>
                </h2>
                <div class="flex space-x-2">
                    <?php if ($userRole >= 4): // Team leaders and employees can create reports ?>
                        <a href="https://raportet.rks-gov.net/reports/create" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Create New Report
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($userRole <= 2): // Admin and General Director see filters ?>
                        <select class="px-3 py-2 border border-gray-300 rounded" onchange="filterByStatus(this.value)">
                            <option value="">All Status</option>
                            <option value="submitted">Pending</option>
                            <option value="reviewed">Reviewed</option>
                            <option value="approved">Approved</option>
                        </select>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Title</th>
                                    <?php if ($userRole <= 3): ?>
                                        <th class="px-4 py-2 text-left">Submitted By</th>
                                    <?php endif; ?>
                                    <th class="px-4 py-2 text-left">Type</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Created</th>
                                    <th class="px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($reports) && !empty($reports)): ?>
                                    <?php foreach ($reports as $report): ?>
                                        <tr class="border-b">
                                            <td class="px-4 py-2"><?php echo htmlspecialchars($report['id']); ?></td>
                                            <td class="px-4 py-2"><?php echo htmlspecialchars($report['title']); ?></td>
                                            <?php if ($userRole <= 3): ?>
                                                <td class="px-4 py-2"><?php echo htmlspecialchars($report['user_name'] ?? 'Unknown'); ?></td>
                                            <?php endif; ?>
                                            <td class="px-4 py-2">
                                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm">
                                                    <?php echo htmlspecialchars($report['type']); ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">
                                                <?php 
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                                $statusText = $report['status'];
                                                
                                                // Special handling for daily reports
                                                if ($report['type'] === 'daily') {
                                                    $statusClass = 'bg-green-100 text-green-800';
                                                    $statusText = 'Auto-Approved';
                                                } else {
                                                    if ($report['status'] === 'submitted') $statusClass = 'bg-yellow-100 text-yellow-800';
                                                    elseif ($report['status'] === 'reviewed') $statusClass = 'bg-blue-100 text-blue-800';
                                                    elseif ($report['status'] === 'approved') $statusClass = 'bg-green-100 text-green-800';
                                                    $statusText = ucfirst($report['status']);
                                                }
                                                ?>
                                                <span class="<?php echo $statusClass; ?> px-2 py-1 rounded-full text-sm">
                                                    <?php echo htmlspecialchars($statusText); ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-2"><?php echo htmlspecialchars($report['submitted_at'] ?? 'N/A'); ?></td>
                                            <td class="px-4 py-2 space-x-2">
                                                <a href="/reports/<?php echo $report['id']; ?>" 
                                                   class="text-blue-600 hover:underline">View</a>
                                                
                                                <?php if ($userRole >= 4 && $report['user_id'] == $_SESSION['user_id']): ?>
                                                    <!-- Employee can edit their own reports -->
                                                    <a href="/reports/<?php echo $report['id']; ?>/edit" 
                                                       class="text-green-600 hover:underline">Edit</a>
                                                <?php endif; ?>
                                                
                                                <?php if ($report['type'] !== 'daily'): // Only non-daily reports need approval workflow ?>
                                                    <?php if ($userRole == 4 && $report['status'] == 'submitted'): ?>
                                                        <!-- Team Leader can review/approve submitted reports -->
                                                        <a href="/reports/<?php echo $report['id']; ?>/review" 
                                                           class="text-orange-600 hover:underline">Review/Approve</a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($userRole == 3 && $report['status'] == 'reviewed'): ?>
                                                        <!-- Department Director can approve reviewed reports -->
                                                        <a href="/reports/<?php echo $report['id']; ?>/approve" 
                                                           class="text-purple-600 hover:underline">Approve</a>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                
                                                <?php if ($userRole <= 2): ?>
                                                    <!-- Admin and General Director can edit any report -->
                                                    <a href="/reports/<?php echo $report['id']; ?>/edit" 
                                                       class="text-green-600 hover:underline">Edit</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="<?php echo ($userRole <= 3) ? '7' : '6'; ?>" class="px-4 py-8 text-center text-gray-500">
                                            No reports found. 
                                            <?php if ($userRole >= 4): ?>
                                                <a href="/reports/create" class="text-blue-600 hover:underline">Create your first report</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>