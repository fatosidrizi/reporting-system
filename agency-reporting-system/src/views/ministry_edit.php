<?php
// Only admin can edit ministries
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    echo "Access Denied - Only administrators can edit institutions";
    exit();
}

// Get all users who could be directors (role 2 = Ministry Director)
$userModel = new \App\Models\User();
$potentialDirectors = $userModel->getByRole(2); // Ministry Directors
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Institution - Agency Reporting System</title>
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
            <div class="max-w-2xl mx-auto">
                <!-- Page Header -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Edit Institution</h1>
                            <p class="text-gray-600 mt-2">Update institution information and assign director</p>
                        </div>
                        <a href="https://raportet.rks-gov.net/ministries" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            ← Back to Institutions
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

                <!-- Edit Institution Form -->
                <div class="bg-white rounded-lg shadow p-6">
                    <form method="POST" action="https://raportet.rks-gov.net/ministries/<?php echo $ministry['id']; ?>/update" class="space-y-6">
                        <!-- Institution Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Institution Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="<?php echo htmlspecialchars($ministry['name'] ?? ''); ?>"
                                   required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Enter institution name">
                        </div>

                        <!-- Institution Code -->
                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                                Institution Code <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="code" 
                                   name="code" 
                                   value="<?php echo htmlspecialchars($ministry['code'] ?? ''); ?>"
                                   required 
                                   maxlength="10"
                                   pattern="[A-Z0-9]+"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="e.g., MIN001, HEALTH, EDU"
                                   style="text-transform: uppercase;">
                            <p class="text-sm text-gray-500 mt-1">Use uppercase letters and numbers only (max 10 characters)</p>
                        </div>

                        <!-- Director Assignment -->
                        <div>
                            <label for="director_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Institution Director
                            </label>
                            <select id="director_id" 
                                    name="director_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select a director (optional)</option>
                                <?php foreach ($potentialDirectors as $director): ?>
                                    <option value="<?php echo $director['id']; ?>" 
                                            <?php echo ($ministry['director_id'] == $director['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($director['name'] . ' (' . $director['email'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-sm text-gray-500 mt-1">Only users with "Ministry Director" role are listed</p>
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
                                      placeholder="Enter institution description (optional)"><?php echo htmlspecialchars($ministry['description'] ?? ''); ?></textarea>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <a href="https://raportet.rks-gov.net/ministries/<?php echo $ministry['id']; ?>" 
                               class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Update Institution
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Current Institution Info -->
                <div class="bg-blue-50 rounded-lg p-4 mt-6">
                    <h3 class="text-lg font-medium text-blue-900 mb-2">Current Institution Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-blue-800">Created:</span>
                            <span class="text-blue-700">
                                <?php echo isset($ministry['created_at']) ? date('M j, Y', strtotime($ministry['created_at'])) : 'Unknown'; ?>
                            </span>
                        </div>
                        <div>
                            <span class="font-medium text-blue-800">Last Updated:</span>
                            <span class="text-blue-700">
                                <?php echo isset($ministry['updated_at']) ? date('M j, Y', strtotime($ministry['updated_at'])) : 'Never'; ?>
                            </span>
                        </div>
                        <div>
                            <span class="font-medium text-blue-800">Departments:</span>
                            <span class="text-blue-700">
                                <?php 
                                $ministryModel = new \App\Models\Ministry();
                                $departments = $ministryModel->getDepartments($ministry['id']);
                                echo count($departments) . ' departments';
                                ?>
                            </span>
                        </div>
                        <div>
                            <span class="font-medium text-blue-800">Total Users:</span>
                            <span class="text-blue-700">
                                <?php 
                                $users = $ministryModel->getUsers($ministry['id']);
                                echo count($users) . ' users';
                                ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6 mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="https://raportet.rks-gov.net/ministries/<?php echo $ministry['id']; ?>" 
                           class="block bg-blue-600 text-white px-4 py-3 rounded hover:bg-blue-700 text-center">
                            👁️ View Institution
                        </a>
                        <a href="https://raportet.rks-gov.net/departments/create?ministry_id=<?php echo $ministry['id']; ?>" 
                           class="block bg-green-600 text-white px-4 py-3 rounded hover:bg-green-700 text-center">
                            🏢 Add Department
                        </a>
                        <a href="https://raportet.rks-gov.net/users/create?ministry_id=<?php echo $ministry['id']; ?>" 
                           class="block bg-purple-600 text-white px-4 py-3 rounded hover:bg-purple-700 text-center">
                            👤 Add User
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
