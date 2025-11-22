<?php
// Getting form data
$name   = $_POST['name'];
$email  = $_POST['email'];
$phone  = $_POST['phone'];
$gender = $_POST['gender'];
$dob    = $_POST['dob'];
$course = $_POST['course'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Summary</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .output-box {
            background: rgba(255,255,255,0.15);
            padding: 25px;
            border-radius: 15px;
            margin-top: 20px;
            font-size: 18px;
            letter-spacing: 0.4px;
        }

        .output-box p {
            margin: 8px 0;
            padding: 12px;
            background: rgba(255,255,255,0.25);
            border-radius: 10px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            background: #e67e22;
            padding: 12px 18px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #d35400;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Your Application Details</h2>

    <div class="output-box">
        <p><strong>Full Name:</strong> <?= $name ?></p>
        <p><strong>Email Address:</strong> <?= $email ?></p>
        <p><strong>Phone Number:</strong> <?= $phone ?></p>
        <p><strong>Gender:</strong> <?= $gender ?></p>
        <p><strong>Date of Birth:</strong> <?= $dob ?></p>
        <p><strong>Course Applied:</strong> <?= $course ?></p>
    </div>

    <a class="back-btn" href="index.html">← Back to Form</a>
</div>

</body>
</html>