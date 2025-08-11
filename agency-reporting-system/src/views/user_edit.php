<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Agency Reporting System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <?php
    // Get ministries and departments for dropdowns
    $ministryModel = new \App\Models\Ministry();
    $departmentModel = new \App\Models\Department();
    $ministries = $ministryModel->getAll();
    $departments = $departmentModel->getAll();
    ?>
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
            <?php if (isset($userData) && $userData): ?>
                <h2 class="text-2xl font-bold mb-6">Edit User</h2>
                
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <form method="POST" action="https://raportet.rks-gov.net/users/<?php echo $userData['id']; ?>/update">
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo htmlspecialchars($userData['name']); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo htmlspecialchars($userData['email']); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div class="mb-4">
                            <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                            <select id="role_id" name="role_id" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1" <?php echo $userData['role_id'] == 1 ? 'selected' : ''; ?>>Admin</option>
                                <option value="2" <?php echo $userData['role_id'] == 2 ? 'selected' : ''; ?>>Ministry Director</option>
                                <option value="3" <?php echo $userData['role_id'] == 3 ? 'selected' : ''; ?>>Department Director</option>
                                <option value="4" <?php echo $userData['role_id'] == 4 ? 'selected' : ''; ?>>Team Leader</option>
                                <option value="5" <?php echo $userData['role_id'] == 5 ? 'selected' : ''; ?>>Employee</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="ministry_id" class="block text-sm font-medium text-gray-700 mb-2">Institution</label>
                            <select id="ministry_id" name="ministry_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Institution (Optional)</option>
                                <?php foreach ($ministries as $ministry): ?>
                                    <option value="<?php echo $ministry['id']; ?>" 
                                            <?php echo ($userData['ministry_id'] == $ministry['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ministry['name'] . ' (' . $ministry['code'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                            <select id="department_id" name="department_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Department (Optional)</option>
                                <?php foreach ($departments as $department): ?>
                                    <option value="<?php echo $department['id']; ?>" 
                                            data-ministry="<?php echo $department['ministry_id']; ?>"
                                            <?php echo ($userData['department_id'] == $department['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($department['ministry_name'] . ' - ' . $department['name'] . ' (' . $department['code'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-2">Employee ID</label>
                            <input type="text" id="employee_id" name="employee_id" 
                                   value="<?php echo htmlspecialchars($userData['employee_id'] ?? ''); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="Enter employee ID (optional)">
                        </div>
                        
                        <div class="mb-4">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="Enter phone number (optional)">
                        </div>
                        
                        <div class="mb-6">
                            <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="is_active" name="is_active" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1" <?php echo ($userData['is_active'] == 1) ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?php echo ($userData['is_active'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>

                        <!-- Password Change Section -->
                        <div class="mb-6 border-t pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                            <p class="text-sm text-gray-600 mb-4">Leave password fields empty if you don't want to change the password.</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                                    <input type="password" id="new_password" name="new_password" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <p class="text-xs text-gray-500 mt-1">Minimum 6 characters</p>
                                </div>
                                
                                <div>
                                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex space-x-4">
                            <button type="submit" 
                                    class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Update User
                            </button>
                            <a href="https://raportet.rks-gov.net/users/<?php echo $userData['id']; ?>" 
                               class="bg-gray-600 text-white py-2 px-6 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <h2 class="text-xl font-bold text-red-600 mb-2">User Not Found</h2>
                    <p class="text-gray-600 mb-4">The requested user could not be found or you don't have permission to edit it.</p>
                    <a href="https://raportet.rks-gov.net/users" 
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Back to Users
                    </a>
                </div>
            <?php endif; ?>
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

            // Department filtering based on selected ministry
            const ministrySelect = document.getElementById('ministry_id');
            const departmentSelect = document.getElementById('department_id');
            
            if (ministrySelect && departmentSelect) {
                const allDepartments = Array.from(departmentSelect.options);
                
                ministrySelect.addEventListener('change', function() {
                    const selectedMinistry = this.value;
                    
                    // Clear department selection
                    departmentSelect.value = '';
                    
                    // Remove all options except the first one
                    while (departmentSelect.options.length > 1) {
                        departmentSelect.remove(1);
                    }
                    
                    // Add departments that belong to selected ministry
                    allDepartments.forEach(function(option) {
                        if (option.value === '') return; // Skip the default option
                        
                        const optionMinistry = option.getAttribute('data-ministry');
                        if (!selectedMinistry || optionMinistry === selectedMinistry) {
                            departmentSelect.appendChild(option.cloneNode(true));
                        }
                    });
                });
                
                // Trigger initial filtering
                ministrySelect.dispatchEvent(new Event('change'));
            }
        });

        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (newPassword && confirmPassword && newPassword !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
                this.style.borderColor = '#ef4444';
            } else {
                this.setCustomValidity('');
                this.style.borderColor = '#d1d5db';
            }
        });

        // Form submission validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            // If either password field has content, both must match
            if (newPassword || confirmPassword) {
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match');
                    return false;
                }
                
                if (newPassword.length < 6) {
                    e.preventDefault();
                    alert('Password must be at least 6 characters long');
                    return false;
                }
            }
        });
    </script>
</body>
</html>
