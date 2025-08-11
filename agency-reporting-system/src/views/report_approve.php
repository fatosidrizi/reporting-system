<?php 
$title = "Approve Report"; 
$userRole = $_SESSION['role_id'] ?? 5;
include 'layout.php'; 
?>

<div class="min-h-screen bg-gray-100">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Approve Report</h2>
                <a href="/reports" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Back to Reports
                </a>
            </div>
            
            <?php if (isset($message)): ?>
                <div class="mb-4 p-4 <?php echo $messageType === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> rounded">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow">
                <div class="p-6">
                    <?php if (isset($report)): ?>
                        <!-- Report Details -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-4">Report Details</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">ID</label>
                                    <p class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($report['id']); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Status</label>
                                    <p class="mt-1">
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm">
                                            <?php echo ucfirst(htmlspecialchars($report['status'])); ?>
                                        </span>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Title</label>
                                    <p class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($report['title']); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Type</label>
                                    <p class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($report['type']); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Submitted By</label>
                                    <p class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($report['user_name'] ?? 'Unknown'); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Submitted At</label>
                                    <p class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($report['created_at'] ?? 'N/A'); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Report Content -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-900 whitespace-pre-wrap"><?php echo htmlspecialchars($report['content']); ?></p>
                            </div>
                        </div>
                        
                        <!-- Review Comments (if any) -->
                        <?php if (!empty($report['review_comments'])): ?>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Team Leader Review Comments</label>
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                    <p class="text-sm text-blue-900 whitespace-pre-wrap"><?php echo htmlspecialchars($report['review_comments']); ?></p>
                                    <?php if (!empty($report['reviewed_at'])): ?>
                                        <p class="text-xs text-blue-600 mt-2">Reviewed on: <?php echo htmlspecialchars($report['reviewed_at']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Approval Form -->
                        <form method="POST" action="/reports/<?php echo $report['id']; ?>/approve">
                            <div class="mb-6">
                                <label for="approval_comments" class="block text-sm font-medium text-gray-700 mb-2">
                                    Approval Comments <span class="text-red-500">*</span>
                                </label>
                                <textarea id="approval_comments" name="approval_comments" rows="4" required
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Enter your approval comments..."><?php echo htmlspecialchars($report['approval_comments'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-6">
                                <label for="action" class="block text-sm font-medium text-gray-700 mb-2">
                                    Approval Action <span class="text-red-500">*</span>
                                </label>
                                <select id="action" name="action" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Action</option>
                                    <option value="approved">Approve Report</option>
                                    <option value="needs_revision">Return for Revision</option>
                                    <option value="rejected">Reject Report</option>
                                </select>
                            </div>
                            
                            <div class="flex justify-end space-x-4">
                                <a href="/reports" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
                                    Cancel
                                </a>
                                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                                    Submit Approval
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <p class="text-gray-500">Report not found or you don't have permission to approve this report.</p>
                            <a href="/reports" class="text-blue-600 hover:underline mt-2">Back to Reports</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
