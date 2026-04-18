<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Items for Donation:  </title>
    <style>
        body {
            background-image: url('https://cdn.domestika.org/c_limit,dpr_1.0,f_auto,q_80,w_820/v1584123158/content-items/003/850/737/a90aa187323179.5db48c3f9da8aw-original.jpg?1584123158');
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        form {
            max-width: 400px;
            width: 100%;
            padding: 20px;
            background-color: #ffffff;
            border: 2px solid black;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
        margin-top: 0;
        margin-bottom: 20px;
        color: #333333;
        background-color: #ffffff; 
        border: 2px solid black;
        padding: 10px;
        border-radius: 5px;
        display: inline-block; 
    }

        input[type="text"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: calc(100% - 20px);
            padding: 10px;
            background-color: #4caf50;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div style="position: absolute; top: 10px; right: 10px;">
        <a href="admin_dashboard.php" style="text-decoration: none; color: white;">Show Dashboard</a>
    </div>
    <h2>Add Items for Donation</h2>
    <form action="ad_insert_item.php" method="post">
        <div class="col-md-2"> Item ID: <input type="text" name="iid"><br/>
        <div class="col-md-2">Item Type: <input type="text" name="cat"><br/>
        <div class="col-md-2">Quantity: <input type="text" name="quan"><br/>
        <input type="submit" value="Add to Item List">
    </form>
</body>
</html>
