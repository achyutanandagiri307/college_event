<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "db_connect.php";

$student_id = $_SESSION['student_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: my_registrations.php");
    exit();
}

$registration_id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_cancel'])) {

    $sql = "DELETE FROM event_registrations
            WHERE registration_id = ? AND student_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $registration_id, $student_id);

    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: my_registrations.php?cancelled=1");
        exit();
    } else {
        $message = "Registration not found or already cancelled.";
    }
} else {

    $sql = "SELECT event_registrations.registration_id,
                   events.event_name
            FROM event_registrations
            INNER JOIN events
            ON event_registrations.event_id = events.event_id
            WHERE event_registrations.registration_id = ?
            AND event_registrations.student_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $registration_id, $student_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $registration = mysqli_fetch_assoc($result);

    if (!$registration) {
        die("Registration not found!");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cancel Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h1 {
            color: #dc2626;
        }

        p {
            color: #444;
            line-height: 1.6;
        }

        button, a {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            margin: 8px;
            font-size: 15px;
        }

        button {
            background: #dc2626;
        }

        .back {
            background: #333;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Cancel Registration</h1>

    <?php if (isset($message)) { ?>

        <p><?php echo htmlspecialchars($message); ?></p>

        <a href="my_registrations.php" class="back">
            Back to My Registrations
        </a>

    <?php } else { ?>

        <p>
            Are you sure you want to cancel your registration for:
        </p>

        <h2>
            <?php echo htmlspecialchars($registration['event_name']); ?>
        </h2>

        <form method="POST">

            <button type="submit" name="confirm_cancel">
                Yes, Cancel Registration
            </button>

            <a href="my_registrations.php" class="back">
                No, Go Back
            </a>

        </form>

    <?php } ?>

</div>

</body>
</html>