<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   
<br><br>
    <form action="include/formhandler.php" method="post">
        <label for="firstname">fistname?</label>
        <input id="firstname" type="text" name="firstname" placeholder="firstname...">
         <br>
         <label for="lastname">lastname?</label>
       <input id="lastname" type="text" name="lastname" placeholder="Lastname...">
<br>
<label for="favouritepet">Favourite Pet?</label>
<select id="favouritepet" name="favouritepet">
    <option value="none">None</option>
    <option value="dog">Dog</option>
    <option value="cat">Cat</option>
    <option value="bird">Bird</option>
</select>

<button type="submit">Submit</button>


</html>