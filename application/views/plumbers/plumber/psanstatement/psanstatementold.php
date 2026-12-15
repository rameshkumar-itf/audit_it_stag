<?php
/**
 * PSAN statement (PIRB System Assessment Notice) - plumber form.
 *
 * Same structure as the COC log view (plumbers/plumber/cocstatement/logcocstatement.php): the markup is rendered here
 * and assets/js/psan-statement.js (jQuery) adds the behaviour. Styles are in htmltemplate/css/custom.css.
 * Data comes from plumber/psanstatement/index: the saved draft (psan_log.draft), the plumber, the areas and the URLs.
 * Photos are stored in the image library (reference type plumber_psan).
 */

$psanState 		= isset($psan_state) ? $psan_state : [];
$psanData 		= isset($psanState['data']) ? $psanState['data'] : [];
$psanNumber 	= isset($psan_number) ? $psan_number : '';
$psanPlumber 	= isset($psan_plumber_name) ? $psan_plumber_name : '';
$psanRegNo 		= isset($psan_plumber_reg) ? $psan_plumber_reg : '';
$psanBack 		= isset($psanBackUrl) ? $psanBackUrl : base_url() . 'plumber/documentcenter/index';
$psanTypes 		= isset($psan_installation_types) ? $psan_installation_types : [];
$psanProvinces 	= isset($psan_provinces) ? $psan_provinces : [];

$psanValue = function ($key) use ($psanData) {
	return html_escape(isset($psanData[$key]) ? $psanData[$key] : '');
};

/* Risk icons, shared with the script through the config below */
$psanSymbols = [
	'all' 		=> '<rect x="6" y="5" width="20" height="25" rx="2"/><path d="M12 5V2h8v3M11 12h10M11 18h10M11 24h10"/>',
	'critical' 	=> '<path d="M10 2h12l8 8v12l-8 8H10l-8-8V10z"/><path d="M16 9v9m0 5v1"/>',
	'high' 		=> '<path d="M16 3 30 28H2z"/><path d="M16 12v7m0 4v1"/>',
	'medium' 	=> '<circle cx="16" cy="16" r="14"/><path d="M16 8v11m0 5v1"/>',
	'low' 		=> '<circle cx="16" cy="16" r="14"/><path d="m8 16 5 5 11-12"/>',
	'safety' 	=> '<path d="m16 2 12 4-1 11c-1 6-6 10-11 13C11 27 6 23 5 17L4 6z"/><path d="M16 9v10m0 4v1"/>',
	'system' 	=> '<path d="M4 5v10h10v12h14V17M1 5h6M1 11h6M25 17h6M25 23h6"/><circle cx="20" cy="8" r="5"/><path d="m18 8 2 2 3-4"/>'
];
$psanInfoIcon = '<svg viewBox="0 0 20 20" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M10 1a9 9 0 1 0 0 18 9 9 0 0 0 0-18Zm1 14H9V9h2v6Zm-1-8a1.1 1.1 0 1 1 0-2.2A1.1 1.1 0 0 1 10 7Z"/></svg>';

$psanFilter = function ($key, $label) use ($psanSymbols) {
	return '<button type="button" class="issue-category issue-category-' . $key . '" data-issue-filter="' . $key . '" aria-pressed="' . ($key === 'all' ? 'true' : 'false') . '">'
		. '<svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $psanSymbols[$key] . '</svg>'
		. '<span>' . $label . '</span><b>0</b></button>';
};
?>
<div class="logpaper-coc coc-flow psan-app" id="psanApp">
	<div class="log-coc standalone-psan psan-continuous">
		<div class="coc-flow-topline">
			<span class="coc-state">Available · editable</span>
			<a href="<?php echo html_escape($psanBack); ?>" class="coc-flow-back">&larr; Back to Document Centre</a>
		</div>

		<?php echo $this->load->view('common/installation-gallery', [
			'gallery_prefix' 		=> 'psan',
			'gallery_description' 	=> 'This gallery is a repository for all photos of this job. Adding a photo here does not include it in a document. Only photos you attach to a COC or PSAN are shown on that document.',
			'gallery_picker_title' 	=> 'Photos for this observation',
			'gallery_picker_help' 	=> 'Choose attachments from the Installation photo gallery. Up to 3 photos per observation.',
			'gallery_picker_full' 	=> true
		], true); ?>

		<header class="coc-flow-intro">
			<h1>PIRB System Assessment Notice</h1>
			<p>Complete the details below, add your assessment observations, review the notice and issue the PSAN.</p>
		</header>

		<form class="form" id="form" novalidate>
			<div class="coc-flow-columns">
				<div class="coc-flow-column">
					<section class="ds-card coc-flow-card coc-flow-section psan-document-details">
						<h2 class="coc-flow-title">Document details <span class="coc-section-status">Complete</span></h2>
						<dl class="coc-certificate-meta">
							<div><dt>PSAN number</dt><dd><?php echo html_escape($psanNumber); ?></dd></div>
							<div><dt>Status</dt><dd id="psanStatus">Draft · editable</dd></div>
							<div><dt>Licensed plumber</dt><dd><?php echo html_escape($psanPlumber); ?></dd></div>
							<div><dt>PIRB registration number</dt><dd><?php echo html_escape($psanRegNo); ?></dd></div>
						</dl>
						<div class="coc-flow-fields coc-flow-fields-single">
							<label class="coc-field">
								<span>Date of Assessment *</span>
								<input type="date" class="form-control" id="psan-review-date" value="<?php echo html_escape(isset($psanState['reviewDate']) ? $psanState['reviewDate'] : ''); ?>" required>
							</label>
							<label class="coc-field">
								<span>Note/Comment (Will not appear on the Assessment Report)</span>
								<textarea class="form-control" id="psan-general-comments" rows="8"><?php echo html_escape(isset($psanState['comments']) ? $psanState['comments'] : ''); ?></textarea>
							</label>
						</div>
					</section>
				</div>

				<section class="ds-card coc-flow-card coc-flow-section coc-owner-address">
					<h2 class="coc-flow-title">Owner &amp; Location <span class="coc-section-status">Complete</span></h2>
					<h3 class="coc-flow-subtitle psan-icon-subtitle"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="7" r="5"/><path d="M3 22c0-5 4-8 9-8s9 3 9 8z"/></svg>Owner’s details</h3>
					<div class="coc-flow-fields">
						<label class="coc-field">
							<span>Owner’s Name *</span>
							<input type="text" class="form-control" name="owner" data-psan-customer value="<?php echo $psanValue('owner'); ?>" placeholder="Enter owner’s name" required>
						</label>
						<label class="coc-field">
							<span>Mobile Contact *</span>
							<input type="tel" class="form-control" name="mobile" data-psan-customer value="<?php echo $psanValue('mobile'); ?>" placeholder="Enter mobile number" required>
						</label>
						<label class="coc-field">
							<span>Alternative Contact Number</span>
							<input type="tel" class="form-control" name="alternate" data-psan-customer value="<?php echo $psanValue('alternate'); ?>" placeholder="Enter alternative contact number">
						</label>
						<label class="coc-field">
							<span>Email Address</span>
							<input type="email" class="form-control" name="email" data-psan-customer value="<?php echo $psanValue('email'); ?>" placeholder="Enter email address">
						</label>
					</div>
					<h3 class="coc-flow-subtitle psan-icon-subtitle"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12 2a8 8 0 0 0-8 8c0 5.5 8 12 8 12s8-6.500 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/></svg>Installation address</h3>
					<div class="coc-flow-fields">
						<label class="coc-field">
							<span>Name of Complex (Optional)</span>
							<input type="text" class="form-control" name="complex" data-psan-customer value="<?php echo $psanValue('complex'); ?>" placeholder="Enter complex name">
						</label>
						<label class="coc-field">
							<span>House Number *</span>
							<input type="text" class="form-control" name="house" data-psan-customer value="<?php echo $psanValue('house'); ?>" placeholder="Enter house number" required>
						</label>
						<label class="coc-field">
							<span>Street Name *</span>
							<input type="text" class="form-control" name="street" data-psan-customer value="<?php echo $psanValue('street'); ?>" placeholder="Enter street name" required>
						</label>
						<label class="coc-field">
							<span>Province *</span>
							<select class="form-select" name="province" data-psan-customer required>
								<option value="">Select Province</option>
								<?php foreach ($psanProvinces as $id => $name) { ?>
									<option value="<?php echo html_escape($name); ?>" data-id="<?php echo (int) $id; ?>" <?php echo (isset($psanData['province']) && $psanData['province'] === $name) ? 'selected' : ''; ?>><?php echo html_escape($name); ?></option>
								<?php } ?>
							</select>
						</label>
						<label class="coc-field">
							<span>City *</span>
							<select class="form-select" name="city" data-psan-customer required><option value="">Select City</option></select>
						</label>
						<label class="coc-field">
							<span>Suburb *</span>
							<select class="form-select" name="suburb" data-psan-customer required><option value="">Select Suburb</option></select>
						</label>
					</div>
					<section class="site-pin" aria-label="Installation location">
						<strong>Find installation address</strong>
						<p class="site-pin-info"></p>
						<div class="site-pin-actions">
							<button type="button" class="ds-button outline site-pin-edit"></button>
							<button type="button" class="ds-button outline site-pin-remove" hidden>Remove pin</button>
							<a class="ds-button outline site-pin-directions" target="_blank" rel="noopener noreferrer" hidden>Open directions</a>
						</div>
						<div class="site-pin-saved"></div>
					</section>
				</section>
			</div>

			<section class="ds-card coc-flow-card coc-flow-section psan-assessment-section psan-simple" data-filter="all">
				<section class="simple-observed-block" aria-label="Observations">
					<div class="simple-issue-heading">
						<div>
							<h3>Observations <span class="coc-section-status">Complete</span></h3>
							<p>Select a category to view and manage observations.</p>
						</div>
						<button type="button" class="ds-button" data-add-issue>Add Observations</button>
					</div>
					<div class="simple-issue-filters compact-issue-filters" aria-label="Filter observed issues" hidden>
						<div class="compact-filter-row">
							<?php echo $psanFilter('all', 'All') . $psanFilter('critical', 'Critical') . $psanFilter('high', 'High') . $psanFilter('medium', 'Medium') . $psanFilter('low', 'Low'); ?>
							<button type="button" class="filter-info" data-filter-help="severity" aria-label="About risk severity" title="About risk severity"><?php echo $psanInfoIcon; ?></button>
						</div>
						<div class="compact-filter-row">
							<?php echo $psanFilter('safety', 'Safety') . $psanFilter('system', 'System'); ?>
							<button type="button" class="filter-info" data-filter-help="type" aria-label="About risk type" title="About risk type"><?php echo $psanInfoIcon; ?></button>
						</div>
					</div>
					<div class="simple-issue-list"></div>

					<section class="simple-overview psan-overview-section" aria-label="Assessment overview based on your observations" hidden>
						<div class="simple-issue-heading">
							<div><h3 class="coc-flow-title">Assessment overview based on your observations <span class="coc-section-status">Complete</span></h3></div>
							<button type="button" class="ds-button outline" data-generate-overview>Generate assessment overview</button>
						</div>
						<p class="assessment-overview-explanation">Add all your observations, then select Generate overview. Review and edit the generated text before acknowledging it.</p>
						<div class="psan-overview-editor" hidden>
							<p class="simple-overview-status" role="status"></p>
							<label class="coc-field">
								<span>Assessment overview — editable</span>
								<textarea class="form-control" id="psan-overview" rows="6"></textarea>
							</label>
						</div>
						<p class="psan-ai-review-notice" hidden><strong>Simulated AI-generated overview</strong><br>This overview is generated from the assessment details and observations recorded in this document. AI can make mistakes. Read it carefully, check that it accurately reflects your assessment, and edit where needed before issuing.</p>
						<label class="psan-declaration-choice psan-overview-acknowledgement" hidden>
							<input type="checkbox" id="psan-overview-acknowledged" required>
							<span>I have read and checked this assessment overview, made any necessary corrections, and confirm that it accurately reflects my assessment and observations.</span>
						</label>
					</section>
				</section>
			</section>

			<section class="ds-card coc-flow-card coc-flow-section psan-declaration-section">
				<h2 class="coc-flow-title">Licensed plumber’s declaration <span class="coc-section-status">Complete</span></h2>
				<div class="psan-declaration-layout">
					<div>
						<p>I, <strong><?php echo html_escape($psanPlumber); ?></strong>, Licensed registration number <strong><?php echo html_escape($psanRegNo); ?></strong>, confirm that I have inspected and assessed the plumbing system identified on this document to the best of my knowledge and ability. I acknowledge this document is a PIRB System Assessment Notice (PSAN) and is not a Certificate of Compliance (CoC) and does not certify compliance.</p>
					</div>
					<label class="psan-declaration-choice">
						<input type="checkbox" id="psan-declaration-confirmed" <?php echo !empty($psanState['declarationConfirmed']) ? 'checked' : ''; ?>>
						<span>I have completed this system assessment in accordance with my professional judgement and the applicable legislation, regulations, standards and local by-laws relevant to the plumbing system assessed.</span>
					</label>
				</div>
			</section>

			<section class="psan-flow-actions coc-flow-actions">
				<p class="coc-log-requirements" role="status" aria-live="polite"></p>
				<button type="button" class="ds-button outline coc-next-missing psan-footer-next" hidden>Go to next missing field</button>
				<small class="psan-autosave-status" role="status">Changes are saved automatically</small>
				<button type="button" class="ds-button outline sticky-add-observation" data-add-issue aria-label="Add observations"><span class="sticky-add-desktop">+ Add observations</span><span class="sticky-add-mobile">+ Observations</span></button>
				<button type="button" class="ds-button outline psan-footer-review">Review PSAN</button>
				<button type="button" class="ds-button" id="issue-standalone-psan" disabled>Issue PSAN</button>
			</section>
		</form>
	</div>

	<dialog class="psan-batch-dialog" id="psan_batch_dialog" aria-labelledby="psan-batch-title">
		<header>
			<div>
				<h2 id="psan-batch-title">Add Observations</h2>
				<p>Select an installation type, tick the observations and add photos and optional notes to each.</p>
			</div>
			<button type="button" class="ds-button outline" data-batch-cancel>Cancel</button>
		</header>
		<form>
			<div class="psan-batch-scroll">
				<fieldset class="psan-batch-installation">
					<legend>1. Installation type</legend>
					<div class="simple-installation-grid">
						<?php foreach ($psanTypes as $type) { ?>
							<label><input type="radio" name="batch-installation" value="<?php echo html_escape($type['id']); ?>"><span><?php echo html_escape($type['name']); ?></span></label>
						<?php } ?>
					</div>
				</fieldset>
				<section class="psan-batch-findings" hidden>
					<div class="psan-batch-navigation">
						<div class="psan-batch-tools"><label>Search observations<input type="search" data-batch-search placeholder="Search issue areas or observations"></label></div>
						<div class="psan-batch-quick" aria-label="Filter observations by issue area"></div>
					</div>
					<p class="psan-batch-source">Observations from the PIRB assessment listing for this installation type. Review each observation and its severity before issuing.</p>
					<div data-batch-groups></div>
					<p data-batch-no-results hidden>No observations match your search.</p>
				</section>
				<p role="status" data-batch-loading <?php echo $psanTypes ? 'hidden' : ''; ?>>No observation choices are available yet.</p>
			</div>
			<footer>
				<div>
					<strong data-batch-count>0 selected</strong>
					<p data-batch-error role="status">Select an installation type to continue.</p>
				</div>
				<button type="submit" class="ds-button" disabled data-batch-save>Add Observations</button>
			</footer>
		</form>
	</dialog>

	<dialog class="psan-delete-confirmation" id="psan_delete_dialog" aria-labelledby="psan-delete-title">
		<h2 id="psan-delete-title">Delete observation?</h2>
		<p>This will remove the observation from this PSAN.</p>
		<div class="actions">
			<button type="button" class="ds-button outline" data-cancel-delete>Cancel</button>
			<button type="button" class="ds-button" data-confirm-delete>Confirm delete</button>
		</div>
	</dialog>

	<dialog class="site-pin-dialog" id="psan_pin_dialog" aria-labelledby="site-pin-title">
		<header>
			<h2 id="site-pin-title">Find installation address</h2>
			<button type="button" class="ds-button outline" data-close>Cancel</button>
		</header>
		<p>Use your current location or move the pin to the property. Check the address, then select Use this address.</p>
		<div class="site-pin-actions"><button type="button" class="ds-button outline" data-gps>Use my current location</button></div>
		<p role="status" aria-live="polite" class="site-pin-status" data-status>Loading map…</p>
		<div class="site-pin-layout">
			<div class="site-pin-map-panel">
				<div class="site-pin-map-holder"></div>
				<details class="site-pin-coordinate-details">
					<summary>Coordinates (optional)</summary>
					<div class="site-pin-coordinates">
						<label>Latitude<input type="number" step="any" min="-90" max="90" aria-label="Pin latitude" data-lat></label>
						<label>Longitude<input type="number" step="any" min="-180" max="180" aria-label="Pin longitude" data-lng></label>
					</div>
				</details>
			</div>
			<section class="site-address-preview" aria-label="Suggested address">
				<h3>Review address</h3>
				<p data-address-help>Select a location to find its address.</p>
				<div data-address-fields></div>
			</section>
		</div>
		<p>Only accepted details fill the form. You can still correct them manually and add a complex or unit number afterwards.</p>
		<button type="button" class="ds-button" data-confirm disabled>Use this address</button>
	</dialog>

	<dialog class="psan-document-dialog" id="psan_review_dialog">
		<header>
			<div>
				<h2><?php echo html_escape($psanNumber); ?></h2>
				<p data-review-state>Draft preview · not issued</p>
			</div>
			<button type="button" class="ds-button outline" data-close-psan>Close</button>
		</header>
		<div class="psan-document-scroll"><div class="psan-paper-pages"></div></div>
	</dialog>

	<dialog id="dialog">
		<form method="dialog"><button class="close" aria-label="Close dialog">×</button></form>
		<h2 id="dialog-title"></h2>
		<div id="dialog-content"></div>
	</dialog>
	<div id="toast" role="status" aria-live="polite" popover="manual"></div>
</div>

<script>
	window.psanFlowConfig = <?php echo json_encode([
		'id' 			=> $psanNumber,
		'plumber' 		=> $psanPlumber,
		'registration' 	=> $psanRegNo,
		'logo' 			=> base_url('assets/images/pitrb-logo.png'),
		'urls' 			=> isset($psan_urls) ? $psan_urls : [],
		'mobileMasked' 	=> isset($psan_mobile_masked) ? $psan_mobile_masked : '',
		'installationTypes' => $psanTypes,
		'symbols' 		=> $psanSymbols,
		'infoIcon' 		=> $psanInfoIcon,
		'initial' 		=> $psanState
	], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="<?php echo base_url('assets/js/psan-statement.js?v=3'); ?>"></script>
