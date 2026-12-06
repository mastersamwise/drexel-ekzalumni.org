<?php
    include '/var/www/db.php';
    
    $sql = "SELECT  bph.Position_ID,
                    bph.Member_ID,
            from Boards_Positions_History bph";
    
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