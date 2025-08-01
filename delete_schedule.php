<?php
// Include the database connection
include 'dbconnect.php';

// Check if the schedule_id is provided in the URL
if (isset($_GET['schedule_id'])) {
    $schedule_id = $_GET['schedule_id'];

    // Prepare the delete statement
    $query = "DELETE FROM schedule WHERE schedule_id = ?";
    $stmt = $conn->prepare($query);

    // Bind the schedule_id parameter
    $stmt->bind_param("i", $schedule_id);

    // Execute the query
    if ($stmt->execute()) {
        // Redirect back to the schedule page after deletion
        header("Location: schedule.php?message=Schedule deleted successfully");
        exit;
    } else {
        echo "Error deleting schedule: " . $conn->error;
    }

    // Close the statement
    $stmt->close();
} else {
    echo "No schedule ID provided.";
}

// Close the connection
$conn->close();
?>
