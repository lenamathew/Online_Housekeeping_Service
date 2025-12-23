


<?php
$dbhost="localhost";
$dbuser="root";
$dbpass="";
$db="project_work";
$conn=mysqli_connect($dbhost,$dbuser,$dbpass,$db);
if($conn->connect_error)
 { 
   die(" not connected");
  }
 else
   {
     echo "connected successfully";
     $sql= "create database project_work";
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
            


echo "hello";

$Username='';
$Password='';


$Username=$_POST['Username'];
   $Password=$_POST['Password']; 

   $sql= 'SELECT * FROM register where Username="$Username"';
   $result=mysqli_query($conn,$sql);
 $user=mysqli_fetch_array($result,MYSQLI_ASSOC);
if($user['']== 1){
    echo 'the ';





?>