<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <h1>User Form</h1>

    <form action="/show" method="POST">
        @csrf

        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name">
        </div>

        <br>

        <div>
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone">
        </div>

        <br>

        <div>
            <label for="address">Address:</label>
            <input type="text" id="address" name="address">
        </div>

        <br>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email">
        </div>

        <br>

        <div>
            <label for="marital_status">Marital Status:</label>
            <input type="text" id="marital_status" name="marital_status">
        </div>

        <br>

        <button type="submit">Send</button>
    </form>
</body>
</html>