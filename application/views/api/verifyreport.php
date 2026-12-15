<!DOCTYPE html>
<html>
<head>
    <!-- <title>Electronic COC Report</title> -->

    <style>
        body{
            margin:0;
            padding:0;
            background:#f5f5f5;
            font-family:Arial;
        }

        .header{
            padding:15px;
            background:#ffffff;
            border-bottom:1px solid #ddd;
        }

        .pdf-container{
            width:100%;
            height:100vh;
        }

        iframe{
            width:100%;
            height:100%;
            border:none;
        }
    </style>
</head>

<body>

<div class="pdf-container">
    <iframe 
        src="<?= base_url().'/assets/plugins/pdfjs/web/viewer.html?file=' . urlencode($pdf_url) ?>">
    </iframe>
</div>

</body>
</html>