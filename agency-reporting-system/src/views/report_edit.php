<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Report - Agency Reporting System</title>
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
            <?php if (isset($reportData) && $reportData): ?>
                <h2 class="text-2xl font-bold mb-6">Edit Report</h2>
                
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <form method="POST" action="https://raportet.rks-gov.net/reports/<?php echo $reportData['id']; ?>/edit">
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Report Title</label>
                            <input type="text" id="title" name="title" required 
                                   value="<?php echo htmlspecialchars($reportData['title']); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div class="mb-4">
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                            <select id="type" name="type" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="daily" <?php echo $reportData['type'] === 'daily' ? 'selected' : ''; ?>>Daily</option>
                                <option value="weekly" <?php echo $reportData['type'] === 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                                <option value="monthly" <?php echo $reportData['type'] === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                <option value="yearly" <?php echo $reportData['type'] === 'yearly' ? 'selected' : ''; ?>>Yearly</option>
                                <option value="custom" <?php echo $reportData['type'] === 'custom' ? 'selected' : ''; ?>>Custom</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Report Content</label>
                            <textarea id="content" name="content" rows="8" required 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Enter your report content here..."><?php echo htmlspecialchars($reportData['content']); ?></textarea>
                        </div>
                        
                        <div class="flex space-x-4">
                            <button type="submit" 
                                    class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Update Report
                            </button>
                            <a href="https://raportet.rks-gov.net/reports/<?php echo $reportData['id']; ?>" 
                               class="bg-gray-600 text-white py-2 px-6 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <h2 class="text-xl font-bold text-red-600 mb-2">Report Not Found</h2>
                    <p class="text-gray-600 mb-4">The requested report could not be found or you don't have permission to edit it.</p>
                    <a href="https://raportet.rks-gov.net/reports" 
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Back to Reports
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
