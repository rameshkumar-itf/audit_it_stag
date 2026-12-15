
<!DOCTYPE html>
<html>
<head>
    <title>PDF Viewer Test</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<h3>PDF Test - Google Docs Viewer</h3>
<iframe width="100%" style="margin-top: 20px; height: 150vw;"
        id="view_pdf_docs" frameborder="0" allowfullscreen="true"></iframe>

<h3>PDF Test - Google Drive Viewer</h3>
<iframe 
    src="<?= $pdf_link ?>#toolbar=0&navpanes=0" 
    style="width:100%; height:100vh; border:none;">
</iframe>

<!-- <script>
    var pdf_link = "<?//= $pdf_link ?>";

    // Old method - Google Docs Viewer
    var pdf_docs = 'https://docs.google.com/viewer?url=' + encodeURIComponent(pdf_link) + '&embedded=true';
    document.getElementById('view_pdf_docs').src = pdf_docs;

    // New method - Google Drive Viewer
    var pdf_drive = 'https://drive.google.com/viewerng/viewer?embedded=true&url=' + encodeURIComponent(pdf_link);
    document.getElementById('view_pdf_drive').src = pdf_drive;
</script> -->

</body>
</html>