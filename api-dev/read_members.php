<?php

    // this line tells the system to use the credentials from this file to log into the database
    include '../../db.php';
    
    $sql = "SELECT  m.first_name AS firstName,
            		m.last_name AS lastName,
            		lxa.initiated_chapter AS initiatedChapter,
            		lxa.zeta_number AS zetaNumber,
            		mse.member_status AS memberStatus,
            		m.graduation_year AS graduationYear,
            		lxa.initiation_year AS initiationYear
            FROM members m
            	LEFT OUTER JOIN lxa_info lxa ON m.id = lxa.member_id
                LEFT OUTER JOIN member_status_enums mse ON lxa.member_status_id = mse.id
            WHERE lxa.zeta_number 
            	AND m.is_deleted = 0
            ORDER BY lxa.zeta_number DESC";
    
    $result = $conn->query($sql);
    
    echo "<tbody>";
    
        // create the heading of the table
        echo "<tr>";
            echo "<th>First Name</th>";
            echo "<th>Last Name</th>";
            echo "<th>Initiated Chapter</th>";
            echo "<th>Zeta Number</th>";
            echo "<th>Member Status</th>";
            echo "<th>Graduation Year</th>";
            echo "<th>Initiation Year</th>";
        echo "</tr>";
        
    // create and populate the rows of the table
    while($row = $result->fetch_assoc()) {
        
        echo "<tr>";
            echo "<td>" . $row['firstName'] . "</td>";
            echo "<td>" . $row['lastName'] . "</td>";
            echo "<td>" . $row['initiatedChapter'] . "</td>";
            echo "<td>" . $row['zetaNumber'] . "</td>";
            echo "<td>" . $row['memberStatus'] . "</td>";
            echo "<td>" . $row['graduationYear'] . "</td>";
            echo "<td>" . $row['initiationYear'] . "</td>";
            //echo '<td><a href="/crud/?id=' . $row['firstName'] . '">Update</a></td>';
            //echo '<td><a href="/api/delete.php?id=' . $row['firstName'] . '">Delete</a></td>';
        echo "</tr>";
    }
    
    echo "</tbody>";
    $conn->close();
?>