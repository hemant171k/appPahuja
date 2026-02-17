<?php
$hostname = 'pspl.cqoxsnpyd1c6.us-east-2.rds.amazonaws.com';
$username = 'pahujaDbMaster';
$password = 'pahujaSeedsMasterPassword';
$database = 'pspl1';
$port = 3306;
$con = new mysqli($hostname, $username, $password, $database, $port);
if ($con->connect_errno) {
  echo "Failed to connect to MySQL: " . $con->connect_error;
  exit();
} else {
  echo "<Pre>";

  $result = $con->query("select * from producer");

  if ($result->num_rows > 0) {
    // output data of each row
    while ($row = $result->fetch_assoc()) {
      print_r($row);
    }
  } else {
    var_dump($qry);

    foreach ($results as $key => $result) {
      print_r($result);
    }
  }
}
