<?php
    include '/var/www/db.php';
    
    $sql = "SELECT  bph.ID,
                    bph.Position_ID,
                    bp.Board_ID,
                    bph.Member_ID,
                    m.First_Name,
                    m.Last_Name
            FROM Boards_Positions_History bph
                INNER JOIN Boards_Positions bp ON bph.Position_ID = bp.ID
                INNER JOIN Members m ON bph.Member_ID = m.Initiation_Number
                INNER JOIN Boards_List bl ON bp.Board_ID = bl.ID
            WHERE bl.Name = 'Alumni Advisory Board';";
    
    $result = $conn->query($sql);
    
    echo "<tbody>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Event_ID'] . "</td>";
        echo "<td>" . $row['Event_Title'] . "</td>";
        echo "<td>" . $row['Event_Start'] . "</td>";
        echo "<td>" . $row['Event_End'] . "</td>";
        echo "<td>" . $row['LocationID'] . "</td>";
        echo "<td>" . $row['Registration_Open'] . "</td>";
        echo "<td>" . $row['Registration_Closes'] . "</td>";
        echo "<td>" . $row['Member_Registration'] . "</td>";
        echo "<td>" . $row['Member_Price'] . "</td>";
        echo "<td>" . $row['Member_Dues_As_Payment'] . "</td>";
        echo "<td>" . $row['Undergraduates'] . "</td>";
        echo "<td>" . $row['Undergraduate_Price'] . "</td>";
        echo "<td>" . $row['Guests'] . "</td>";
        echo "<td>" . $row['Guest_Price'] . "</td>";
        echo "<td>" . $row['Description'] . "</td>";
        echo '<td><a href="/crud/?id=' . $row['Event_ID'] . '">Update</a></td>';
        echo '<td><a href="/api/delete.php?id=' . $row['Event_ID'] . '">Delete</a></td>';
        echo "</tr>";
    }
    
    echo "</tbody>";
    $conn->close();
?>