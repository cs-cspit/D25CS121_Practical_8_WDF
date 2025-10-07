<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Users</title>
    <style>
        /* General page setup */
        body {
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 16px;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        tr:nth-child(even) {
            background-color: #f8f9fc;
        }

        tr:hover {
            background-color: #e9f2ff;
            transition: 0.3s;
        }

        .no-record {
            text-align: center;
            color: #666;
            font-size: 18px;
            margin: 20px 0;
        }

        @media (max-width: 600px) {
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>User Records</h1>
        <?php
        
           include 'dbconnection.php';

                $sql = "SELECT * FROM users";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    echo "<table>
                        <tr>
                        <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            </tr>";
                while($row = $result->fetch_assoc()) {
                    $id = $row['id'];
                    echo "<tr>
                            <td>$id</td>
                            <td>".$row["fname"]."</td>
                            <td>".$row["lname"]."</td>
                            <td>".$row["email"]."</td>
                            </tr>";
                        }
                        echo "</table>";
                }else {
                    echo "<div class='no-record'>No Record Found</div>";
            }
            ?>
            <a href="index.php" style="display:block;text-align:center;margin-top:20px;color:#007bff;text-decoration:none;">⬅ Back to Home</a>

    </div>
    
</body>
</html>
