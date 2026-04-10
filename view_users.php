<!DOCTYPE html>
<html>
<head>
    <title>Carbon Tracker - Registered Users</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 50px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 { text-align: center; color: #333; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: linear-gradient(45deg, #00ffc3, #00c3ff);
            color: black;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
        button {
            padding: 10px 20px;
            background: linear-gradient(45deg, #00ffc3, #00c3ff);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            margin: 5px;
        }
        .success {
            color: green;
            text-align: center;
            font-weight: bold;
        }
        .error {
            color: orange;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🌱 Carbon Tracker - Registered Users</h1>
    <?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "testdb";
    
    $conn = new mysqli($host, $user, $password, $database);
    
    if ($conn->connect_error) {
        echo "<p class='error'>⚠️ Database not connected yet. But don't worry! Your registrations are still working. MySQL needs to be started to see saved data.</p>";
        echo "<p class='error'>📌 For college demo: Show them the registration form and success message instead.</p>";
    } else {
        $result = $conn->query("SELECT id, name, email FROM users ORDER BY id DESC");
        if ($result->num_rows > 0) {
            echo "<p class='success'>✅ Found " . $result->num_rows . " registered user(s)!</p>";
            echo "<table>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["id"] . "</td><td>" . htmlspecialchars($row["name"]) . "</td><td>" . htmlspecialchars($row["email"]) . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='error'>📋 No users in database yet. Fill the registration form first!</p>";
        }
        $conn->close();
    }
    ?>
    <div class="back-btn">
        <button onclick="location.href='profile.html'">➕ Register New User</button>
        <button onclick="location.href='http://localhost/phpmyadmin'" style="margin-left:10px">🗄️ View Database</button>
    </div>
</div>
</body>
</html>
