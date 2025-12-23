<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        .feedback-container {
            width: 50%;
            margin: 50px auto;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 20px;
        }

        .feedback-container h1 {
            text-align: center;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-size: 16px;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }

        input[type="number"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
        }

        button:hover {
            background-color: #27ae60;
        }

        .alert {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="feedback-container">
        <h1>Leave Feedback</h1>
        <form action="submit_feedback.php" method="POST" onsubmit="return validateBooking();">
            <div class="form-group">
                <label for="rating">Rating (1-5)</label>
                <input type="number" id="rating" name="rating" min="1" max="5" required>
            </div>
            <div class="form-group">
                <label for="review">Review</label>
                <textarea id="review" name="review" rows="4" required></textarea>
            </div>
            <button type="submit">Submit Feedback</button>
        </form>
        <div id="alert-message" class="alert"></div>
    </div>

    <script>
        function validateBooking() {
            // Validate booking via an AJAX call
            let isValid = false;

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'validate_booking.php', false);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                if (xhr.responseText === 'valid') {
                    isValid = true;
                } else {
                    document.getElementById('alert-message').textContent = 'You must book a service before leaving feedback.';
                }
            };
            xhr.send(); // No service_id needed as validation is generic

            return isValid;
        }
    </script>
</body>
</html>
<?php  
 include "headers.php";
 ?>