<?php
// Only admin can view department details
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    echo "Access Denied - Only administrators can view department details";
    exit();
}

// Get department users and statistics
$userModel = new \App\Models\User();
$reportModel = new \App\Models\Report();

$departmentUsers = $userModel->findByDepartment($department['id']);
$departmentStats = $department ? $reportModel->getStatistics(null, null, $department['id']) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Details - <?php echo htmlspecialchars($department['name'] ?? 'Unknown'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-blue-600 text-white p-4">
            <div class="container mx-auto flex justify-between items-center">
                <h1 class="text-xl font-bold">Agency Reporting System</h1>
                <div class="space-x-4">
                    <a href="https://raportet.rks-gov.net/" class="hover:underline">Dashboard</a>
                    <a href="https://raportet.rks-gov.net/reports" class="hover:underline">Reports</a>
                    <div class="relative inline-block">
                        <button id="adminDropdown" class="hover:underline px-3 py-1 rounded bg-blue-700 flex items-center">
                            Administration
                            <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="adminMenu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                            <a href="https://raportet.rks-gov.net/users" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">👥 Users</a>
                            <a href="https://raportet.rks-gov.net/ministries" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">🏛️ Institutions</a>
                            <a href="https://raportet.rks-gov.net/departments" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 bg-blue-50">🏢 Departments</a>
                            <a href="https://raportet.rks-gov.net/roles" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">🎭 Roles</a>
                        </div>
                    </div>
                    <a href="https://raportet.rks-gov.net/logout" class="bg-blue-800 px-4 py-2 rounded">Logout</a>
                </div>
            </div>
        </nav>
        
        <div class="container mx-auto p-6">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Department Header -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center mb-4">
                            <h1 class="text-3xl font-bold text-gray-900 mr-4"><?php echo htmlspecialchars($department['name']); ?></h1>
                            <span class="bg-gray-100 px-3 py-1 rounded-full text-sm font-mono text-gray-600">
                                <?php echo htmlspecialchars($department['code']); ?>
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <span class="text-sm font-medium text-gray-500">Institution:</span>
                                <p class="text-lg text-gray-900"><?php echo htmlspecialchars($department['ministry_name'] ?? 'Unknown'); ?></p>
                            </div>
                            
                            <div>
                                <span class="text-sm font-medium text-gray-500">Director:</span>
                                <p class="text-lg text-gray-900">
                                    <?php if (!empty($department['director_name'])): ?>
                                        <?php echo htmlspecialchars($department['director_name']); ?>
                                    <?php else: ?>
                                        <span class="text-gray-400">Not assigned</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        
                        <?php if (!empty($department['description'])): ?>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-500">Description:</span>
                                <p class="text-gray-700 mt-1"><?php echo htmlspecialchars($department['description']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>/edit" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Edit Department
                        </a>
                        <a href="https://raportet.rks-gov.net/departments" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            Back to Departments
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-blue-600"><?php echo count($departmentUsers); ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">Total Employees</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-green-600"><?php echo $departmentStats['total_reports'] ?? 0; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">Total Reports</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-orange-600"><?php echo $departmentStats['pending_reports'] ?? 0; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">Pending Reports</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-purple-600"><?php echo $departmentStats['reports_this_month'] ?? 0; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">This Month</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Department Employees -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Department Employees</h3>
                        <a href="https://raportet.rks-gov.net/users/create?department_id=<?php echo $department['id']; ?>" 
                           class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                            Add Employee
                        </a>
                    </div>
                </div>
                
                <?php if (empty($departmentUsers)): ?>
                    <div class="p-6 text-center">
                        <div class="text-gray-500 mb-4">
                            <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM9 9a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No employees in this department</h3>
                        <p class="text-gray-500 mb-4">Start by adding employees to this department.</p>
                        <a href="https://raportet.rks-gov.net/users/create?department_id=<?php echo $department['id']; ?>" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Add First Employee
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($departmentUsers as $user): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($user['name']); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                <?php 
                                                $roleColors = [
                                                    1 => 'bg-red-100 text-red-800',
                                                    2 => 'bg-purple-100 text-purple-800', 
                                                    3 => 'bg-blue-100 text-blue-800',
                                                    4 => 'bg-green-100 text-green-800',
                                                    5 => 'bg-gray-100 text-gray-800'
                                                ];
                                                echo $roleColors[$user['role_id']] ?? 'bg-gray-100 text-gray-800';
                                                ?>">
                                                <?php echo htmlspecialchars($user['role_name'] ?? 'Unknown'); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo htmlspecialchars($user['email']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                <?php echo $user['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="https://raportet.rks-gov.net/users/<?php echo $user['id']; ?>" 
                                                   class="text-blue-600 hover:text-blue-900">View</a>
                                                <a href="https://raportet.rks-gov.net/users/<?php echo $user['id']; ?>/edit" 
                                                   class="text-green-600 hover:text-green-900">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="https://raportet.rks-gov.net/users/create?department_id=<?php echo $department['id']; ?>" 
                       class="block bg-blue-600 text-white px-4 py-3 rounded hover:bg-blue-700 text-center">
                        👤 Add Employee
                    </a>
                    <a href="https://raportet.rks-gov.net/reports?department_id=<?php echo $department['id']; ?>" 
                       class="block bg-green-600 text-white px-4 py-3 rounded hover:bg-green-700 text-center">
                        📊 View Department Reports
                    </a>
                    <a href="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>/edit" 
                       class="block bg-purple-600 text-white px-4 py-3 rounded hover:bg-purple-700 text-center">
                        ⚙️ Edit Department
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Administration dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            const adminDropdown = document.getElementById('adminDropdown');
            const adminMenu = document.getElementById('adminMenu');
            
            if (adminDropdown && adminMenu) {
                adminDropdown.addEventListener('click', function(e) {
                    e.preventDefault();
                    adminMenu.classList.toggle('hidden');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!adminDropdown.contains(e.target)) {
                        adminMenu.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
