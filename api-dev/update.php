<?php
    // https://tonyteaches.tech/wordpress-crud-with-elementor/
    
    // this line tells the system to use the credentials from this file to log into the database
    include '/var/www/db.php';
    
    $id = $_POST['id'];
    $name = $_POST['name'];
    $score = $_POST['score'];
    
    $sql = "update demo_table set name='$name', score='$score' where id=$id";
    
    $result = $conn->query($sql);
    
    $conn->close();
    
    // this tells the site to stay on the "/crud/" page
    header("location: /crud/");
?>