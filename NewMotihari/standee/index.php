<?php

date_default_timezone_set('Asia/Kolkata'); // Set timezone to India

// Enable error logging
ini_set('log_errors', 1);
ini_set('display_errors', 0); // Optional: hide errors from output
ini_set('error_log', __DIR__ . '/../log/qr_generator.log');
error_reporting(E_ALL); // You can use E_ERROR | E_WARNING | E_PARSE for limited logging
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Number & Generate QR</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        @font-face {
            font-family: 'Poppins';
            src: url('./fonts/Poppins-Regular.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'Poppins';
            src: url('./fonts/Poppins-Bold.ttf') format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            padding: 20px;
            font-family: 'poppins', sans-serif;
        }

        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        h2, #qrListButton {
            margin-bottom: 15px;
            font-size: 22px;
            color: #333;
        }
        #qrListButton{
            text-align: right;
            color: #218838;
            font-size: 17px;
            padding: 7px;
            cursor: pointer;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #6e8efb;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5a78e3;
        }

        #result {
            margin-top: 15px;
        }

        #result a {
            display: inline-block;
            padding: 10px 15px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: 0.3s;
        }

        #result a:hover {
            background: #218838;
        }

        header {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 100%;
            padding: 20px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }

        header img {
            width: 150px;
            height: auto;
            max-width: 100%;
        }

        /* Fullscreen Loader */
        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            /* Dark Transparent Background */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loader-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        svg path {
            fill: #fff;
            /* White loader color */
        }

        @media (max-width: 480px) {
            header {
                padding: 10px;
            }

            header img {
                width: 100px;
            }
        }


        /* Chrome, Safari, Edge, Opera */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type="number"] {
            -moz-appearance: textfield;
        }

        @media (max-width: 480px) {
            .container {
                width: 90%;
                padding: 15px;
            }

            h2 {
                font-size: 18px;
            }

            input[type="number"],
            button {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div id="fullPageLoader" class="loader-overlay" style="display: none;">
        <div class="loader-container">
            <svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                width="60px" height="60px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve">
                <path fill="#fff" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z">
                    <animateTransform attributeType="xml"
                        attributeName="transform"
                        type="rotate"
                        from="0 25 25"
                        to="360 25 25"
                        dur="0.6s"
                        repeatCount="indefinite" />
                </path>
            </svg>
        </div>
    </div>

    <header>
        <img src="img/zyro_new_logo.png" width="150px" height="40px" alt="">
    </header>
    <div class="container">

        <h2>Enter Number to Generate QR </h2>
        <span role="button" id="qrListButton">Generated Qr</span>
          <form id="uploadForm" enctype="multipart/form-data">
            <input type="number" name="from" id="from" required placeholder="From">
            <input type="number" name="to" id="to" required placeholder="To">
            <button type="submit">Enter & Generate QR</button>
        </form>
        <div id="result"></div>
    </div>
    <script>
        $(document).ready(function() {
            $("#uploadForm").on("submit", function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                // Show fullscreen loader
                $("#fullPageLoader").show();

                $.ajax({
                    url: "new_qr_generate.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function(response) {
                        $("#fullPageLoader").hide(); // Hide loader on success

                        if (response && response.pdf) {
                            $("#result").html('<a href="' + response.pdf + '" target="_blank">Download PDF</a>');
                        } else {
                            $("#result").html('<p style="color: red;">Failed to generate PDF.</p>');
                        }
                    },
                    error: function(xhr, status, error) {
                        $("#fullPageLoader").hide(); // Hide loader on error
                        $("#result").html('<p style="color: red;">An error occurred: ' + error + '. Please try again.</p>');
                    }
                });
            });

            $("#qrListButton").on("click", function() {
                window.location.href = "list_qr.php";
            });
        });
    </script>


</body>

</html>