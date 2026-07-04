<?php
// Database connection details
$servername = "localhost"; // or your server IP
$username = "root";
$password = ""; // replace with your actual password
$database = "threaderz_store"; // or your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query to select all data from the orders table
$query = "SELECT * FROM orders";

// Execute the query
$result = mysqli_query($conn, $query);

// Start HTML table
echo "<table border='1' style='width:100%; border-collapse: collapse;'>";
echo "<tr>
        <th>Order ID</th>
        <th>Order Quantity</th>
        <th>Order Price</th>
        <th>Customer ID</th>
        <th>Date</th>
      </tr>";

// Check if there are any results
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["order_id"] . "</td>";
        echo "<td>" . $row["order_qty"] . "</td>";
        echo "<td>" . $row["order_price"] . "</td>";
        echo "<td>" . $row["c_id"] . "</td>";
        echo "<td>" . $row["date"] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>0 results</td></tr>";
}

// End HTML table
echo "</table>";
// Close the database connection
mysqli_close($conn);
?>
