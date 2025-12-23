
<?php
  
$dbhost="localhost";
$dbuser="root";
$dbpass="";
$db="mini project";

$conn = new mysqli($dbhost, $dbuser, $dbpass, $db);
if($conn->connect_error)
 { 
   die(" not connected");
  }
 else{
    if(isset($_POST["submit"]))
  {
    $firstName=$_POST['First_Name'];
   $lasttName=$_POST['Last_Name'];
   $Username=$_POST['Username'];
   $Password=$_POST['Password'];
   $Email=$_POST['Email'];
   $Number=$_POST['Number'];
    
  }








     
   $insert_sql="insert into register(First_Name,Last_Name,Email,Password,Number,Username) values('$firstName','$last_Name','$Email',$Password','$Number','$Username')";
   try{
          if($conn->query($insert_sql)==TRUE)
            {
            echo "<br>data inserted successfully";
             }
            
           else{
                throw  new  Exception($conn->connect_error);
                }
    
       }
         catch(Exception $e)
            {
        
              echo "<br>".$e->getMessage();
           }
        }



   ?>
