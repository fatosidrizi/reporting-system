<?php
// Only admin can edit roles
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    echo "Access Denied - Only administrators can edit roles";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Role - Agency Reporting System</title>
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
            <div class="max-w-2xl mx-auto">
                <!-- Page Header -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Edit Role</h1>
                            <p class="text-gray-600 mt-2">Update role name and settings</p>
                        </div>
                        <a href="https://raportet.rks-gov.net/roles" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            ← Back to Roles
                        </a>
                    </div>
                </div>

                <!-- Success/Error Messages -->
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Edit Role Form -->
                <div class="bg-white rounded-lg shadow p-6">
                    <form method="POST" action="https://raportet.rks-gov.net/roles/<?php echo $roleData['id']; ?>/edit" class="space-y-6">
                        <!-- Role Level (Read-only) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Role Level (ID)
                            </label>
                            <div class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md text-gray-600">
                                <?php echo htmlspecialchars($roleData['id']); ?>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Role level determines system permissions and cannot be changed</p>
                        </div>

                        <!-- Role Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Role Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="<?php echo htmlspecialchars($roleData['name'] ?? ''); ?>"
                                   required 
                                   maxlength="50"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Enter role name">
                            <p class="text-sm text-gray-500 mt-1">Enter a descriptive name for this role (max 50 characters)</p>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <a href="https://raportet.rks-gov.net/roles" 
                               class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Update Role
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Role Usage Information -->
                <div class="bg-blue-50 rounded-lg p-4 mt-6">
                    <h3 class="text-lg font-medium text-blue-900 mb-2">Role Usage Information</h3>
                    <div class="text-sm text-blue-800">
                        <?php 
                        $userModel = new \App\Models\User();
                        $usersWithRole = $userModel->getAll(['role_id' => $roleData['id']]);
                        $userCount = count($usersWithRole);
                        ?>
                        
                        <p class="mb-2">
                            <strong>Current Users:</strong> 
                            <?php if ($userCount > 0): ?>
                                <?php echo $userCount; ?> user<?php echo $userCount != 1 ? 's' : ''; ?> currently have this role
                            <?php else: ?>
                                No users currently have this role
                            <?php endif; ?>
                        </p>
                        
                        <?php if ($userCount > 0): ?>
                            <div class="mt-3">
                                <strong>Users with this role:</strong>
                                <ul class="list-disc list-inside mt-2 space-y-1">
                                    <?php foreach ($usersWithRole as $user): ?>
                                        <li><?php echo htmlspecialchars($user['name'] . ' (' . $user['email'] . ')'); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <p class="mt-3 text-blue-700">
                            <strong>Note:</strong> Changing the role name will update it for all users with this role.
                        </p>
                    </div>
                </div>

                <!-- Common Role Names Suggestions -->
                <div class="bg-yellow-50 rounded-lg p-4 mt-6">
                    <h3 class="text-lg font-medium text-yellow-800 mb-2">Suggested Role Names by Level</h3>
                    <div class="text-sm text-yellow-700 space-y-1">
                        <p><strong>Level 1:</strong> System Administrator, Admin</p>
                        <p><strong>Level 2:</strong> Institution General Manager, Ministry Director, Institution Director</p>
                        <p><strong>Level 3:</strong> Department Director, Department Manager, Division Head</p>
                        <p><strong>Level 4:</strong> Team Leader, Supervisor, Unit Head</p>
                        <p><strong>Level 5:</strong> Employee, Staff Member, Officer</p>
                    </div>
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
