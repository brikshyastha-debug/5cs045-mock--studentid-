<html>
<head>
<title>exam</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
	

<h1>Movies</h1>

<form>
  <label for="title">Moive:</label><br>
  <input type="text" id="title" name="title"><br>
  <label for="lname">rating:</label><br>
 
  <select name="rating" id="rating">
  <option value="1">1</option>
  <option value="2">2</option>
  <option value="3">3</option>
  <option value="4">4</option>
</select>
<button action= add.php> Add</button>
</form>
<div class="card">
	$result

	
</div>


</body>
</html>

<?php
require __DIR__ . '/connect.php';
try {
  $sql = "SELECT * FROM exam_movies";
  // Execute the SQL query
  $result = $pdo->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>title</th><th>rating</th></tr>";
    // Output data of each row

    	while($row = $result->fetch()) {
      	echo "<tr>";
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