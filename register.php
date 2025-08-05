<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/ajax/libs/
    font-awesome/6.0.0/all.min.css">
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <div class="form-container">
        <form action="" method="post">
            <input type="text" name="name" placeholder="enter your name" required class="box">
            <input type="email" name="email" placeholder="enter your email" requires class="box">
            <input type="password" name="password" placeholder="enter your password" requires class="box">
            <input type="password" name="cpassword" placeholder="confirm your password" requires class="box">
            <select name="user_type">
                <option value="user">user</option>
                <option value="admin">admin</option>
            </select>
        </form> 
    </div>

</body>
</html>