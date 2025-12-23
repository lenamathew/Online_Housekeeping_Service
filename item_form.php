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
     //echo "connected successfully";
     $sql= "create database project_work";
     try{
          if($conn->query($sql)==TRUE){
            //echo "database created";
                                    }
            
           else{
                throw  new  Exception($conn->connect_error);
                }
    
            }
         catch(Exception $e)        //no semicolon
           {
             //echo $e->getMessage();
            }
           
    }  
    //adding users(staff/customer)  
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $iname = $_POST['iname'];
    
    $desc=$_POST['description'];
    
    $quant = $_POST['quantity'];
    
    $sql = "INSERT INTO item (item_name,description,quantity) VALUES ('$iname','$desc', '$quant')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script type='text/javascript'>
            alert('Item added successfully');
            window.location.href = 'my_dash.php';  // Redirect after alert
          </script>";
    exit();
        //header("Location: my_dash.php");
        
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
$conn->close();
?>




