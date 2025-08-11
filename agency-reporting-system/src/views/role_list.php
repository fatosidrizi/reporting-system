<?php
// Only admin can manage roles
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    echo "Access Denied - Only administrators can manage roles";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Management - Agency Reporting System</title>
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
                            <a href="https://raportet.rks-gov.net/departments" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">🏢 Departments</a>
                            <a href="https://raportet.rks-gov.net/roles" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 bg-blue-50">🎭 Roles</a>
                        </div>
                    </div>
                    <a href="https://raportet.rks-gov.net/logout" class="bg-blue-800 px-4 py-2 rounded">Logout</a>
                </div>
            </div>
        </nav>
        
        <div class="container mx-auto p-6">
            <!-- Page Header -->
            <div class="mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Role Management</h1>
                        <p class="text-gray-600 mt-2">Manage user roles and permissions</p>
                    </div>
                    <a href="https://raportet.rks-gov.net/roles/create" 
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        + Add New Role
                    </a>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Roles Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">System Roles</h3>
                </div>
                
                <?php if (empty($roles)): ?>
                    <div class="p-6 text-center">
                        <div class="text-gray-500 mb-4">
                            <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM9 9a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No roles found</h3>
                        <p class="text-gray-500 mb-4">Start by creating your first role.</p>
                        <a href="https://raportet.rks-gov.net/roles/create" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Create First Role
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Users</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php 
                                $userModel = new \App\Models\User();
                                foreach ($roles as $role): 
                                    $usersInRole = $userModel->getAll(['role_id' => $role['id']]);
                                    $userCount = count($usersInRole);
                                ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($role['id']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($role['name']); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                Role Level: <?php echo $role['id']; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php if ($userCount > 0): ?>
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    <?php echo $userCount; ?> user<?php echo $userCount != 1 ? 's' : ''; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-gray-400">No users</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="https://raportet.rks-gov.net/roles/<?php echo $role['id']; ?>/edit" 
                                                   class="text-blue-600 hover:text-blue-900">Edit</a>
                                                <?php if ($userCount == 0): ?>
                                                    <a href="https://raportet.rks-gov.net/roles/<?php echo $role['id']; ?>/delete" 
                                                       class="text-red-600 hover:text-red-900"
                                                       onclick="return confirm('Are you sure you want to delete this role?')">Delete</a>
                                                <?php else: ?>
                                                    <span class="text-gray-400" title="Cannot delete role with assigned users">Delete</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Role Information -->
            <div class="bg-blue-50 rounded-lg p-6 mt-6">
                <h3 class="text-lg font-medium text-blue-900 mb-2">Role Management Guidelines</h3>
                <div class="text-sm text-blue-800 space-y-2">
                    <p>• <strong>Role Level (ID)</strong> determines system permissions hierarchy</p>
                    <p>• <strong>Role 1 (Admin)</strong> has full system access</p>
                    <p>• <strong>Role 2</strong> typically manages institutions</p>
                    <p>• <strong>Role 3</strong> typically manages departments</p>
                    <p>• <strong>Role 4</strong> typically leads teams</p>
                    <p>• <strong>Role 5</strong> typically are standard employees</p>
                    <p>• Roles with assigned users cannot be deleted</p>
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
