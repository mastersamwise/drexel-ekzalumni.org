<?php
    // https://tonyteaches.tech/wordpress-crud-with-elementor/
    
    // this line tells the system to use the credentials from this file to log into the database
    include '/var/www/db.php';
    
    $id = $_GET['id'];
    
    $sql = "delete from demo_table where id=$id";
    
    $conn->query($sql);
    $conn->close();
    
    // this tells the site to stay on the "/crud/" page
    header("location: /crud/");
?>