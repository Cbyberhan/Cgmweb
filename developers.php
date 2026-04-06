```html
<!DOCTYPE html>
<html>
<head>
    <title>Developers</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #f7d358, #a67c52);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 50px auto;
            background-color: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            color: #6b4226;
        }

        .devs {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .card {
            width: 220px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            object-position: top;
            border-radius: 10px;
        }

        .card h3 {
            margin: 10px 0 5px;
            color: #6b4226;
        }

        .card p {
            color: #333;
            font-size: 14px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #6b4226;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back:hover {
            background-color: #8b5e34;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Developers</h2>

    <div class="devs">

        <div class="card">
            <img src="capis.png" alt="Developer 1">
            <h3>Capistrano, John Lawrence</h3>
            <p><b>Role:</b> back-end developer</p>
            <p>handle the data and manage the database</p>
        </div>

        <div class="card">
            <img src="dan.png" alt="Developer 2">
            <h3>Gigante, Dhan Meynard</h3>
            <p><b>Role:</b>UI-Designer</p>
            <p>make the website responsive and builds the website layout</p>
        </div>
                                        
        <div class="card">
            <img src="jaru.png" alt="Developer 2">
            <h3>Marzo, James Russell </h3>
            <p><b>Role:</b>Designer</p>
            <p>Layout design and make handles the user interaction</p>
        </div>

    </div>

    <br>

    <p><b>Contributions:</b></p>
    <ul style="text-align:left; display:inline-block;">
        <li>Developed CRUD system</li>
        <li>Designed UI</li>
    </ul>

    <br>

    <a href="index.php" class="back">← Back</a>

</div>

</body>
</html>
```
