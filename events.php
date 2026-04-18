<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .option-list {
            list-style-type: none;
            padding: 0;
        }
        .option-list li {
            margin-bottom: 10px;
        }
        .option-list li a {
            display: block;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .option-list li a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h3>Event Options</h3>
                <ul class="option-list">
                    <!-- Show Events Option -->
                    <li>
                        <a href="show_events_admin.php">Show Events</a>
                    </li>
                    <!-- Edit Events Option -->
                    <li>
                        <a href="edit_event.php">Edit Events</a>
                    </li>
                    <!-- Delete Events Option -->
                    <li>
                        <a href="delete_event.php">Delete Events</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>