<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Detail - Agency Reporting System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-blue-600 text-white p-4">
            <div class="container mx-auto flex justify-between items-center">
                <h1 class="text-xl font-bold">Agency Reporting System</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">
                        Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                    </span>
                    <div class="space-x-2">
                        <a href="https://raportet.rks-gov.net/" class="hover:underline">Dashboard</a>
                        <a href="https://raportet.rks-gov.net/reports" class="hover:underline">Reports</a>
                        <a href="https://raportet.rks-gov.net/users" class="hover:underline">Users</a>
                        <a href="https://raportet.rks-gov.net/logout" class="bg-blue-800 px-4 py-2 rounded">Logout</a>
                    </div>
                </div>
            </div>
        </nav>
        
        <div class="container mx-auto p-6">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($userData) && $userData): ?>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="mb-4">
                        <a href="https://raportet.rks-gov.net/users" class="text-blue-600 hover:underline">&larr; Back to Users</a>
                    </div>
                    
                    <h2 class="text-2xl font-bold mb-4"><?php echo htmlspecialchars($userData['name']); ?></h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($userData['email']); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Role ID</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($userData['role_id']); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Department ID</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($userData['department_id'] ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Team ID</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($userData['team_id'] ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <?php if ($userData['is_active']): ?>
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-semibold">Active</span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm font-semibold">Inactive</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Created At</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($userData['created_at'] ?? 'N/A'); ?></p>
                        </div>
                    </div>
                    
                    <div class="flex space-x-4">
                        <a href="https://raportet.rks-gov.net/users/<?php echo $userData['id']; ?>/edit" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Edit User
                        </a>
                        <a href="https://raportet.rks-gov.net/users" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            Back to Users
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <h2 class="text-xl font-bold text-red-600 mb-2">User Not Found</h2>
                    <p class="text-gray-600 mb-4">The requested user could not be found.</p>
                    <a href="https://raportet.rks-gov.net/users" 
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Back to Users
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
