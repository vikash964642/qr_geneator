<?php
$folder = "qr_codes/";

// Checking if folder exists
if (!is_dir($folder)) {
    die("<h2>QR Codes folder not found!</h2>");
}

// Get all files excluding '.', '..', and 'qr.png'
$allFiles = array_values(array_diff(scandir($folder), ['.', '..', 'qr.png']));

// Filter only PDF files
$pdfFiles = array_filter($allFiles, function ($file) use ($folder) {
    return pathinfo($folder . $file, PATHINFO_EXTENSION) === 'pdf';
});

// Pagination setup
$filesPerPage = 15; // Showing 15 files per page
$totalFiles = count($pdfFiles);
$totalPages = ceil($totalFiles / $filesPerPage);
$currentPage = isset($_GET['page']) ? max(1, min($totalPages, intval($_GET['page']))) : 1;

// Get files for the current page
$startIndex = ($currentPage - 1) * $filesPerPage;
$filesOnPage = array_slice($pdfFiles, $startIndex, $filesPerPage);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generated QR PDFs</title>
    <style>
        * {
            font-family: Arial, sans-serif;
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            padding: 20px;
        }

        .container {
            width: 95%;
            max-width: 900px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .back-button:hover {
            background: #bd2130;
        }

        .back-button span {
            margin-right: 5px;
            font-size: 16px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 320px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            white-space: nowrap;
        }

        th {
            background: #6e8efb;
            color: white;
        }

        a {
            display: inline-block;
            padding: 5px 10px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        a:hover {
            background: #218838;
        }

        .pagination {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination a {
            padding: 8px 12px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        .pagination a.active {
            background: #0056b3;
        }

        .pagination a:hover {
            background: #0056b3;
        }

        @media (max-width: 480px) {
            .container {
                width: 100%;
                padding: 15px;
            }

            th, td {
                font-size: 12px;
                padding: 8px;
            }

            .pagination a {
                font-size: 12px;
                padding: 6px 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Back Button -->
       <div style="text-align: right;">
         <a href="index.php" class="back-button">
             <span>⬅</span> Back
         </a>
       </div>

        <h2>Generated QR PDFs</h2>
        <?php if (!empty($filesOnPage)) : ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>File Name</th>
                            <th>Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $srNo = $startIndex + 1; // Start Sr No. from correct index
                        foreach ($filesOnPage as $file) : ?>
                            <tr>
                                <td><?= $srNo++ ?></td>
                                <td><?= htmlspecialchars($file) ?></td>
                                <td><a href="<?= $folder . $file ?>" download>Download</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($currentPage > 1) : ?>
                    <a href="?page=<?= $currentPage - 1 ?>">&laquo; Prev</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                    <a href="?page=<?= $i ?>" class="<?= $i == $currentPage ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages) : ?>
                    <a href="?page=<?= $currentPage + 1 ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>

        <?php else : ?>
            <p>No PDF files found.</p>
        <?php endif; ?>
    </div>
</body>

</html>
