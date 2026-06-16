<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="About Page">
    <meta name="keywords" content="about">
    <meta name="author" content="Siew Yat Fei">
    <title>HyperTech - About Me</title>
    <link href="styles/style.css" rel="stylesheet">
    <link rel="icon" href="images/company-logo.png" type="image/x-icon">
    <script src="scripts/enhancements.js"></script>
</head>
<body class="about-body">
    <?php include 'nav_menu.inc'; ?> <!-- Navigation Menu -->
    <main id="main">
        <?php include 'banner.inc'; ?> <!-- Banner on Bottom Right -->
        <section class="photo-and-details fade-in-move-section">
            <figure class="my-photo">
                <img src="images/my-photo.jpg" alt="Photo of Me">
            </figure>
            <section class="my-personal-details">
                <dl>
                    <dt>Name:</dt>
                    <dd>Siew Yat Fei</dd> 

                    <dt>Student Number:</dt>
                    <dd>100000000</dd>  

                    <dt>Tutor:</dt>
                    <dd>Ms. Pawani</dd>  

                    <dt>Course:</dt>
                    <dd>BCSSUT (Software Development Major)</dd>

                    <dt>Hometown:</dt>
                    <dd>Earth</dd>

                    <dt>Favourite Food:</dt>
                    <dd>Pizza</dd>
                </dl>
            </section>
            <section class="my-contacts">
                <p>My Contacts: &nbsp;
                    <a href="mailto:100000000@student.swin.edu.au">
                        <img src="images/email-dark.png" alt="Email Dark Icon" id="email-icon-dark">
                    </a>
                    ||
                    <img src="images/phone-dark.png" alt="Phone Dark Icon" id="phone-icon-dark">
                    (+60)12 3456789 ||
                    <a href="https://www.linkedin.com">
                        <img src="images/linkedin-dark.png" alt="LinkedIn Dark Icon" id="linkedin-icon-dark">
                    </a>
                </p>
            </section>
        </section>
        <section class="subject-name">
            <h1>&#709; My Timetable &#709;</h1> <!-- Timetable -->
            <p>COS20001: User-Centered Design || COS10009: Introduction to Programming</p>
            <p>COS10011: Creating Web Applications || COS10003: Computer & Logic Essentials || CSC2240: Fundamentals of Computer Systems</p>
        </section>
        <section class="table"> 
            <table>
                <thead>
                    <tr>
                    <th scope="col" class="day-time">Day \ Time</th>
                    <th scope="col">8 a.m</th>
                    <th scope="col">9 a.m</th>
                    <th scope="col">10 a.m</th>
                    <th scope="col">11 a.m</th>
                    <th scope="col">12 p.m</th>
                    <th scope="col">1 p.m</th>
                    <th scope="col">2 p.m</th>
                    <th scope="col">3 p.m</th>
                    <th scope="col">4 p.m</th>
                    <th scope="col">5 p.m</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Monday</th>
                        <td class="subject">COS20001</td>
                        <td class="subject">COS20001</td>
                        <td></td>
                        <td></td>
                        <td class="subject">COS10009</td>
                        <td class="subject">COS10009</td>
                        <td class="subject">COS10011</td>
                        <td class="subject">COS10011</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <th scope="row">Tuesday</th>
                        <td class="subject">CSC2240</td>
                        <td class="subject">CSC2240</td>
                        <td></td>
                        <td></td>
                        <td class="subject">COS20001</td>
                        <td class="subject">COS20001</td>
                        <td class="subject">COS10003</td>
                        <td class="subject">COS10003</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <th scope="row">Wednesday</th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <th scope="row">Thursday</th>
                        <td></td>
                        <td></td>
                        <td class="subject">COS10009</td>
                        <td class="subject">COS10009</td>
                        <td class="subject">CSC2240</td>
                        <td class="subject">CSC2240</td>
                        <td></td>
                        <td></td>
                        <td class="subject">COS10011</td>
                        <td class="subject">COS10011</td>
                    </tr>
                    <tr>
                        <th scope="row">Friday</th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="subject">COS10003</td>
                        <td class="subject">COS10003</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                    <th>&nbsp;</th>
                    <td colspan="4" class="am">AM</td>
                    <td colspan="6" class="pm">PM</td>
                    </tr>
                </tfoot>
            </table>
        </section>
    </main>
    <?php include 'footer.inc'; ?> <!-- Footer -->
</body>
</html>