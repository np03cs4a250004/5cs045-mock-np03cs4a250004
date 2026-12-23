<?php
require 'connect.php';
?>
<html>
<head>
    <title>Movie Rating website</title>
</head>
<body>
    <h1>Welcome to the Movie Rating Website!!</h1>
    <form>
        <label for="title">Movie Title:</label><br>
  <input type="text" id="mtitle" name="moviename"><br>
  <label for="rating">Rating:</label><br>
  <select name="rating" id="rating">
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
    <option value="4">4</option>
    <option value="5">5</option>
  </select>
  <br></br>
  <input type="submit" value="Submit">
    </form>

</body>
</html>