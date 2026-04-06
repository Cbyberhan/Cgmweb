<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Record System</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #f7d358, #a67c52);
            margin: 0;
        }

        .container {
            width: 85%;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #5a3e1b;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* NAVBAR */
        .nav {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .nav a {
            padding: 10px 18px;
            background: #6b4226;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav a:hover {
            background: #8b5e34;
            transform: translateY(-2px);
        }

        /* ADD BUTTON */
        .add-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 18px;
            background: #6b4226;
            color: white;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: #8b5e34;
            transform: scale(1.05);
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        th {
            background: #6b4226;
            color: white;
            padding: 12px;
            font-size: 14px;
        }

        td {
            padding: 12px;
            text-align: center;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #ffe8c6;
            transition: 0.2s;
        }

        /* ACTION BUTTONS */
        .action a {
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
        }

        .edit {
            background: #3498db;
            color: white;
        }

        .edit:hover {
            background: #2980b9;
        }

        .delete {
            background: #e74c3c;
            color: white;
        }

        .delete:hover {
            background: #c0392b;
        }

        /* EMPTY STATE */
        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Employee Record System</h2>
    <p class="subtitle">Manage your employees efficiently and professionally</p>

    <div class="nav">
        <a href="add.php">Add Employee</a>
        <a href="about-project.php">About Project</a>
        <a href="developers.php">Developers</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Position</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM employees");

        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['position']}</td>
                    <td>₱{$row['salary']}</td>
                    <td class='action'>
                        <a href='edit.php?id={$row['id']}' class='edit'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='empty'>No employee records found</td></tr>";
        }
        ?>

    </table>

</div>

</body>
</html>