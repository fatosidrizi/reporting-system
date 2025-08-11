<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <title>Agency Reporting System</title>
</head>
<body>
    <header>
        <h1>Agency Reporting System</h1>
        <nav>
            <ul>
                <li><a href="/dashboard.php">Dashboard</a></li>
                <li><a href="/report_list.php">Reports</a></li>
                <li><a href="/user_management.php">User Management</a></li>
                <li><a href="/logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <?php include($view); ?>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Agency Reporting System. All rights reserved.</p>
    </footer>
    <script src="/assets/js/script.js"></script>
</body>
</html>