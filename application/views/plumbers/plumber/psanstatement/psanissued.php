<?php
/**
 * Issued PSAN (plumber/psanstatement/index/action|view/<id> when psan_status = 2): read-only.
 * Shows the issued PSAN PDF (report/<id>) and the logged COCs that followed it up (coc_psan). Styles: .psan-issued-page in custom.css.
 */
$psanNumber = isset($psan_number) ? $psan_number : '';
$psanOwner 	= isset($psan_owner) ? $psan_owner : '';
$psanPlace 	= isset($psan_address) ? $psan_address : '';
$psanCocs 	= isset($psan_cocs) ? (array) $psan_cocs : [];
$psanReport = isset($psan_report_url) ? $psan_report_url : '';
$psanFree 	= isset($psan_available_cocs) ? (array) $psan_available_cocs : [];
$psanLink 	= !empty($psan_can_link);
$psanId 	= isset($psan_id) ? (int) $psan_id : 0;
?>

<div class="logpaper-coc coc-flow psan-app psan-issued-page">
	<div class="log-coc standalone-psan">
		<a href="<?php echo base_url() . 'plumber/psanstatement/index'; ?>" class="coc-flow-back">&larr; Back to Document Centre</a>

		<header class="psan-issued-header">
			<div>
				<p class="psan-issued-eyebrow">PIRB System Assessment Notice</p>
				<h1><?php echo html_escape($psanNumber); ?></h1>
				<p class="psan-issued-place"><?php echo html_escape(implode(' · ', array_filter([$psanOwner, $psanPlace], 'strlen'))); ?></p>
			</div>
			<span class="psan-issued-badge">Issued</span>
		</header>

		<section class="ds-card psan-issued-card">
			<header class="psan-issued-card-head">
				<h2>Issued assessment</h2>
				<a href="<?php echo html_escape($psanReport); ?>" target="_blank" rel="noopener" class="psan-issued-open">Open PDF</a>
			</header>
			<iframe class="psan-issued-frame" src="<?php echo html_escape($psanReport); ?>" title="<?php echo html_escape($psanNumber); ?> issued assessment"></iframe>
		</section>

		<section class="ds-card psan-issued-card psan-issued-followup">
			<h2>Follow-up through a COC</h2>
			<p>The issued assessment stays unchanged. Link this PSAN in a COC to record client decisions and rectification. Rectification is confirmed when the COC is logged.</p>
			<?php if ($psanCocs) { ?>
				<div class="psan-issued-cocs">
					<?php foreach ($psanCocs as $cocid) { ?>
						<a class="ds-button outline" href="<?php echo base_url() . 'plumber/cocstatement/index/view/' . (int) $cocid; ?>">View COC <?php echo (int) $cocid; ?></a>
					<?php } ?>
				</div>
			<?php } elseif ($psanLink) { ?>
				<div class="psan-issued-cocs">
					<button type="button" class="ds-button outline" data-psan-link-coc>Link to an available COC</button>
				</div>
			<?php } ?>
		</section>
	</div>

	<?php if (!$psanCocs && $psanLink) { ?>
		<!-- Select a COC: the chosen COC's log page opens, where the PSAN and customer details are confirmed -->
		<dialog class="psan-link-dialog" id="psan_link_dialog" aria-labelledby="psan-link-title">
			<header>
				<h2 id="psan-link-title">Select a COC</h2>
				<button type="button" class="psan-link-close" data-psan-link-close aria-label="Close">&times;</button>
			</header>
			<p>Choose an available COC, then confirm the PSAN and customer details before continuing.</p>
			<?php if ($psanFree) { ?>
				<label class="psan-link-field" for="psan_link_coc">Available COC</label>
				<select class="form-select" id="psan_link_coc">
					<option value="">Select a COC</option>
					<?php foreach ($psanFree as $coc) {
						$place = trim(trim((string) $coc['number']) . ' ' . trim((string) $coc['street']));
						$about = implode(' · ', array_filter([trim((string) $coc['owner']), $place], 'strlen')); ?>
						<?php /* ?psan= makes the COC page open with "Yes, link a PSAN" and this PSAN selected (coc-psan.js) */ ?>
						<option value="<?php echo base_url() . 'plumber/cocstatement/index/action/' . (int) $coc['id'] . ($psanId ? '?psan=' . $psanId : ''); ?>">COC <?php echo (int) $coc['id'] . ($about !== '' ? ' · ' . html_escape($about) : ''); ?></option>
					<?php } ?>
				</select>
				<button type="button" class="ds-button psan-link-continue" data-psan-link-continue disabled>Continue to COC</button>
			<?php } else { ?>
				<p class="psan-link-empty">You have no available COCs. Purchase COCs in the Document Centre to continue.</p>
			<?php } ?>
		</dialog>

		<script>
			$(document).ready(function() {
				$(document).on('click', '[data-psan-link-coc]', function() {
					$('#psan_link_coc').val('');
					$('[data-psan-link-continue]').prop('disabled', true);
					document.getElementById('psan_link_dialog').showModal();
				});
				$(document).on('click', '[data-psan-link-close]', function() {
					document.getElementById('psan_link_dialog').close();
				});
				$(document).on('change', '#psan_link_coc', function() {
					$('[data-psan-link-continue]').prop('disabled', !this.value);
				});
				$(document).on('click', '[data-psan-link-continue]', function() {
					var url = $('#psan_link_coc').val();
					if (url) window.location.href = url;
				});
			});
		</script>
	<?php } ?>
</div>
