
<!DOCTYPE html>
<html>
<head>
    <title>PDF Viewer Test</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<iframe 
    src="<?= base_url('assets/plugins/pdfjs/web/viewer.html?file=' . urlencode($pdf_link)) ?>" 
    style="width:100%; height:100vh; border:none;">
</iframe>

<!-- <iframe 
    src="<?//= $pdf_link ?>#toolbar=0&navpanes=0" 
    style="width:100%; height:100vh; border:none;">
</iframe> -->

<!-- <script>
    var pdf_link = "<?//= $pdf_link ?>";   

    // New method - Google Drive Viewer
    var pdf_drive = 'https://drive.google.com/viewerng/viewer?embedded=true&url=' + encodeURIComponent(pdf_link);
    document.getElementById('view_pdf_drive').src = pdf_drive;

</script> -->

</body>
</html>