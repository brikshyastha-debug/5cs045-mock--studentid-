<?php
require __DIR__ . '/connect.php';
try {
  $sql = "INSERT INTO exam_movies (title,rating) VALUES (:title, :rating)";
  // Prepare the SQL query template
  $stmt = $pdo->prepare($sql);
  // Bind parameters
  $stmt->bindParam(':title', $title, PDO::PARAM_STR);
  $stmt->bindParam(':rating', $rating, PDO::PARAM_STR);

  // Execute with values
  $title = "spiderman";
  $rating = "5";
  $stmt->execute();

  echo "New records created successfully";
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}


?>