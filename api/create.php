<?php
    // https://tonyteaches.tech/wordpress-crud-with-elementor/
    
    // this line tells the system to use the credentials from this file to log into the database
    include '/var/www/db.php';
  
    $name = $_POST["name"];
    $score = $_POST["score"];
    
    $sql = "insert into demo_table (name, score) values ('$name', '$score')";
    
    $conn->query($sql);
    $conn->close();
?>