<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>String to QR Generator</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <h1>String to QR Code Generator</h1>
    <form id="qrForm">
        <input type="text" id="qrText" name="text" placeholder="Enter text" required>
        <button type="submit">Generate QR Code</button>
    </form>
    <div id="qrResult">
        <!-- QR code will appear here -->
    </div>

    <script>
        $(document).ready(function() {
            $('#qrForm').on('submit', function(e) {
                e.preventDefault();

                const text = $('#qrText').val();

                $.ajax({
                    url: 'generate_qr.php',
                    type: 'POST',
                    data: {
                        text: text
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#qrResult').html(`<img src="${response.image}" alt="QR Code">`);
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred. Please try again.');
                    }
                });
            });
        });
    </script>
</body>

</html>