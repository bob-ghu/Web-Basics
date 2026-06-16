<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<meta name="description" content="Manager Login Page">
    <meta name="keywords" content="login, manager">
    <meta name="author" content="Siew Yat Fei">
    <title>HyperTech - Manager Login</title>
    <link href="styles/style2.css" rel="stylesheet">
    <link rel="icon" href="images/company-logo.png" type="image/x-icon">
	<script src="scripts/enhancements.js"></script>
</head>
<body>
    <?php include 'nav_menu.inc'; ?> <!-- Navigation Menu -->
    <main id="main">
        <?php include 'banner.inc'; ?> <!-- Banner on Bottom Right -->
        <h1 class="login-header">Manager Login</h1>
        <section class="form-container fade-in-move-section">
            <form action="login.php" method="post" class="login-form">
                <fieldset>
                    <legend>Login</legend>
                    <section class="username-password">
                        <section>
                            <p><label for="username">Username:</label></p>
                            <p><input type="text" id="username" name="Username" maxlength="20" size="24" placeholder="SiewMG" required></p>
                            <p class="hint">Hint: SiewMG</p>
                        </section>
                        <section>
                            <p><label for="password">Password:</label></p>
                            <p><input type="password" id="password" name="Password" maxlength="20" size="24" placeholder="Password" required></p>
                            <p class="hint">Hint: Password</p>
                        </section>
                    </section>
                    <section class="login-submit">
                        <input type="submit" value="Login">
                    </section>
                </fieldset>
            </form>
        </section>
        <?php
            session_start(); // Start the session

            if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) { // If user has logged in once during session, they don't have to login again
                header('Location: manage.php');
                exit;
            }

            // Check if the form is submitted
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Get the form data
                $username = sanitize($_POST['Username']);
                $password = sanitize($_POST['Password']);

                require_once ("settings.php"); // Connection info
                
                $sql_table = "eoi";

                $conn = @mysqli_connect($host, $user, $pwd, $sql_db); // Create a connection to the database
                
                if (!$conn) { 
                    echo "<p class=\"error\">Database connection failure.</p>";
                }
                else {
                    // Query to search for records matching both Username and Password
                    $query = "SELECT * FROM managerlogin WHERE Username = '$username' AND Password = '$password'";
                    $result =  @mysqli_query($conn, $query);
                    if (!$result) {
                        echo "<p>Something went wrong in the query.</p>";
                    } else {
                        if ($result->num_rows > 0) { // Checks if any records match the query
                            // Output data of each row
                            while($row = $result->fetch_assoc()) {
                                // Store session data
                                $_SESSION["id"] = $row["id"];
                            }
                            $_SESSION['loggedin'] = true; // User won't have to login again until they logout in the same session

                            header("Location: manage.php"); // Redirect to EOI Management Page
                        } else {
                            echo "Invalid username or password."; 
                        }
                    }
                    mysqli_close($conn); // Close the database connection
                }
            }

            function sanitize($str) { // Removes trailing/trailing spaces, backslashes and HTML control characters.
                $str = trim($str); // Removes leading and trailing spaces,
                $str = stripslashes($str); // Removes backslashes
                $str = preg_replace('/[[:cntrl:]]/', '', $str); // Removes HTML control characters
                $sanitized_str = preg_replace("/'/", '', $str); // Removes quotation marks
                return $sanitized_str;
            }
        ?>
    </main>
    <?php include 'footer.inc'; ?> <!-- Footer -->
</body>
</html>