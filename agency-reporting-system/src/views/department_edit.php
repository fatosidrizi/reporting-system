<?php
// Only admin can edit departments
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    echo "Access Denied - Only administrators can edit departments";
    exit();
}

// Get all ministries for the dropdown
$ministryModel = new \App\Models\Ministry();
$ministries = $ministryModel->getAll();

// Get all users who could be directors (role 3 = Department Director)
$userModel = new \App\Models\User();
$potentialDirectors = $userModel->getByRole(3); // Department Directors
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Department - Agency Reporting System</title>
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
            <div class="max-w-2xl mx-auto">
                <!-- Page Header -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Edit Department</h1>
                            <p class="text-gray-600 mt-2">Update department information and assign director</p>
                        </div>
                        <a href="https://raportet.rks-gov.net/departments" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            ← Back to Departments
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

                <!-- Edit Department Form -->
                <div class="bg-white rounded-lg shadow p-6">
                    <form method="POST" action="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>/update" class="space-y-6">
                        <!-- Institution Selection -->
                        <div>
                            <label for="ministry_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Institution <span class="text-red-500">*</span>
                            </label>
                            <select id="ministry_id" 
                                    name="ministry_id" 
                                    required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select an institution</option>
                                <?php foreach ($ministries as $ministry): ?>
                                    <option value="<?php echo $ministry['id']; ?>" 
                                            <?php echo ($department['ministry_id'] == $ministry['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ministry['name'] . ' (' . $ministry['code'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Department Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Department Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="<?php echo htmlspecialchars($department['name'] ?? ''); ?>"
                                   required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Enter department name">
                        </div>

                        <!-- Department Code -->
                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                                Department Code <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="code" 
                                   name="code" 
                                   value="<?php echo htmlspecialchars($department['code'] ?? ''); ?>"
                                   required 
                                   maxlength="10"
                                   pattern="[A-Z0-9]+"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="e.g., DEP001, IT, HR"
                                   style="text-transform: uppercase;">
                            <p class="text-sm text-gray-500 mt-1">Use uppercase letters and numbers only (max 10 characters)</p>
                        </div>

                        <!-- Director Assignment -->
                        <div>
                            <label for="director_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Department Director
                            </label>
                            <select id="director_id" 
                                    name="director_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select a director (optional)</option>
                                <?php foreach ($potentialDirectors as $director): ?>
                                    <option value="<?php echo $director['id']; ?>" 
                                            <?php echo ($department['director_id'] == $director['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($director['name'] . ' (' . $director['email'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-sm text-gray-500 mt-1">Only users with "Department Director" role are listed</p>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                      placeholder="Enter department description (optional)"><?php echo htmlspecialchars($department['description'] ?? ''); ?></textarea>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <a href="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>" 
                               class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Update Department
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Current Department Info -->
                <div class="bg-blue-50 rounded-lg p-4 mt-6">
                    <h3 class="text-lg font-medium text-blue-900 mb-2">Current Department Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-blue-800">Institution:</span>
                            <span class="text-blue-700">
                                <?php echo htmlspecialchars($department['ministry_name'] ?? 'Unknown'); ?>
                            </span>
                        </div>
                        <div>
                            <span class="font-medium text-blue-800">Created:</span>
                            <span class="text-blue-700">
                                <?php echo isset($department['created_at']) ? date('M j, Y', strtotime($department['created_at'])) : 'Unknown'; ?>
                            </span>
                        </div>
                        <div>
                            <span class="font-medium text-blue-800">Last Updated:</span>
                            <span class="text-blue-700">
                                <?php echo isset($department['updated_at']) ? date('M j, Y', strtotime($department['updated_at'])) : 'Never'; ?>
                            </span>
                        </div>
                        <div>
                            <span class="font-medium text-blue-800">Total Users:</span>
                            <span class="text-blue-700">
                                <?php 
                                $departmentUsers = $userModel->findByDepartment($department['id']);
                                echo count($departmentUsers) . ' users';
                                ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6 mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="https://raportet.rks-gov.net/departments/<?php echo $department['id']; ?>" 
                           class="block bg-blue-600 text-white px-4 py-3 rounded hover:bg-blue-700 text-center">
                            👁️ View Department
                        </a>
                        <a href="https://raportet.rks-gov.net/users/create?department_id=<?php echo $department['id']; ?>" 
                           class="block bg-green-600 text-white px-4 py-3 rounded hover:bg-green-700 text-center">
                            👤 Add Employee
                        </a>
                        <a href="https://raportet.rks-gov.net/reports?department_id=<?php echo $department['id']; ?>" 
                           class="block bg-purple-600 text-white px-4 py-3 rounded hover:bg-purple-700 text-center">
                            📊 View Reports
                        </a>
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

            // Auto-uppercase the code field
            const codeField = document.getElementById('code');
            if (codeField) {
                codeField.addEventListener('input', function(e) {
                    e.target.value = e.target.value.toUpperCase();
                });
            }
        });
    </script>
</body>
</html>
