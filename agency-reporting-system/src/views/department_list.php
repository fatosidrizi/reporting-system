<?php
// Only admin can manage departments
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    echo "Access Denied - Only administrators can manage departments";
    exit();
}

// Get all departments and ministries for display
$departmentModel = new \App\Models\Department();
$ministryModel = new \App\Models\Ministry();

$ministries = $ministryModel->getAll();
$selectedMinistryId = $_GET['ministry_id'] ?? null;

if ($selectedMinistryId) {
    $departments = $departmentModel->getByMinistry($selectedMinistryId);
    $selectedMinistry = $ministryModel->find($selectedMinistryId);
} else {
    $departments = $departmentModel->getAll();
    $selectedMinistry = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Management - Agency Reporting System</title>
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
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">
                    Department Management
                    <?php if ($selectedMinistry): ?>
                        - <?php echo htmlspecialchars($selectedMinistry['name']); ?>
                    <?php endif; ?>
                </h2>
                <div class="flex space-x-2">
                    <a href="https://raportet.rks-gov.net/departments/create<?php echo $selectedMinistryId ? '?ministry_id=' . $selectedMinistryId : ''; ?>" 
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        <i class="mr-2">+</i>Add New Department
                    </a>
                    <?php if ($selectedMinistryId): ?>
                        <a href="https://raportet.rks-gov.net/departments" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            View All Departments
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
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
            
            <!-- Filter by Institution -->
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <div class="flex items-center space-x-4">
                    <label for="ministry_filter" class="text-sm font-medium text-gray-700">Filter by Institution:</label>
                    <select id="ministry_filter" 
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Institutions</option>
                        <?php foreach ($ministries as $ministry): ?>
                            <option value="<?php echo $ministry['id']; ?>" 
                                    <?php echo $selectedMinistryId == $ministry['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ministry['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-blue-600"><?php echo count($departments); ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">
                                <?php echo $selectedMinistry ? 'Departments in ' . $selectedMinistry['name'] : 'Total Departments'; ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-green-600">
                            <?php 
                            $totalEmployees = 0;
                            foreach ($departments as $dept) {
                                $totalEmployees += $dept['user_count'] ?? 0;
                            }
                            echo $totalEmployees;
                            ?>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600">Total Employees</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-purple-600">
                            <?php 
                            $withDirectors = 0;
                            foreach ($departments as $dept) {
                                if (!empty($dept['director_name'])) $withDirectors++;
                            }
                            echo $withDirectors;
                            ?>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600">With Directors</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-orange-600"><?php echo count($ministries); ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600">Total Institutions</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Departments Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <?php echo $selectedMinistry ? 'Departments in ' . $selectedMinistry['name'] : 'All Departments'; ?>
                    </h3>
                </div>
                
                <?php if (empty($departments)): ?>
                    <div class="p-6 text-center">
                        <div class="text-gray-500 mb-4">
                            <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H5m6 0v-3.5M9 9.5v-3M15 9.5v-3"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">
                            <?php echo $selectedMinistry ? 'No departments found in this institution' : 'No departments found'; ?>
                        </h3>
                        <p class="text-gray-500 mb-4">Get started by creating your first department.</p>
                        <a href="https://raportet.rks-gov.net/departments/create<?php echo $selectedMinistryId ? '?ministry_id=' . $selectedMinistryId : ''; ?>" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Add First Department
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Institution</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employees</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Director</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($departments as $department): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($department['name']); ?>
                                                </div>
                                                <?php if (!empty($department['description'])): ?>
                                                    <div class="text-sm text-gray-500">
                                                        <?php echo htmlspecialchars(substr($department['description'], 0, 80)) . (strlen($department['description']) > 80 ? '...' : ''); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                                                <?php echo htmlspecialchars($department['ministry_name'] ?? 'Unknown'); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="bg-gray-100 px-2 py-1 rounded text-xs font-mono">
                                                <?php echo htmlspecialchars($department['code']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                                                <?php echo $department['user_count'] ?? 0; ?> employees
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php if (!empty($department['director_name'])): ?>
                                                <?php echo htmlspecialchars($department['director_name']); ?>
                                            <?php else: ?>
                                                <span class="text-gray-400">Not assigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>" 
                                                   class="text-blue-600 hover:text-blue-900">View</a>
                                                <a href="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>/edit" 
                                                   class="text-green-600 hover:text-green-900">Edit</a>
                                                <a href="https://raportet.rks-gov.net/users?department_id=<?php echo $department['id']; ?>" 
                                                   class="text-purple-600 hover:text-purple-900">Employees</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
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

        // Institution filter
        document.getElementById('ministry_filter').addEventListener('change', function() {
            const ministryId = this.value;
            const url = new URL(window.location);
            
            if (ministryId) {
                url.searchParams.set('ministry_id', ministryId);
            } else {
                url.searchParams.delete('ministry_id');
            }
            
            window.location.href = url.toString();
        });
    </script>
</body>
</html>
