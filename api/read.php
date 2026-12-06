<?php
    include '/var/www/db.php';
    echo "| read 1 ";
    
    $sql = "SELECT  Event_ID,
                    Event_Title,
                    Event_Start,
                    Event_End,
                    LocationID,
                    Registration_Open,
                    Registration_Closes,
                    Member_Registration,
                    Member_Price,
                    Member_Dues_As_Payment,
                    Undergraduates,
                    Undergraduate_Price,
                    Guests,
                    Guest_Price,
                    Description
            from Event_List";
    
    echo "read 2";
    $result = $conn->query($sql);
    
    echo "read 3";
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