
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
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $username = $_POST['username'];
    $pass = $_POST['password'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $sql = "INSERT INTO staff (first_name,last_name,username,password, Email, Role) VALUES ('$fname','$lname','$username','$pass', '$email', '$role')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script type='text/javascript'>
            alert('Staff added successfully');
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





    