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
    <title>Campus Compass</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #5cb85c;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #4cae4c;
        }
        .subject-list {
            list-style: none;
            padding: 0;
        }
        .subject-list li {
            margin-bottom: 10px;
        }
        .subject-list label {
            margin-right: 10px;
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
</head>
<body>
<div onclick="goBack()" style="cursor: pointer;">
        <i class="icon fas fa-chevron-left"></i> Go Back
    </div>
    <div class="container">
        <h2>Student Academic Record</h2>
        <form method="POST" action="">
            <label for="enrollmentYear">Enrollment Year:</label>
            <input type="number" id="enrollmentYear" name="enrollmentYear" value="2021" min="2021" required>

            <label for="semester">Choose Last Semester you Passed:</label>
            <select id="semester" name="semester" onchange="this.form.submit()">
                <option value="">Select Semester</option>
                <?php
                for ($i = 1; $i <= 8; $i++) {
                    $selected = (isset($_POST['semester']) && $_POST['semester'] == $i) ? 'selected' : '';
                    echo '<option value="' . $i . '" ' . $selected . '>Semester ' . $i . '</option>';
                }
                ?>
            </select>

            <div id="programSelection" style="display: <?php echo (isset($_POST['semester']) && $_POST['semester'] >= 3) ? 'block' : 'none'; ?>;">
                <label for="program">Select Program:</label>
                <select id="program" name="program" onchange="this.form.submit()">
                    <option value="">Select Program</option>
                    <option value="AI" <?php echo (isset($_POST['program']) && $_POST['program'] == 'AI') ? 'selected' : ''; ?>>Artificial Intelligence (AI)</option>
                    <option value="CS" <?php echo (isset($_POST['program']) && $_POST['program'] == 'CS') ? 'selected' : ''; ?>>Computer Science (CS)</option>
                    <option value="DS" <?php echo (isset($_POST['program']) && $_POST['program'] == 'DS') ? 'selected' : ''; ?>>Data Science (DS)</option>
                    <option value="SS" <?php echo (isset($_POST['program']) && $_POST['program'] == 'SS') ? 'selected' : ''; ?>>Software Systems (SS)</option>
                </select>
            </div>

            <label>Passed Subjects:</label>
            <ul class="subject-list">
                <?php
                if (isset($_POST['semester'])) {
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "hakthon";

                    $conn = new mysqli($servername, $username, $password, $dbname);

                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    $selected_semester = $_POST['semester'];
                    $selected_program = isset($_POST['program']) ? $_POST['program'] : '';

                    $selected_courses = isset($_POST['selected_courses']) ? $_POST['selected_courses'] : [];

                    $sql_no_prereq = "SELECT CourseCode, CourseName, CreditHours 
                                      FROM control_table 
                                      WHERE semester <= '$selected_semester' 
                                      AND (program = 'all' OR program = '$selected_program' OR program LIKE '%$selected_program%' OR program LIKE '%$selected_program & %' OR program LIKE '% & $selected_program%')
                                      AND Prerequisite IS NULL";

                    $result_no_prereq = $conn->query($sql_no_prereq);

                    $selected_course_codes = implode("','", $selected_courses);
                    $sql_with_prereq = "SELECT CourseCode, CourseName, CreditHours 
                                        FROM control_table 
                                        WHERE semester <= '$selected_semester' 
                                        AND (program = 'all' OR program = '$selected_program' OR program LIKE '%$selected_program%' OR program LIKE '%$selected_program & %' OR program LIKE '% & $selected_program%')
                                        AND Prerequisite IN ('$selected_course_codes')";

                    $result_with_prereq = $conn->query($sql_with_prereq);

                    if ($result_no_prereq->num_rows > 0) {
                        while($row = $result_no_prereq->fetch_assoc()) {
                            $checked = in_array($row["CourseCode"], $selected_courses) ? 'checked' : '';
                            echo '<li><label for="' . $row["CourseCode"] . '">' . $row["CourseName"] . '</label><input type="checkbox" id="' . $row["CourseCode"] . '" name="selected_courses[]" value="' . $row["CourseCode"] . '" data-credits="' . $row["CreditHours"] . '" onchange="calculateCredits()" ' . $checked . '></li>';
                        }
                    }

                    if ($result_with_prereq->num_rows > 0) {
                        while($row = $result_with_prereq->fetch_assoc()) {
                            $checked = in_array($row["CourseCode"], $selected_courses) ? 'checked' : '';
                            echo '<li><label for="' . $row["CourseCode"] . '">' . $row["CourseName"] . '</label><input type="checkbox" id="' . $row["CourseCode"] . '" name="selected_courses[]" value="' . $row["CourseCode"] . '" data-credits="' . $row["CreditHours"] . '" onchange="calculateCredits()" ' . $checked . '></li>';
                        }
                    }

                    if ($selected_program !== '') {
                        $sql_elective = "SELECT CourseCode, CourseName, CreditHours 
                                         FROM control_table 
                                         WHERE CourseType = 'elective' 
                                         AND (program = 'all' OR program = '$selected_program' OR program LIKE '%$selected_program%' OR program LIKE '%$selected_program & %' OR program LIKE '% & $selected_program%')";

                        $result_elective = $conn->query($sql_elective);

                        if ($result_elective->num_rows > 0) {
                            while($row = $result_elective->fetch_assoc()) {
                                $checked = in_array($row["CourseCode"], $selected_courses) ? 'checked' : '';
                                echo '<li><label for="' . $row["CourseCode"] . '">' . $row["CourseName"] . '</label><input type="checkbox" id="' . $row["CourseCode"] . '" name="selected_courses[]" value="' . $row["CourseCode"] . '" data-credits="' . $row["CreditHours"] . '" onchange="calculateCredits()" ' . $checked . '></li>';
                            }
                        }
                    }

                    if ($result_no_prereq->num_rows == 0 && $result_with_prereq->num_rows == 0 && (!isset($result_elective) || $result_elective->num_rows == 0)) {
                        echo "No courses found for the selected semester and program";
                    }

                    $conn->close();
                }
                ?>
            </ul>

            <label for="gpa">Current GPA:</label>
            <input type="number" id="gpa" name="gpa" step="0.01" placeholder="Enter your current GPA" min="0.00" max="4.00" required>

            <label for="totalCredits">Total Earned Credits:</label>
            <input type="number" id="totalCredits" name="totalCredits" placeholder="Enter your total earned credits" min="0" max="195" readonly>

            <button type="submit">Submit</button>
        </form>
    </div>

    <script>
        function calculateCredits() {
            var totalCredits = 0;
            var checkboxes = document.querySelectorAll('.subject-list input[type="checkbox"]');
            checkboxes.forEach(function(checkbox) {
                if (checkbox.checked) {
                    totalCredits += parseInt(checkbox.getAttribute('data-credits'));
                }
            });
            document.getElementById('totalCredits').value = totalCredits;
        }

        function semesterChange() {
            var semester = document.getElementById('semester').value;
            var programSelection = document.getElementById('programSelection');
            if (semester >= '3') {
                programSelection.style.display = 'block';
            } else {
                programSelection.style.display = 'none';
            }
        }
    </script>
</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "hakthon";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $selectedGPA = $_POST['gpa'];
    $selected_program = $_POST['program'] ?? 'ALL';
    $selected_semester = $_POST['semester'];

    if (isset($_POST['selected_courses'])) {
        foreach ($_POST['selected_courses'] as $courseCode) {
            $sql_course = "SELECT * FROM control_table WHERE CourseCode = '$courseCode'";
            $result_course = $conn->query($sql_course);
            if ($result_course->num_rows > 0) {
                $row = $result_course->fetch_assoc();
                $courseName = $row['CourseName'];
                $courseType= $row['CourseType'];
                $sql_check_duplicate = "SELECT * FROM students_done WHERE UserID = '$userID' AND CourseCode = '$courseCode'";
                $result_check = $conn->query($sql_check_duplicate);
                if($selected_program==null){
                    $selected_program='ALL';
                }
                if ($result_check->num_rows == 0) {
                    $sql_insert = "INSERT INTO students_done (UserID, CourseCode, CourseName, program, semester,CourseType) VALUES ('$userID', '$courseCode', '$courseName', '$selected_program', '$selected_semester','$courseType')";
                    $conn->query($sql_insert);
                }
            }
        }
    }

    $sql_update = "UPDATE users SET GPA = '$selectedGPA' WHERE id = '$userID'";
    $conn->query($sql_update);

    $conn->close();
    exit();
}
?>
