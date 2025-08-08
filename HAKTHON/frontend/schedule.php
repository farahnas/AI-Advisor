<?php
// Assuming you have already started the session and stored the user ID in $_SESSION['user_id']
// If not, retrieve the user ID from your session management mechanism
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user_id'];

// Database connection parameters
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

// Query to retrieve schedule data associated with the logged-in user
$sql = "SELECT * FROM student_schedule WHERE UserID = '$userID'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Initialize an empty schedule array starting from Saturday
    $schedule = array(
        "Saturday" => array_fill(8.5, 12, ""),
        "Sunday" => array_fill(8.5, 12, ""),
        "Monday" => array_fill(8.5, 12, ""),
        "Tuesday" => array_fill(8.5, 12, ""),
        "Wednesday" => array_fill(8.5, 12, ""),
        "Thursday" => array_fill(8.5, 12, ""),
        "Friday" => array_fill(8.5, 12, "")
    );

    // Populate the schedule array with data from the database
    while ($row = $result->fetch_assoc()) {
        $lecday = $row["LectureDay"];
        $lectime = strtotime($row["LectureTime"]);
        $labday = $row["LabDay"];
        $labtime = strtotime($row["LabTime"]);
        $tutday = $row["TutorialDay"];
        $tuttime = strtotime($row["TutorialTime"]);

        $lechour = date("H", $lectime);
        $labhour = date("H", $labtime);
        $tuthour = date("H", $tuttime);

        $schedule[$lecday][$lechour + 0.5] = $row["CourseName"] . " - " . $row["CourseCode"] . " (" . $row["LectureInstructor"] . ")";
        if (!empty($row["LabDay"]) && !empty($row["LabTime"])) {
            $schedule[$labday][$labhour + 0.5] = $row["CourseName"] . " - " . $row["CourseCode"] . " (Lab)";
        }
        if (!empty($row["TutorialDay"]) && !empty($row["TutorialTime"])) {
            $schedule[$tutday][$tuthour + 0.5] = $row["CourseName"] . " - " . $row["CourseCode"] . " (Tutorial)";
        }
    }

    // Output the schedule table
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Weekly Schedule</title>
        <style>
            body { font-family: Arial, sans-serif; }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 10px; border: 1px solid #ddd; }
            th { background-color: #f2f2f2; }
            tr:nth-child(even) { background-color: #f2f2f2; }
            tr:hover { background-color: #ddd; }
            .time-column { background-color: #f2f2f2; }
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

        <h2 style="text-align: center; margin-bottom: 20px;">Weekly Schedule</h2>
        <div style="overflow-x:auto;">
            <table>
                <tr>
                    <th class="time-column">Time</th>
                    <th>Saturday</th>
                    <th>Sunday</th>
                    <th>Monday</th>
                    <th>Tuesday</th>
                    <th>Wednesday</th>
                    <th>Thursday</th>
                    <th>Friday</th>
                </tr>

                <?php
                // Loop through each hour of the day starting from 8:30 AM to 6:30 PM
                for ($hour = 8.5; $hour <= 18.5; $hour += 2) {
                    $startTime = sprintf("%02d:%02d", floor($hour), 30);
                    $endTime = sprintf("%02d:%02d", floor($hour) + 2, 29);
                    $timeFormat = date("h:i A", strtotime($startTime)) ;
                    echo "<tr>";
                    echo "<td class='time-column'>" . $timeFormat . "</td>";

                    // Loop through each day of the week
                    foreach ($schedule as $day => $slots) {
                        if (isset($schedule[$day][$hour])) {
                            $scheduleData = $schedule[$day][$hour];
                            echo "<td>" . $scheduleData . "</td>";
                        } else {
                            echo "<td></td>";
                        }
                    }
                    echo "</tr>";
                }
                ?>
            </table>
        </div>
    </body>
    </html>
    <?php
} else {
    echo "<p style='text-align: center; font-size: 18px;'>No schedule found for the logged-in user.</p>";
}
$conn->close();
?>
