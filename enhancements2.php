<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="JavaScript Enhancements Page">
    <meta name="keywords" content="javascript, enhancements">
    <meta name="author" content="Siew Yat Fei">
    <title>HyperTech - JavaScript Enhancements</title>
    <link href="styles/style.css" rel="stylesheet">
    <link rel="icon" href="images/company-logo.png" type="image/x-icon">
    <script src="scripts/enhancements.js"></script>
</head>
<body>
    <?php include 'nav_menu.inc'; ?> <!-- Navigation Menu -->
    <main id="main">
        <?php include 'banner.inc'; ?> <!-- Banner on Bottom Right -->
        <section class="enhancements-header">
            <h1>JavaScript Enhancements</h1>
        </section>
        <section class="fade-in-details fade-in-move-section">
            <h2>Navigation Underline Display</h2>
            <p>- When the user navigates through the website using the Navigation Bar, the navigation text of the current page will be underlined. </p>
            <p>- This is achieved by using [document.title] to check the user's currently viewed page and using [.style.textDecoration] to change the styling of the navigation text.</p>
            <p>- Every page including this one has the dynamic display. Links to the others [<a href="index.php">I</a>,<a href="jobs.php">II</a>,<a href="apply.php">III</a>,<a href="about.php">IV</a>,<a href="enhancements.php">V</a>]</p>
        </section>
        <section class="fade-in-details fade-in-move-section">
            <h2>Form Timer</h2>
            <p>- When the user navigates to the Application page to apply for a job, a timer will be started for that session.</p>
            <p>- If the form is not completed and submitted before the timer ends, the user will be redirected to the Home page.</p>
            <p>- The user will have to re-fill the form again if the aforementioned case occurs.</p>
            <p>- This is achieved by using [setInterval] which is set to perform a function at every 1000ms (= 1 second).</p>
            <p>- Every interval the time display will update using [.textContent] and the format is created using [string.padStart] (05:00-0:00)</p>
            <p>- The timer is displayed in the <a href="apply.php">Application page</a>.</p>
        </section>
        <section class="fade-in-details fade-in-move-section">
            <h2>Job Details Changing Opacity</h2>
            <p>- In the Jobs page, when the user clicks on either the Usability Specialist or Web Developer picture, the non-relevant job details will change opacity.</p>
            <p>- For example, if the Usability Specialist picture is clicked, the Web Developer job details will change opacity and become faded.</p>
            <p>- This allows the user to focus on only the relevant information.</p>
            <p>- This is achieved by using [.addEventListener] to register a click on the image, [.querySelectorAll] to select all child elements of the job details section and [.style.opacity] to change the selected elements' opacity.</p>
            <p>- This is implemented in the <a href="jobs.php">Jobs page</a>.</p>
        </section>
    </main>
    <?php include 'footer.inc'; ?> <!-- Footer -->
</body>
</html>