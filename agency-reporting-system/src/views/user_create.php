<?php
// Get ministries and departments for dropdowns (with fallback)
$ministries = [];
$departments = [];

try {
    $ministryModel = new \App\Models\Ministry();
    $departmentModel = new \App\Models\Department();
    $ministries = $ministryModel->getAll();
    $departments = $departmentModel->getAll();
} catch (Exception $e) {
    // Fallback if enhanced database structure not yet applied
    $ministries = [
        ['id' => 1, 'name' => 'Default Ministry'],
    ];
    $departments = [
        ['id' => 1, 'name' => 'Default Department', 'ministry_id' => 1],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User - Agency Reporting System</title>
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
                <h2 class="text-2xl font-bold">Create New User</h2>
                <a href="https://raportet.rks-gov.net/users" 
                   class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Back to Users
                </a>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="https://raportet.rks-gov.net/users/create" id="createUserForm">
                    <!-- Basic Information -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                <input type="text" id="name" name="name" required 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                <input type="email" id="email" name="email" required 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="position" class="block text-sm font-medium text-gray-700 mb-2">Position/Title</label>
                                <input type="text" id="position" name="position" 
                                       value="<?php echo htmlspecialchars($_POST['position'] ?? ''); ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Role and Organization -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Role and Organization</h3>
                        
                        <div class="mb-4">
                            <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                            <select id="role_id" name="role_id" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select a role...</option>
                                <option value="1" <?php echo ($_POST['role_id'] ?? '') == '1' ? 'selected' : ''; ?>>Admin</option>
                                <option value="2" <?php echo ($_POST['role_id'] ?? '') == '2' ? 'selected' : ''; ?>>Ministry Director</option>
                                <option value="3" <?php echo ($_POST['role_id'] ?? '') == '3' ? 'selected' : ''; ?>>Department Director</option>
                                <option value="4" <?php echo ($_POST['role_id'] ?? '') == '4' ? 'selected' : ''; ?>>Team Leader</option>
                                <option value="5" <?php echo ($_POST['role_id'] ?? '') == '5' ? 'selected' : ''; ?>>Employee</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="ministry_id" class="block text-sm font-medium text-gray-700 mb-2">Ministry/Agency *</label>
                                <select id="ministry_id" name="ministry_id" required 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select a ministry...</option>
                                    <?php foreach ($ministries as $ministry): ?>
                                        <option value="<?php echo $ministry['id']; ?>" 
                                                <?php echo ($_POST['ministry_id'] ?? '') == $ministry['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($ministry['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div>
                                <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department *</label>
                                <select id="department_id" name="department_id" required 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select a department...</option>
                                    <?php foreach ($departments as $department): ?>
                                        <option value="<?php echo $department['id']; ?>" 
                                                data-ministry="<?php echo $department['ministry_id']; ?>"
                                                <?php echo ($_POST['department_id'] ?? '') == $department['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($department['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Security -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Security</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                                <input type="password" id="password" name="password" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <p class="text-xs text-gray-500 mt-1">Minimum 6 characters</p>
                            </div>
                            
                            <div>
                                <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                                <input type="password" id="confirm_password" name="confirm_password" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex space-x-4">
                        <button type="submit" 
                                class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Create User
                        </button>
                        <a href="https://raportet.rks-gov.net/users" 
                           class="bg-gray-600 text-white py-2 px-6 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                    </div>
                </form>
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

        // Filter departments based on selected ministry
        document.getElementById('ministry_id').addEventListener('change', function() {
            const selectedMinistry = this.value;
            const departmentSelect = document.getElementById('department_id');
            const options = departmentSelect.querySelectorAll('option');
            
            // Reset department selection
            departmentSelect.value = '';
            
            // Show/hide department options based on ministry
            options.forEach(option => {
                if (option.value === '') {
                    option.style.display = 'block'; // Keep the "Select a department..." option
                } else {
                    const optionMinistry = option.getAttribute('data-ministry');
                    option.style.display = (optionMinistry === selectedMinistry) ? 'block' : 'none';
                }
            });
        });

        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password && confirmPassword && password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
                this.style.borderColor = '#ef4444';
            } else {
                this.setCustomValidity('');
                this.style.borderColor = '#d1d5db';
            }
        });

        // Form submission validation
        document.getElementById('createUserForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            // Validate password match
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match');
                return false;
            }
            
            // Validate password length
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long');
                return false;
            }
            
            // Validate department belongs to selected ministry
            const ministryId = document.getElementById('ministry_id').value;
            const departmentSelect = document.getElementById('department_id');
            const selectedDepartment = departmentSelect.options[departmentSelect.selectedIndex];
            
            if (selectedDepartment.value && selectedDepartment.getAttribute('data-ministry') !== ministryId) {
                e.preventDefault();
                alert('Selected department does not belong to the selected ministry');
                return false;
            }
        });

        // Initialize department filtering on page load
        document.addEventListener('DOMContentLoaded', function() {
            const ministrySelect = document.getElementById('ministry_id');
            if (ministrySelect.value) {
                ministrySelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>
</html>
