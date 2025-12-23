<!DOCTYPE html>
<html lang="en">
   <head>

   <!-- Include Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Include Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <link rel="stylesheet" href="product_style.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        header {
            background-color: #333;
            color: white;
            padding: 15px 0;
            text-align: center;
            font-size: 24px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
        }

        /* Cart section */
        .cart-container {
            margin-top: 80px; /* Added margin to prevent content from overlapping with the fixed header */
            margin: 30px auto;
            width: 80%;
            max-width: 1200px;
            background-color: #fff;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-spacing: 20px;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .book-now-container {
            text-align: center;
            margin-top: 30px;
        }

        .book-now {
            background-color: #2ecc71;
            color: white;
            padding: 15px 30px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .book-now:hover {
            background-color: #27ae60;
        }

        .calendar-container {
            margin-top: 20px;
            text-align: center;
        }

        /* Hidden modal for calendar */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        .close-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .close-btn:hover {
            background-color: #c0392b;
        }

    </style>
</head>
<body>
    <!-- Header section -->
    <header>
        My Cart
    </header>

    <!-- Cart container -->
    <div class="cart-container">
        <!-- Display Cart Items (code as before) -->

        <!-- Book Now Button -->
        <div class="book-now-container">
            <button class="book-now" id="book-now-btn">Book Now</button>
        </div>
    </div>

    <!-- Modal for Calendar -->
    <div id="calendarModal" class="modal">
        <div class="modal-content">
            <h2>Select a Date</h2>
            <div id="calendar"></div>
            <button class="close-btn" id="closeModal">Close</button>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Open calendar modal
            $('#book-now-btn').click(function() {
                $('#calendarModal').fadeIn();
                loadBookedDates(); // Load booked dates
            });

            // Close the calendar modal
            $('#closeModal').click(function() {
                $('#calendarModal').fadeOut();
            });

            // Initialize Flatpickr
            let bookedDates = [];

            function loadBookedDates() {
                // Get the list of booked dates from the server
                $.ajax({
                    url: 'get_booked_dates.php',
                    method: 'GET',
                    success: function(data) {
                        bookedDates = JSON.parse(data);
                        initializeCalendar();
                    }
                });
            }

            function initializeCalendar() {
                flatpickr("#calendar", {
                    disable: bookedDates,  // Disable booked dates
                    onChange: function(selectedDates) {
                        if (selectedDates.length > 0) {
                            const selectedDate = selectedDates[0].toISOString().split('T')[0]; // YYYY-MM-DD format
                            checkDateAvailability(selectedDate);
                        }
                    }
                });
            }

            function checkDateAvailability(selectedDate) {
                $.ajax({
                    url: 'check_date_availability.php',
                    method: 'POST',
                    data: { date: selectedDate },
                    success: function(response) {
                        if (response === 'booked') {
                            alert('Day already booked');
                        } else {
                            alert('Date available');
                            // Proceed with the booking process, e.g., save to database
                        }
                    }
                });
            }
        });
    </script>

</body>
</html>