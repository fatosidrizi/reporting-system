<?php
// Only admin can create departments
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    echo "Access Denied - Only administrators can create departments";
    exit();
}

// Get ministries for dropdown
$ministryModel = new \App\Models\Ministry();
$ministries = $ministryModel->getAll();

$selectedMinistryId = $_GET['ministry_id'] ?? ($_POST['ministry_id'] ?? null);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Department - Agency Reporting System</title>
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
                <h2 class="text-2xl font-bold">Create New Department</h2>
                <a href="https://raportet.rks-gov.net/departments<?php echo $selectedMinistryId ? '?ministry_id=' . $selectedMinistryId : ''; ?>" 
                   class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Back to Departments
                </a>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="https://raportet.rks-gov.net/departments/create" id="createDepartmentForm">
                    <!-- Basic Information -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                        
                        <div class="mb-4">
                            <label for="ministry_id" class="block text-sm font-medium text-gray-700 mb-2">Parent Institution *</label>
                            <select id="ministry_id" name="ministry_id" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select an institution...</option>
                                <?php foreach ($ministries as $ministry): ?>
                                    <option value="<?php echo $ministry['id']; ?>" 
                                            <?php echo $selectedMinistryId == $ministry['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ministry['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Department Name *</label>
                                <input type="text" id="name" name="name" required 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                       placeholder="e.g., Human Resources, Finance, IT Support, etc."
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Department Code *</label>
                                <input type="text" id="code" name="code" required 
                                       value="<?php echo htmlspecialchars($_POST['code'] ?? ''); ?>"
                                       placeholder="e.g., HR, FIN, IT, etc."
                                       maxlength="20"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <p class="text-xs text-gray-500 mt-1">Short code (max 20 characters)</p>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea id="description" name="description" rows="3"
                                      placeholder="Brief description of the department's role and responsibilities..."
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>
                    </div>

                    <!-- Organizational Structure -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Organizational Structure</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="budget_code" class="block text-sm font-medium text-gray-700 mb-2">Budget Code</label>
                                <input type="text" id="budget_code" name="budget_code" 
                                       value="<?php echo htmlspecialchars($_POST['budget_code'] ?? ''); ?>"
                                       placeholder="e.g., 1234-HR-2025"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="cost_center" class="block text-sm font-medium text-gray-700 mb-2">Cost Center</label>
                                <input type="text" id="cost_center" name="cost_center" 
                                       value="<?php echo htmlspecialchars($_POST['cost_center'] ?? ''); ?>"
                                       placeholder="e.g., CC-001"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information (Optional)</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Office Location</label>
                                <input type="text" id="location" name="location" 
                                       value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>"
                                       placeholder="e.g., Building A, Floor 3, Room 301"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Department Phone</label>
                                <input type="tel" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                       placeholder="+383 XX XXX XXX"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Department Email</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                   placeholder="department@institution.gov.net"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="flex space-x-4">
                        <button type="submit" 
                                class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Create Department
                        </button>
                        <a href="https://raportet.rks-gov.net/departments<?php echo $selectedMinistryId ? '?ministry_id=' . $selectedMinistryId : ''; ?>" 
                           class="bg-gray-600 text-white py-2 px-6 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
            
            <!-- Quick Tips -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-lg font-medium text-blue-900 mb-2">💡 Quick Tips</h3>
                <ul class="text-blue-800 space-y-1">
                    <li>• Department codes should be unique within each institution</li>
                    <li>• After creating a department, you can assign employees and a director</li>
                    <li>• Budget and cost center codes help with financial tracking and reporting</li>
                    <li>• All fields except institution, name and code are optional and can be updated later</li>
                </ul>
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

        // Auto-generate code from name
        document.getElementById('name').addEventListener('input', function() {
            const name = this.value;
            const codeField = document.getElementById('code');
            
            // Only auto-generate if code field is empty
            if (!codeField.value) {
                // Extract first letters of words and convert to uppercase
                const words = name.trim().split(/\s+/);
                let code = '';
                
                words.forEach(word => {
                    if (word.length > 0) {
                        code += word.charAt(0).toUpperCase();
                    }
                });
                
                // Limit to 20 characters
                code = code.substring(0, 20);
                codeField.value = code;
            }
        });

        // Code field validation
        document.getElementById('code').addEventListener('input', function() {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9-]/g, '');
        });

        // Form submission validation
        document.getElementById('createDepartmentForm').addEventListener('submit', function(e) {
            const ministryId = document.getElementById('ministry_id').value;
            const name = document.getElementById('name').value.trim();
            const code = document.getElementById('code').value.trim();
            
            if (!ministryId) {
                e.preventDefault();
                alert('Please select a parent institution');
                return false;
            }
            
            if (!name) {
                e.preventDefault();
                alert('Department name is required');
                return false;
            }
            
            if (!code) {
                e.preventDefault();
                alert('Department code is required');
                return false;
            }
            
            if (code.length < 2) {
                e.preventDefault();
                alert('Department code must be at least 2 characters long');
                return false;
            }
        });
    </script>
</body>
</html>
