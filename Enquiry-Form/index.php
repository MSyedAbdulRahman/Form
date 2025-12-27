<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiry Form</title>
</head>
<body>
<form action="submit.php" method="POST">
    <input type="text" name="name" placeholder="Your Name" required><br><br>

    <input type="email" name="email" placeholder="Your Email" required><br><br>

    <textarea name="message" placeholder="Your Message"></textarea><br><br>

    <button type="submit">Submit</button>
</form>
</body>
</html>