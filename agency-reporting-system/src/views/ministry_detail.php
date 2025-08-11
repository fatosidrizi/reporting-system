<?php
// Only admin can view ministry details
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    echo "Access Denied - Only administrators can view institution details";
    exit();
}

// Get ministry departments, users and statistics
$ministryModel = new \App\Models\Ministry();
$userModel = new \App\Models\User();
$reportModel = new \App\Models\Report();

$ministryDepartments = $ministryModel->getDepartments($ministry['id']);
$ministryUsers = $ministryModel->getUsers($ministry['id']);
$ministryStats = $ministry ? $reportModel->getStatistics($ministry['id']) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institution Details - <?php echo htmlspecialchars($ministry['name'] ?? 'Unknown'); ?></title>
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
                            <a href="https://raportet.rks-gov.net/ministries" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 bg-blue-50">🏛️ Institutions</a>
                            <a href="https://raportet.rks-gov.net/departments" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">🏢 Departments</a>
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

            <!-- Ministry Header -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center mb-4">
                            <h1 class="text-3xl font-bold text-gray-900 mr-4"><?php echo htmlspecialchars($ministry['name']); ?></h1>
                            <span class="bg-gray-100 px-3 py-1 rounded-full text-sm font-mono text-gray-600">
                                <?php echo htmlspecialchars($ministry['code']); ?>
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <span class="text-sm font-medium text-gray-500">Director:</span>
                                <p class="text-lg text-gray-900">
                                    <?php if (!empty($ministry['director_name'])): ?>
                                        <?php echo htmlspecialchars($ministry['director_name']); ?>
                                    <?php else: ?>
                                        <span class="text-gray-400">Not assigned</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            
                            <div>
                                <span class="text-sm font-medium text-gray-500">Departments:</span>
                                <p class="text-lg text-gray-900"><?php echo count($ministryDepartments); ?> departments</p>
                            </div>
                        </div>
                        
                        <?php if (!empty($ministry['description'])): ?>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-500">Description:</span>
                                <p class="text-gray-700 mt-1"><?php echo htmlspecialchars($ministry['description']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="https://raportet.rks-gov.net/ministries/<?php echo $ministry['id']; ?>/edit" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Edit Institution
                        </a>
                        <a href="https://raportet.rks-gov.net/ministries" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            Back to Institutions
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-blue-600"><?php echo count($ministryDepartments); ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">Departments</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-green-600"><?php echo count($ministryUsers); ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">Total Employees</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-orange-600"><?php echo $ministryStats['total_reports'] ?? 0; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">Total Reports</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-purple-600"><?php echo $ministryStats['reports_this_month'] ?? 0; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">This Month</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Departments -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Departments</h3>
                        <a href="https://raportet.rks-gov.net/departments/create?ministry_id=<?php echo $ministry['id']; ?>" 
                           class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                            Add Department
                        </a>
                    </div>
                </div>
                
                <?php if (empty($ministryDepartments)): ?>
                    <div class="p-6 text-center">
                        <div class="text-gray-500 mb-4">
                            <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No departments in this institution</h3>
                        <p class="text-gray-500 mb-4">Start by creating departments for this institution.</p>
                        <a href="https://raportet.rks-gov.net/departments/create?ministry_id=<?php echo $ministry['id']; ?>" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Create First Department
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Director</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employees</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($ministryDepartments as $department): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($department['name']); ?>
                                            </div>
                                            <?php if (!empty($department['description'])): ?>
                                                <div class="text-sm text-gray-500">
                                                    <?php echo htmlspecialchars(substr($department['description'], 0, 50)) . (strlen($department['description']) > 50 ? '...' : ''); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">
                                            <?php echo htmlspecialchars($department['code']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php if (!empty($department['director_name'])): ?>
                                                <?php echo htmlspecialchars($department['director_name']); ?>
                                            <?php else: ?>
                                                <span class="text-gray-400">Not assigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php 
                                            $deptUsers = $userModel->findByDepartment($department['id']);
                                            echo count($deptUsers);
                                            ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>" 
                                                   class="text-blue-600 hover:text-blue-900">View</a>
                                                <a href="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>/edit" 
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
            
            <!-- Institution Employees -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Institution Employees</h3>
                        <a href="https://raportet.rks-gov.net/users/create?ministry_id=<?php echo $ministry['id']; ?>" 
                           class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700">
                            Add Employee
                        </a>
                    </div>
                </div>
                
                <?php if (empty($ministryUsers)): ?>
                    <div class="p-6 text-center">
                        <div class="text-gray-500 mb-4">
                            <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No employees in this institution</h3>
                        <p class="text-gray-500 mb-4">Start by adding employees to this institution.</p>
                        <a href="https://raportet.rks-gov.net/users/create?ministry_id=<?php echo $ministry['id']; ?>" 
                           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($ministryUsers as $user): ?>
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
                                            <?php echo htmlspecialchars($user['department_name'] ?? 'No Department'); ?>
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
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <a href="https://raportet.rks-gov.net/departments/create?ministry_id=<?php echo $ministry['id']; ?>" 
                       class="block bg-blue-600 text-white px-4 py-3 rounded hover:bg-blue-700 text-center">
                        🏢 Add Department
                    </a>
                    <a href="https://raportet.rks-gov.net/users/create?ministry_id=<?php echo $ministry['id']; ?>" 
                       class="block bg-green-600 text-white px-4 py-3 rounded hover:bg-green-700 text-center">
                        👤 Add Employee
                    </a>
                    <a href="https://raportet.rks-gov.net/reports?ministry_id=<?php echo $ministry['id']; ?>" 
                       class="block bg-purple-600 text-white px-4 py-3 rounded hover:bg-purple-700 text-center">
                        📊 View Reports
                    </a>
                    <a href="https://raportet.rks-gov.net/ministries/<?php echo $ministry['id']; ?>/edit" 
                       class="block bg-orange-600 text-white px-4 py-3 rounded hover:bg-orange-700 text-center">
                        ⚙️ Edit Institution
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
