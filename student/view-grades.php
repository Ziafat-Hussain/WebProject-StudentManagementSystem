<?php
include("../auth-check.php");
include("../db.php");

// Logged-in student ID
$student_id = $_SESSION['user']['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Grades</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=16">
</head>

<body>

<div class="dashboard-container">

    <h2>My Grades</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <table class="data-table">
        <tr>
            <th>ID</th>
            <th>Course</th>
            <th>Grade</th>
            <th>Remarks</th>
        </tr>

        <?php
        // Query grades + course names
        $query = "
            SELECT g.*, c.course_name 
            FROM grades g
            LEFT JOIN courses c ON g.course_id = c.id
            WHERE g.student_id = $student_id
            ORDER BY g.id DESC
        ";
        
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)):

            // If remarks is missing, generate automatically
            if (empty($row['remarks'])) {

                switch ($row['grade']) {
                    case 'A':
                        $row['remarks'] = "Excellent performance";
                        break;
                    case 'B':
                        $row['remarks'] = "Good work";
                        break;
                    case 'C':
                        $row['remarks'] = "Satisfactory";
                        break;
                    case 'D':
                        $row['remarks'] = "Needs improvement";
                        break;
                    case 'F':
                        $row['remarks'] = "Fail - Try harder next time";
                        break;
                    default:
                        $row['remarks'] = "—";
                }
            }
        ?>

        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['course_name']; ?></td>
            <td><?= $row['grade']; ?></td>
            <td><?= $row['remarks']; ?></td>
        </tr>

        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
