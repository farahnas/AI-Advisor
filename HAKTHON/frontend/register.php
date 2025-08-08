<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-QsJk3JIpZ2ZvzC6fGCh3Q0AwpLyM+1/MfjU5sjTilFZ4NWc5P0sVs+oROw1C6L3PlUDgX0ntZsL3UaplMZwpOg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 800px;
        margin: auto;
        background: #fff;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }
    .course-list {
        list-style: none;
        padding: 0;
    }
    .course-list li {
        margin-bottom: 20px;
        padding: 15px;
        background-color: #d5f5e3; /* Light green background */
        border: 1px solid #4caf50; /* Green border */
        border-radius: 8px;
        position: relative;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .course-list li::before {
        content: "\1F393"; /* Graduation Cap Emoji */
        position: absolute;
        left: -20px;
        top: 10px;
        font-size: 24px;
        color: #4caf50; /* Dark green color */
    }
    .group-container {
        margin-bottom: 15px;
    }
    .hidden {
        display: none;
    }
    input[type="checkbox"] {
        transform: scale(1.5);
        margin-right: 10px;
    }
    .credit-hours {
        font-weight: bold;
        color: #28a745;
    }
    /* Additional styles for spacing */
    .course-list li label {
        margin-bottom: 5px;
    }
    .course-list li .group-container label {
        display: block;
    }
    /* Hover effect */
    .course-list li:hover {
        transform: translateY(-3px);
        transition: transform 0.2s ease-in-out;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    /* Larger dropdown list */
    select, button {
            width: calc(100% - 22px); /* Adjusted width */
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .icon {
            position: absolute;
            top: 10px;
            left: 10px;
            color: #555;
            cursor: pointer;
        }
    </style>
    <script>
    function goBack() {
        window.history.back();
    }
</script>
    <script>
        function updateProgramVisibility() {
            var semesterSelect = document.getElementById("semester");
            var programSelect = document.getElementById("program");

            if (semesterSelect.value >= 3) {
                programSelect.classList.remove("hidden");
            } else {
                programSelect.classList.add("hidden");
            }
        }

        function updateCreditHours() {
            var selectedCourses = document.querySelectorAll('input[name="selected_courses[]"]:checked');
            var totalCreditHours = 0;

            selectedCourses.forEach(function(course) {
                totalCreditHours += parseInt(course.dataset.creditHours);
            });

            document.getElementById("totalCreditHours").innerText = "Total Credit Hours: " + totalCreditHours;
        }

        function checkForScheduleConflicts() {
            var selectedCourses = document.querySelectorAll('input[name="selected_courses[]"]:checked');
            var schedule = {};

            for (var course of selectedCourses) {
                var day = course.dataset.lectureDay;
                var time = course.dataset.lectureTime;

                if (!schedule[day]) {
                    schedule[day] = [];
                }

                if (schedule[day].includes(time)) {
                    alert("You have selected multiple courses at the same time on the same day.");
                    course.checked = false;
                    updateCreditHours();
                    return;
                }

                schedule[day].push(time);
            }

            updateCreditHours();
        }

        function validateForm(event) {
            var selectedCourses = document.querySelectorAll('input[name="selected_courses[]"]:checked');
            var totalCreditHours = 0;

            selectedCourses.forEach(function(course) {
                totalCreditHours += parseInt(course.dataset.creditHours);
            });

            var maxCreditHours = parseInt(document.getElementById("maxCreditHours").value);

            if (totalCreditHours > maxCreditHours) {
                alert("You have exceeded the maximum allowable credit hours for registration.");
                event.preventDefault();
            }
        }
    </script>
</head>
<body>

    <div class="container">
    <div onclick="goBack()" style="cursor: pointer;">
        <i class="icon fas fa-chevron-left"></i> Go Back
    </div>
        <h2>Course Registration</h2>
        
        <form method="POST" action="" onsubmit="validateForm(event)">
            <label for="semester">Choose Semester:</label>
            <select id="semester" name="semester" onchange="this.form.submit(); updateProgramVisibility();">
                <option value="">Select Semester</option>
                <?php
                for ($i = 1; $i <= 8; $i++) {
                    $selected = (isset($_POST['semester']) && $_POST['semester'] == $i) ? 'selected' : '';
                    echo '<option value="' . $i . '" ' . $selected . '>Semester ' . $i . '</option>';
                }
                ?>
            </select>

            <label for="program" class="hidden">Select Program:</label>
            <select id="program" name="program" class="<?php echo (isset($_POST['semester']) && $_POST['semester'] >= 3) ? '' : 'hidden'; ?>" onchange="this.form.submit()">
                <option value="">Select Program</option>
                <option value="AI" <?php echo (isset($_POST['program']) && $_POST['program'] == 'AI') ? 'selected' : ''; ?>>Artificial Intelligence (AI)</option>
                <option value="CS" <?php echo (isset($_POST['program']) && $_POST['program'] == 'CS') ? 'selected' : ''; ?>>Computer Science (CS)</option>
                <option value="DS" <?php echo (isset($_POST['program']) && $_POST['program'] == 'DS') ? 'selected' : ''; ?>>Data Science (DS)</option>
                <option value="SS" <?php echo (isset($_POST['program']) && $_POST['program'] == 'SS') ? 'selected' : ''; ?>>Software Systems (SS)</option>
            </select>

            <div id="coursesContainer">
                <?php
                if (isset($_POST['semester']) && (isset($_POST['program']) || $_POST['semester'] < 3)) {
                    $servername = "localhost";
                    $username = "root"; // Your MySQL username
                    $password = ""; // Your MySQL password
                    $dbname = "hakthon"; // Your database name

                    $conn = new mysqli($servername, $username, $password, $dbname);

                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Get user's GPA
                    $sql_gpa = "SELECT GPA FROM users WHERE id = '$userID'";
                    $result_gpa = $conn->query($sql_gpa);
                    $gpa = 0;
                    if ($result_gpa && $result_gpa->num_rows > 0) {
                        $row_gpa = $result_gpa->fetch_assoc();
                        $gpa = $row_gpa['GPA'];
                    } else {
                        echo "Error retrieving GPA: " . $conn->error;
                    }

                    // Determine max credit hours based on GPA
                    $maxCreditHours = 19;
                    if ($gpa < 2.0) {
                        $maxCreditHours = 12;
                    } elseif ($gpa >= 3.5) {
                        $maxCreditHours = PHP_INT_MAX; // No limit
                    }

                    echo '<input type="hidden" id="maxCreditHours" value="' . $maxCreditHours . '">';

                    $selected_semester = $_POST['semester'];
                    $selected_program = $_POST['program'] ?? '';

                    // Query to retrieve courses from make_schedule table
                    $sql = "SELECT CourseCode, CourseName, LectureInstructors, LectureDays, TIME_FORMAT(LectureTime, '%h:%i %p') AS LectureTime, LectureRoom, `Group`, CreditHours, TutorialInstructors, TutorialDays, TIME_FORMAT(TutorialTime, '%h:%i %p') AS TutorialTime, TutorialRoom, LabInstructors, LabDays, TIME_FORMAT(LabTime, '%h:%i %p') AS LabTime, LabRoom, Prerequisite
                            FROM make_schedule 
                            WHERE Semester = '$selected_semester' 
                            AND (Program = 'all' OR Program = '$selected_program' OR Program LIKE '%$selected_program%' OR Program LIKE '%$selected_program & %' OR Program LIKE '% & $selected_program%')";

                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        echo '<ul class="course-list">';
                        while($row = $result->fetch_assoc()) {
                            // Check prerequisites
                            $prerequisite = $row['Prerequisite'];
                            if ($prerequisite) {
                                $sql_prereq = "SELECT * FROM students_done WHERE UserID = '$userID' AND CourseCode = '$prerequisite'";
                                $result_prereq = $conn->query($sql_prereq);
                                if ($result_prereq && $result_prereq->num_rows == 0) {
                                    // Skip this course if the prerequisite is not met
                                    continue;
                                }
                            }

                            echo '<li>';
                            echo '<input type="checkbox" name="selected_courses[]" value="' . $row["CourseCode"] . '-' . $row["Group"] . '" data-credit-hours="' . $row["CreditHours"] . '" data-lecture-day="' . $row["LectureDays"] . '" data-lecture-time="' . $row["LectureTime"] . '" onchange="checkForScheduleConflicts()">';

                            echo '<label>' . $row["CourseName"] . ' (' . $row["CourseCode"] . ')</label>';
                            echo '<div class="group-container">';
                            echo '<label>Group: ' . $row["Group"] . '</label>';
                            echo '<label>Instructor: ' . $row["LectureInstructors"] . '</label>';
                            echo '<label>Lecture Day: ' . $row["LectureDays"] . '</label>';
                            echo '<label>Lecture Time: ' . $row["LectureTime"] . '</label>';
                            echo '<label>Lecture Room: ' . $row["LectureRoom"] . '</label>';
                            echo '<label>Credit Hours: ' . $row["CreditHours"] . '</label>';
                            echo '</div>';
                            if (!empty($row["LabDays"]) && !empty($row["LabTime"]) && !empty($row["LabRoom"])) {
                                echo '<div class="group-container">';
                                echo '<label>Lab Instructor: ' . $row["LabInstructors"] . '</label>';
                                echo '<label>Lab Day: ' . $row["LabDays"] . '</label>';
                                echo '<label>Lab Time: ' . $row["LabTime"] . '</label>';
                                echo '<label>Lab Room: ' . $row["LabRoom"] . '</label>';
                                echo '</div>';
                            }
                            if (!empty($row["TutorialDays"]) && !empty($row["TutorialTime"]) && !empty($row["TutorialRoom"])) {
                                echo '<div class="group-container">';
                                echo '<label>Tutorial Instructor: ' . $row["TutorialInstructors"] . '</label>';
                                echo '<label>Tutorial Day: ' . $row["TutorialDays"] . '</label>';
                                echo '<label>Tutorial Time: ' . $row["TutorialTime"] . '</label>';
                                echo '<label>Tutorial Room: ' . $row["TutorialRoom"] . '</label>';
                                echo '</div>';
                            }
                            echo '</li>';
                        }
                        echo '</ul>';
                    } else {
                        echo "No courses available for the selected semester and program.";
                    }

                    $conn->close();
                    
                }
                ?>
            </div>

            <div id="totalCreditHours">Total Credit Hours: 0</div>
            <button type="submit">Register</button>
        </form>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_courses'])) {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "hakthon";

        $conn = new mysqli($servername, $username, $password, $dbname);
     
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Get user's GPA
        $sql_gpa = "SELECT GPA FROM users WHERE id = '$userID'";
        $result_gpa = $conn->query($sql_gpa);
        $gpa = 0;
        if ($result_gpa && $result_gpa->num_rows > 0) {
            $row_gpa = $result_gpa->fetch_assoc();
            $gpa = $row_gpa['GPA'];
        } else {
            echo "Error retrieving GPA: " . $conn->error;
        }

        // Determine max credit hours based on GPA
        $maxCreditHours = 19;
        if ($gpa < 2.0) {
            $maxCreditHours = 12;
        } elseif ($gpa >= 3.5) {
            $maxCreditHours = PHP_INT_MAX; // No limit
        }

        $totalCreditHours = 0;
        $conflictFound = false;
        $schedule = [];

        // Check for conflicts with existing schedule
        $sql_existing = "SELECT LectureDay, LectureTime FROM student_schedule WHERE UserID = '$userID'";
        $result_existing = $conn->query($sql_existing);
        if ($result_existing && $result_existing->num_rows > 0) {
            while ($row_existing = $result_existing->fetch_assoc()) {
                $schedule[$row_existing['LectureDay']][] = $row_existing['LectureTime'];
            }
        }

        foreach ($_POST['selected_courses'] as $selectedCourse) {
            list($courseCode, $group) = explode('-', $selectedCourse);
            $sql_course = "SELECT CreditHours, LectureDays, TIME_FORMAT(LectureTime, '%h:%i %p') AS LectureTime FROM make_schedule WHERE CourseCode = '$courseCode' AND `Group` = '$group'";
            $result_course = $conn->query($sql_course);
            if ($result_course && $result_course->num_rows > 0) {
                $row = $result_course->fetch_assoc();
                $totalCreditHours += $row['CreditHours'];
                $day = $row['LectureDays'];
                $time = $row['LectureTime'];

                if (!isset($schedule[$day])) {
                    $schedule[$day] = [];
                }

                if (in_array($time, $schedule[$day])) {
                    $conflictFound = true;
                    break;
                } else {
                    $schedule[$day][] = $time;
                }
            } else {
                echo "Error retrieving course details: " . $conn->error;
            }
        }

        if ($conflictFound) {
            echo "You have selected courses with conflicting schedules.";
        } elseif ($totalCreditHours <= $maxCreditHours) {
            foreach ($_POST['selected_courses'] as $selectedCourse) {
                list($courseCode, $group) = explode('-', $selectedCourse);
                $sql_course = "SELECT CourseName, LectureInstructors, LabInstructors, TutorialInstructors, LectureDays, LectureTime, LectureRoom, LabDays, LabTime, LabRoom, TutorialDays, TutorialTime, TutorialRoom, `Group`, CreditHours 
                               FROM make_schedule WHERE CourseCode = '$courseCode' AND `Group` = '$group'";
                $result_course = $conn->query($sql_course);
                if ($result_course && $result_course->num_rows > 0) {
                    $row = $result_course->fetch_assoc();
                    $courseName = $row['CourseName'];
                    $lectureInstructor = $row['LectureInstructors'];
                    $labInstructor = $row['LabInstructors'];
                    $tutorialInstructor = $row['TutorialInstructors'];
                    $lectureDay = $row['LectureDays'];
                    $lectureTime = $row['LectureTime'];
                    $lectureRoom = $row['LectureRoom'];
                    $labDay = $row['LabDays'];
                    $labTime = $row['LabTime'];
                    $labRoom = $row['LabRoom'];
                    $tutorialDay = $row['TutorialDays'];
                    $tutorialTime = $row['TutorialTime'];
                    $tutorialRoom = $row['TutorialRoom'];
                    $creditHours = $row['CreditHours'];

                    $sql_check_duplicate = "SELECT * FROM student_schedule WHERE UserID = '$userID' AND CourseCode = '$courseCode'";
                    $result_check = $conn->query($sql_check_duplicate);
                    if ($result_check && $result_check->num_rows == 0) {
                        $sql_insert = "INSERT INTO student_schedule 
    (UserID, CourseCode, CourseName, LectureInstructor, LabInstructor, TutorialInstructor, LectureDay, LectureTime, LectureRoom, LabDay, LabTime, LabRoom, TutorialDay, TutorialTime, TutorialRoom, `Group`, CreditHours) 
    VALUES ('$userID', '$courseCode', '$courseName', '$lectureInstructor', '$labInstructor', '$tutorialInstructor', '$lectureDay', '$lectureTime', '$lectureRoom', '$labDay', '$labTime', '$labRoom', '$tutorialDay', '$tutorialTime', '$tutorialRoom', '$group', '$creditHours')";

                        $conn->query($sql_insert);
                    } else {
                        echo '<script>alert("Error you register this course befor");</script>';
                        //echo "Error checking for duplicates: " . $conn->error;
                    }
                } else {
                    
                    echo "Error retrieving course details: " . $conn->error;
                }
            }
        } else {
            echo "You have exceeded the maximum allowable credit hours for registration.";
        }

        $conn->close();
        exit();
    }
    ?>
</body>
</html>