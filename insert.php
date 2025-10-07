<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert User</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 500px;
            margin: 60px auto;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            font-weight: 500;
            margin-top: 10px;
            color: #555;
        }
        input {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 5px;
            font-size: 16px;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            margin-top: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            text-align: center;
            font-weight: 500;
            color: green;
            margin-top: 15px;
        }
        .back {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Insert New User</h2>

    <?php
    include 'dbconnection.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];

        if (!empty($fname) && !empty($lname) && !empty($email)) {
            $sql = "INSERT INTO users (fname, lname, email) VALUES ('$fname', '$lname', '$email')";
            if ($conn->query($sql) === TRUE) {
                echo "<div class='message'>✅ Record inserted successfully!</div>";
            } else {
                echo "<div class='message' style='color:red;'>❌ Error: " . $conn->error . "</div>";
            }
        } else {
            echo "<div class='message' style='color:red;'>⚠️ Please fill all fields.</div>";
        }
    }
    ?>

    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="fname" required>

        <label>Last Name:</label>
        <input type="text" name="lname" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <button type="submit">Insert</button>
    </form>

    <a href="index.php" class="back">⬅ Back to Home</a>
</div>

</body>
</html>
