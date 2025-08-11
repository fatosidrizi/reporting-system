<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Agency Reporting System</title>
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
                            <a href="https://raportet.rks-gov.net/users" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 bg-blue-50">👥 Users</a>
                            <a href="https://raportet.rks-gov.net/ministries" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">🏛️ Institutions</a>
                            <a href="https://raportet.rks-gov.net/departments" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">🏢 Departments</a>
                            <a href="https://raportet.rks-gov.net/roles" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">🎭 Roles</a>
                        </div>
                    </div>
                    <a href="https://raportet.rks-gov.net/logout" class="bg-blue-800 px-4 py-2 rounded">Logout</a>
                </div>
            </div>
        </nav>
        
        <div class="container mx-auto p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Users</h2>
                <a href="https://raportet.rks-gov.net/users/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Add New User
                </a>
            </div>
            
            <div class="bg-white rounded-lg shadow">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Name</th>
                                    <th class="px-4 py-2 text-left">Email/Username</th>
                                    <th class="px-4 py-2 text-left">Contact</th>
                                    <th class="px-4 py-2 text-left">Login Credentials</th>
                                    <th class="px-4 py-2 text-left">Role</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($users) && !empty($users)): ?>
                                    <?php foreach ($users as $user): ?>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-2 font-medium"><?php echo htmlspecialchars($user['id']); ?></td>
                                            <td class="px-4 py-2">
                                                <div class="flex items-center">
                                                    <div class="h-8 w-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm mr-3">
                                                        <?php echo strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
                                                    </div>
                                                    <?php echo htmlspecialchars($user['name'] ?? 'Unknown User'); ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2">
                                                <span class="font-mono text-sm bg-gray-100 px-2 py-1 rounded">
                                                    <?php echo htmlspecialchars($user['email'] ?? 'No Email'); ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-2"><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></td>
                                            <td class="px-4 py-2">
                                                <div class="space-y-1">
                                                    <div class="text-sm">
                                                        <span class="text-gray-600">Login:</span> 
                                                        <span class="font-mono bg-blue-50 px-2 py-1 rounded text-blue-800">
                                                            <?php echo htmlspecialchars($user['email'] ?? 'No Email'); ?>
                                                        </span>
                                                    </div>
                                                    <div class="text-sm">
                                                        <span class="text-gray-600">Password:</span>
                                                        <button onclick="togglePassword(<?php echo $user['id']; ?>)" 
                                                                class="bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded text-xs ml-1">
                                                            <span id="password-toggle-<?php echo $user['id']; ?>">Show</span>
                                                        </button>
                                                        <span id="password-field-<?php echo $user['id']; ?>" class="font-mono text-sm" style="display: none;">
                                                            password123
                                                        </span>
                                                    </div>
                                                    <div class="text-xs">
                                                        <button onclick="resetPassword(<?php echo $user['id']; ?>)" 
                                                                class="text-orange-600 hover:underline">Reset Password</button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2">
                                                <?php
                                                $roleNames = [1 => 'Admin', 2 => 'General Director', 3 => 'Department Director', 4 => 'Team Leader', 5 => 'Employee'];
                                                $roleColors = [1 => 'red', 2 => 'purple', 3 => 'blue', 4 => 'green', 5 => 'gray'];
                                                $roleName = $roleNames[$user['role_id']] ?? 'Unknown';
                                                $roleColor = $roleColors[$user['role_id']] ?? 'gray';
                                                ?>
                                                <span class="bg-<?php echo $roleColor; ?>-100 text-<?php echo $roleColor; ?>-800 px-2 py-1 rounded-full text-sm">
                                                    <?php echo $roleName; ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">
                                                <?php if ($user['is_active'] ?? true): ?>
                                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Active</span>
                                                <?php else: ?>
                                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4 py-2">
                                                <div class="flex space-x-2">
                                                    <a href="https://raportet.rks-gov.net/users/<?php echo $user['id']; ?>" 
                                                       class="text-blue-600 hover:underline text-sm px-2 py-1 bg-blue-50 rounded">View</a>
                                                    <a href="https://raportet.rks-gov.net/users/<?php echo $user['id']; ?>/edit" 
                                                       class="text-green-600 hover:underline text-sm px-2 py-1 bg-green-50 rounded">Edit</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                            No users found.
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

    <script>
        function togglePassword(userId) {
            const passwordField = document.getElementById('password-field-' + userId);
            const toggleButton = document.getElementById('password-toggle-' + userId);
            
            if (passwordField.style.display === 'none') {
                passwordField.style.display = 'inline';
                toggleButton.textContent = 'Hide';
            } else {
                passwordField.style.display = 'none';
                toggleButton.textContent = 'Show';
            }
        }

        // Copy to clipboard functionality
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Show brief visual feedback
                console.log('Copied to clipboard');
            });
        }

        // Add click handlers for copying credentials
        document.addEventListener('DOMContentLoaded', function() {
            // Administration dropdown functionality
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

            // Copy credentials functionality
            document.querySelectorAll('span.font-mono').forEach(span => {
                span.style.cursor = 'pointer';
                span.title = 'Click to copy';
                span.addEventListener('click', function() {
                    copyToClipboard(this.textContent.trim());
                    // Show brief visual feedback
                    const original = this.style.backgroundColor;
                    this.style.backgroundColor = '#10B981';
                    setTimeout(() => {
                        this.style.backgroundColor = original;
                    }, 200);
                });
            });
        });
    </script>
</body>
</html>
