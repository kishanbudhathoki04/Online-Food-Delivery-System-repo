<?php
include("connection.php");
// Check if the order ID is set in the URL
if(isset($_GET['id'])) {
    // Get the order ID from the URL
    $id = $_GET['id'];

    // SQL query to update the status to "Delivered" for the specified order ID
    $sql = "UPDATE tbl_order SET `status` = 'Delivered' WHERE id = $id";

    // Execute the query
    $res = mysqli_query($conn, $sql);

    // Check if the query was executed successfully
    if($res) {
        // Status updated successfully
        $_SESSION['update'] = "Order marked as Delivered successfully.";
        // Redirect back to the page where the order list is displayed
        header('location:'.SITEURL.'rider.php');
    } else {
        // Failed to update status
        $_SESSION['update'] = "Failed to mark order as Delivered.";
        // Redirect back to the page where the order list is displayed
        header('location:'.SITEURL.'rider.php');
    }
} else {
    // Redirect back to the page where the order list is displayed if order ID is not set in the URL
    header('location:'.SITEURL.'rider.php');
}
?>