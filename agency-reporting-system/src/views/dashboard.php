<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Agency Reporting System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-blue-600 text-white p-4">
            <div class="container mx-auto flex justify-between items-center">
                <h1 class="text-xl font-bold">Agency Reporting System</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">
                        Welcome, <?php 
                        echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); 
                        $roleNames = [1 => 'Admin', 2 => 'General Director', 3 => 'Department Director', 4 => 'Team Leader', 5 => 'Employee'];
                        echo ' (' . ($roleNames[$_SESSION['role_id']] ?? 'Unknown') . ')';
                        ?>
                    </span>
                    <div class="space-x-2">
                        <a href="https://raportet.rks-gov.net/" class="hover:underline bg-blue-800 px-3 py-1 rounded">Dashboard</a>
                        <a href="https://raportet.rks-gov.net/reports" class="hover:underline">Reports</a>
                        <?php if ($_SESSION['role_id'] == 1): ?>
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
                                    <a href="https://raportet.rks-gov.net/roles" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">🎭 Roles</a>
                                </div>
                            </div>
                        <?php endif; ?>
                        <a href="https://raportet.rks-gov.net/logout" class="bg-blue-800 px-4 py-2 rounded">Logout</a>
                    </div>
                </div>
            </div>
        </nav>
        
        <div class="container mx-auto p-6">
            <?php
            $userRole = $_SESSION['role_id'];
            $roleNames = [1 => 'Admin', 2 => 'General Director', 3 => 'Department Director', 4 => 'Team Leader', 5 => 'Employee'];
            ?>
            
            <h2 class="text-2xl font-bold mb-6"><?php echo $roleNames[$userRole]; ?> Dashboard</h2>
            
            <?php if ($userRole == 1): // Admin ?>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-blue-600">Total Users</h3>
                        <p class="text-3xl font-bold">12</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-green-600">Total Reports</h3>
                        <p class="text-3xl font-bold">85</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-yellow-600">Pending Reports</h3>
                        <p class="text-3xl font-bold">15</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-purple-600">Departments</h3>
                        <p class="text-3xl font-bold">4</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-4">System Management</h3>
                        <div class="space-y-2">
                            <?php if ($userRole == 1): // Only show user management to admin ?>
                                <a href="https://raportet.rks-gov.net/users" class="block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Manage Users</a>
                            <?php else: ?>
                                <div class="block bg-gray-300 text-gray-600 px-4 py-2 rounded cursor-not-allowed">Manage Users (Admin Only)</div>
                            <?php endif; ?>
                            <a href="https://raportet.rks-gov.net/reports" class="block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">View All Reports</a>
                            <button class="block w-full bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Manage Departments</button>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
                        <div class="space-y-2 text-sm">
                            <p class="text-gray-600">• New user registered: Alice Employee</p>
                            <p class="text-gray-600">• Report approved: Monthly Budget Review</p>
                            <p class="text-gray-600">• Department created: Operations</p>
                        </div>
                    </div>
                </div>
                
            <?php elseif ($userRole == 2): // General Director ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-red-600">Pending Review</h3>
                        <p class="text-3xl font-bold">8</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-yellow-600">Under Review</h3>
                        <p class="text-3xl font-bold">12</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-green-600">Approved</h3>
                        <p class="text-3xl font-bold">65</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-semibold mb-4">Reports by Status</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="https://raportet.rks-gov.net/reports?status=pending" class="block bg-red-100 p-4 rounded hover:bg-red-200">
                            <h4 class="font-medium text-red-800">Pending Reports (8)</h4>
                            <p class="text-sm text-red-600">Requires immediate attention</p>
                        </a>
                        <a href="https://raportet.rks-gov.net/reports?status=reviewed" class="block bg-yellow-100 p-4 rounded hover:bg-yellow-200">
                            <h4 class="font-medium text-yellow-800">Reviewed Reports (12)</h4>
                            <p class="text-sm text-yellow-600">Ready for final approval</p>
                        </a>
                        <a href="https://raportet.rks-gov.net/reports?status=approved" class="block bg-green-100 p-4 rounded hover:bg-green-200">
                            <h4 class="font-medium text-green-800">Approved Reports (65)</h4>
                            <p class="text-sm text-green-600">Completed reports</p>
                        </a>
                    </div>
                </div>
                
            <?php elseif ($userRole == 3): // Department Director ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-blue-600">Department Reports</h3>
                        <p class="text-3xl font-bold">24</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-orange-600">Pending Approval</h3>
                        <p class="text-3xl font-bold">6</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-green-600">Approved</h3>
                        <p class="text-3xl font-bold">18</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-semibold mb-4">Department Overview</h3>
                    <div class="space-y-4">
                        <a href="https://raportet.rks-gov.net/reports?department=mine" class="block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View Department Reports</a>
                        <button class="block w-full bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">Approve Pending Reports</button>
                    </div>
                </div>
                
            <?php elseif ($userRole == 4): // Team Leader ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-blue-600">Team Reports</h3>
                        <p class="text-3xl font-bold">15</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-yellow-600">Pending Review</h3>
                        <p class="text-3xl font-bold">4</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-green-600">Reviewed</h3>
                        <p class="text-3xl font-bold">11</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-semibold mb-4">Team Management</h3>
                    <div class="space-y-4">
                        <a href="https://raportet.rks-gov.net/reports?team=mine" class="block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View Team Reports</a>
                        <button class="block w-full bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Review Pending Reports</button>
                        <a href="https://raportet.rks-gov.net/reports/create" class="block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Create New Report</a>
                    </div>
                </div>
                
            <?php else: // Employee ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-blue-600">My Reports</h3>
                        <p class="text-3xl font-bold">8</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2 text-yellow-600">Pending</h3>
                        <p class="text-3xl font-bold">2</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-semibold mb-4">My Actions</h3>
                    <div class="space-y-4">
                        <a href="https://raportet.rks-gov.net/reports/create" class="block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Submit New Report</a>
                        <a href="https://raportet.rks-gov.net/reports?user=me" class="block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View My Reports</a>
                    </div>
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
        });
    </script>
</body>
</html>