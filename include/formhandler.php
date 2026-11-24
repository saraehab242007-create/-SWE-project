<?php
//var_dump($_SERVER["REQUEST_METHOD"]);
 if($_SERVER["REQUEST_METHOD"]=="POST")//this is better
    //if(isset($_post["submit"]))
{$firstname=htmlspecialchars($_POST["firstname"]);//we can not write code in the form
 $lastname=htmlspecialchars($_POST["lastname"]);
 $favouritepet=htmlspecialchars($_POST["favouritepet"]);

 echo"these are the data the user submitted";

 echo"<br>";
 echo $firstname;
 
 echo"<br>";
 echo $lastname;
  
 echo"<br>";
 echo $favouritepet;
 }