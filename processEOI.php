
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
        <?php include 'banner.inc'; ?>
        <?php
            if (isset($_POST["First_Name"])) {
                require_once ("settings.php"); // Connection info

                $conn = mysqli_connect($host, $user, $pwd, $sql_db); // Create a connection to the database
               
                if (!$conn) {  // Checks if connection is successful
                    echo "<p>Database connection failure</p>";
                } else {
                    $errMsg = "";
                    $validateResult = true; // Assumes no errors first

                    if (isset($_POST["Job_Reference_Number"])) {
                        $jobref = sanitize($_POST["Job_Reference_Number"]);
                        if ($jobref === "") {
                            $errMsg .= "<p>Please get your job reference number from the [Jobs] pagel.</p>";
                        }
                        elseif (!preg_match("/^[Jj]{1}\d{4}/", $jobref)) { // Checks if input matches the regular expression
                            $errMsg .= "<p>Job Reference Number does not match our records</p>";
                        }
                    } else {
                        $errMsg .= "<p>Please get your job reference number from the [Jobs] pagek.</p>";
                    }
                    
                    if (isset($_POST["First_Name"])) {
                        $fname = sanitize($_POST["First_Name"]);
                        if ($fname === "") {
                            $errMsg .= "<p>Please enter your first name.</p>";
                        }
                        elseif (!preg_match("/^[a-zA-Z ]+$/", $fname)) { // Checks if input matches the regular expression
                            $errMsg .= "<p>Only letters{A-Z} and spaces{ } are accepted for First Name.</p>";
                        }
                    } else {
                        $errMsg .= "<p>Please enter your first name.</p>";
                    }

                    if (isset($_POST["Last_Name"])) {
                        $lname = sanitize($_POST["Last_Name"]);
                        if ($lname === "") {
                            $errMsg .= "<p>Please enter your last name.</p>";
                        }
                        elseif (!preg_match("/^[a-zA-Z ]+$/", $lname)) { // Checks if input matches the regular expression
                            $errMsg .= "<p>Only letters{A-Z} and spaces{ } are accepted for Last Name.</p>";
                        }
                    } else {
                        $errMsg .= "<p>Please enter your last name.</p>";
                    }

                    if (isset($_POST["Date_of_Birth"])) {
                        $dob = sanitize($_POST["Date_of_Birth"]);
                         
                        if ($dob === "") {
                            $errMsg .= "<p>Please enter your date of birth.</p>";
                        }

                        elseif (!preg_match("/^\d{2}\/\d{2}\/\d{4}$/", $dob)) {
                            $errMsg .= "<p>Invalid date format. Please follow [dd/mm/yyyy] format.</p>";
                        }

                        else {
                            list($day, $month, $year) = explode('/', $dob); // Splits the date into day, month and year
                            if (!checkdate($month, $day, $year)) { // Checks if the date is invalid (e.g 32/12/2004)
                                $errMsg .= "<p>$dob is an invalid date. Please enter a valid date.</p>";
                            }
                            
                            else {
                                $dobDate = DateTime::createFromFormat('d/m/Y', $dob);
                                $today = new DateTime(); // Gets today's date
                                $age = $today->diff($dobDate)->y; // Calculates the difference between today's date and the birthdate in years.

                                if ($age < 15) {
                                    $errMsg .= "<p>Your age can not be younger than 15.</p>";
                                }
        
                                elseif ($age > 80) {
                                    $errMsg .= "<p>Your age can not be older than 80.</p>";
                                }
                            }
                        }
                    } else {
                        $errMsg .= "<p>Please enter your date of birth.</p>";
                    }

                    if (isset($_POST["Gender"])) {
                        $gender = sanitize($_POST["Gender"]);
                        if ($gender === "") {
                            $errMsg .= "<p>Please select your gender.</p>";
                        }
                    } else {
                        $errMsg .= "<p>Please select your gender.</p>";
                    }

                    if (isset($_POST["Street_Address"])) {
                        $street = sanitize($_POST["Street_Address"]);
                        if ($street === "") {
                            $errMsg .= "<p>Please enter your street address.</p>";
                        }
                    } else {
                        $errMsg .= "<p>Please enter your street address.</p>";
                    }
                    
                    if (isset($_POST["Suburb/Town"])) {
                        $suburb = sanitize($_POST["Suburb/Town"]);
                        if ($suburb === "") {
                            $errMsg .= "<p>Please enter your suburb/town.</p>";
                        }
                    } else {
                        $errMsg .= "<p>Please enter your suburb/town.</p>";
                    }

                    $postcodeValidation = true;
                    
                    if (isset($_POST["State"])) {
                        $state = sanitize($_POST["State"]);
                        if ($state === "") {
                            $errMsg .= "<p>Please select your state.</p>";
                            $postcodeValidation = false;
                        }
                    } else {
                        $errMsg .= "<p>Please select your state.</p>";
                        $postcodeValidation = false;
                    }

                    if (isset($_POST["Postcode"])) {
                        $postcode = sanitize($_POST["Postcode"]);
                        if ($postcode === "") {
                            $errMsg .= "<p>Please select your postcode.</p>";
                            $postcodeValidation = false;
                        }
                        elseif (!preg_match("/^\d{4}$/", $postcode)) {
                            $errMsg .= "<p>Only numbers are accepted for Postcode.</p>";
                            $postcodeValidation = false;
                        }
                    } else {
                        $errMsg .= "<p>Please select your postcode.</p>";
                        $postcodeValidation = false;
                    }

                    if ($postcodeValidation) { 
                        switch ($state) { // Validates the first digit of the postcode depending on the state
                            case "Victoria":
                                if (!postcodeMatch2(3, 8)) {
                                    $errMsg .= "<p>The postcode for Victoria always starts with 3 or 8.</p>";
                                }
                                break;
                            case "New South Wales":
                                if (!postcodeMatch2(1, 2)) {
                                    $errMsg .= "<p>The postcode for New South Wales always starts with 1 or 2.</p>";
                                }
                                break;
                            case "Queensland":
                                if (!postcodeMatch2(4, 9)) {
                                    $errMsg .= "<p>The postcode for Queensland always starts with 4 or 9.</p>";
                                }
                                break;
                            case "Western Australia":
                                if (!postcodeMatch1(6)) {
                                    $errMsg .= "<p>The postcode for Western Australia always starts with 6.</p>";
                                }
                                break;
                            case "South Australia":
                                if (!postcodeMatch1(5)) {
                                    $errMsg .= "<p>The postcode for South Australia always starts with 5.</p>";
                                }
                                break;
                            case "Tasmania":
                                if (!postcodeMatch1(7)) {
                                    $errMsg .= "<p>The postcode for Tasmania always starts with 7.</p>";
                                }
                                break;
                            case "Nothern Territory":
                            case "Australian Capital Territory":
                                if (!postcodeMatch1(0)) {
                                    $errMsg .= "<p>The postcode for " + $state + " always starts with 0.</p>";
                                }
                                break;
                        }
                    }

                    if (isset($_POST["Email_Address"])) {
                        $email = sanitize($_POST["Email_Address"]);
                        if ($email === "") {
                            $errMsg .= "<p>Please enter your email.</p>";
                        }
                        elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z.]+$/", $email)) {  // Checks if input matches the regular expression
                            $errMsg .= "<p>Invalid email format. \nExample format: [siew@yahoo.com]</p>";
                        }
                    } else {
                        $errMsg .= "<p>Please enter your email.</p>";
                    }

                    if (isset($_POST["Phone_Number"])) {
                        $phone = sanitize($_POST["Phone_Number"]);
                        if ($phone === "") {
                            $errMsg .= "<p>Please enter your phone number.</p>";
                        }
                        elseif (!preg_match("/^[0-9 ]{8,12}$/", $phone)) {  // Checks if input matches the regular expression
                            $errMsg .= "<p>Invalid phone number format.\nExample format: [60 123456789]</p>";
                        }
                    } else {
                        $errMsg .= "<p>Please enter your phone number.</p>";
                    }

                    if (isset($_POST["Skills_1"])) {
                        $skills1 = sanitize($_POST["Skills_1"]);
                    } else {
                        $skills1 = "";
                    }

                    if (isset($_POST["Skills_2"])) {
                        $skills2 = sanitize($_POST["Skills_2"]);
                    } else {
                        $skills2 = "";
                    }

                    if (isset($_POST["Skills_3"])) {
                        $skills3 = sanitize($_POST["Skills_3"]);
                    } else {
                        $skills3 = "";
                    }

                    if (isset($_POST["Skills_4"])) {
                        $skills4 = sanitize($_POST["Skills_4"]);
                    } else {
                        $skills4 = "";
                    }

                    if (isset($_POST["Other_Skills"])) {
                        $otherskills = sanitize($_POST["Other_Skills_Description"]);
                        if ($otherskills === "") {
                            $errMsg .= "<p>You have checked [Other skills]. It can not be empty.</p>";
                        }
                    } else {
                        $otherskills = "";
                    }

                    // Checks if no skills are checked
                    if (!isset($_POST["Skills_1"]) && !isset($_POST["Skills_2"]) && !isset($_POST["Skills_3"]) && !isset($_POST["Skills_4"]) && !isset($_POST["Other_Skills"])) {
                        $errMsg .= "<p>You need to check at least one skill.</p>";
                    }
                    
                    if ($errMsg != "") { // If there are error messages, query won't be sent to database
                        echo "<h1 class=\"process-header\">Validation Errors</h1>";
                        echo "<section class=\"validation-errors\">$errMsg</section>";
                        $validateResult = false;
                    }

                    if ($validateResult) { // If no errors in validation
                        $sql_table="eoi";

                        // SQL command to create table
                        $fieldDefinition="EOI_Number INT NOT NULL AUTO_INCREMENT PRIMARY KEY, Job_Reference_Number VARCHAR(5) NOT NULL , First_Name VARCHAR(20) NOT NULL , Last_Name VARCHAR(20) NOT NULL, Street_Address VARCHAR(40) NOT NULL, Suburb_Town VARCHAR(40) NOT NULL, State VARCHAR(30) NOT NULL, Postcode INT(4) NOT NULL, Email_Address VARCHAR(50) NOT NULL, Phone_Number VARCHAR(12) NOT NULL, Skill_1 VARCHAR(55) NULL, Skill_2 VARCHAR(55) NULL, Skill_3 VARCHAR(55) NULL, Skill_4 VARCHAR(55) NULL, Other_Skills TEXT NULL, Status VARCHAR(7) NOT NULL";
                        
                        // Checks if table does not exist, create it if so
                        $sqlString = "show tables like '$sql_table'";
                        $result = mysqli_query($conn, $sqlString);
                        // Checks if any tables of this name
                        if(mysqli_num_rows($result)==0) {
                            echo "<section class=\"sqltable-center\"><p class=\"sqltable-no\">Table does not exist - Creating Table $sql_table.</p></section>";
                            $sqlString = "CREATE TABLE " . $sql_table . "(" . $fieldDefinition . ")";
                            $result2 = mysqli_query($conn, $sqlString);
                            // Checks if the table was created
                            if($result2 === false) {
                                echo "<section class=\"sqltable-center\"><p class=\"sqltable-no\">Unable to create Table $sql_table.". mysqli_errno($conn) . ":". mysqli_error($conn) ." </p></section>";
                            } else {
                            // Display an operation successful message
                            echo "<section class=\"sqltable-center\"><p class=\"sqltable-ok\">Table $sql_table created.</p></section>";
                            }

                        } else {
                            // Display an operation successful message
                            echo "<section class=\"sqltable-center\"><p class=\"sqltable-ok\">Table $sql_table already exists.</p></section>";
                        }

                        // Set up the SQL command to insert data into the table
                        $query = "INSERT INTO $sql_table (Job_Reference_Number, First_Name, Last_Name, Street_Address, Suburb_Town, State, Postcode, Email_Address, Phone_Number, Skill_1, Skill_2, Skill_3, Skill_4, Other_Skills, Status) VALUES ('$jobref', '$fname', '$lname', '$street', '$suburb', '$state', $postcode, '$email', '$phone', '$skills1', '$skills2', '$skills3', '$skills4', '$otherskills', 'New')";
                        
                        // Execute the query and store result into the result pointer
                        $resultQuery = mysqli_query($conn, $query);

                        // Checks if the execution was successful
                        if (!$resultQuery) {
                            echo "<h1 class=\"process-header\">Query Error</h1>";
                            echo "<section class=\"sqltable-center\"><p class=\"sqltable-no\">Something is wrong with $query</p></section>";
                        } else {
                            $eoi_number = mysqli_insert_id($conn);
                            echo "<h1 class=\"process-header\">Successful Submission</h1>";
                            // Display an operation successful message
                            echo "<section class=\"sqltable-center\"><p class=\"sqltable-ok\">Successfully submitted form application under EOI number: $eoi_number.</p></section>";
                        }
                        // Close the database connection
                        mysqli_close($conn);
                    }
                }
            } else {
                header("Location: apply.php");  // Redirects to application page if processEOI.php is accessed directly
            }
                
            function sanitize($str) { // Removes trailing/trailing spaces, backslashes and HTML control characters.
                $str = trim($str); // Removes leading and trailing spaces,
                $str = stripslashes($str); // Removes backslashes
                $str = preg_replace('/[[:cntrl:]]/', '', $str); // Removes HTML control characters
                $sanitized_str = preg_replace("/'/", '', $str); // Removes quotation marks
                return $sanitized_str;
            }

            function postcodeMatch1($n1) {
                $postcode = sanitize($_POST["Postcode"]);
                if (!preg_match("/^[" . $n1 . "]\d{3}/", $postcode)) { // Checks if input matches the regular expression
                    return false;
                }
                return true;
            }

            function postcodeMatch2($n1, $n2) {
                $postcode = sanitize($_POST["Postcode"]);
                if (!preg_match("/^[" . $n1 . "|" . $n2 . "]\d{3}/", $postcode)) { // Checks if input matches the regular expression
                    return false;
                }
                return true;
            }
        ?>
    </main>
    <?php include 'footer.inc'; ?> <!-- Footer -->
</body>
</html>