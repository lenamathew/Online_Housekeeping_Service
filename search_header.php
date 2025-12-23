
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Clean Header with Profile</title>
    <style>
        /* Header section */
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: white;
            padding: 10px 20px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        /* Left side: Logo and Name */
        .headerLeftSide {
            display: flex;
            align-items: center;
        }
        .headerLeftSide .logo img {
            height: 60px;
            width: 60px;
            margin-right: 10px;
        }
        .headerLeftSide .name {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        /* Right side: Navigation links */
        .headerRightSide {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .headerRightSide div {
            font-size: 16px;
        }
        .headerRightSide a {
            text-decoration: none;
            color: #333;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }
        .headerRightSide a:hover {
            background-color: #2ecc71;
            color: white;
        }
        /* Cart button */
        .headerRightSide .cart {
            margin-right: 30px;
        }
        .headerRightSide .cart a {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .headerRightSide .cart a::before {
            content: '🛒';
            font-size: 16px;
        }

        .search-box {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-box input {
    width: 150px;
    padding: 10px 35px 10px 15px;
    border-radius: 25px;
    border: 1px solid #ddd;
    font-size: 14px;
    outline: none;
    transition: width 0.3s ease-in-out;
    background-color: #f5f5f5;
    color: #333;
}
.search-box input:focus {
    width: 300px;
    border-color: #2ecc71;
    background-color: #fff;
}
.search-box i {
    position: absolute;
    right: 10px;
    font-size: 20px;
    color: #333;
    cursor: pointer;
}
.search-box input::placeholder {
    color: #aaa;
}
.search-box input:focus::placeholder {
    color: #2ecc71;
}






        /* Profile section */
        .headerRightSide .profile {
            position: relative;
            display: flex;
            align-items: center;
        }
        .headerRightSide .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            margin-right: 35px;
        }
        .headerRightSide .profile-dropdown {
            display: none;
            position: absolute;
            top: 50px;
            right: 0;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            overflow: hidden;
        }
        .headerRightSide .profile-dropdown a {
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.3s, color 0.3s;
        }
        .headerRightSide .profile-dropdown a:hover {
            background-color: #2ecc71;
            color: white;
        }
        /* To prevent content from being hidden behind the fixed header */
        body {
            margin: 0;
            padding: 0;
            padding-top: 80px;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <?php
        
        if (isset($_GET['logout'])) {
            // Destroy session and redirect to login
            session_destroy();
            header("Location: login.php");
            exit();
        }
    ?>
    <!-- Header Section -->
    <header>
        <div class="headerLeftSide">
            <div class="logo">
                <img src="./images/UC (3).png" alt="Urban Clean Logo">
            </div>
            <div class="name">
                URBAN CLEAN
            </div>
        </div>
        <div class="headerRightSide">
            <div class="home">
                <a href="home.html">Home</a>
            </div>
            <div class="services">
                <a href="search.php">Services</a>
            </div>
            <div class="contactUs">
                <a href="actualcontact.html">Contact Us</a>
            </div>
            <div class="aboutUs">
                <a href="about.html">About Us</a>
            </div>
            <div class="loginSignUp">
                <a href="login.php">Login/Sign Up</a>
            </div>
             <div class="reviews">
                <a href="reviews.php">Reviews</a>
            </div>
            <div class="cart">
                <a href="cart.php">Cart</a>
            </div>
                <div class="wrapper">
      <form action="search.php" method="post">
       <div class="search-box">
            
            <input type="text" placeholder=" Search" required name="Search">
            </div>
            
                 
                </form>
                </div>





            <div class="profile">
                <img src="./images/oi.jfif" alt="Profile" id="profileImage">
                <div class="profile-dropdown" id="profileDropdown">
                    <a href="?logout=true">Logout</a>
                </div>
            </div>
        </div>
    </header>
    <!-- Main Content -->
    <main>
        
    </main>
    <!-- JavaScript for dropdown -->
    <script>
        const profileImage = document.getElementById('profileImage');
        const profileDropdown = document.getElementById('profileDropdown');
        profileImage.addEventListener('click', () => {
            // Toggle the dropdown visibility
            profileDropdown.style.display = profileDropdown.style.display === 'block' ? 'none' : 'block';
        });
        // Close dropdown if clicked outside
        document.addEventListener('click', (event) => {
            if (!profileImage.contains(event.target) && !profileDropdown.contains(event.target)) {
                profileDropdown.style.display = 'none';
            }
        });
    </script>
</body>
</html>


