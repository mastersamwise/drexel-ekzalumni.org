<?php
    // https://tonyteaches.tech/wordpress-crud-with-elementor/
    
    // this line tells the system to use the credentials from this file to log into the database
    include '/var/www/db.php';

    $sql = "select * 
            from demo_table";

    $result = $conn->query($sql);
    echo "<tbody>";
    while($row = $result->fetch_assoc()) {
        
        echo "<tr>";
        
        if ($row['id'] == $_GET['id']) {
            echo '<td colspan="3"><form action="/api/update.php" method="POST">';
            echo '<input type="text" name="name" value="' . $row['name'] . '">';
            echo '<input type="number" name="score" value="' . $row['score'] . '">';
            echo '<input type="submit" value="Save">';
            echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
            echo "</form></td>";
        } else {
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['score'] . "</td>";
            echo '<td><a href="/crud/?id=' . $row['id'] . '">Update</a></td>';
        }
        
        echo '<td><a href="/api/delete.php?id=' . $row['id'] . '">Delete</a></td>';
        echo "</tr>";
    }
    echo "</tbody>";
    
    $conn->close();
?>