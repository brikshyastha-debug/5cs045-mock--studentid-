<?php
require __DIR__ . '/connect.php';
try {
  $sql = "SELECT * FROM exam_movies";
  // Execute the SQL query
  $result = $pdo->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>movie ID</th><th>title</th><th>rating</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['movieid'] . "</td>";
      echo "<td>" . $row['title'] . "</td>";
      echo "<td>" . $row['rating'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

?>