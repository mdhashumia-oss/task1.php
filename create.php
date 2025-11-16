
<?php

require_once __DIR__ . "/autoload.php";

//Create form submit
if(isset($_POST["Contact-form"])){

//get value
 $name= $_POST['name'];
 $phone= $_POST['phone'];
 $location= $_POST['location'];
 $photo= $_POST['photo'];
 $gender=$_POST['gender'];


//get contact json file data
$old_data= json_decode(file_get_contents("data/contacts.json"));

array_push($old_data,[
    'id'          => createID(),
    'name'        => $name,
    'phone'       => $phone,
    'location'    => $location,
    'photo'       => $photo,
    'gender'      =>$gender,
    'status'      =>true,
    'createdAt'   =>time(),
    'updateAt'    =>null
    
    
]);
file_put_contents('data/contacts.json', json_encode($old_data));
}



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All contacts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="./index.php">All contacts</a>
        <h2>Create new contact</h2>
        
        <hr>
        <form action="" method="POST" class="contact-form">
            <input type="text" placeholder="Name" name="name">
             <input type="text" placeholder="Phone" name="phone">
              <input type="text" placeholder="Location" name="location">
               <input type="text" placeholder="Photo" name="photo">
               <level>
                <input type="radio" value="Male" name="gender">
                Male
               </level>
               <lavel>
                <input type="radio" value="Female" name="gender">
                Female
               </lavel>
               
                
                <select name="group" id="">
                    <option value="Family">Family</option>
                    <option value="Friends">Friends</option>
                    <option value="Relatives">Relatives</option>
                    <option value="Others">Others</option>
                </select>
                <input type="submit" name="Contact-form" value="Contact-form">


        </form>
  
     
    </div>
    
</body>
</html>