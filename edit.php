<?php include 'config.php'; ?>

<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM employees WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];

    mysqli_query($conn, "UPDATE employees SET 
        name='$name',
        position='$position',
        salary='$salary'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>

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

    <h2>Edit Employee</h2>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>">

        <label>Position:</label>
        <input type="text" name="position" value="<?php echo $row['position']; ?>">

        <label>Salary:</label>
        <input type="number" name="salary" value="<?php echo $row['salary']; ?>">

        <button type="submit" name="update">Update</button>
    </form>

    <a href="index.php" class="back">← Back</a>

</div>

</body>
</html>