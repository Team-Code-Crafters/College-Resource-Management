<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registered</title>
</head>
<body>
    <h1>Welcome,{{$customer->name}}</h1>
    <p>You have successfully registered</p>
    <p><strong>Customer ID:</strong>{{$customer->customerid}}</p>
    <p>Your username is <strong>{{$customer->username}}</strong>.</p>
    
    
</body>
</html>