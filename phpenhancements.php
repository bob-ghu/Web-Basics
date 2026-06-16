<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="PHP Enhancements Page">
    <meta name="keywords" content="enhancements">
    <meta name="author" content="Siew Yat Fei">
    <title>HyperTech - PHP Enhancements</title>
    <link href="styles/style2.css" rel="stylesheet">
    <link rel="icon" href="images/company-logo.png" type="image/x-icon">
    <script src="scripts/enhancements.js"></script>
</head>
<body>
    <?php include 'nav_menu.inc'; ?> <!-- Navigation Menu -->
    <main id="main">
        <?php include 'banner.inc'; ?> <!-- Banner on Bottom Right -->
        <section class="enhancements-header">
            <h1>PHP Enhancements</h1>
        </section>
        <section class="color-change-details fade-in-move-section">
            <h2>Manager Login Page</h2>
            <p>- Before accessing the EOI Management Page, the user must login through the <a href="login.php">Manager Login Page</a>.</p>
            <p>- The Username and Password are checked with the [managerlogin] database, and the user is let through if it matches one of the accounts.</p>
            <p>- Once logged in, the user won't have to login again during the same session unless they logged out.</p>
        </section>
        <section class="color-change-details fade-in-move-section php-enhance">
            <h2>Sort EOI Table Records Alphabetically/Numerically (Ascending/Descending)</h2>
            <p>- In <a href="manage.php">EOI Management Page</a>, after querying a table, a form will appear that allows the table to be sorted.</p>
            <p>- It can be sorted alphabetically by First Name or numerically by EOI Number.</p>
        </section>
    </main>
    <?php include 'footer.inc'; ?> <!-- Footer -->
</body>
</html>