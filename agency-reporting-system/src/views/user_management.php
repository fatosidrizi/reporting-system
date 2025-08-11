<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Agency Reporting System</title>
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
                    <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): // Only admin can see users ?>
                        <a href="https://raportet.rks-gov.net/users" class="hover:underline">Users</a>
                    <?php endif; ?>
                    <a href="https://raportet.rks-gov.net/logout" class="bg-blue-800 px-4 py-2 rounded">Logout</a>
                </div>
            </div>
        </nav>
        
        <div class="container mx-auto p-6">
            <h2 class="text-2xl font-bold mb-6">User Management</h2>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2 text-blue-600">Total Users</h3>
                    <p class="text-3xl font-bold"><?php echo isset($users) ? count($users) : 0; ?></p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2 text-green-600">Active Users</h3>
                    <p class="text-3xl font-bold">
                        <?php 
                        if (isset($users)) {
                            echo count(array_filter($users, function($user) { return $user['is_active'] ?? true; }));
                        } else {
                            echo 0;
                        }
                        ?>
                    </p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2 text-yellow-600">Admins</h3>
                    <p class="text-3xl font-bold">
                        <?php 
                        if (isset($users)) {
                            echo count(array_filter($users, function($user) { return $user['role_id'] == 1; }));
                        } else {
                            echo 0;
                        }
                        ?>
                    </p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2 text-purple-600">Employees</h3>
                    <p class="text-3xl font-bold">
                        <?php 
                        if (isset($users)) {
                            echo count(array_filter($users, function($user) { return $user['role_id'] == 5; }));
                        } else {
                            echo 0;
                        }
                        ?>
                    </p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                <div class="flex flex-wrap gap-4">
                    <button onclick="showCreateUserModal()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>Add New User
                    </button>
                    <button onclick="showBulkActions()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        <i class="fas fa-users mr-2"></i>Bulk Actions
                    </button>
                    <button onclick="exportUsers()" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                        <i class="fas fa-download mr-2"></i>Export Users
                    </button>
                    <button onclick="showRoleManagement()" class="bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">
                        <i class="fas fa-user-cog mr-2"></i>Manage Roles
                    </button>
                </div>
            </div>

            <!-- Filters and Search -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h3 class="text-lg font-semibold mb-4">Filter Users</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                        <input type="text" id="userSearch" placeholder="Search by name or email..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select id="roleFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Roles</option>
                            <option value="1">Admin</option>
                            <option value="2">General Director</option>
                            <option value="3">Department Director</option>
                            <option value="4">Team Leader</option>
                            <option value="5">Employee</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select id="departmentFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Departments</option>
                            <option value="1">Finance</option>
                            <option value="2">Human Resources</option>
                            <option value="3">IT</option>
                            <option value="4">Operations</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <button onclick="applyFilters()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mr-2">
                        Apply Filters
                    </button>
                    <button onclick="clearFilters()" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                        Clear Filters
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">All Users</h3>
                        <div class="flex items-center space-x-2">
                            <label class="text-sm text-gray-600">Show:</label>
                            <select class="border border-gray-300 rounded px-2 py-1 text-sm">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <span class="text-sm text-gray-600">entries</span>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto" id="usersTable">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left">
                                        <input type="checkbox" id="selectAll" class="rounded">
                                    </th>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Name</th>
                                    <th class="px-4 py-2 text-left">Username</th>
                                    <th class="px-4 py-2 text-left">Role</th>
                                    <th class="px-4 py-2 text-left">Department</th>
                                    <th class="px-4 py-2 text-left">Team</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Created</th>
                                    <th class="px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($users) && !empty($users)): ?>
                                    <?php foreach ($users as $user): ?>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-2">
                                                <input type="checkbox" class="user-checkbox rounded" value="<?php echo $user['id']; ?>">
                                            </td>
                                            <td class="px-4 py-2 font-medium"><?php echo htmlspecialchars($user['id']); ?></td>
                                            <td class="px-4 py-2">
                                                <div class="flex items-center">
                                                    <div class="h-8 w-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm mr-3">
                                                        <?php echo strtoupper(substr($user['name'] ?? $user['username'], 0, 1)); ?>
                                                    </div>
                                                    <?php echo htmlspecialchars($user['name'] ?? $user['username']); ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2"><?php echo htmlspecialchars($user['username']); ?></td>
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
                                                <?php
                                                $deptNames = [1 => 'Finance', 2 => 'HR', 3 => 'IT', 4 => 'Operations'];
                                                echo $user['department_id'] ? ($deptNames[$user['department_id']] ?? 'Unknown') : 'N/A';
                                                ?>
                                            </td>
                                            <td class="px-4 py-2"><?php echo $user['team_id'] ? "Team {$user['team_id']}" : 'N/A'; ?></td>
                                            <td class="px-4 py-2">
                                                <?php if ($user['is_active'] ?? true): ?>
                                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Active</span>
                                                <?php else: ?>
                                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4 py-2 text-sm text-gray-600">
                                                <?php echo date('M j, Y', strtotime($user['created_at'] ?? 'now')); ?>
                                            </td>
                                            <td class="px-4 py-2">
                                                <div class="flex space-x-2">
                                                    <a href="https://raportet.rks-gov.net/users/<?php echo $user['id']; ?>" 
                                                       class="text-blue-600 hover:underline text-sm">View</a>
                                                    <a href="https://raportet.rks-gov.net/users/<?php echo $user['id']; ?>/edit" 
                                                       class="text-green-600 hover:underline text-sm">Edit</a>
                                                    <button onclick="deleteUser(<?php echo $user['id']; ?>)" 
                                                            class="text-red-600 hover:underline text-sm">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                                            No users found. <button onclick="showCreateUserModal()" class="text-blue-600 hover:underline">Add your first user</button>
                                        </td>
                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            Showing 1 to <?php echo isset($users) ? count($users) : 0; ?> of <?php echo isset($users) ? count($users) : 0; ?> entries
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Previous</button>
                            <button class="px-3 py-1 bg-blue-600 text-white rounded text-sm">1</button>
                            <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Next</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create User Modal -->
    <div id="createUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen">
            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4">Add New User</h3>
                <form action="https://raportet.rks-gov.net/users/create" method="POST" id="createUserForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <input type="text" name="username" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select name="role_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="5">Employee</option>
                            <option value="4">Team Leader</option>
                            <option value="3">Department Director</option>
                            <option value="2">General Director</option>
                            <option value="1">Admin</option>
                        </select>
                    </div>
                    <div class="flex space-x-4">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create User</button>
                        <button type="button" onclick="hideCreateUserModal()" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        function showCreateUserModal() {
            document.getElementById('createUserModal').classList.remove('hidden');
        }

        function hideCreateUserModal() {
            document.getElementById('createUserModal').classList.add('hidden');
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                // Submit delete request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'https://raportet.rks-gov.net/users/' + userId + '/delete';
                document.body.appendChild(form);
                form.submit();
            }
        }

        function applyFilters() {
            const searchTerm = document.getElementById('userSearch').value.toLowerCase();
            const roleFilter = document.getElementById('roleFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            const departmentFilter = document.getElementById('departmentFilter').value;
            
            const rows = document.querySelectorAll('#usersTable tbody tr');
            
            rows.forEach(row => {
                const name = row.cells[2].textContent.toLowerCase();
                const username = row.cells[3].textContent.toLowerCase();
                const role = row.cells[4].querySelector('span').textContent;
                const status = row.cells[7].querySelector('span').textContent;
                
                let show = true;
                
                if (searchTerm && !name.includes(searchTerm) && !username.includes(searchTerm)) {
                    show = false;
                }
                
                if (roleFilter && !role.includes(roleFilter)) {
                    show = false;
                }
                
                if (statusFilter && ((statusFilter === '1' && !status.includes('Active')) || 
                    (statusFilter === '0' && !status.includes('Inactive')))) {
                    show = false;
                }
                
                row.style.display = show ? '' : 'none';
            });
        }

        function clearFilters() {
            document.getElementById('userSearch').value = '';
            document.getElementById('roleFilter').value = '';
            document.getElementById('statusFilter').value = '';
            document.getElementById('departmentFilter').value = '';
            
            const rows = document.querySelectorAll('#usersTable tbody tr');
            rows.forEach(row => row.style.display = '');
        }

        function showBulkActions() {
            alert('Bulk actions functionality would be implemented here');
        }

        function exportUsers() {
            window.location.href = 'https://raportet.rks-gov.net/users/export';
        }

        function showRoleManagement() {
            alert('Role management functionality would be implemented here');
        }

        // Select all functionality
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(checkbox => checkbox.checked = this.checked);
        });

        // Search functionality
        document.getElementById('userSearch').addEventListener('input', applyFilters);
        document.getElementById('roleFilter').addEventListener('change', applyFilters);
        document.getElementById('statusFilter').addEventListener('change', applyFilters);
        document.getElementById('departmentFilter').addEventListener('change', applyFilters);
    </script>
</body>
</html>