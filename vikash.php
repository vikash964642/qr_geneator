<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Excel & Generate QR</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Upload Excel File to Generate QR Codes</h2>
        <form id="uploadForm" enctype="multipart/form-data">
            <input type="file" name="excel_file" id="excel_file" required>
            <button type="submit">Upload & Generate QR</button>
        </form>
        <button id="downloadExcel">Download Excel Format</button>
        <div id="result"></div>
    </div>

    <script>
        $(document).ready(function() {
            $("#uploadForm").on("submit", function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: "test.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $("#result").html('<a href="generated_qr_codes.pdf" target="_blank">Download PDF</a>');
                    }
                });
            });

            $("#downloadExcel").on("click", function() {
                window.location.href = "download_excel.php";
            });
        });
    </script>
</body>
</html>
