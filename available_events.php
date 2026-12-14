<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "db_connect.php";

$sql = "SELECT * FROM events
        WHERE event_date >= CURDATE()
        ORDER BY event_date ASC, event_time ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Events</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #222;
        }

        .event-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .event-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .event-card h2 {
            color: #2563eb;
        }

        .event-card p {
            color: #444;
            line-height: 1.6;
        }

        .details-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .details-btn:hover {
            background: #1d4ed8;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            color: white;
            background: #333;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .no-events {
            text-align: center;
            color: #777;
            grid-column: 1 / -1;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Available College Events</h1>

    <div class="event-container">

        <?php
        if ($result && mysqli_num_rows($result) > 0) {

            while ($event = mysqli_fetch_assoc($result)) {
        ?>

            <div class="event-card">

                <h2>
                    <?php echo htmlspecialchars($event['event_name']); ?>
                </h2>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($event['category']); ?>
                </p>

                <p>
                    <strong>Date:</strong>
                    <?php echo htmlspecialchars($event['event_date']); ?>
                </p>

                <p>
                    <strong>Time:</strong>
                    <?php echo htmlspecialchars($event['event_time']); ?>
                </p>

                <p>
                    <strong>Venue:</strong>
                    <?php echo htmlspecialchars($event['venue']); ?>
                </p>

                <a class="details-btn"
                   href="event_details.php?id=<?php echo $event['event_id']; ?>">
                    View Details
                </a>

            </div>

        <?php
            }

        } else {
            echo "<p class='no-events'>No upcoming events available.</p>";
        }
        ?>

    </div>

    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</div>

</body>
</html>