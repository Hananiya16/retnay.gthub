
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGITRATION fORM</title>
    <style>
      body{
        background-color:#F5F5F5;
      }
      label{
        font-size: 20px;
      }
      form{
        overflow: auto;
        background-color:#F0FFFF ;
        margin-left: auto;
        margin-right: auto;
        width: 50%;
        height: 500px;
        place-items: center;
      }
      input{
        height: 20px;
        display: grid;
        border-radius: 5px;
        width: 270px;
        height: 40px;

      }
      .link{
        font-size: 30px;
      }
      
      #btn{
        background-color: green;
        font-size: 20px;

      }
      h3{
        display: grid;
        color: red;
        margin-bottom: 10px;
        
      }
      span{
        color:black;
        font-weight: bold;
      }
    
        
     h1{
    
        text-align: center;
     }
    </style>
</head>
<body>
    <h1>Registration Form</h1>
  
    <form action = "connect.php" method = "POST">
           <form action="connect.php" method="POST">
    <label for="name">Name:</label><br>
    <input type="text" name="name" id="name" placeholder = "enter your fullname"  required><br>

    <label for="age">Age:</label><br>
    <input type="text" name="age" id="age" placeholder = "enter your age"  required><br>

    <label for="phone">Phone:</label><br>
    <input type="text" name="phone" id="phone" placeholder = "enter your phone number"  required><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" id="email" placeholder = "enter your email" required><br>

    <input type="submit"  id = "btn" name="submit" value="Register">
    <h3><span>NOTE: </span>All details are Required!!</h3>

    </form>
    <a href = "test.php" class = "link">Back To Home Page</a>
</body>
</html>