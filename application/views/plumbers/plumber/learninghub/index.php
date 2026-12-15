<!-- Paste this fragment where the Learning Hub belongs in your existing PHP page. -->
<?php

   $allow_psan = isset($userdata1['allow_psan']) ? $userdata1['allow_psan'] : '0'; 
?>
<div class="document-statement learning-hub-page">
    <header class="statement-heading">
        <h1 id="learning-hub-heading">Learning Hub</h1>
        <p>Short learning blocks to build your confidence, one step at a time.</p>
    </header>
    <div id="learning-hub"></div>

    
</div>
<!-- <section aria-labelledby="learning-hub-heading">

    <h1 id="learning-hub-heading">Learning Hub</h1>
    <div id="learning-hub"></div>

</section> -->



<script>


  window.addEventListener('pirb:course-completed', function ({ detail }) {
    console.log(detail);

    if (detail.courseId !== 'pirb-psan') {
        return;
    }

    $.ajax({
        url: '<?php echo base_url(). "ajax/index/ajaxCompletePsanCourse"; ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            course_id: detail.courseId,
            completed_at: detail.completedAt
        },
        success: function (response) {

            if (response.status == '1') {
                //location.reload();
            } else {
                alert(response.message);
            }
        },
        error: function () {
            alert('Unable to update PSAN access. Please try again.');
        }
    });

  });
</script>

<script>
window.PIRBLearningConfig = {
    allowPsan: <?php echo (int) ($allow_psan ?? 0); ?>,
    userId: <?php echo (int) ($userid ?? 0); ?>,
    // Demo shortcut buttons: staging and localhost only, never on Live.
    showDemoTools: <?php
        $lhHost = strtolower($_SERVER['HTTP_HOST'] ?? '');
        echo (strpos($lhHost, 'staging.') !== false || strpos($lhHost, 'localhost') === 0) ? 'true' : 'false';
    ?>
};
</script>