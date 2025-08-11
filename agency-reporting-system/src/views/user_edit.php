<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Agency Reporting System</title>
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
                    <form method="POST" action="https://raportet.rks-gov.net/users/<?php echo $userData['id']; ?>/edit">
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
                        
                        <div class="mb-6">
                            <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                            <select id="role_id" name="role_id" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1" <?php echo $userData['role_id'] == 1 ? 'selected' : ''; ?>>Admin</option>
                                <option value="2" <?php echo $userData['role_id'] == 2 ? 'selected' : ''; ?>>General Director</option>
                                <option value="3" <?php echo $userData['role_id'] == 3 ? 'selected' : ''; ?>>Department Director</option>
                                <option value="4" <?php echo $userData['role_id'] == 4 ? 'selected' : ''; ?>>Team Leader</option>
                                <option value="5" <?php echo $userData['role_id'] == 5 ? 'selected' : ''; ?>>Employee</option>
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
                                <option value="1" <?php echo $userData['role_id'] == 1 ? 'selected' : ''; ?>>Admin</option>
                                <option value="2" <?php echo $userData['role_id'] == 2 ? 'selected' : ''; ?>>General Director</option>
                                <option value="3" <?php echo $userData['role_id'] == 3 ? 'selected' : ''; ?>>Department Director</option>
                                <option value="4" <?php echo $userData['role_id'] == 4 ? 'selected' : ''; ?>>Team Leader</option>
                                <option value="5" <?php echo $userData['role_id'] == 5 ? 'selected' : ''; ?>>Employee</option>
                            </select>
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
