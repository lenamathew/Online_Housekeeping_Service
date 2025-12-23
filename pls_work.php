
<?php
$dbhost="localhost";
$dbuser="root";
$dbpass="";
$db="person";
$conn=mysqli_connect($dbhost,$dbuser,$dbpass,$db);
if($conn->connect_error)
 { 
   die(" not connected");
  }
 else
   {
     echo "connected successfully";
     $sql= "create database person";
     try{
          if($conn->query($sql)==TRUE){
            echo "database created";
                                    }
            
           else{
                throw  new  Exception($conn->connect_error);
                }
    
            }
         catch(Exception $e)        //no semicolon
           {
             echo $e->getMessage();
            }
           
    }

 //table creation
            
$table_sql= "create table user(name varchar(50)not null,email varchar(48)primary key,password varchar(60))";
try{
          if($conn->query($table_sql)==TRUE)
            {
            echo "<br>table created";
             }
            
           else{
                throw  new  Exception($conn->connect_error);
                }
    
       }
         catch(Exception $e)
            {
        
              echo $e->getMessage();
           }




if(isset($_POST["submit"]))
  {
    $name=$_POST["name"];
       $email=$_POST["email"];
      //$password=$_POST["password"];
   $insert_sql="insert into user(name,email) values('".$name."','".$email."')";
   try{
          if($conn->query($insert_sql)==TRUE)
            {
            echo "<br>data inserted";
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
<html>
<head>
<title> contact</title>
</head>
<body>
<h1>contact</h1>
<form method="POST">
<label>name</label>
<input type="text" id="name" name="name">
<br>
<label>password</label>
<input type="password" id="password" name="pass">
<br>

<label >email</label>
<input type="text" id="email" name="email">
<br>
<button type="submit" name="submit">submit</button>
</form>
<body>
</html>
