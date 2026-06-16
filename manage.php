<?php 
    session_start(); // Start session
    ob_start(); // Start output buffering
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<meta name="description" content="EOI Management Page">
    <meta name="keywords" content="manage, eoi">
    <meta name="author" content="Siew Yat Fei">
    <title>HyperTech - EOI Management</title>
    <link href="styles/style2.css" rel="stylesheet">
    <link rel="icon" href="images/company-logo.png" type="image/x-icon">
	<script src="scripts/enhancements.js"></script>
</head>
<body>
    <?php include 'nav_menu.inc'; ?> <!-- Navigation Menu -->
    <main id="main">
		<h1 class="manage-header">EOI Management</h1>
        <form method="post" action="manage.php">
            <section class="logout">
                <input type="submit" value="Logout" name="Logout" id="logout">
            </section>
        </form>
        <section class="form-container fade-in-move-section">
            <form method="post" action="manage.php" class="manage-form">
                <section class="display-all">
                    <input type="submit" value="Display All EOIs" name="Display_All" id="display-all">
                </section>
                <fieldset>
                    <legend>Filter Result By</legend>
                    <section class="job-ref-query">
                        <p>
                            <label for="jobrefquery">Job Reference Number:</label>
                            <select id="jobrefquery" name="Job_Reference_Query">
                                <option value="">Please Select</option>
                                <option value="J8888">J8888</option>
                                <option value="J2222">J2222</option>
                            </select>
                        </p>
                        <p><input type="submit" value="Filter" name="Job_Reference_Query_Submit"></p>
                    </section>
                    <section class="name-query">
                        <p>
                            <label for="fnamequery">First Name:</label>
                            <input type="text" name="First_Name" id="fnamequery" maxlength="20" placeholder="Bob">
                            <label for="lnamequery">and/or Last Name:</label>
                            <input type="text" name="Last_Name" id="lnamequery" maxlength="20" placeholder="Fry">
                        </p>
                        <p><input type="submit" value="Filter" name="Name_Submit"></p>
                    </section>
                </fieldset>
                <fieldset>
                    <legend>Update Data</legend>
                    <section class="delete-eoi">
                        <p>
                            <label for="jobrefdelete">Delete all EOIs with a specified Job Reference Number:</label>
                            <select id="jobrefdelete" name="Delete_EOIs">
                                <option value="">Please Select</option>
                                <option value="J8888">J8888</option>
                                <option value="J2222">J2222</option>
                            </select>
                        </p>
                        <p><input type="submit" value="Delete" name="Delete_Button"></p>
                    </section>
                    <section class="update-status">
                        <p>
                            <label for="eoinumber">Update status by EOI Number:</label>
                            <input type="text" name="EOI_Number" id="eoinumber" placeholder="EOI Number">
                            <select id="updatestatus" name="Update_Status">
                                <option value="New">New</option>
                                <option value="Current">Current</option>
                                <option value="Final">Final</option>
                            </select>
                        </p>
                        <p><input type="submit" value="Update" name="Update_Button"></p>
                    </section>
                </fieldset>
            </form>
        </section>
    </main>
    <?php
        // Redirects to login.php if manage.php is accessed directly or if user hasn't logged in yet.
        if (isset($_POST["Logout"]) || $_SESSION["loggedin"] == false) {
            $_SESSION["loggedin"] = false;
            header('Location: login.php');
            exit;
        }

		require_once ("settings.php"); // Connection info
        
        $sql_table = "eoi";

        $conn = @mysqli_connect($host, $user, $pwd, $sql_db); // Create a connection to the database

        if (isset($_POST["Display_All"])) {
            $_SESSION["showSort"] = true;
            $query = "SELECT * FROM $sql_table"; // Displays all records in eoi table
            $_SESSION["query"] = $query;
        }

        if (isset($_POST["Job_Reference_Query_Submit"])) {
            $_SESSION["showSort"] = true;
            $jobref = sanitize($_POST["Job_Reference_Query"]);
            if ($jobref === "") {
                echo "<p class=\"error\">Please select a Job Reference Number to filter by.</p>";
                $_SESSION["showSort"] = false;
            } else {
                $query = "SELECT * FROM $sql_table WHERE Job_Reference_Number = '$jobref'"; // Displays all records under selected job reference number
                $_SESSION["query"] = $query;
            }
        }

        if (isset($_POST["Name_Submit"])) {
            $_SESSION["showSort"] = true;
            $fname = sanitize($_POST["First_Name"]);
            $lname = sanitize($_POST["Last_Name"]);

            if ($fname !== "" && $lname !== "") {
                $query = "SELECT * FROM $sql_table WHERE First_Name = '$fname' AND Last_Name = '$lname'"; // Displys all records under the same First Name and Last Name
                $_SESSION["query"] = $query;
            }

            elseif ($fname !== "") {
                $query = "SELECT * FROM $sql_table WHERE First_Name = '$fname'"; // Displys all records under the same First Name
                $_SESSION["query"] = $query;
            }

            elseif ($lname !== "") {
                $query = "SELECT * FROM $sql_table WHERE Last_Name = '$lname'"; // Displys all records under the same Last Name
                $_SESSION["query"] = $query;
            }

            else {
                echo "<p class=\"error\">Please enter a First Name and/or Last Name to filter by.</p>";
                $_SESSION["showSort"] = false;
            }
        }

        if (isset($_POST["Delete_Button"])) {
            $_SESSION["showSort"] = false;
            $jobrefdelete = sanitize($_POST["Delete_EOIs"]);
            if ($jobrefdelete === "") {
                echo "<p class=\"error\">Please select a Job Reference Number to delete.</p>";
            } else {
                $deleteQuery = "DELETE FROM $sql_table WHERE Job_Reference_Number = '$jobrefdelete'"; // Deletes all records under the selected Job Reference Number
                $deleteResult = mysqli_query($conn, $deleteQuery);

                if (!$deleteResult) {
                    echo "<p class=\"error\">Error deleting EOIs with Job Reference Number: $jobrefdelete.</p>";
                }
                elseif (mysqli_affected_rows($conn) == 0) {
                    echo "<p class=\"error\">There are no records delete under Job Reference Number: $jobrefdelete.</p>";
                }
                else {
                    echo "<p class=\"error\">EOIs with Job Reference Number: $jobrefdelete was deleted successfully.</p>";
                }
            }
        }

        if (isset($_POST["Update_Button"])) {
            $_SESSION["showSort"] = false;
            $eoinumber = sanitize($_POST["EOI_Number"]);
            $status = sanitize($_POST["Update_Status"]);
            
            if ($eoinumber !== "" && is_numeric($eoinumber)) {
                $updateQuery = "UPDATE $sql_table SET Status = '$status' WHERE EOI_Number = '$eoinumber'"; // Updates the status of the record under the entered EOI NUmber
                $updateResult = mysqli_query($conn, $updateQuery);
    
                if (!$updateResult) {
                    echo "<p class=\"error\">Error updating status for EOI Number: $eoinumber.</p>";
                }
                elseif (mysqli_affected_rows($conn) == 0) {
                    echo "<p class=\"error\">There are no records to update under EOI Number: $eoinumber.</p>";
                }
                else {
                    echo "<p class=\"error\">Status updated successfully for EOI Number: $eoinumber to status: $status.</p>";
                }
            }
            elseif ($eoinumber === "") {
                echo "<p class=\"error\">Please enter an EOI number to update it's status.</p>";
            }
            elseif (!is_numeric($eoinumber)) {
                echo "<p class=\"error\">Only numbers are accepted for EOI Number</p>";
            }
        }

        if (isset($_POST["Ascending_Alphabet"])) { // Sort First Name Ascendingly
            $query = $_SESSION["query"];
            $query .= " ORDER BY First_Name ASC";
        }

        elseif (isset($_POST["Descending_Alphabet"])) { // Sort First Name Descendingly
            $query = $_SESSION["query"];
            $query .= " ORDER BY First_Name DESC";
        }

        elseif (isset($_POST["Ascending_Numbers"])) { // Sort EOI Numbers Ascendingly
            $query = $_SESSION["query"];
            $query .= " ORDER BY EOI_Number ASC";
        }

        elseif (isset($_POST["Descending_Numbers"])) { // Sort EOI Numbers Descendingly
            $query = $_SESSION["query"];
            $query .= " ORDER BY EOI_Number DESC";
        }
        
        // Checks if connection is successful
        if (!$conn) { 
            echo "<p class=\"error\">Database connection failure.</p>";
        }
        else {
            $result =  @mysqli_query($conn, $query);
            if (!$result) {} // Checks if query failed
            else {  
                if (mysqli_num_rows($result) > 0) { // Checks if any records exist
                    echo "<section class=\"sort-container\"> 
                        <form method=\"post\" action=\"manage.php\" class=\"sort-form\">
                        <section>
                        <h2 class=\"sort\">Sort Alphabetically by First Name:</h2>
                        <button type=\"submit\" name=\"Ascending_Alphabet\">Ascending (A-Z)</button>
                        <button type=\"submit\" name=\"Descending_Alphabet\">Descending (Z-A)</button>
                        </section>
                        <section>
                        <h2 class=\"sort\">Sort Numerically by EOI Number:</h2>
                        <button type=\"submit\" name=\"Ascending_Numbers\">Ascending (1-999)</button>
                        <button type=\"submit\" name=\"Descending_Numbers\">Descending (999-1)</button>
                        </section>
                        </form></section>"; // Display sort form
                    echo "<table border=\"1\" class=\"table\">\n"; // Display table
                    echo "<tr>\n"
                        ."<th scope=\"col\">EOI Number</th>\n"
                        ."<th scope=\"col\">Job Reference Number</th>\n"
                        ."<th scope=\"col\">First Name</th>\n"
                        ."<th scope=\"col\">Last Name</th>\n"
                        ."<th scope=\"col\">Street Address</th>\n"
                        ."<th scope=\"col\">Suburb/Town</th>\n"
                        ."<th scope=\"col\">State</th>\n"
                        ."<th scope=\"col\">Postcode</th>\n"
                        ."<th scope=\"col\">Email Address</th>\n"
                        ."<th scope=\"col\">Phone Number</th>\n"
                        ."<th scope=\"col\">Skills 1</th>\n"
                        ."<th scope=\"col\">Skills 2</th>\n"
                        ."<th scope=\"col\">Skills 3</th>\n"
                        ."<th scope=\"col\">Skills 4</th>\n"
                        ."<th scope=\"col\">Other Skills</th>\n"
                        ."<th scope=\"col\">Status</th>\n"
                        ."</tr>\n";
                        
                    while ($row = mysqli_fetch_assoc($result)) { // Fills in table data
                        echo "<tr>\n"
                            ."<td>",$row["EOI_Number"],"</td>\n"
                            ."<td>",$row["Job_Reference_Number"],"</td>\n"
                            ."<td>",$row["First_Name"],"</td>\n"
                            ."<td>",$row["Last_Name"],"</td>\n"
                            ."<td>",$row["Street_Address"],"</td>\n"
                            ."<td>",$row["Suburb_Town"],"</td>\n"
                            ."<td>",$row["State"],"</td>\n"
                            ."<td>",$row["Postcode"],"</td>\n"
                            ."<td>",$row["Email_Address"],"</td>\n"
                            ."<td>",$row["Phone_Number"],"</td>\n"
                            ."<td>",$row["Skill_1"],"</td>\n"
                            ."<td>",$row["Skill_2"],"</td>\n"
                            ."<td>",$row["Skill_3"],"</td>\n"
                            ."<td>",$row["Skill_4"],"</td>\n"
                            ."<td>",$row["Other_Skills"],"</td>\n"
                            ."<td>",$row["Status"],"</td>\n"
                            ."</tr>";
                    }
                    echo "</table>\n";
                    mysqli_free_result($result); // Frees up the memory, after using the result pointer
                } 
                else { // If unsuccessful query operation
                    echo "<p class=\"error\">No records found for the given query.</p>";
                }
            }
            mysqli_close($conn); // Close the database connection
        }

        function sanitize($str) { // Removes leading/trailing spaces, backslashes and HTML control characters.
            $str = trim($str); // Removes leading and trailing spaces,
            $str = stripslashes($str); // Removes backslashes
            $sanitized_str = preg_replace('/[[:cntrl:]]/', '', $str); // Removes HTML control characters
            $sanitized_str = preg_replace("/'/", '', $str); // Removes quotation marks
            return $sanitized_str;
        }
	?>
</body>
</html>
<?php
    ob_end_flush(); // Send the buffered output and turn off output buffering
?>