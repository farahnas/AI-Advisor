<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <!-- Include Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
            width: calc(100% - 22px); /* Adjusted width */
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
        .hidden {
            display: none;
        }
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            color: #555;
            text-decoration: none;
        }
        .logout-btn i {
            margin-right: 5px;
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

    <a href="login.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <div class="container">
        <h1>Admin Panel</h1>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
            <label for="semester">Choose Semester:</label>
            <select id="semester" name="semester" onchange="this.form.submit()">
                <option value="">Select Semester</option>
                <?php
                for ($i = 1; $i <= 8; $i++) {
                    $selected = (isset($_POST['semester']) && $_POST['semester'] == $i) ? 'selected' : '';
                    echo '<option value="' . $i . '" ' . $selected . '>Semester ' . $i . '</option>';
                }
                ?>
            </select><br><br>
            <label for="course_select">Select Course:</label>
            <select id="course_select" name="course_select" required>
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

                    $selected_courses = isset($_POST['selected_courses']) ? $_POST['selected_courses'] : [];

                    $sql_no_prereq = "SELECT CourseCode, CourseName, CreditHours 
                                      FROM control_table 
                                      WHERE semester = '$selected_semester' or CourseType='Elective' ";

                    $result_no_prereq = $conn->query($sql_no_prereq);
                    if ($result_no_prereq->num_rows > 0) {
                        while($row = $result_no_prereq->fetch_assoc()) {
                            $checked = in_array($row["CourseCode"], $selected_courses) ? 'checked' : '';
                            echo '<option value="' . $row["CourseCode"] . '" ' . $checked . '>' . $row["CourseName"] . '</option>';
                        }
                    }
                    else {
                        echo "<option value=''>No courses available</option>";
                    }
                }
                ?>
            </select><br><br>

            <label for="validity">Validity:</label>
            <select id="validity" name="validity">
                <option value="valid">Valid</option>
                <option value="invalid">Invalid</option>
            </select><br><br>

            <label for="num_groups">Number of Groups:</label>
            <input type="number" id="num_groups" name="num_groups" min="1" required><br><br>

            <div id="groups_container"></div>

            <button type="button" onclick="generateGroupFields()">Generate Group Fields</button><br><br>
            <input type="submit" value="Add Course">
        </form>
    </div>

    <script>
        function generateGroupFields() {
            var numGroups = document.getElementById('num_groups').value;
            var container = document.getElementById('groups_container');
            container.innerHTML = ''; // Clear previous fields

            for (var i = 0; i < numGroups; i++) {
                var groupHTML = `
                    <div class="group">
                        <h3>Group ${i+1}</h3>
                        <label for="group_${i}">Group:</label>
                        <input type="text" id="group_${i}" name="group[]" required><br><br>

                        <label for="instructor_${i}">Lecture Instructor:</label>
                       
                        <input type="text" id="instructor_${i}" name="instructor[]" required><br><br>

<label for="lec_time_${i}">Lecture Time:</label>
<input type="time" id="lec_time_${i}" name="lec_time[]" min="08:30" max="18:30" required><br><br>

<label for="lec_day_${i}">Lecture Day:</label>
<select id="lec_day_${i}" name="lec_day[]" required>
    <option value="">Select Day</option>
    <option value="Saturday">Saturday</option>
    <option value="Sunday">Sunday</option>
    <option value="Monday">Monday</option>
    <option value="Tuesday">Tuesday</option>
    <option value="Wednesday">Wednesday</option>
    <option value="Thursday">Thursday</option>
    <option value="Friday">Friday</option>
</select><br><br>

<label for="lec_room_${i}">Lecture Room:</label>
<input type="text" id="lec_room_${i}" name="lec_room[]" required><br><br>

<label for="has_tutorials_${i}">Has Tutorials:</label>
<input type="checkbox" id="has_tutorials_${i}" name="has_tutorials[]" onclick="toggleSection(${i}, 'tutorials')"><br><br>

<div id="tutorials_fields_${i}" class="hidden">
    <label for="tutorial_time_${i}">Tutorial Time:</label>
    <input type="time" id="tutorial_time_${i}" name="tutorial_time[]" min="08:30" max="18:30"><br><br>

    <label for="tutorial_day_${i}">Tutorial Day:</label>
    <select id="tutorial_day_${i}" name="tutorial_day[]">
        <option value="">Select Day</option>
        <option value="Saturday">Saturday</option>
        <option value="Sunday">Sunday</option>
        <option value="Monday">Monday</option>
        <option value="Tuesday">Tuesday</option>
        <option value="Wednesday">Wednesday</option>
        <option value="Thursday">Thursday</option>
        <option value="Friday">Friday</option>
    </select><br><br>

    <label for="tutorial_room_${i}">Tutorial Room:</label>
    <input type="text" id="tutorial_room_${i}" name="tutorial_room[]"><br><br>

    <label for="tutorial_instructor_${i}">Tutorial Instructor:</label>
    <input type="text" id="tutorial_instructor_${i}" name="tutorial_instructor[]"><br><br>
</div>

<label for="has_lab_${i}">Has Lab:</label>
<input type="checkbox" id="has_lab_${i}" name="has_lab[]" onclick="toggleSection(${i}, 'lab')"><br><br>

<div id="lab_fields_${i}" class="hidden">
    <label for="lab_time_${i}">Lab Time:</label>
    <input type="time" id="lab_time_${i}" name="lab_time[]" min="08:30" max="18:30"><br><br>

    <label for="lab_day_${i}">Lab Day:</label>
    <select id="lab_day_${i}" name="lab_day[]">
        <option value="">Select Day</option>
        <option value="Saturday">Saturday</option>
        <option value="Sunday">Sunday</option>
        <option value="Monday">Monday</option>
        <option value="Tuesday">Tuesday</option>
        <option value="Wednesday">Wednesday</option>
        <option value="Thursday">Thursday</option>
        <option value="Friday">Friday</option>
    </select><br><br>

    <label for="lab_room_${i}">Lab Room:</label>
    <input type="text" id="lab_room_${i}" name="lab_room[]"><br><br>

    <label for="lab_instructor_${i}">Lab Instructor:</label>
    <input type="text" id="lab_instructor_${i}" name="lab_instructor[]"><br><br>
</div>
</div>
<hr>
`;
container.insertAdjacentHTML('beforeend', groupHTML);
}
}

function toggleSection(index, section) {
var sectionFields = document.getElementById(section + '_fields_' + index);
sectionFields.classList.toggle('hidden');
}
</script>
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hakthon";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

// Get the selected course code and retrieve corresponding data from control_table
$courseSelect = isset($_POST['course_select']) ? $_POST['course_select'] : ''; $validity = $_POST['validity'];
$numGroups = $_POST['num_groups'];

$sql = "SELECT * FROM control_table WHERE CourseCode = '$courseSelect'";
$result = $conn->query($sql);
$courseData = $result->fetch_assoc();

if (!$courseData) {
//echo "Course not found";
$conn->close();
exit();
}

$courseName = $courseData['CourseName'];
$creditHours = $courseData['CreditHours'];
$prerequisite = $courseData['Prerequisite'];
$semester = $courseData['Semester'];
$program = $courseData['Program'];
$courseType = $courseData['CourseType'];
$status = $courseData['Status'];

$groups = isset($_POST['group']) ? $_POST['group'] : [];
$instructors = isset($_POST['instructor']) ? $_POST['instructor'] : [];
$lecTimes = isset($_POST['lec_time']) ? $_POST['lec_time'] : [];
$lecDays = isset($_POST['lec_day']) ? $_POST['lec_day'] : [];
$lecRooms = isset($_POST['lec_room']) ? $_POST['lec_room'] : [];
$tutorialTimes = isset($_POST['tutorial_time']) ? $_POST['tutorial_time'] : [];
$tutorialDays = isset($_POST['tutorial_day']) ? $_POST['tutorial_day'] : [];
$tutorialRooms = isset($_POST['tutorial_room']) ? $_POST['tutorial_room'] : [];
$tutorialInstructors = isset($_POST['tutorial_instructor']) ? $_POST['tutorial_instructor'] : [];
$labTimes = isset($_POST['lab_time']) ? $_POST['lab_time'] : [];
$labDays = isset($_POST['lab_day']) ? $_POST['lab_day'] : [];
$labRooms = isset($_POST['lab_room']) ? $_POST['lab_room'] : [];
$labInstructors = isset($_POST['lab_instructor']) ? $_POST['lab_instructor'] : [];


for ($i = 0; $i < $numGroups; $i++) {
$currentGroup = $groups[$i];
$currentLectureInstructor = $instructors[$i];
$currentLecTime = $lecTimes[$i];
$currentLecDay = $lecDays[$i];
$currentLecRoom = $lecRooms[$i];
$currentTutorialTime = isset($tutorialTimes[$i]) ? $tutorialTimes[$i] : null;
$currentTutorialDay = isset($tutorialDays[$i]) ? $tutorialDays[$i] : null;
$currentTutorialRoom = isset($tutorialRooms[$i]) ? $tutorialRooms[$i] : null;
$currentTutorialInstructor = isset($tutorialInstructors[$i]) ? $tutorialInstructors[$i] : null;
$currentLabTime = isset($labTimes[$i]) ? $labTimes[$i] : null;
$currentLabDay = isset($labDays[$i]) ? $labDays[$i] : null;
$currentLabRoom = isset($labRooms[$i]) ? $labRooms[$i] : null;
$currentLabInstructor = isset($labInstructors[$i]) ? $labInstructors[$i] : null;

$sql = "INSERT INTO make_schedule (
            CourseCode, CourseName, CreditHours, Prerequisite, Semester, Program, CourseType, Status,
            LectureInstructors, LectureDays, LectureTime, LectureRoom,
            TutorialTime, TutorialDays, TutorialRoom, TutorialInstructors,
            LabTime, LabDays, LabRoom, LabInstructors, `Group`
        ) VALUES (
            '$courseSelect', '$courseName', '$creditHours', '$prerequisite', '$semester', '$program', '$courseType', '$status',
            '$currentLectureInstructor', '$currentLecDay', '$currentLecTime', '$currentLecRoom',
            '$currentTutorialTime', '$currentTutorialDay', '$currentTutorialRoom', '$currentTutorialInstructor',
            '$currentLabTime', '$currentLabDay', '$currentLabRoom', '$currentLabInstructor', '$currentGroup'
        )";

if ($conn->query($sql) === TRUE) {
    // echo "Record inserted successfully<br>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error . "<br>";
}
}

$conn->close();
}
?>

