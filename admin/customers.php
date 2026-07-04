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

// Query to select all data from the customer table
$query = "SELECT * FROM customer";

// Execute the query
$result = mysqli_query($conn, $query);

// Start HTML table
echo "<table border='1' style='width:100%; border-collapse: collapse;'>";
echo "<tr>
<th>customer_id	</th>
<th>customer_name</th>	
<th>customer_email	</th>
<th>customer_pass	</th>
<th>customer_address	</th>
<th>customer_contact	<th>

      </tr>";

// Check if there are any results
// Check if there are any results
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["customer_id"] . "</td>";
        echo "<td>" . $row["customer_name"] . "</td>";
        echo "<td>" . $row["customer_email"] . "</td>";
        echo "<td>" . $row["customer_pass"] . "</td>";
        echo "<td>" . $row["customer_address"] . "</td>";
        echo "<td>" . $row["customer_contact"] . "</td>";

        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>0 results</td></tr>";
}



// End HTML table
echo "</table>";
// Close the database connection
mysqli_close($conn);
?>
