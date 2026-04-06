<?php include 'config.php'; ?>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];

    if($name != "" && $position != "" && $salary != ""){
        mysqli_query($conn, "INSERT INTO employees(name, position, salary)
        VALUES('$name','$position','$salary')");
        header("Location: index.php");
    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #f7d358, #a67c52);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 40%;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #6b4226;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #6b4226;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #8b5e34;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #6b4226;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Add Employee</h2>

    <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name">

        <label>Position:</label>
        <input type="text" name="position">

        <label>Salary:</label>
        <input type="number" name="salary">

        <button type="submit" name="submit">Save</button>
    </form>

    <a href="index.php" class="back">← Back</a>

</div>

</body>
</html>