<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Registration Successful</h1>

<div style="background:white;padding:20px;width:350px;margin:auto;border-radius:8px;box-shadow:0 0 10px #ccc;">

    <p><strong>Name:</strong> <?php echo $_POST['name']; ?></p>
    <p><strong>Email:</strong> <?php echo $_POST['email']; ?></p>
    <p><strong>Phone:</strong> <?php echo $_POST['phone']; ?></p>
    <p><strong>Date of Birth:</strong> <?php echo $_POST['dob']; ?></p>
    <p><strong>Course:</strong> <?php echo $_POST['course']; ?></p>
    <p><strong>Address:</strong> <?php echo $_POST['address']; ?></p>

</div>

</body>
</html>
