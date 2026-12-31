<?php
require __DIR__ . '/connect.php';
?>
<h1>Hotels</h1>
<form action="/action_page.php">
  <label for="fname">hotel_name:</label>
  <input type="text" id="fname" name="fname" value=" "><br>
  <label for="lname">price:</label>
  <input type="number" value=" "><br>
  <label for="fname">city_id:</label>
  <input type="number" value=" "><br>
  <input type="submit" value="Submit">
</form>

