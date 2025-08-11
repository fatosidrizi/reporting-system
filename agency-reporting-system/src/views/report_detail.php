<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Detail - Agency Reporting System</title>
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
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="mb-4">
                        <a href="https://raportet.rks-gov.net/reports" class="text-blue-600 hover:underline">&larr; Back to Reports</a>
                    </div>
                    
                    <h2 class="text-2xl font-bold mb-4"><?php echo htmlspecialchars($reportData['title']); ?></h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-600">Report Type</p>
                            <p class="font-semibold capitalize"><?php echo htmlspecialchars($reportData['type']); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <span class="inline-block bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm font-semibold">
                                <?php echo htmlspecialchars($reportData['status']); ?>
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Submitted At</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($reportData['submitted_at'] ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Report ID</p>
                            <p class="font-semibold">#<?php echo htmlspecialchars($reportData['id']); ?></p>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Content</h3>
                        <div class="bg-gray-50 p-4 rounded border">
                            <p class="whitespace-pre-wrap"><?php echo htmlspecialchars($reportData['content']); ?></p>
                        </div>
                    </div>
                    
                    <div class="flex space-x-4">
                        <a href="https://raportet.rks-gov.net/reports/<?php echo $reportData['id']; ?>/edit" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Edit Report
                        </a>
                        <a href="https://raportet.rks-gov.net/reports" 
                           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            Back to Reports
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <h2 class="text-xl font-bold text-red-600 mb-2">Report Not Found</h2>
                    <p class="text-gray-600 mb-4">The requested report could not be found.</p>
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