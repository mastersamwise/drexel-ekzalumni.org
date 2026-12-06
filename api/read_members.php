<?php

    // this line tells the system to use the credentials from this file to log into the database
    include '../../db.php';
    
    $sql = "SELECT  First_Name AS firstName,
                    Last_Name AS lastName,
                    Status AS memberStatus,
                    Date_Graduation AS dateOfGraduation,
                    Date_Initiation AS dateOfInitiation,
                    Initiation_Chapter AS initiationChapter,
                    Initiation_Number AS initiationNumber
            FROM Members
            WHERE Initiation_Number > 1600
            ORDER BY Initiation_Number DESC";
    
    $result = $conn->query($sql);
    
    echo "<tbody>";
    
        // create the heading of the table
        echo "<tr>";
            echo "<th>First Name</th>";
            echo "<th>Last Name</th>";
            echo "<th>Member Status</th>";
            echo "<th>Date of Graduation</th>";
            echo "<th>Date of Initiation</th>";
            echo "<th>Initiating Chapter</th>";
            echo "<th>Initiation Number</th>";
        echo "</tr>";
        
    // create and populate the rows of the table
    while($row = $result->fetch_assoc()) {
        
        echo "<tr>";
            echo "<td>" . $row['firstName'] . "</td>";
            echo "<td>" . $row['lastName'] . "</td>";
            echo "<td>" . $row['memberStatus'] . "</td>";
            echo "<td>" . $row['dateOfGraduation'] . "</td>";
            echo "<td>" . $row['dateOfInitiation'] . "</td>";
            echo "<td>" . $row['initiationChapter'] . "</td>";
            echo "<td>" . $row['initiationNumber'] . "</td>";
            //echo '<td><a href="/crud/?id=' . $row['firstName'] . '">Update</a></td>';
            //echo '<td><a href="/api/delete.php?id=' . $row['firstName'] . '">Delete</a></td>';
        echo "</tr>";
    }
    
    echo "</tbody>";
    $conn->close();
?>