<?php
$psanState 		= isset($psan_state) ? $psan_state : [];
$psanNumber 	= isset($psan_number) ? $psan_number : '';
$firstname 		= isset($userdata['name']) ? $userdata['name'] : '';
$surname		= isset($userdata['surname']) ? $userdata['surname'] : '';
$psanPlumber	= $firstname.' '.$surname;
$psanRegNo 		= isset($userdata['registration_no']) ? $userdata['registration_no'] : '';
$psanBack 		= isset($psanBackUrl) ? $psanBackUrl : base_url() . 'plumber/documentcenter/index';
$psanTypes 		= isset($installationtype) ? $installationtype : [];
$psanProvinces 	= isset($psan_provinces) ? $psan_provinces : [];

$logdate                = isset($result['pl_log_date']) && date('Y-m-d', strtotime($result['pl_log_date'])) != '1970-01-01' ? date('d-m-Y', strtotime($result['pl_log_date'])) : '';
$assessmentdate         = isset($result['pl_assessment_date']) && $result['pl_assessment_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['pl_assessment_date'])) : '';
$name                   = isset($result['pl_name']) ? $result['pl_name'] : '';
$address                = isset($result['pl_address']) ? $result['pl_address'] : '';
$street                 = isset($result['pl_street']) ? $result['pl_street'] : '';
$number                 = isset($result['pl_number']) ? $result['pl_number'] : '';
$provinceid             = isset($result['pl_province']) ? $result['pl_province'] : '';
$cityid                 = isset($result['pl_city']) ? $result['pl_city'] : '';
$suburbid               = isset($result['pl_suburb']) ? $result['pl_suburb'] : '';
$contactno              = isset($result['pl_contact_no']) ? $result['pl_contact_no'] : '';
$alternateno            = isset($result['pl_alternate_no']) ? $result['pl_alternate_no'] : '';
$email                  = isset($result['pl_email']) ? $result['pl_email'] : '';
$file1                  = isset($result['pl_file1']) ? $result['pl_file1'] : '';
$file2                  = isset($result['pl_file2']) ? array_filter(explode(',', $result['pl_file2'])) : [];
$agreementid            = isset($result['pl_agreement']) ? $result['pl_agreement'] : '';

/* Risk icons, also used by the script at the bottom */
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
			<a href="<?php echo base_url() . 'plumber/psanstatement/index'; ?>" class="coc-flow-back">&larr; Back to Document Centre</a>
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
							<div>
								<dt>PSAN number</dt>
								<dd><?php echo html_escape($psanNumber); ?></dd>
							</div>
							<div>
								<dt>Status</dt>
								<dd id="psanStatus">Draft · editable</dd>
							</div>
							<div>
								<dt>Licensed plumber</dt>
								<dd><?php echo html_escape($psanPlumber); ?></dd>
							</div>
							<div>
								<dt>PIRB registration number</dt>
								<dd><?php echo html_escape($psanRegNo); ?></dd>
							</div>
						</dl>
						<div class="coc-flow-fields coc-flow-fields-single">
							<label class="coc-field">
								<span>Date of Assessment *</span>
								<input type="date" class="form-control" id="psan-review-date" value="<?php echo html_escape(isset($psanState['reviewDate']) ? $psanState['reviewDate'] : ''); ?>" required>
							</label>
							<label class="coc-field">
								<span>Note/Comment<br>(Will not appear on the Assessment Report)</span>
								<textarea class="form-control" id="psan-general-comments" rows="8"><?php echo html_escape(isset($psanState['comments']) ? $psanState['comments'] : ''); ?></textarea>
							</label>
						</div>
					</section>
				</div>

				<section class="ds-card coc-flow-card coc-flow-section coc-owner-address">
					<h2 class="coc-flow-title">Owner &amp; Location <span class="coc-section-status">Complete</span></h2>
					<h3 class="coc-flow-subtitle psan-icon-subtitle"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<circle cx="12" cy="7" r="5" />
							<path d="M3 22c0-5 4-8 9-8s9 3 9 8z" />
						</svg>Owner’s details</h3>
					<div class="coc-flow-fields">
						<label class="coc-field">
							<span>Owner’s Name *</span>
							<input type="text" class="form-control" name="owner" data-psan-customer value="<?php echo $name; ?>" placeholder="Enter owner’s name" required>
						</label>
						<label class="coc-field">
							<span>Mobile Contact *</span>
							<?php /* Same rule as the COC page: required, and the first digit must be 0 ("082 123 4567" and "(082) 123-4567" pass) */ ?>
							<input type="tel" class="form-control" name="mobile" data-psan-customer value="<?php echo $contactno; ?>" placeholder="Enter mobile number" inputmode="tel" maxlength="20" pattern="[^0-9]*0.*" title="Phone number must start with 0" required>
						</label>
						<label class="coc-field">
							<span>Alternative Contact Number (optional)</span>
							<input type="tel" class="form-control" name="alternate" data-psan-customer value="<?php echo $alternateno; ?>" placeholder="Enter alternative contact number">
						</label>
						<label class="coc-field">
							<span>Email Address (optional)</span>
							<input type="email" class="form-control" name="email" data-psan-customer value="<?php echo $email; ?>" placeholder="Enter email address">
						</label>
					</div>
					<h3 class="coc-flow-subtitle psan-icon-subtitle"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path fill-rule="evenodd" d="M12 2a8 8 0 0 0-8 8c0 5.5 8 12 8 12s8-6.500 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z" />
						</svg>Installation address</h3>
					<div class="coc-flow-fields">
						<label class="coc-field">
							<span>Name of Complex (Optional)</span>
							<input type="text" class="form-control" name="complex" data-psan-customer value="<?php echo html_escape($address); ?>" placeholder="Enter complex name">
						</label>
						<label class="coc-field">
							<span>House Number *</span>
							<input type="text" class="form-control" name="house" data-psan-customer value="<?php echo html_escape($number); ?>" placeholder="Enter house number" required>
						</label>
						<label class="coc-field">
							<span>Street Name *</span>
							<input type="text" class="form-control" name="street" data-psan-customer value="<?php echo html_escape($street); ?>" placeholder="Enter street name" required>
						</label>
						<label class="coc-field">
							<span>Province *</span>
							<select class="form-select" name="province" data-psan-customer required>
								<option value="">Select Province</option>
								<?php foreach ($psanProvinces as $id => $name) { ?>
									<option value="<?php echo html_escape($name); ?>" data-id="<?php echo (int) $id; ?>" <?php echo (isset($psanState['data']['province']) && $psanState['data']['province'] === $name) ? 'selected' : ''; ?>><?php echo html_escape($name); ?></option>
								<?php } ?>
							</select>
						</label>
						<label class="coc-field">
							<span>City *</span>
							<select class="form-select" name="city" data-psan-customer required>
								<option value="">Select City</option>
							</select>
						</label>
						<label class="coc-field">
							<span>Suburb *</span>
							<select class="form-select" name="suburb" data-psan-customer required>
								<option value="">Select Suburb</option>
							</select>
						</label>
					</div>
					<section class="site-pin d-none" aria-label="Installation location">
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
							<div>
								<h3 class="coc-flow-title">Assessment overview based on your observations <span class="coc-section-status">Complete</span></h3>
							</div>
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
				<button type="button" class="ds-button sticky-add-observation" data-add-issue aria-label="Add observations"><span class="sticky-add-desktop">+ Add observations</span><span class="sticky-add-mobile">+ Observations</span></button>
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
						<?php foreach ($psanTypes as $type) {
							$missing = isset($type['missing_specialisation']) ? $type['missing_specialisation'] : ''; ?>
							<?php if ($missing !== '') { ?>
								<label class="is-unavailable" title="Requires the <?php echo html_escape($missing); ?> specialisation on your registration"><input type="radio" name="batch-installation" value="<?php echo html_escape($type['id']); ?>" disabled="disabled"><span><?php echo html_escape($type['name']); ?><small>Requires <?php echo html_escape($missing); ?> specialisation</small></span></label>
							<?php } else { ?>
								<label><input type="radio" name="batch-installation" value="<?php echo html_escape($type['id']); ?>"><span><?php echo html_escape($type['name']); ?></span></label>
							<?php } ?>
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
		<div class="psan-document-scroll">
			<div class="psan-paper-pages"></div>
		</div>
	</dialog>

	<dialog id="dialog">
		<form method="dialog"><button class="close" aria-label="Close dialog">×</button></form>
		<h2 id="dialog-title"></h2>
		<div id="dialog-content"></div>
	</dialog>
	<div id="toast" role="status" aria-live="polite" popover="manual"></div>
</div>
<?php
/* Values the script below needs */
$psanId 	= isset($psan_id) ? (int) $psan_id : 0;
$psanJson 	= JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<script>
	/* PSAN statement: plain jQuery, same style as auditor/auditstatement/review.php. The draft is saved to psan_log.draft. */
	$(document).ready(function() {

		/* ===================== Values from PHP ===================== */

		var psannumber = <?php echo json_encode($psanNumber, $psanJson); ?>;
		var plumbername = <?php echo json_encode($psanPlumber, $psanJson); ?>;
		var plumberreg = <?php echo json_encode($psanRegNo, $psanJson); ?>;
		var mobilemasked = <?php echo json_encode(isset($psan_mobile_masked) ? $psan_mobile_masked : '', $psanJson); ?>;
		var emailmasked = <?php echo json_encode(isset($psan_email_masked) ? $psan_email_masked : '', $psanJson); ?>;
		var psansymbols = <?php echo json_encode($psanSymbols, $psanJson); ?>;
		var infoicon = <?php echo json_encode($psanInfoIcon, $psanJson); ?>;

		/* ===================== Settings ===================== */

		var maxphotos = 3;
		var maxphotobytes = 10 * 1024 * 1024;
		var allowedtypes = ['image/jpeg', 'image/png', 'image/webp'];
		var severities = ['critical', 'high', 'medium', 'low'];
		var risklabels = {
			low: 'Low Risk',
			medium: 'Medium Risk',
			high: 'High Risk',
			critical: 'Critical Issue'
		};
		var attentionlabels = {
			critical: 'Urgent attention required',
			high: 'Prompt attention recommended',
			medium: 'Attention recommended',
			low: 'For your information'
		};
		var trashsmall = '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>';
		var trashlarge = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>';
		var lockwarning = 'Issuing this PSAN permanently locks the original assessment, observations and photos. They cannot be edited afterwards. Client decisions and rectification may be recorded separately when this PSAN is linked to an open COC; the original PSAN remains unchanged.';

		/* ===================== Page data (saved to psan_log.draft) ===================== */

		var psan = <?php echo json_encode((object) $psanState, $psanJson); ?>;
		psan.images = psan.images || [];
		psan.observations = psan.observations || [];
		psan.data = psan.data || {};

		var selectedphotos = []; // ids of the gallery photos ticked for delete
		var findingsbytype = {}; // observation choices per installation type (cache)

		/* ===================== Small helpers ===================== */

		function escapehtml(value) {
			return String(value == null ? '' : value).replace(/[&<>"']/g, function(c) {
				return {
					'&': '&amp;',
					'<': '&lt;',
					'>': '&gt;',
					'"': '&quot;',
					"'": '&#39;'
				} [c];
			});
		}

		function plural(count, word) {
			return count + ' ' + word + (count === 1 ? '' : 's');
		}

		function makeid(prefix) {
			return prefix + '-' + Date.now() + '-' + Math.random().toString(36).slice(2, 8);
		}

		function inlist(list, value) {
			return $.inArray(value, list || []) >= 0;
		}

		function removefromlist(list, value) {
			var index = $.inArray(value, list);
			if (index >= 0) list.splice(index, 1);
		}

		function findphoto(id) {
			var found = null;
			$.each(psan.images, function(i, photo) {
				if (photo.id === id) {
					found = photo;
					return false;
				}
			});
			return found;
		}

		function photourl(photo) {
			if (!photo.url) photo.url = photo.blob ? URL.createObjectURL(photo.blob) : photo.src;
			return photo.url;
		}

		/* Observations are psan_observation rows: their photos are image library ids (like auditor_review.file) */
		function findlibraryphoto(libraryid) {
			var found = null;
			$.each(psan.images, function(i, photo) {
				if (photo.libraryId && Number(photo.libraryId) === Number(libraryid)) {
					found = photo;
					return false;
				}
			});
			return found;
		}

		function observationphotos(observation) {
			return $.map(observation.images || [], function(libraryid) {
				return findlibraryphoto(libraryid);
			});
		}

		function photousage(photo) {
			var labels = [];
			$.each(psan.observations, function(i, observation) {
				if (photo.libraryId && $.inArray(Number(photo.libraryId), $.map(observation.images || [], Number)) >= 0) labels.push('Observation ' + (i + 1));
			});
			return labels;
		}

		function installationname(id) {
			return $('#psan_batch_dialog [name=batch-installation]').filter(function() {
				return this.value === String(id);
			}).next('span').text();
		}

		function categoryicon(key) {
			return '<span class="observation-category-icon issue-category-' + key + '" aria-hidden="true"><svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + psansymbols[key] + '</svg></span>';
		}

		function risktypename(type) {
			return type === 'safety' ? 'Safety' : 'System performance';
		}

		function matchesfilter(observation, filter) {
			return filter === 'all' || observation.risk === filter || inlist(observation.riskTypes, filter);
		}

		function countobservations(filter) {
			return $.grep(psan.observations, function(o) {
				return matchesfilter(o, filter);
			}).length;
		}

		/* Every server call: POST, JSON answer. A failed call still calls back, with status 0 and a message. */
		function post(url, data, callback, extra) {
			$.ajax($.extend({
				url: url,
				type: 'post',
				data: data,
				dataType: 'json',
				global: false,
				success: function(res) {
					callback(res || {
						status: 0
					});
				},
				error: function(xhr) {
					callback(xhr.responseJSON || {
						status: 0,
						message: xhr.status ? 'Unexpected response from the server.' : 'Check your connection and try again.'
					});
				}
			}, extra || {}));
		}

		/* ===================== Modals and messages ===================== */

		/* All dialogs on this page are <dialog> elements, including the photo picker and editor from common/installation-gallery.
		   A dialog opened later shows on top, so the picker opens above Add Observations and the editor above the picker.
		   Bootstrap modals are still handled in case one is added later. */
		function openmodal(selector) {
			var $modal = $(selector);
			if ($modal.is('dialog')) {
				if (!$modal[0].open) $modal[0].showModal();
			} else $modal.modal({
				backdrop: 'static',
				show: true
			});
		}

		function closemodal(selector) {
			var $modal = $(selector);
			if ($modal.is('dialog')) {
				if ($modal[0].open) $modal[0].close();
			} else $modal.modal('hide');
		}

		function isopen(selector) {
			var $modal = $(selector);
			if ($modal.is('dialog')) return !!$modal[0].open;
			var modal = $modal.data('bs.modal');
			return !!(modal && modal._isShown);
		}

		function opendialog(title, html) {
			$('#dialog-title').text(title);
			$('#dialog-content').html(html);
			openmodal('#dialog');
		}

		/* Modals can open on top of each other (picker over Add Observations, editor over picker) */
		$(document).on('show.bs.modal', '.psan-modal', function() {
			var level = $('.psan-modal.show').not(this).length;
			$(this).css('z-index', 1050 + level * 10);
			setTimeout(function() {
				$('.modal-backdrop').last().css('z-index', 1049 + level * 10);
			}, 0);
		});

		$(document).on('hidden.bs.modal', '.psan-modal', function() {
			if ($('.psan-modal.show').length) $('body').addClass('modal-open');
		});

		var toasttimer = null;

		function toast(message) {
			var node = document.getElementById('toast');
			$(node).text(message).addClass('visible');
			if (node.showPopover) {
				try {
					if (node.matches(':popover-open')) node.hidePopover();
					node.showPopover();
				} catch (e) {}
			}
			clearTimeout(toasttimer);
			toasttimer = setTimeout(function() {
				$(node).removeClass('visible');
				if (node.hidePopover) {
					try {
						node.hidePopover();
					} catch (e) {}
				}
			}, 3500);
		}

		/* ===================== Assessment overview bookkeeping ===================== */

		function fingerprint() {
			return JSON.stringify({
				date: psan.reviewDate,
				comments: psan.comments,
				issues: psan.observations
			});
		}

		function ackkey() {
			return JSON.stringify([fingerprint(), psan.overview || '']);
		}

		function overviewacknowledged() {
			return !!$.trim(psan.overview || '') && psan.overviewAcknowledged === true && psan.overviewAcknowledgedRevision === ackkey();
		}

		function overviewstale() {
			return !!psan.overview && psan.overviewRevision !== fingerprint();
		}

		function clearstaleacknowledgement() {
			if (overviewacknowledged()) return;
			psan.overviewAcknowledged = false;
			$('#psan-overview-acknowledged').prop('checked', false);
		}

		/* 18-11-2026 (client concern 5): the assessment overview wording */
		function overviewtext(observations) {
			var total = observations.length;
			if (!total) return 'No pre-existing issues were recorded in the parts of the installation assessed.';

			var order = ['critical', 'high', 'medium', 'low', 'unrated'];
			var condition = {
				critical: 'in need of urgent attention',
				high: 'in need of prompt attention',
				medium: 'in need of attention',
				low: 'in need of minor attention',
				unrated: 'in need of further assessment'
			};
			var nextstep = {
				critical: 'Urgent action is required. Contact your plumber as soon as possible to discuss the critical findings and any immediate safety precautions.',
				high: 'Arrange for your plumber to assess and address the high-priority findings as soon as reasonably possible.',
				medium: 'Discuss the recommended repairs with your plumber to help prevent deterioration or future problems.',
				low: 'Discuss these lower-priority findings with your plumber when planning maintenance.',
				unrated: 'Ask your plumber to explain the findings and recommend next steps.'
			};
			var counts = { critical: 0, high: 0, medium: 0, low: 0, unrated: 0 };
			var safety = 0, system = 0;

			observations.forEach(function(o) {
				var risk = (o.risk && o.risk !== 'unrated' && counts[o.risk] !== undefined) ? o.risk : 'unrated';
				var types = o.riskTypes || [];
				counts[risk]++;
				if (types.indexOf('safety') !== -1) safety++;
				if (types.indexOf('system') !== -1) system++;
			});

			function joined(items) {
				return items.length > 1 ? items.slice(0, -1).join(', ') + ' and ' + items[items.length - 1] : items[0];
			}

			var present = order.filter(function(risk) { return counts[risk] > 0; });
			var highest = present[0];
			var severity = joined(present.map(function(risk) { return counts[risk] + ' ' + risk; }));

			var affected = [];
			if (safety) affected.push(safety + (safety === 1 ? ' affects' : ' affect') + ' safety');
			if (system) affected.push(system + (system === 1 ? ' affects' : ' affect') + ' system performance');

			return 'The assessed installation is ' + condition[highest] + ', with ' + total + ' pre-existing ' + (total === 1 ? 'issue' : 'issues') + ' recorded (' + severity + '). ' +
				(affected.length ? 'Of the recorded issues, ' + joined(affected) + '. ' : '') + nextstep[highest];
		}

		function generateoverview() {
			psan.overview = overviewtext(psan.observations);
			psan.overviewRevision = fingerprint();
			psan.overviewEdited = false;
		}

		/* ===================== Auto save ===================== */

		var savetimer = null,
			saving = false,
			saveagain = false,
			savecallbacks = [];

		function savestatus(text) {
			$('.psan-autosave-status').text(text);
		}

		function draftdata() {
			var copy = $.extend({}, psan);
			/* psan_log stores the area ids; the selects hold the names */
			copy.data = $.extend({}, psan.data, {
				provinceid: areaid($('#form [name=province]')),
				cityid: areaid($('#form [name=city]')),
				suburbid: areaid($('#form [name=suburb]'))
			});
			/* psan_log.overview_acknowledged: only while the acknowledged overview still matches the assessment */
			copy.overviewAcknowledged = overviewacknowledged();
			delete copy.issued;
			delete copy.issuedAt;
			delete copy.observations; // saved as rows through ajax/index/ajaxpsanobservationaction, never by autosave
			copy.images = $.map(psan.images, function(p) {
				return p.file ? {
					id: p.id,
					name: p.name,
					file: p.file,
					libraryId: p.libraryId,
					originalId: p.originalId,
					addedAt: p.addedAt
				} : null;
			});
			return copy;
		}

		/* Photos added in the browser are uploaded one by one before the draft is saved */
		function uploadpending(done) {
			var photo = null;
			$.each(psan.images, function(i, p) {
				if (p.blob && !p.file) {
					photo = p;
					return false;
				}
			});
			if (!photo) {
				done('');
				return;
			}

			var body = new FormData();
			body.append('photo', photo.blob, photo.name || 'photo.png');

			post('<?php echo base_url() . "plumber/psanstatement/index/upload/" . $psanId; ?>', body, function(res) {
				if (res.status != 1) {
					done(res.message || 'Photo upload failed');
					return;
				}
				photo.file = res.file;
				photo.libraryId = res.id;
				photo.src = res.src;
				delete photo.blob;
				uploadpending(done);
			}, {
				processData: false,
				contentType: false
			});
		}

		/* One save at a time; a change made while saving is saved straight after. callback(ok) runs after the latest save. */
		function savedraft(callback) {
			if (callback) savecallbacks.push(callback);
			if (psan.issued) {
				savefinished(true, '');
				return;
			}
			if (saving) {
				saveagain = true;
				return;
			}

			saving = true;
			savestatus('Saving.');

			uploadpending(function(error) {
				if (error) {
					savefinished(false, error);
					return;
				}

				post('<?php echo base_url() . "plumber/psanstatement/index/save/" . $psanId; ?>', JSON.stringify(draftdata()), function(res) {
					savefinished(res.status == 1, res.message || 'The PSAN could not be saved.');
				}, {
					contentType: 'application/json'
				});
			});
		}

		function savefinished(ok, message) {
			saving = false;
			if (saveagain) {
				saveagain = false;
				savedraft();
				return;
			}

			if (!psan.issued) savestatus(ok ? 'Saved' : 'Could not save - ' + (message || 'check your connection'));

			var callbacks = savecallbacks;
			savecallbacks = [];
			$.each(callbacks, function(i, callback) {
				callback(ok);
			});
		}

		function savelater() {
			clearTimeout(savetimer);
			savetimer = setTimeout(function() {
				savedraft();
			}, 600);
		}

		function changed() {
			refreshreadiness();
			savelater();
		}

		/* Leaving the page: send the latest draft (photos still uploading cannot be sent) */
		$(window).on('pagehide', function() {
			clearTimeout(savetimer);
			var uploading = $.grep(psan.images, function(p) {
				return p.blob && !p.file;
			}).length;
			if (psan.issued || uploading || !navigator.sendBeacon) return;
			navigator.sendBeacon('<?php echo base_url() . "plumber/psanstatement/index/save/" . $psanId; ?>', new Blob([JSON.stringify(draftdata())], {
				type: 'application/json'
			}));
		});

		/* ===================== Installation photo gallery ===================== */

		function importphotos(files, done) {
			files = $.makeArray(files);
			var index = 0,
				added = 0;

			function next() {
				if (index >= files.length) {
					finish();
					return;
				}
				var file = files[index++];

				if (!inlist(allowedtypes, file.type) || file.size > maxphotobytes) {
					toast('Use JPG, PNG or WebP photos under 10 MB.');
					next();
					return;
				}

				var url = URL.createObjectURL(file),
					image = new Image();
				image.onload = function() {
					psan.images.push({
						id: makeid('photo'),
						name: file.name,
						blob: file,
						url: url,
						addedAt: new Date().toISOString()
					});
					added++;
					next();
				};
				image.onerror = function() {
					URL.revokeObjectURL(url);
					toast('This image could not be opened. Choose another photo.');
					next();
				};
				image.src = url;
			}

			function finish() {
				if (added) {
					psan.galleryExpanded = true;
					rendergallery();
					changed();
					toast(plural(added, 'photo') + ' added to the Installation photo gallery. Select where to use them.');
				}
				if (done) done(added);
			}

			next();
		}

		function rendergallery() {
			var $gallery = $('#job-photos'),
				expanded = !!psan.galleryExpanded;

			selectedphotos = $.grep(selectedphotos, function(id) {
				return !!findphoto(id);
			});

			$gallery.find('.job-photo-count').text(psan.images.length);
			$gallery.find('.job-photo-toggle').attr('aria-expanded', String(expanded));
			$gallery.find('.job-photo-toggle-text').text(expanded ? 'Hide gallery' : 'View gallery');
			$gallery.find('.job-photo-library').prop('hidden', !expanded);
			$gallery.find('.job-photo-library .installation-photo-drop').toggleClass('has-photos', psan.images.length > 0);

			var html = '';
			$.each(psan.images, function(i, photo) {
				var picked = inlist(selectedphotos, photo.id);
				var tags = $.map(photousage(photo), function(label) {
					return '<span>' + escapehtml(label) + '</span>';
				}).join('');

				html += '<article class="job-photo-tile' + (picked ? ' is-selected' : '') + '" data-photo-id="' + escapehtml(photo.id) + '">' +
					'<button type="button" class="job-photo-open" aria-label="Select photo ' + escapehtml(photo.name) + '" aria-pressed="' + picked + '" title="Tap to select photo"><img src="' + escapehtml(photourl(photo)) + '" alt="' + escapehtml(photo.name) + '"></button>' +
					'<input type="text" class="gallery-photo-name" maxlength="120" aria-label="Photo name ' + (i + 1) + '" title="Rename photo" value="' + escapehtml(photo.name) + '">' +
					'<button type="button" class="ds-button outline gallery-photo-edit" aria-label="Edit gallery photo ' + escapehtml(photo.name) + '">Edit</button>' +
					'<div class="job-photo-tags">' + tags + '</div></article>';
			});
			$gallery.find('.job-photo-grid').html(html);

			gallerycount();
			if (psan.issued) lockform();
		}

		function gallerycount() {
			var count = selectedphotos.length;
			$('#job-photos .job-photo-selected-count').text(count ? count + ' selected' : 'No photos selected');
			$('#job-photos .job-photo-delete').prop('disabled', !count);
		}

		function tileid(element) {
			return $(element).closest('[data-photo-id]').attr('data-photo-id');
		}

		$(document).on('click', '#job-photos .job-photo-add', function() {
			$('#job_gallery_input').trigger('click');
		});

		$(document).on('click', '#job-photos .job-photo-camera', function() {
			$('#job_camera_input').trigger('click');
		});

		$(document).on('change', '#job_gallery_input, #job_camera_input', function() {
			var files = $.makeArray(this.files);
			this.value = '';
			importphotos(files);
		});

		$(document).on('click', '#job-photos .job-photo-toggle', function() {
			psan.galleryExpanded = !psan.galleryExpanded;
			rendergallery();
			savelater();
		});

		$(document).on('click', '#job-photos .job-photo-open', function() {
			var id = tileid(this);
			if (inlist(selectedphotos, id)) removefromlist(selectedphotos, id);
			else selectedphotos.push(id);

			$(this).closest('.job-photo-tile').toggleClass('is-selected', inlist(selectedphotos, id));
			$(this).attr('aria-pressed', String(inlist(selectedphotos, id)));
			gallerycount();
		});

		$(document).on('keydown', '#job-photos .gallery-photo-name', function(e) {
			var photo = findphoto(tileid(this));
			if (e.key === 'Enter') {
				e.preventDefault();
				this.blur();
			}
			if (e.key === 'Escape') {
				this.value = photo.name;
				this.blur();
			}
		});

		$(document).on('change', '#job-photos .gallery-photo-name', function() {
			var $tile = $(this).closest('.job-photo-tile'),
				photo = findphoto(tileid(this)),
				value = $.trim(this.value);
			if (!value) {
				this.value = photo.name;
				return;
			}

			photo.name = value;
			this.value = value;
			$tile.find('img').attr('alt', value);
			$tile.find('.job-photo-open').attr('aria-label', 'Select photo ' + value);
			changed();
		});

		$(document).on('click', '#job-photos .job-photo-library .gallery-photo-edit', function() {
			openphotoeditor(findphoto(tileid(this)));
		});

		$(document).on('click', '#job-photos .job-photo-delete', function() {
			var photos = $.map(selectedphotos, function(id) {
				return findphoto(id);
			});
			var used = [];
			$.each(photos, function(i, photo) {
				$.each(photousage(photo), function(j, label) {
					if (!inlist(used, label)) used.push(label);
				});
			});

			if (used.length) {
				toast('Remove the photo from ' + used.join(', ') + ' before deleting it.');
				return;
			}

			opendialog('Delete ' + plural(photos.length, 'job photo') + '?', '<p>These photos are not attached to any document. They will be removed from this job library.</p><div class="job-dialog-actions"><button type="button" class="ds-button outline" data-cancel-photos>Keep photos</button><button type="button" class="ds-button" data-confirm-photos>Delete photos</button></div>');

			$('#dialog [data-cancel-photos]').on('click', function() {
				closemodal('#dialog');
			});
			$('#dialog [data-confirm-photos]').on('click', function() {
				var $button = $(this).prop('disabled', true);
				deletephotos(photos, function(ok) {
					if (ok) closemodal('#dialog');
					else $button.prop('disabled', false);
				});
			});
		});

		/* Photos in the image library are deleted on the server first; photos not uploaded yet only exist in the browser */
		function deletephotos(photos, done) {
			var ids = $.map(photos, function(p) {
				return p.libraryId || null;
			});

			function removed(res) {
				var gone = $.grep(photos, function(p) {
					return res.status == 1 || inlist($.map(res.removed || [], Number), Number(p.libraryId));
				});

				$.each(gone, function(i, photo) {
					if (photo.url && photo.url.indexOf('blob:') === 0) URL.revokeObjectURL(photo.url);
					removefromlist(selectedphotos, photo.id);
					removefromlist(psan.images, photo);
				});

				rendergallery();
				changed();
				toast(res.status == 1 ? plural(gone.length, 'photo') + ' deleted.' : (res.message || 'The photos could not be deleted.'));
				done(res.status == 1);
			}

			if (ids.length) post('<?php echo base_url() . "plumber/psanstatement/index/removephoto/" . $psanId; ?>', {
				ids: ids
			}, removed);
			else removed({
				status: 1,
				removed: []
			});
		}

		/* Drag and drop photos onto the gallery */
		var dragdepth = 0;

		function filedragged(e) {
			var types = (e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.types) || [];
			return $.inArray('Files', $.makeArray(types)) >= 0;
		}

		function droptarget(e) {
			return filedragged(e) && !$(e.target).closest('dialog, .modal').length;
		}

		$(document).on('dragenter', '#job-photos', function(e) {
			if (!droptarget(e) || psan.issued) return;
			e.preventDefault();
			dragdepth++;
			$(this).addClass('is-photo-drop-active');
		});

		$(document).on('dragover', '#job-photos', function(e) {
			if (!droptarget(e) || psan.issued) return;
			e.preventDefault();
			e.originalEvent.dataTransfer.dropEffect = 'copy';
		});

		$(document).on('dragleave', '#job-photos', function(e) {
			if (!droptarget(e)) return;
			dragdepth = Math.max(0, dragdepth - 1);
			if (!dragdepth) $(this).removeClass('is-photo-drop-active');
		});

		$(document).on('drop', '#job-photos', function(e) {
			if (!droptarget(e)) return;
			e.preventDefault();
			e.stopPropagation();
			dragdepth = 0;
			$(this).removeClass('is-photo-drop-active');
			if (!psan.issued && e.originalEvent.dataTransfer.files.length) importphotos(e.originalEvent.dataTransfer.files);
		});

		/* A photo dropped just outside the gallery must not navigate away from the draft */
		$(window).on('dragover drop', function(e) {
			if (filedragged(e)) e.preventDefault();
		});

		/* ===================== Photo picker (attach up to 3 photos) ===================== */

		var picker = {
			selected: [],
			onselected: null
		};

		function openphotopicker(existing, onselected) {
			picker = {
				selected: (existing || []).slice(),
				onselected: onselected
			};
			drawpicker();
			openmodal('#psan_photo_picker');
		}

		function drawpicker() {
			var $picker = $('#psan_photo_picker'),
				html = '';

			$picker.find('.installation-photo-drop').toggleClass('has-photos', psan.images.length > 0);

			$.each(psan.images, function(i, p) {
				var picked = inlist(picker.selected, p.id);
				html += '<div class="job-picker-photo' + (picked ? ' is-selected' : '') + '" data-photo-id="' + escapehtml(p.id) + '">' +
					'<button type="button" class="picker-photo-open" aria-label="Select photo ' + escapehtml(p.name) + '" aria-pressed="' + picked + '" title="Tap to select photo"><img src="' + escapehtml(photourl(p)) + '" alt="' + escapehtml(p.name) + '"></button><span>' + escapehtml(p.name) + '</span>' +
					'<button type="button" class="ds-button outline gallery-photo-edit" aria-label="Edit gallery photo ' + escapehtml(p.name) + '">Edit</button></div>';
			});
			$picker.find('.job-picker-grid').html(html);

			pickercount();
		}

		function pickercount() {
			$('#psan_photo_picker .job-picker-count').text(picker.selected.length + ' selected');
			$('#psan_photo_picker .job-picker-done').prop('disabled', !picker.selected.length);
		}

		$(document).on('click', '#psan_photo_picker .job-picker-cancel', function() {
			closemodal('#psan_photo_picker');
		});

		$(document).on('click', '#psan_photo_picker .job-picker-add', function() {
			$('#psan_picker_input').trigger('click');
		});

		$(document).on('click', '#psan_photo_picker .job-picker-camera', function() {
			$('#psan_picker_camera').trigger('click');
		});

		$(document).on('change', '#psan_picker_input, #psan_picker_camera', function() {
			var files = $.makeArray(this.files);
			this.value = '';
			importphotos(files, drawpicker);
		});

		$(document).on('click', '#psan_photo_picker .picker-photo-open', function() {
			var id = tileid(this),
				picked = inlist(picker.selected, id);

			if (!picked && picker.selected.length >= maxphotos) {
				toast('Choose up to ' + maxphotos + ' photos.');
				return;
			}

			if (picked) removefromlist(picker.selected, id);
			else picker.selected.push(id);
			$(this).closest('.job-picker-photo').toggleClass('is-selected', !picked);
			$(this).attr('aria-pressed', String(!picked));
			pickercount();
		});

		$(document).on('click', '#psan_photo_picker .gallery-photo-edit', function() {
			var photo = findphoto(tileid(this));
			openphotoeditor(photo, function(copy) {
				if (!isopen('#psan_photo_picker')) return;
				removefromlist(picker.selected, photo.id);
				if (picker.selected.length < maxphotos) picker.selected.push(copy.id);
				drawpicker();
			});
		});

		$(document).on('dragover', '#psan_photo_picker .installation-photo-drop', function(e) {
			if (!filedragged(e)) return;
			e.preventDefault();
			e.originalEvent.dataTransfer.dropEffect = 'copy';
			$(this).addClass('is-photo-drop-active');
		});

		$(document).on('dragleave', '#psan_photo_picker .installation-photo-drop', function() {
			$(this).removeClass('is-photo-drop-active');
		});

		$(document).on('drop', '#psan_photo_picker .installation-photo-drop', function(e) {
			e.preventDefault();
			e.stopPropagation();
			$(this).removeClass('is-photo-drop-active');
			importphotos(e.originalEvent.dataTransfer.files, drawpicker);
		});

		$(document).on('click', '#psan_photo_picker .job-picker-done', function() {
			if (!picker.selected.length) return;
			var ids = $.map(psan.images, function(p) {
				return inlist(picker.selected, p.id) ? p.id : null;
			});
			picker.onselected(ids);
			closemodal('#psan_photo_picker');
		});

		/* ===================== Photo editor (draw, crop, rotate, save as a new copy) ===================== */

		var canvas = document.getElementById('psan_editor_canvas');
		var ctx = canvas.getContext('2d');
		var edit = {
			photo: null,
			onsaved: null,
			tool: 'draw',
			drawing: false,
			start: null,
			crop: null,
			history: [],
			cursor: -1,
			token: 0
		};

		function openphotoeditor(photo, onsaved) {
			var token = edit.token + 1;
			edit = {
				photo: photo,
				onsaved: onsaved,
				tool: 'draw',
				drawing: false,
				start: null,
				crop: null,
				history: [],
				cursor: -1,
				token: token
			};

			editortool('draw');
			clearcrop();
			canvas.width = 0;
			canvas.height = 0;
			$('#psan_photo_editor .editor-save, #psan_photo_editor .editor-undo, #psan_photo_editor .editor-redo').prop('disabled', true);
			$('#psan_photo_editor .editor-status').text('Loading photo…');
			openmodal('#psan_photo_editor');

			var image = new Image();
			image.onload = function() {
				if (!isopen('#psan_photo_editor') || token !== edit.token) return;
				var scale = Math.min(1, 2000 / Math.max(image.naturalWidth, image.naturalHeight));
				canvas.width = Math.round(image.naturalWidth * scale);
				canvas.height = Math.round(image.naturalHeight * scale);
				ctx.drawImage(image, 0, 0, canvas.width, canvas.height);
				try {
					rememberedit();
				} catch (e) {
					$('#psan_photo_editor .editor-status').text('This photo cannot be edited.');
				}
			};
			image.onerror = function() {
				$('#psan_photo_editor .editor-status').text('Unable to open photo.');
			};
			image.src = photourl(photo);
		}

		function editortool(tool) {
			edit.tool = tool;
			$('#psan_photo_editor [data-tool]').each(function() {
				$(this).attr('aria-pressed', String($(this).data('tool') === tool));
			});
		}

		function clearcrop() {
			edit.crop = null;
			$('#psan_editor_crop').prop('hidden', true);
			$('#psan_photo_editor .editor-apply-crop').prop('hidden', true);
		}

		function editorbuttons() {
			var $editor = $('#psan_photo_editor');
			$editor.find('.editor-undo').prop('disabled', edit.cursor <= 0);
			$editor.find('.editor-redo').prop('disabled', edit.cursor >= edit.history.length - 1);
			$editor.find('.editor-save').prop('disabled', edit.cursor === 0);
			$editor.find('.editor-status').text(edit.cursor === 0 ? 'Original photo · no changes yet' : 'Edited copy · not saved yet');
		}

		function rememberedit() {
			edit.history = edit.history.slice(0, edit.cursor + 1);
			edit.history.push(canvas.toDataURL('image/png'));
			if (edit.history.length > 20) edit.history.splice(1, 1);
			edit.cursor = edit.history.length - 1;
			editorbuttons();
		}

		function restoreedit(step) {
			var image = new Image();
			image.onload = function() {
				canvas.width = image.width;
				canvas.height = image.height;
				ctx.drawImage(image, 0, 0);
				edit.cursor = step;
				clearcrop();
				editorbuttons();
			};
			image.src = edit.history[step];
		}

		function editorpoint(e) {
			var rect = canvas.getBoundingClientRect();
			return {
				x: Math.max(0, Math.min(canvas.width, (e.clientX - rect.left) * canvas.width / rect.width)),
				y: Math.max(0, Math.min(canvas.height, (e.clientY - rect.top) * canvas.height / rect.height))
			};
		}

		function replacecanvas(width, height, paint) {
			var temp = document.createElement('canvas');
			temp.width = width;
			temp.height = height;
			paint(temp.getContext('2d'), temp);
			canvas.width = width;
			canvas.height = height;
			ctx.drawImage(temp, 0, 0);
			clearcrop();
			rememberedit();
		}

		$(document).on('click', '#psan_photo_editor .editor-cancel', function() {
			closemodal('#psan_photo_editor');
		});

		$(document).on('click', '#psan_photo_editor .editor-undo', function() {
			restoreedit(edit.cursor - 1);
		});

		$(document).on('click', '#psan_photo_editor .editor-redo', function() {
			restoreedit(edit.cursor + 1);
		});

		$(document).on('click', '#psan_photo_editor [data-tool]', function() {
			clearcrop();
			editortool($(this).data('tool'));
		});

		$(canvas).on('pointerdown', function(e) {
			var event = e.originalEvent;
			if (event.button !== 0 || !edit.history.length) return;
			event.preventDefault();
			canvas.setPointerCapture(event.pointerId);
			edit.drawing = true;
			edit.start = editorpoint(event);

			if (edit.tool !== 'draw') {
				clearcrop();
				return;
			}

			ctx.strokeStyle = $('#psan_editor_colour').val();
			ctx.fillStyle = ctx.strokeStyle;
			ctx.lineWidth = Number($('#psan_editor_size').val()) * canvas.width / canvas.getBoundingClientRect().width;
			ctx.lineCap = 'round';
			ctx.lineJoin = 'round';
			ctx.beginPath();
			ctx.arc(edit.start.x, edit.start.y, ctx.lineWidth / 2, 0, Math.PI * 2);
			ctx.fill();
			ctx.beginPath();
			ctx.moveTo(edit.start.x, edit.start.y);
		});

		$(canvas).on('pointermove', function(e) {
			if (!edit.drawing) return;
			var point = editorpoint(e.originalEvent),
				start = edit.start;

			if (edit.tool === 'draw') {
				ctx.lineTo(point.x, point.y);
				ctx.stroke();
				return;
			}

			edit.crop = {
				x: Math.min(start.x, point.x),
				y: Math.min(start.y, point.y),
				w: Math.abs(point.x - start.x),
				h: Math.abs(point.y - start.y)
			};
			$('#psan_editor_crop').prop('hidden', false).css({
				left: edit.crop.x / canvas.width * 100 + '%',
				top: edit.crop.y / canvas.height * 100 + '%',
				width: edit.crop.w / canvas.width * 100 + '%',
				height: edit.crop.h / canvas.height * 100 + '%'
			});
		});

		$(canvas).on('pointerup pointercancel', function() {
			if (!edit.drawing) return;
			edit.drawing = false;
			if (edit.tool === 'draw') rememberedit();
			else $('#psan_photo_editor .editor-apply-crop').prop('hidden', !(edit.crop && edit.crop.w > 10 && edit.crop.h > 10));
		});

		$(document).on('click', '#psan_photo_editor .editor-apply-crop', function() {
			var crop = edit.crop;
			if (!crop) return;
			replacecanvas(Math.round(crop.w), Math.round(crop.h), function(c, temp) {
				c.drawImage(canvas, crop.x, crop.y, crop.w, crop.h, 0, 0, temp.width, temp.height);
			});
		});

		$(document).on('click', '#psan_photo_editor .editor-rotate', function() {
			replacecanvas(canvas.height, canvas.width, function(c, temp) {
				c.translate(temp.width, 0);
				c.rotate(Math.PI / 2);
				c.drawImage(canvas, 0, 0);
			});
		});

		$(document).on('click', '#psan_photo_editor .editor-save', function() {
			var $button = $(this).prop('disabled', true),
				photo = edit.photo,
				onsaved = edit.onsaved;

			canvas.toBlob(function(blob) {
				if (!blob) {
					$('#psan_photo_editor .editor-status').text('Could not save photo. Try again.');
					editorbuttons();
					return;
				}

				var copy = {
					id: makeid('photo'),
					name: photo.name.replace(/\.[^.]+$/, '') + '-edited.png',
					blob: blob,
					originalId: photo.id,
					addedAt: new Date().toISOString()
				};
				psan.images.push(copy);
				closemodal('#psan_photo_editor');
				if (onsaved) onsaved(copy);
				rendergallery();
				changed();
				toast(onsaved ? 'Edited copy selected for this observation.' : 'Edited copy added. Select it to attach to a document.');
			}, 'image/png');
		});

		/* ===================== Observations ===================== */

		function observationcard(o, i, risk) {
			var photos = observationphotos(o),
				title = o.assessmentItem || o.description || o.title || 'Observation',
				slots = '';

			for (var slot = 0; slot < maxphotos; slot++) {
				var p = photos[slot];
				if (p) {
					slots += '<div class="observation-photo-slot"><a href="' + escapehtml(photourl(p)) + '" target="_blank" rel="noopener" title="Edit photo" aria-label="Edit photo ' + escapehtml(p.name) + '" data-edit-photo="' + i + ':' + slot + '"><img src="' + escapehtml(photourl(p)) + '" alt="' + escapehtml(p.name) + '"><span class="psan-photo-edit-label">Edit</span></a><button type="button" class="photo-trash" data-detach-photo="' + i + ':' + slot + '" aria-label="Remove photo ' + (slot + 1) + ' from observation" title="Remove photo from observation">' + trashsmall + '</button></div>';
				} else {
					slots += '<button type="button" class="finding-photo-add" data-finding-photos="' + i + '" aria-label="Add photo ' + (slot + 1) + '">+ Photo</button>';
				}
			}

			var details = '';
			$.each([
				['Why this matters', o.why],
				['Recommended action', o.action]
			], function(j, row) {
				if (row[1] && $.trim(row[1])) details += '<section><h5>' + row[0] + '</h5><p>' + escapehtml(row[1]) + '</p></section>';
			});

			var risktypes = $.map(o.riskTypes || [], function(t) {
				return '<span class="observation-risk-type">' + categoryicon(t) + risktypename(t) + '</span>';
			}).join('') || 'Not recorded';

			var options = $.map(severities, function(r) {
				return '<option value="' + r + '"' + (r === risk ? ' selected' : '') + '>' + r.charAt(0).toUpperCase() + r.slice(1) + ' – ' + attentionlabels[r] + '</option>';
			}).join('');

			var followup = '';
			var history = (psan.issued && psan.rectifications && psan.rectifications[o.id]) ? psan.rectifications[o.id] : [];
			if (history.length) {
				followup = '<section class="linked-rectification">' + $.map(history, function(h) {
					return '<div class="psan-rectification-history"><strong>Rectified under COC ' + escapehtml(h.cocId) + (h.date ? ' on ' + escapehtml(h.date) : '') + '</strong></div>';
				}).join('') + '</section>';
			}

			return '<article class="observation-document-card"><button type="button" class="observation-remove observation-trash" data-remove-observation="' + i + '" aria-label="Remove observation" title="Remove observation">' + trashlarge + '</button>' +
				'<h3 class="observation-finding">' + escapehtml(title) + '</h3><p class="finding-attention">' + escapehtml(o.attention || attentionlabels[risk] || '') + '</p>' +
				'<div class="observation-card-top"><dl><div><dt>Risk type</dt><dd>' + risktypes + '</dd></div></dl>' +
				'<div class="observation-severity-select"><div class="severity-label"><label for="observation-severity-' + i + '">Severity</label><button type="button" class="severity-info" aria-label="About changing severity" title="About changing severity">' + infoicon + '</button></div>' +
				'<span class="observation-select-with-icon">' + categoryicon(risk) + '<select id="observation-severity-' + i + '" data-observation-severity="' + i + '">' + options + '</select></span></div></div>' +
				(o.observation && o.observation !== o.assessmentItem ? '<p class="observation-selected-finding"><strong>Observation:</strong> ' + escapehtml(o.observation) + '</p>' : '') +
				'<div class="observation-card-middle"><div class="observation-card-photos">' + slots + '<small class="observation-photo-caption">' + photos.length + '/' + maxphotos + ' photos · Tap Edit to draw, crop or rotate</small></div><div class="observation-card-actions"></div></div>' +
				'<div class="observation-inline-details"><div class="observation-detail-columns">' + details + '</div><label class="observation-inline-notes"><span>Additional notes (optional) <small class="notes-document-hint">· Shown on the PSAN</small></span><textarea rows="2" maxlength="500" data-finding-notes="' + i + '" placeholder="Add details about this observation or its location">' + escapehtml(o.comments || '') + '</textarea></label></div>' +
				followup + '</article>';
		}

		function observationgroups(filter) {
			var html = '';

			$.each(severities, function(j, risk) {
				var cards = '';
				$.each(psan.observations, function(i, o) {
					if (o.risk === risk && matchesfilter(o, filter)) cards += observationcard(o, i, risk);
				});
				if (cards) html += '<section class="observation-severity-group"><h4 class="observation-severity-title severity-' + risk + '">' + categoryicon(risk) + escapehtml(risklabels[risk]) + '</h4>' + cards + '</section>';
			});

			return html || '<p class="simple-empty">' + (psan.observations.length ? 'No observations match this category.' : 'No observations yet. Add an observed issue to get started.') + '</p>';
		}

		function renderassessment() {
			var $assessment = $('.psan-assessment-section');
			var filter = $assessment.attr('data-filter') || 'all',
				has = psan.observations.length > 0;

			$assessment.toggleClass('psan-no-observations', !has);
			clearstaleacknowledgement();

			/* Filter buttons and counts */
			$assessment.find('.simple-issue-filters').prop('hidden', !has);
			$assessment.find('[data-issue-filter]').each(function() {
				var key = $(this).data('issueFilter');
				$(this).attr('aria-pressed', String(filter === key));
				$(this).find('b').text(countobservations(key));
			});

			/* Observation list */
			var feedback = '';
			if (has && filter !== 'all') {
				var count = countobservations(filter);
				var label = risklabels[filter] ? risklabels[filter].toLowerCase() : (filter === 'safety' ? 'safety' : 'system performance');
				feedback = '<div class="observation-list-feedback" role="status"><span>Showing ' + count + ' ' + escapehtml(label) + ' observation' + (count === 1 ? '' : 's') + '</span><button type="button" class="observation-show-all">Show all</button></div>';
			}
			$assessment.find('.simple-issue-list').html(has ? feedback + observationgroups(filter) : '');

			/* Issued PSAN: overviews written when COCs recorded rectification against it */
			$assessment.find('.psan-followup-overviews').remove();
			if (psan.issued && (psan.rectificationOverviews || []).length) {
				var updates = $.map(psan.rectificationOverviews, function(r) {
					return '<div class="psan-followup-overview"><strong>COC ' + escapehtml(r.cocId) + (r.date ? ' · ' + escapehtml(r.date) : '') + '</strong><p>' + escapehtml(r.text) + '</p></div>';
				}).join('');
				$assessment.find('.psan-overview-section').after('<section class="simple-overview psan-followup-overviews"><h3 class="coc-flow-title">Updates recorded under COCs</h3>' + updates + '</section>');
			}

			/* Overview */
			$assessment.find('.psan-overview-section').prop('hidden', !has);
			$assessment.find('[data-generate-overview]').prop('disabled', !has).text(psan.overview ? 'Regenerate overview' : 'Generate assessment overview');
			$assessment.find('.psan-overview-editor').prop('hidden', !psan.overview);
			if ($('#psan-overview').val() !== (psan.overview || '')) $('#psan-overview').val(psan.overview || '');
			$assessment.find('.psan-ai-review-notice, .psan-overview-acknowledgement').prop('hidden', !$.trim(psan.overview || ''));
			$('#psan-overview-acknowledged').prop('checked', overviewacknowledged());

			overviewstatus();
			if (psan.issued) lockform();
		}

		function overviewstatus() {
			clearstaleacknowledgement();
			var stale = overviewstale();
			$('.psan-assessment-section .simple-overview-status').text(stale ? 'Needs updating — assessment details changed.' : 'Generated from the latest assessment details.');
			$('.psan-assessment-section [data-generate-overview]').toggleClass('overview-needs-update', stale);
			$('#psan-overview-acknowledged').prop('disabled', !$.trim(psan.overview || '') || stale);
		}

		function assessmentchanged() {
			psan.overviewAcknowledged = false;
			renderall();
			changed();
		}

		/* ===================== Observations from ajax/index.php (like loadReviewFindings / ajaxfindingaction) ===================== */

		/* The list of the server (psan_observation rows) replaces the one on the page */
		function setobservations(list) {
			psan.observations = list || [];
			assessmentchanged();
		}

		function loadpsanobservations() {
			post('<?php echo base_url() . "ajax/index/ajaxpsanobservations"; ?>', {
				psanid: '<?php echo $psanId; ?>'
			}, function(res) {
				if (res.status == 1) setobservations(res.result);
				else toast(res.message || 'The observations could not be loaded. Reload the page.');
			});
		}

		/* One change to the observations: action = add / delete / change-severity / update-comment / update-images */
		function observationaction(action, data, done) {
			post('<?php echo base_url() . "ajax/index/ajaxpsanobservationaction"; ?>', $.extend({
				psanid: '<?php echo $psanId; ?>',
				action: action
			}, data), function(res) {
				if (res.status == 1) setobservations(res.result);
				else {
					toast(res.message || 'The observations could not be saved. Try again.');
					loadpsanobservations(); // show what is really saved
				}
				if (done) done(res.status == 1);
			});
		}

		/* Gallery photo ids -> image library ids. Photos still only in the browser are uploaded first. */
		function libraryids(photoids, done) {
			uploadpending(function(error) {
				if (error) {
					toast(error);
					done(null);
					return;
				}
				done($.map(photoids, function(id) {
					var photo = findphoto(id);
					return photo && photo.libraryId ? Number(photo.libraryId) : null;
				}));
			});
		}

		/* New photos for an observation card */
		function saveobservationphotos(observation, photoids) {
			libraryids(photoids, function(ids) {
				if (ids) observationaction('update-images', {
					id: observation.id,
					images: ids
				});
			});
		}

		function setfilter(filter) {
			$('.psan-assessment-section').attr('data-filter', filter);
			renderassessment();
			refreshreadiness();
		}

		/* "2:1" = observation 2, photo slot 1 */
		function photoslot(value) {
			var parts = String(value).split(':'),
				observation = psan.observations[Number(parts[0])];
			return {
				observation: observation,
				photo: observationphotos(observation)[Number(parts[1])]
			};
		}

		$(document).on('click', '.psan-assessment-section [data-issue-filter]', function() {
			setfilter($(this).data('issueFilter'));
		});

		$(document).on('click', '.psan-assessment-section .observation-show-all', function() {
			setfilter('all');
		});

		$(document).on('click', '.psan-assessment-section [data-filter-help]', function() {
			if ($(this).data('filterHelp') === 'severity') {
				opendialog('Risk severity', '<p>Severity indicates how serious and urgent an observation is. Select a category to filter the observations.</p>');
			} else {
				opendialog('Risk type', '<p>Risk type indicates whether an observation affects safety, system performance, or both. Select a category to filter the observations.</p>');
			}
		});

		$(document).on('click', '.psan-assessment-section .severity-info', function() {
			opendialog('Your professional judgement', '<p>The severity shown is a suggested starting point. You may change it using your professional judgement to reflect the conditions and urgency you assessed on site. Check the selected level before issuing the PSAN.</p>');
		});

		$(document).on('change', '[data-observation-severity]', function() {
			var observation = psan.observations[Number($(this).data('observationSeverity'))];
			observationaction('change-severity', {
				id: observation.id,
				severity: this.value
			});
		});

		/* Typing only marks the overview as out of date; the note is saved on blur, like the auditor's comment box */
		$(document).on('input', '[data-finding-notes]', function() {
			psan.observations[Number($(this).data('findingNotes'))].comments = this.value;
			psan.overviewAcknowledged = false;
			overviewstatus();
			refreshreadiness();
		});

		/* "change" fires on blur when the text changed. No re-render here: rebuilding the cards would swallow the click that caused the blur. */
		$(document).on('change', '[data-finding-notes]', function() {
			var observation = psan.observations[Number($(this).data('findingNotes'))];
			post('<?php echo base_url() . "ajax/index/ajaxpsanobservationaction"; ?>', {
				psanid: '<?php echo $psanId; ?>',
				action: 'update-comment',
				id: observation.id,
				comments: this.value
			}, function(res) {
				if (res.status == 1) {
					psan.observations = res.result;
					changed();
				} else toast(res.message || 'The note could not be saved. Try again.');
			});
		});

		$(document).on('click', '[data-edit-photo]', function(e) {
			e.preventDefault();
			if (psan.issued) return;
			var slot = photoslot($(this).attr('data-edit-photo'));
			if (!slot.photo) return;

			openphotoeditor(slot.photo, function(copy) {
				var ids = $.map(observationphotos(slot.observation), function(photo) {
					return photo.id === slot.photo.id ? copy.id : photo.id;
				});
				saveobservationphotos(slot.observation, ids);
			});
		});

		$(document).on('click', '[data-detach-photo]', function() {
			var slot = photoslot($(this).attr('data-detach-photo'));
			var ids = $.map(observationphotos(slot.observation), function(photo) {
				return slot.photo && photo.id === slot.photo.id ? null : photo.id;
			});
			saveobservationphotos(slot.observation, ids);
		});

		$(document).on('click', '[data-finding-photos]', function() {
			var observation = psan.observations[Number($(this).data('findingPhotos'))];
			var existing = $.map(observationphotos(observation), function(photo) {
				return photo.id;
			});
			openphotopicker(existing, function(ids) {
				saveobservationphotos(observation, ids);
			});
		});

		/* Delete observation */
		var deleteindex = null;

		$(document).on('click', '[data-remove-observation]', function() {
			deleteindex = Number($(this).data('removeObservation'));
			openmodal('#psan_delete_dialog');
			$('#psan_delete_dialog [data-cancel-delete]').trigger('focus');
		});

		$(document).on('click', '#psan_delete_dialog [data-cancel-delete]', function() {
			closemodal('#psan_delete_dialog');
		});

		$(document).on('click', '#psan_delete_dialog [data-confirm-delete]', function() {
			var observation = deleteindex !== null ? psan.observations[deleteindex] : null,
				$button = $(this).prop('disabled', true);
			deleteindex = null;
			if (!observation) {
				$button.prop('disabled', false);
				closemodal('#psan_delete_dialog');
				return;
			}

			observationaction('delete', {
				id: observation.id
			}, function() {
				$button.prop('disabled', false);
				closemodal('#psan_delete_dialog');
			});
		});

		/* Overview */
		$(document).on('input', '#psan-overview', function() {
			psan.overview = this.value;
			psan.overviewEdited = true;
			overviewstatus();
			changed();
		});

		$(document).on('change', '#psan-overview-acknowledged', function() {
			psan.overviewAcknowledged = this.checked;
			psan.overviewAcknowledgedRevision = this.checked ? ackkey() : '';
			changed();
		});

		$(document).on('click', '[data-generate-overview]', function() {
			if (psan.overviewEdited && !confirm('Replace your edited overview with a new generated summary?')) return;
			generateoverview();
			psan.overviewAcknowledged = false;
			renderassessment();
			changed();
		});

		/* ===================== Add Observations dialog ===================== */
		/* Choices for one installation type come from ajax/index/ajaxpsanobservationgroup (like the auditor's loadFindingGroups / ajaxfindingsgroup) */

		var batch = {
			type: '',
			options: [],
			pending: {},
			area: 'all',
			selectedonly: false
		};

		function batchchosen() {
			return $.map(batch.pending, function(entry) {
				return entry.selected ? entry : null;
			});
		}

		function batcherror(chosen) {
			if (!batch.type) return 'Select an installation type.';
			if (!chosen.length) return 'Select at least one observation.';
			var missing = $.grep(chosen, function(entry) {
				return !entry.images.length;
			}).length;
			if (missing) return 'Add at least one supporting photo to ' + plural(missing, 'selected observation') + '.';
			return '';
		}

		function loadbatchoptions(type, callback) {
			if (findingsbytype[type]) {
				callback(findingsbytype[type], '');
				return;
			}

			post('<?php echo base_url() . "ajax/index/ajaxpsanobservationgroup"; ?>', {
				psanid: '<?php echo $psanId; ?>',
				installationtypeid: type
			}, function(res) {
				if (res.status != 1) {
					callback(null, res.message || 'Observation choices could not load. Close and try again.');
					return;
				}

				/* Groups (issue area + statement) -> one list of choices, which the dialog draws per area */
				var items = [];
				$.each(res.result, function(i, group) {
					$.each(group.observation, function(j, item) {
						items.push(item);
					});
				});
				findingsbytype[type] = items;
				callback(items, '');
			});
		}

		function openaddobservations() {
			var $batch = $('#psan_batch_dialog');
			batch = {
				type: '',
				options: [],
				pending: {},
				area: 'all',
				selectedonly: false
			};

			$batch.find('[name=batch-installation]').prop('checked', false);
			$batch.find('.psan-batch-findings').prop('hidden', true);
			$batch.find('[data-batch-groups], .psan-batch-quick').empty();
			$batch.find('[data-batch-search]').val('');
			if ($batch.find('[name=batch-installation]').length) $batch.find('[data-batch-loading]').prop('hidden', true);

			refreshbatch();
			$batch.find('[data-batch-error]').text('Select an installation type to continue.');
			openmodal('#psan_batch_dialog');
		}

		function filterbatch() {
			var $batch = $('#psan_batch_dialog'),
				term = $.trim($batch.find('[data-batch-search]').val()).toLowerCase(),
				anygroup = false;

			$batch.find('[data-batch-groups]').children().each(function() {
				var $group = $(this),
					visible = 0;

				$group.find('.psan-batch-row').each(function() {
					var entry = batch.pending[String($(this).data('findingId'))];
					var hidden = (batch.selectedonly && !entry.selected) ||
						(batch.area !== 'all' && batch.area !== $group.attr('data-area')) ||
						(term && String($(this).attr('data-search')).indexOf(term) < 0);
					$(this).prop('hidden', !!hidden);
					if (!hidden) visible++;
				});

				$group.prop('hidden', !visible);
				if (visible) anygroup = true;

				$group.find('.psan-batch-item').each(function() {
					$(this).prop('hidden', !$(this).find('.psan-batch-row').not('[hidden]').length);
				});
			});

			$batch.find('[data-batch-no-results]').prop('hidden', anygroup);
		}

		function refreshbatch() {
			var $batch = $('#psan_batch_dialog'),
				chosen = batchchosen(),
				error = batcherror(chosen);

			$batch.find('[data-batch-save]').prop('disabled', !!error).text('Add ' + plural(chosen.length, 'observation'));
			$batch.find('[data-batch-count]').text(chosen.length + ' selected');
			$batch.find('[data-batch-error]').text(error || 'Ready to add the selected observations.');

			$batch.find('[data-batch-groups]').children().each(function() {
				var $checks = $(this).find('[data-finding-check]'),
					ticked = $checks.filter(':checked').length;
				$(this).find('[data-area-count]').text(ticked ? ticked + ' selected' : plural($checks.length, 'observation'));
			});

			$batch.find('.psan-batch-quick button').each(function() {
				var key = $(this).attr('data-area-filter'),
					count;
				if (key === 'all') count = batch.options.length;
				else if (key === 'selected') count = chosen.length;
				else count = $.grep(batch.options, function(o) {
					return o.area === key;
				}).length;

				$(this).attr('aria-pressed', String(key === 'selected' ? batch.selectedonly : !batch.selectedonly && batch.area === key));
				$(this).find('b').text(count);
			});

			filterbatch();
		}

		function drawbatch(items) {
			var $batch = $('#psan_batch_dialog'),
				areas = [],
				quick = '',
				groups = '';

			batch.options = items.slice().sort(function(a, b) {
				return a.area.localeCompare(b.area);
			});
			batch.area = 'all';
			batch.selectedonly = false;
			batch.pending = {};

			$.each(batch.options, function(i, item) {
				if (!inlist(areas, item.area)) areas.push(item.area);
			});

			quick = '<button type="button" data-area-filter="all">All <b></b></button><button type="button" data-area-filter="selected">Selected <b></b></button>';
			$.each(areas, function(i, area) {
				quick += '<button type="button" data-area-filter="' + escapehtml(area) + '">' + escapehtml(area) + ' <b></b></button>';
			});

			$.each(areas, function(i, area) {
				var matching = $.grep(batch.options, function(item) {
						return item.area === area;
					}),
					statements = [];
				$.each(matching, function(j, item) {
					if (!inlist(statements, item.statement)) statements.push(item.statement);
				});

				groups += '<section class="psan-batch-area" data-area="' + escapehtml(area) + '"><header><strong>' + escapehtml(area) + '</strong><span data-area-count></span></header>';
				$.each(statements, function(j, statement) {
					groups += '<section class="psan-batch-item">';
					$.each(matching, function(k, item) {
						if (item.statement !== statement) return;
						batch.pending[String(item.id)] = {
							selected: false,
							images: [],
							comments: ''
						};
						groups += '<div class="psan-batch-row" data-finding-id="' + escapehtml(item.id) + '" data-search="' + escapehtml((area + ' ' + statement + ' ' + item.observation).toLowerCase()) + '">' +
							'<label class="psan-batch-finding"><small class="psan-batch-area-label">' + escapehtml(area) + '</small><span>' + escapehtml(item.observation) + '</span><input type="checkbox" data-finding-check aria-label="' + escapehtml(item.observation) + '"></label>' +
							'<div class="psan-batch-evidence" hidden></div></div>';
					});
					groups += '</section>';
				});
				groups += '</section>';
			});

			$batch.find('.psan-batch-findings').prop('hidden', false);
			$batch.find('[data-batch-search]').val('');
			$batch.find('.psan-batch-quick').html(quick);
			$batch.find('[data-batch-groups]').html(groups);
			refreshbatch();
		}

		function drawevidence($row, entry) {
			var $holder = $row.find('.psan-batch-evidence').empty().prop('hidden', !entry.selected);
			if (!entry.selected) return;

			var photos = $.map(entry.images, function(id) {
					return findphoto(id);
				}),
				slots = '';
			for (var i = 0; i < maxphotos; i++) {
				var photo = photos[i];
				slots += '<div class="finding-photo-slot">' + (photo ?
					'<button type="button" class="finding-photo-add" data-batch-edit="' + i + '" aria-label="Edit photo ' + (i + 1) + '"><img src="' + escapehtml(photourl(photo)) + '" alt="' + escapehtml(photo.name || 'Supporting photo') + '"><span class="psan-photo-edit-label">Edit</span></button><button type="button" class="photo-trash" data-batch-remove="' + i + '" aria-label="Remove photo ' + (i + 1) + '" title="Remove photo from observation">' + trashsmall + '</button>' :
					'<button type="button" class="finding-photo-add" data-batch-photos aria-label="Add photo ' + (i + 1) + '">+ Photo</button>') + '</div>';
			}

			$holder.html('<label class="psan-batch-notes">Additional notes (optional) · Shown on the PSAN<textarea rows="2" maxlength="500" data-batch-notes placeholder="Add details about this observation or its location">' + escapehtml(entry.comments) + '</textarea></label>' +
				'<div class="psan-batch-photo-heading"><strong>Supporting photos · ' + photos.length + '/' + maxphotos + '</strong></div><div class="psan-batch-photos">' + slots + '</div>');
		}

		function batchrow(element) {
			var $row = $(element).closest('.psan-batch-row');
			return {
				$row: $row,
				entry: batch.pending[String($row.data('findingId'))]
			};
		}

		$(document).on('click', '[data-add-issue]', function() {
			openaddobservations();
		});

		$(document).on('click', '#psan_batch_dialog [data-batch-cancel]', function() {
			closemodal('#psan_batch_dialog');
		});

		$(document).on('change', '#psan_batch_dialog [name=batch-installation]', function() {
			var $batch = $('#psan_batch_dialog'),
				type = this.value;

			if (batchchosen().length && !confirm('Changing installation type will clear the selected observations, photos and notes in this unsaved batch. Continue?')) {
				$batch.find('[name=batch-installation]').filter(function() {
					return this.value === batch.type;
				}).prop('checked', true);
				return;
			}

			batch.type = type;
			batch.pending = {};
			batch.options = [];
			$batch.find('[data-batch-groups], .psan-batch-quick').empty();
			$batch.find('.psan-batch-findings').prop('hidden', true);
			$batch.find('[data-batch-loading]').prop('hidden', false).text('Preparing observation choices.');
			refreshbatch();

			loadbatchoptions(type, function(items, error) {
				if (!isopen('#psan_batch_dialog') || batch.type !== type) return;
				if (error) {
					$batch.find('[data-batch-loading]').text(error);
					return;
				}
				if (!items.length) {
					$batch.find('[data-batch-loading]').text('No observations have been set up for this installation type yet.');
					return;
				}

				$batch.find('[data-batch-loading]').prop('hidden', true);
				drawbatch(items);
			});
		});

		$(document).on('click', '#psan_batch_dialog [data-area-filter]', function() {
			var key = $(this).attr('data-area-filter');
			batch.area = key === 'selected' ? 'all' : key;
			batch.selectedonly = key === 'selected';
			refreshbatch();
		});

		$(document).on('input', '#psan_batch_dialog [data-batch-search]', function() {
			filterbatch();
		});

		$(document).on('change', '#psan_batch_dialog [data-finding-check]', function() {
			var row = batchrow(this);
			row.entry.selected = this.checked;
			drawevidence(row.$row, row.entry);
			refreshbatch();
		});

		$(document).on('input', '#psan_batch_dialog [data-batch-notes]', function() {
			batchrow(this).entry.comments = this.value;
		});

		$(document).on('click', '#psan_batch_dialog [data-batch-photos]', function() {
			var row = batchrow(this);
			openphotopicker(row.entry.images, function(ids) {
				if (!isopen('#psan_batch_dialog')) return;
				row.entry.images = ids;
				drawevidence(row.$row, row.entry);
				refreshbatch();
			});
		});

		$(document).on('click', '#psan_batch_dialog [data-batch-edit]', function() {
			var row = batchrow(this);
			var photo = $.map(row.entry.images, function(id) {
				return findphoto(id);
			})[Number($(this).attr('data-batch-edit'))];
			if (!photo) return;

			openphotoeditor(photo, function(copy) {
				if (!isopen('#psan_batch_dialog')) return;
				row.entry.images[$.inArray(photo.id, row.entry.images)] = copy.id;
				drawevidence(row.$row, row.entry);
				refreshbatch();
			});
		});

		$(document).on('click', '#psan_batch_dialog [data-batch-remove]', function() {
			var row = batchrow(this);
			row.entry.images.splice(Number($(this).attr('data-batch-remove')), 1);
			drawevidence(row.$row, row.entry);
			refreshbatch();
		});

		$(document).on('submit', '#psan_batch_dialog form', function(e) {
			e.preventDefault();
			if (batcherror(batchchosen())) {
				refreshbatch();
				return;
			}

			var $save = $('#psan_batch_dialog [data-batch-save]').prop('disabled', true);

			/* Photos picked from the gallery must be in the image library before they can be attached */
			uploadpending(function(error) {
				if (error) {
					toast(error);
					refreshbatch();
					return;
				}

				/* Like the auditor's selectedFindings: one entry per ticked observation */
				var selectedobservations = [];
				$.each(batch.options, function(i, item) {
					var entry = batch.pending[String(item.id)];
					if (!entry.selected) return;

					selectedobservations.push({
						listing_id: item.listingId,
						installationtype: batch.type,
						comments: $.trim(entry.comments),
						images: $.map(entry.images, function(id) {
							var photo = findphoto(id);
							return photo && photo.libraryId ? Number(photo.libraryId) : null;
						})
					});
				});

				observationaction('add', {
					selected_observations: JSON.stringify(selectedobservations)
				}, function(ok) {
					refreshbatch();
					if (!ok) return;
					closemodal('#psan_batch_dialog');
					toast(plural(selectedobservations.length, 'observation') + ' added. Review severity and details before issuing.');
				});
			});
		});

		/* ===================== Find address using pin ===================== */

		var map = null; // the open pin dialog: { chosen, suggested, map, marker, xhr, timer, version }

		function validpin(p) {
			return !!p && isFinite(p.lat) && isFinite(p.lng) && Math.abs(p.lat) <= 90 && Math.abs(p.lng) <= 180;
		}

		/* The map is limited to South Africa (the area dropdowns only hold South African places).
		   The box also covers Lesotho and Eswatini; the address lookup's country code rules those out. */
		var sabounds = [[-35.0, 16.3], [-22.0, 33.0]],
			saoutside = 'This location is outside South Africa. Choose a point in South Africa.';

		function insa(p) {
			return validpin(p) && p.lat >= sabounds[0][0] && p.lat <= sabounds[1][0] && p.lng >= sabounds[0][1] && p.lng <= sabounds[1][1];
		}

		function setfield(name, value) {
			var $input = $('#form').find('[name="' + name + '"]');
			if (!$input.length) return;
			if ($input.is('select') && value && !$input.find('option').filter(function() {
					return this.value === value;
				}).length) $input.append(new Option(value, value));
			$input.val(value || '');
			if ($input.is('select')) $input.trigger('change.select2'); // redraw select2 only, no change handlers
		}

		function renderpin() {
			var $box = $('#psanApp .site-pin'),
				pin = psan.pin,
				has = validpin(pin),
				locked = !!psan.issued;

			$box.find('.site-pin-info').text(has ? 'Location saved · ' + pin.lat.toFixed(6) + ', ' + pin.lng.toFixed(6) : 'Enter the address above manually, or use a pin to find and fill it in.');
			$box.find('.site-pin-edit').text(has ? 'Adjust pin' : 'Find address using pin').prop('hidden', locked);
			$box.find('.site-pin-remove').prop('hidden', !has || locked);
			$box.find('.site-pin-directions').prop('hidden', !has).attr('href', has ? 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(pin.lat + ',' + pin.lng) : '#');

			var $saved = $box.find('.site-pin-saved').empty();
			if (has) {
				var bounds = [pin.lng - 0.003, pin.lat - 0.002, pin.lng + 0.003, pin.lat + 0.002].join(',');
				$('<iframe>', {
					'class': 'site-pin-frame',
					title: 'Saved installation location',
					loading: 'lazy',
					referrerpolicy: 'no-referrer',
					src: 'https://www.openstreetmap.org/export/embed.html?bbox=' + encodeURIComponent(bounds) + '&layer=mapnik&marker=' + encodeURIComponent(pin.lat + ',' + pin.lng)
				}).appendTo($saved);
			}
		}

		function loadleaflet(callback) {
			if (window.L) {
				callback(window.L, '');
				return;
			}
			if (!$('link[href*="leaflet@1.9.4"]').length) $('<link>', {
				rel: 'stylesheet',
				href: 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'
			}).appendTo('head');

			$.ajax({
				url: 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
				dataType: 'script',
				cache: true,
				global: false,
				success: function() {
					callback(window.L, '');
				},
				error: function() {
					callback(null, 'Map unavailable. Check your connection and try again.');
				}
			});
		}

		function pinstatus(text) {
			$('#psan_pin_dialog [data-status]').text(text);
		}

		function openpinpicker() {
			var $pin = $('#psan_pin_dialog');
			var state = {
				chosen: validpin(psan.pin) ? {
					lat: psan.pin.lat,
					lng: psan.pin.lng,
					address: psan.pin.address
				} : null,
				suggested: null,
				map: null,
				marker: null,
				xhr: null,
				timer: null,
				version: 0
			};
			map = state;

			pinstatus('Loading map…');
			$pin.find('[data-confirm]').prop('disabled', true);
			$pin.find('[data-lat], [data-lng]').val('');
			pinclearfields();
			$pin.find('[data-address-help]').text('Select a location to find its address.');

			/* A fresh map element each time: Leaflet cannot reuse one it has been removed from */
			var $map = $('<div class="site-pin-map" aria-label="Choose installation location"></div>');
			$pin.find('.site-pin-map-holder').empty().append($map);
			openmodal('#psan_pin_dialog');

			loadleaflet(function(L, error) {
				if (!isopen('#psan_pin_dialog') || map !== state) return;
				if (error) {
					pinstatus(error + ' You can still use current location or enter coordinates.');
					return;
				}

				var start = insa(state.chosen);
				state.map = L.map($map[0], {
					maxBounds: L.latLngBounds(sabounds).pad(0.05),
					maxBoundsViscosity: 1.0,
					minZoom: 5
				}).setView(start ? [state.chosen.lat, state.chosen.lng] : [-28.5, 24.7], start ? 18 : 5);
				L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
					maxZoom: 19,
					bounds: L.latLngBounds(sabounds).pad(0.05),
					attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
				}).addTo(state.map);
				state.map.on('click', function(e) {
					pinchoose(e.latlng.lat, e.latlng.lng);
				});

				if (state.chosen) pinchoose(state.chosen.lat, state.chosen.lng, state.chosen.address);
				else pinstatus('Use your current location or tap the map.');

				state.map.invalidateSize();
			});
		}

		/* psan_log stores area ids, so the pin's province/city/suburb must be one of the area table rows (it needs a data-id) */
		function pinaddressok() {
			var s = map.suggested;
			return !!(s && s.street && s.provinceid && s.cityid && s.suburbid);
		}

		/* Map names rarely match the area tables exactly ("City of Johannesburg Metropolitan Municipality" vs "Johannesburg") */
		function areaname(name) {
			return $.trim(String(name || '').toLowerCase()
				.replace(/\b(city of|local municipality|metropolitan municipality|municipality|province)\b/g, ' ')
				.replace(/[^a-z0-9]+/g, ' ')).replace(/\s+/g, ' ');
		}

		function areamatch(items, name) {
			var wanted = areaname(name),
				found = null;
			if (!wanted) return null;
			$.each(items || [], function(i, item) {
				if (areaname(item.name) === wanted) {
					found = item;
					return false;
				}
			});
			if (!found) $.each(items || [], function(i, item) {
				var n = areaname(item.name);
				if (n && (n.indexOf(wanted) >= 0 || wanted.indexOf(n) >= 0)) {
					found = item;
					return false;
				}
			});
			return found;
		}

		function provinceitems() {
			return $('#form [name=province] option').filter(function() {
				return !!$(this).attr('data-id');
			}).map(function() {
				return {
					id: $(this).attr('data-id'),
					name: this.value
				};
			}).get();
		}

		/* Fills one area select of the pin popup and picks the map's name when it matches a row */
		function pinarea(kind, items, mapname) {
			var $select = $('#psan_pin_dialog [data-address-area=' + kind + ']'),
				labels = {
					province: 'Select Province',
					city: 'Select City',
					suburb: 'Select Suburb'
				},
				match = areamatch(items, mapname);

			filloptions($select, labels[kind], items || [], match ? match.name : '');
			map.suggested[kind] = match ? match.name : '';
			map.suggested[kind + 'id'] = match ? String(match.id) : '';
			$select.closest('label').find('.site-pin-area-hint').text(mapname && !match ? 'Map: "' + mapname + '" is not in the list. Select from the list.' : '');
		}

		/* Loads the cities (or suburbs) under the selected parent into the pin popup */
		function pinchildren(kind, parentid) {
			var state = map,
				mapname = state.suggested.mapNames[kind];

			pinarea(kind, [], '');
			if (kind === 'city') pinarea('suburb', [], '');
			$('#psan_pin_dialog [data-confirm]').prop('disabled', true);
			if (!parentid) return;

			loadareas(kind, parentid, function(items) {
				if (!isopen('#psan_pin_dialog') || map !== state) return;
				pinarea(kind, items, mapname);
				if (kind === 'city' && state.suggested.cityid) {
					pinchildren('suburb', state.suggested.cityid);
					return;
				}
				$('#psan_pin_dialog [data-confirm]').prop('disabled', !pinaddressok());
			});
		}

		/* Removes the popup's address fields; select2 is destroyed first so an open list is not left behind in the dialog */
		function pinclearfields() {
			var $holder = $('#psan_pin_dialog [data-address-fields]');
			if ($.fn.select2) $holder.find('.select2-hidden-accessible').select2('destroy');
			return $holder.empty();
		}

		function pinpreview(address) {
			var $holder = pinclearfields();
			map.suggested = {
				house: address.house || '',
				street: address.street || '',
				mapNames: {
					province: address.province || '',
					city: address.city || '',
					suburb: address.suburb || ''
				}
			};

			$.each([
				['house', 'House number'],
				['street', 'Street']
			], function(i, pair) {
				$('<label>').text(pair[1]).append($('<input>', {
					'aria-label': 'Suggested ' + pair[1].toLowerCase(),
					'data-address-field': pair[0]
				}).val(address[pair[0]] || '')).appendTo($holder);
			});

			$.each([
				['province', 'Province'],
				['city', 'City'],
				['suburb', 'Suburb']
			], function(i, pair) {
				$('<label>').text(pair[1]).append($('<select>', {
					'class': 'form-select',
					'aria-label': pair[1],
					'data-address-area': pair[0]
				}), $('<small class="site-pin-area-hint"></small>')).appendTo($holder);
			});
			/* select2 like the main form; its list is placed inside the dialog, which sits above the page in the top layer */
			if ($.fn.select2) $holder.find('[data-address-area]').select2({
				width: '100%',
				dropdownParent: $('#psan_pin_dialog')
			});

			pinarea('province', provinceitems(), map.suggested.mapNames.province);
			pinchildren('city', map.suggested.provinceid);

			$('#psan_pin_dialog [data-address-help]').text('Check these details. Select the province, city and suburb from the lists before accepting.');
		}

		function pinlookupfailed(state, version) {
			if (!isopen('#psan_pin_dialog') || map !== state || version !== state.version) return;
			pinpreview({
				house: '',
				street: '',
				suburb: '',
				city: '',
				province: ''
			});
			pinstatus('Could not find a full address for this pin. Enter the details below, or cancel and enter them in the main form.');
		}

		function pinreverse(point, version) {
			var state = map;
			if (state.xhr) state.xhr.abort();

			state.xhr = $.ajax({
				url: 'https://nominatim.openstreetmap.org/reverse',
				data: {
					format: 'json',
					addressdetails: 1,
					zoom: 18,
					'accept-language': 'en',
					lat: point.lat,
					lon: point.lng
				},
				dataType: 'json',
				global: false,
				success: function(result) {
					if (!isopen('#psan_pin_dialog') || map !== state || version !== state.version) return;
					if (!result.address) {
						pinlookupfailed(state, version);
						return;
					}

					var a = result.address;
					/* Inside the map box but not South Africa (Lesotho, Eswatini, a neighbouring border strip) */
					if (a.country_code && a.country_code !== 'za') {
						state.suggested = null;
						pinclearfields();
						$('#psan_pin_dialog [data-address-help]').text(saoutside);
						$('#psan_pin_dialog [data-confirm]').prop('disabled', true);
						pinstatus(saoutside);
						return;
					}
					pinpreview({
						house: a.house_number || '',
						street: a.road || a.pedestrian || a.residential || '',
						suburb: a.suburb || a.quarter || a.neighbourhood || '',
						city: a.city || a.town || a.village || a.municipality || '',
						province: (a.state || a.province || '').replace(/ Province$/i, '')
					});
					pinstatus('Address found. Review and correct the suggested details, then use this address.');
				},
				error: function(xhr, textstatus) {
					if (textstatus !== 'abort') pinlookupfailed(state, version);
				}
			});
		}

		function pinchoose(lat, lng, address) {
			var state = map,
				point = {
					lat: lat,
					lng: lng
				};
			if (!validpin(point)) return;
			if (!insa(point)) {
				/* Keep the previous pin: the marker and coordinates go back to it */
				var back = insa(state.chosen) ? state.chosen : null;
				if (state.marker && back) state.marker.setLatLng([back.lat, back.lng]);
				$('#psan_pin_dialog [data-lat]').val(back ? back.lat.toFixed(6) : '');
				$('#psan_pin_dialog [data-lng]').val(back ? back.lng.toFixed(6) : '');
				pinstatus(saoutside);
				return;
			}

			state.chosen = point;
			state.suggested = null;
			$('#psan_pin_dialog [data-lat]').val(lat.toFixed(6));
			$('#psan_pin_dialog [data-lng]').val(lng.toFixed(6));
			$('#psan_pin_dialog [data-confirm]').prop('disabled', true);
			clearTimeout(state.timer);
			if (state.xhr) state.xhr.abort();
			var version = ++state.version;

			if (state.map) {
				if (!state.marker) {
					state.marker = window.L.marker([lat, lng], {
						draggable: true
					}).addTo(state.map);
					state.marker.on('dragend', function() {
						var p = state.marker.getLatLng();
						pinchoose(p.lat, p.lng);
					});
				} else {
					state.marker.setLatLng([lat, lng]);
				}
			}

			if (address) {
				pinpreview(address);
				pinstatus('Review the suggested address before accepting.');
				return;
			}

			pinclearfields();
			$('#psan_pin_dialog [data-address-help]').text('Finding the address for this pin…');
			pinstatus('Finding address…');

			/* Nominatim allows one request per second */
			state.timer = setTimeout(function() {
				pinreverse(point, version);
			}, 1100);
		}

		$(document).on('click', '#psanApp .site-pin-edit', function() {
			openpinpicker();
		});

		$(document).on('click', '#psanApp .site-pin-remove', function() {
			delete psan.pin;
			renderpin();
			savelater();
		});

		$(document).on('click', '#psan_pin_dialog [data-close]', function() {
			closemodal('#psan_pin_dialog');
		});

		/* "close" does not bubble, so it is bound on the dialog itself */
		$('#psan_pin_dialog').on('close', function() {
			var state = map;
			if (!state) return;
			++state.version;
			clearTimeout(state.timer);
			if (state.xhr) state.xhr.abort();
			if (state.map) state.map.remove();
			pinclearfields();
			map = null;
			$('#psanApp .site-pin-edit').trigger('focus');
		});

		$(document).on('input', '#psan_pin_dialog [data-address-field]', function() {
			map.suggested[$(this).attr('data-address-field')] = $.trim(this.value);
			$('#psan_pin_dialog [data-confirm]').prop('disabled', !pinaddressok());
		});

		$(document).on('change', '#psan_pin_dialog [data-address-area]', function() {
			var kind = $(this).attr('data-address-area'),
				id = $(this).find('option:selected').attr('data-id') || '';

			map.suggested[kind] = id ? this.value : '';
			map.suggested[kind + 'id'] = id;
			$(this).closest('label').find('.site-pin-area-hint').text('');
			if (kind === 'province') pinchildren('city', id);
			else if (kind === 'city') pinchildren('suburb', id);
			else $('#psan_pin_dialog [data-confirm]').prop('disabled', !pinaddressok());
		});

		$(document).on('input', '#psan_pin_dialog [data-lat], #psan_pin_dialog [data-lng]', function() {
			var lat = $('#psan_pin_dialog [data-lat]')[0],
				lng = $('#psan_pin_dialog [data-lng]')[0],
				state = map;

			if (lat.value !== '' && lng.value !== '' && lat.validity.valid && lng.validity.valid) {
				/* Checked here, not in pinchoose, so a half-typed number is not reset while typing */
				if (insa({
						lat: Number(lat.value),
						lng: Number(lng.value)
					})) {
					pinchoose(Number(lat.value), Number(lng.value));
					return;
				}
				pinstatus(saoutside);
			}

			state.chosen = null;
			state.suggested = null;
			++state.version;
			clearTimeout(state.timer);
			if (state.xhr) state.xhr.abort();
			$('#psan_pin_dialog [data-confirm]').prop('disabled', true);
		});

		$(document).on('click', '#psan_pin_dialog [data-confirm]', function() {
			var state = map;
			if (!validpin(state.chosen) || !pinaddressok() || this.disabled) return;

			var s = state.suggested;
			psan.pin = {
				lat: state.chosen.lat,
				lng: state.chosen.lng,
				address: {
					house: s.house || '',
					street: s.street || '',
					province: s.province,
					city: s.city,
					suburb: s.suburb
				}
			};
			$.each(['house', 'street'], function(i, name) {
				psan.data[name] = s[name] || '';
				setfield(name, psan.data[name]);
			});
			/* The form's area selects get the same rows (with data-id), so autosave sends real province/city/suburb ids */
			$('#form [name=province]').val(s.province).trigger('change.select2');
			filloptions($('#form [name=city]'), 'Select City', areacache['city:' + s.provinceid] || [], s.city);
			filloptions($('#form [name=suburb]'), 'Select Suburb', areacache['suburb:' + s.cityid] || [], s.suburb);
			psan.data.province = s.province;
			psan.data.city = s.city;
			psan.data.suburb = s.suburb;

			closemodal('#psan_pin_dialog');
			renderpin();
			changed();
		});

		$(document).on('click', '#psan_pin_dialog [data-gps]', function() {
			var state = map;
			if (!navigator.geolocation) {
				pinstatus('Location is unavailable. Choose a point on the map.');
				return;
			}

			pinstatus('Finding your current location…');
			navigator.geolocation.getCurrentPosition(function(p) {
				if (!isopen('#psan_pin_dialog') || map !== state) return;
				if (!insa({
						lat: p.coords.latitude,
						lng: p.coords.longitude
					})) {
					pinstatus('Your current location is outside South Africa. Choose a point in South Africa on the map.');
					return;
				}
				pinchoose(p.coords.latitude, p.coords.longitude);
				if (state.map) state.map.setView([state.chosen.lat, state.chosen.lng], 18);
				pinstatus('Current location found (accuracy about ' + Math.round(p.coords.accuracy) + ' m). Finding its address…');
			}, function() {
				if (isopen('#psan_pin_dialog')) pinstatus('Could not get your location. Allow location access or choose a point on the map instead.');
			}, {
				enableHighAccuracy: true,
				timeout: 15000,
				maximumAge: 0
			});
		});

		/* ===================== Review PSAN ===================== */
		/* The preview is the same PDF as the issued report (plumber/psanstatement/index/preview), built from what is saved */

		$(document).on('click', '#psanApp .psan-footer-review', function() {
			/* Issued: show the PSAN PDF (made on issue, like the COC report) */
			if (psan.issued) {
				window.open('<?php echo base_url() . "plumber/psanstatement/index/report/" . $psanId; ?>', '_blank');
				return;
			}

			var $pages = $('#psan_review_dialog .psan-paper-pages');
			$('#psan_review_dialog [data-review-state]').text('Draft preview · not issued');
			$pages.html('<p class="psan-review-loading" role="status">Preparing the preview…</p>');
			openmodal('#psan_review_dialog');

			/* Save first, so the preview shows exactly what is on screen */
			clearTimeout(savetimer);
			savedraft(function(saved) {
				if (!isopen('#psan_review_dialog')) return;
				if (!saved) {
					$pages.html('<p class="psan-review-loading" role="alert">The PSAN could not be saved, so the preview could not be prepared. Try again.</p>');
					return;
				}
				$pages.html($('<iframe>', {
					'class': 'psan-review-frame',
					title: psannumber + ' preview',
					src: '<?php echo base_url() . "plumber/psanstatement/index/preview/" . $psanId; ?>?t=' + Date.now()
				}));
			});
		});

		$(document).on('click', '#psan_review_dialog [data-close-psan]', function() {
			closemodal('#psan_review_dialog');
		});

		/* ===================== Issue PSAN (one-time code, same as the COC statement) ===================== */

		var issuebusy = false,
			issuemethod = '';

		/* Step 1: where to send the one-time code (registered plumber email or mobile; WhatsApp later) */
		function issuechoose() {
			/* The method used last stays selected after "Change delivery method" */
			var first = (issuemethod === 'email' && emailmasked) || (issuemethod === 'sms' && mobilemasked) ? issuemethod : (emailmasked ? 'email' : (mobilemasked ? 'sms' : ''));

			function option(value, label, masked) {
				return '<label class="issue-delivery-option' + (masked ? '' : ' is-disabled') + '"><input type="radio" name="issue-delivery" value="' + value + '"' + (value === first ? ' checked' : '') + (masked ? '' : ' disabled') + '><span>' + label + (masked ? ' · ' + escapehtml(masked) : ' · not on your profile') + '</span></label>';
			}

			opendialog('Verify and issue PSAN', '<div class="issue-lock-warning"><strong>This document will be locked</strong><p>' + lockwarning + '</p></div>' +
				'<p>Choose where to receive your one-time code using your registered plumber contact details.</p>' +
				'<fieldset class="issue-delivery"><legend>Delivery method</legend>' +
				option('email', 'Email', emailmasked) +
				option('sms', 'SMS', mobilemasked) +
				'<label class="issue-delivery-option is-disabled"><input type="radio" name="issue-delivery" value="whatsapp" disabled><span>WhatsApp</span><small class="issue-delivery-soon">Coming soon</small></label>' +
				'</fieldset>' +
				(first ? '' : '<p role="alert">No registered email address or mobile number was found on your profile. Update your profile, then try again.</p>') +
				'<p role="alert" data-otp-error></p><button type="button" class="ds-button" data-otp-send' + (first ? '' : ' disabled') + '>Send code</button>');
		}

		/* The PSAN is saved first, so what is issued is exactly what is on screen. The code goes only to the chosen method. */
		function issuesendcode(resend) {
			if (issuebusy) return;
			if (!resend) issuemethod = $('#dialog [name=issue-delivery]:checked').val() || '';
			if (!issuemethod) {
				$('#dialog [data-otp-error]').text('Choose where to receive the code.');
				return;
			}

			issuebusy = true;
			$('#dialog [data-otp-error]').text('');
			$('#dialog [data-otp-send], #dialog [data-otp-resend]').prop('disabled', true);
			clearTimeout(savetimer);

			savedraft(function(saved) {
				if (!saved) {
					issuebusy = false;
					$('#dialog [data-otp-send], #dialog [data-otp-resend]').prop('disabled', false);
					$('#dialog [data-otp-error]').text('The PSAN could not be saved, so it cannot be issued yet. Try again.');
					return;
				}

				post('<?php echo base_url() . "plumber/psanstatement/index/sendcode/" . $psanId; ?>', {
					method: issuemethod
				}, function(res) {
					issuebusy = false;
					if (res.status != 1) {
						$('#dialog [data-otp-send], #dialog [data-otp-resend]').prop('disabled', false);
						$('#dialog [data-otp-error]').text(res.message || 'The code could not be sent. Try again.');
						return;
					}
					issueentercode(res.sample || '', resend, res.sentto || '');
				});
			});
		}

		/* Step 2: enter the code */
		function issueentercode(sample, resend, sentto) {
			var to = (issuemethod === 'email' ? 'email ' : 'SMS ') + escapehtml(sentto);
			opendialog('Verify and issue PSAN', '<p>Verify your code to issue PSAN and lock this document.</p>' +
				'<p role="status">' + (resend ? 'A new code was sent to ' : 'Code sent to ') + to + '.</p>' +
				(/^\d+$/.test(sample) ? '<p class="issue-otp-demo">Test mode: use code <strong>' + escapehtml(sample) + '</strong>.</p>' : '') +
				'<label class="issue-otp-code"><span>One-time code</span><input type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="5" pattern="[0-9]{5}" data-otp-code></label><p role="alert" data-otp-error></p>' +
				'<div class="issue-otp-actions"><button type="button" class="ds-button outline" data-otp-change>Change delivery method</button><button type="button" class="ds-button outline" data-otp-resend>Resend code</button><button type="button" class="ds-button" data-otp-verify disabled>Verify &amp; issue PSAN</button></div>');
			$('#dialog [data-otp-code]').trigger('focus');
		}

		$(document).on('click', '#dialog [data-otp-change]', function() {
			if (!issuebusy) issuechoose();
		});

		function codeok() {
			return /^\d{5}$/.test($('#dialog [data-otp-code]').val());
		}

		$(document).on('click', '#issue-standalone-psan', function() {
			if (this.disabled) return;
			if (!$('#form')[0].reportValidity()) return;
			if (!$('#psan-declaration-confirmed').prop('checked')) {
				toast('Review the PSAN and confirm the declaration before issuing.');
				$('#psan-declaration-confirmed').trigger('focus');
				return;
			}
			issuechoose();
		});

		$(document).on('click', '#dialog [data-otp-send]', function() {
			issuesendcode(false);
		});

		$(document).on('click', '#dialog [data-otp-resend]', function() {
			issuesendcode(true);
		});

		$(document).on('input', '#dialog [data-otp-code]', function() {
			$('#dialog [data-otp-verify]').prop('disabled', !codeok());
			$('#dialog [data-otp-error]').text('');
		});

		$(document).on('click', '#dialog [data-otp-verify]', function() {
			if (issuebusy) return;
			issuebusy = true;
			var $verify = $(this).prop('disabled', true);

			post('<?php echo base_url() . "plumber/psanstatement/index/issue/" . $psanId; ?>', {
				code: $('#dialog [data-otp-code]').val()
			}, function(res) {
				issuebusy = false;
				if (res.status != 1) {
					$('#dialog [data-otp-error]').text(res.message || 'The PSAN could not be issued.');
					$verify.prop('disabled', !codeok());
					return;
				}

				/* Issued: open the issued PSAN page (PDF and COC follow-up) instead of the locked form */
				psan.issued = true;
				psan.issuedAt = res.issued_at;
				closemodal('#dialog');
				toast(psannumber + ' issued.');
				window.location.href = '<?php echo base_url() . "plumber/psanstatement/index/view/" . $psanId; ?>';
			});
		});

		/* ===================== Read-only after issue ===================== */

		function lockform() {
			var $gallery = $('#job-photos');

			$('#psanApp').addClass('psan-locked');
			$('#psanApp .coc-state, #psanStatus').text('Issued · locked');
			$('#form').find('input, select, textarea').prop('disabled', true);
			$gallery.find('.job-photo-library input, #job_gallery_input, #job_camera_input').prop('disabled', true);
			$gallery.find('.job-photo-heading .job-photo-capture .ds-button').not('.job-photo-toggle').prop('hidden', true);
			$gallery.find('.job-photo-open, .gallery-photo-edit, .job-photo-delete').prop('disabled', true);
			$('.psan-assessment-section').find('[data-add-issue], [data-generate-overview], [data-remove-observation], [data-detach-photo], [data-finding-photos]').prop('hidden', true);
			$('.psan-flow-actions').find('[data-add-issue], #issue-standalone-psan').prop('hidden', true);
		}

		/* ===================== What is still missing before issue ===================== */

		function formfields() {
			return $('#form').find('input, select, textarea');
		}

		function ismissing(input) {
			return input.willValidate && (!input.validity.valid || (input.required && !inlist(['checkbox', 'radio'], input.type) && !$.trim(input.value)));
		}

		/* Mobile Contact: the pattern requires a first digit of 0; say so instead of the browser's general format message (same text as the COC page).
		   Bound to the field itself because the "invalid" event does not bubble. */
		$('#form [name=mobile]').on('input change invalid', function() {
			this.setCustomValidity('');
			if (this.validity.patternMismatch) this.setCustomValidity('Phone number must start with 0');
		});

		/* Missing fields and steps, in page order */
		function missingsteps() {
			var $items = formfields().filter(function() {
				return this.id !== 'psan-overview-acknowledged' && ismissing(this);
			});

			if (!psan.observations.length) $items = $items.add($('.psan-flow-actions [data-add-issue]').first());
			else if (!psan.overview || psan.overviewRevision !== fingerprint()) $items = $items.add($('.psan-assessment-section [data-generate-overview]').first());
			else if (!overviewacknowledged()) $items = $items.add('#psan-overview-acknowledged');

			if (!$('#psan-declaration-confirmed').prop('checked')) $items = $items.add('#psan-declaration-confirmed');

			return $items.toArray();
		}

		function refreshreadiness() {
			var $actions = $('.psan-flow-actions'),
				$next = $actions.find('.coc-next-missing'),
				$issue = $('#issue-standalone-psan');

			if (psan.issued) {
				$actions.find('.coc-log-requirements').text('This PSAN has been issued and is read-only.');
				$next.prop('hidden', true);
				$issue.prop('disabled', true);
				return;
			}

			var missing = formfields().filter(function() {
					return ismissing(this);
				}).length,
				requirements = [];
			clearstaleacknowledgement();

			if (missing) requirements.push('Complete the required fields (' + missing + ' remaining).');
			if (!psan.observations.length) requirements.push('Add at least one assessment observation.');
			if (psan.observations.length) {
				if (!psan.overview) requirements.push('Generate the assessment overview.');
				else if (psan.overviewRevision !== fingerprint()) requirements.push('Update the assessment overview.');
				if (!overviewacknowledged()) requirements.push('Read and acknowledge the assessment overview.');
			}
			if (!$('#psan-declaration-confirmed').prop('checked')) requirements.push('Review the PSAN and confirm the declaration.');

			$issue.prop('disabled', requirements.length > 0);
			$actions.find('.coc-log-requirements').text(requirements.length ? requirements.join(' ') : 'Ready to issue. The PSAN will become read-only once issued.');

			var items = missingsteps();
			$next.prop('hidden', !requirements.length || !items.length);

			var $highlight = $('#form .coc-missing-highlight');
			if ($highlight.length && !$.grep(items, function(item) {
					return $.contains($highlight[0], item) || $highlight[0] === item;
				}).length) $highlight.removeClass('coc-missing-highlight');

			/* "Complete" / "Incomplete" next to each section title */
			$('#form').find('.psan-document-details, .coc-owner-address, .simple-observed-block, .psan-overview-section, .psan-declaration-section').each(function() {
				var section = this,
					$section = $(this),
					observed = $section.is('.simple-observed-block');
				var $status = (observed ? $section.find('> .simple-issue-heading h3') : $section.find('.coc-flow-title').first()).find('.coc-section-status');
				if (!$status.length) return;

				var pending = $.grep(items, function(item) {
					return $.contains(section, item) && !(observed && $(item).closest('.psan-overview-section').length);
				}).length > 0;
				$status.text(pending ? 'Incomplete' : 'Complete').toggleClass('is-incomplete', pending);
			});
		}

		$(document).on('click', '.psan-flow-actions .coc-next-missing', function() {
			var target = missingsteps()[0];
			if (!target) return;

			$('#form .coc-missing-highlight').removeClass('coc-missing-highlight');
			var $region = $(target).closest('label');
			($region.length ? $region : $(target)).addClass('coc-missing-highlight');
			target.scrollIntoView({
				block: 'center',
				behavior: 'auto'
			});
			target.focus({
				preventScroll: true
			});
			/* Province, City and Suburb are select2 (like the COC page): open its list instead of the hidden select's bubble */
			if ($(target).hasClass('select2-hidden-accessible')) $(target).select2('open');
			else if ($(target).is('input, select, textarea') && !target.validity.valid) target.reportValidity();
		});

		/* ===================== Province > City > Suburb (same area tables as the COC form) ===================== */

		var areacache = {};

		function areaid($select) {
			return $select.find('option:selected').attr('data-id') || '';
		}

		function filloptions($select, placeholder, items, keep) {
			var wanted = keep === undefined ? $select.val() : keep,
				found = false;

			$select.empty().append(new Option(placeholder, ''));
			$.each(items, function(i, item) {
				$select.append($(new Option(item.name, item.name)).attr('data-id', item.id));
				if (item.name === wanted) found = true;
			});
			/* Only rows with an id can be chosen: a name that is not in the area table would be saved as 0 */
			$select.val(found ? wanted : '').trigger('change.select2');
		}

		function loadareas(kind, parentid, callback) {
			var key = kind + ':' + parentid;
			if (!parentid) {
				callback(null);
				return;
			}
			if (areacache[key]) {
				callback(areacache[key]);
				return;
			}

			var data = {
				status: ['1']
			};
			data[kind === 'city' ? 'provinceid' : 'cityid'] = parentid;

			post((kind === 'city' ? '<?php echo base_url() . "ajax/index/ajaxcity"; ?>' : '<?php echo base_url() . "ajax/index/ajaxsuburb"; ?>'), data, function(res) {
				var items = $.map(res.result || [], function(row) {
					return {
						id: row.id,
						name: row.name
					};
				});
				if (items.length) areacache[key] = items;
				callback(items);
			});
		}

		function refreshareas() {
			var $form = $('#form');

			loadareas('city', areaid($form.find('[name=province]')), function(cities) {
				if (cities && cities.length) filloptions($form.find('[name=city]'), 'Select City', cities);

				loadareas('suburb', areaid($form.find('[name=city]')), function(suburbs) {
					if (suburbs && suburbs.length) filloptions($form.find('[name=suburb]'), 'Select Suburb', suburbs);
					refreshreadiness();
				});
			});
		}

		/* ===================== Form fields ===================== */

		$(document).on('submit', '#form', function(e) {
			e.preventDefault();
		});

		$(document).on('input change', '#form [data-psan-customer]', function() {
			psan.data[this.name] = this.value;
			changed();
		});

		$(document).on('change', '#form [name=province]', function() {
			psan.data.city = '';
			psan.data.suburb = '';
			filloptions($('#form [name=city]'), 'Select City', [], '');
			filloptions($('#form [name=suburb]'), 'Select Suburb', [], '');
			refreshareas();
			changed();
		});

		$(document).on('change', '#form [name=city]', function() {
			psan.data.suburb = '';
			filloptions($('#form [name=suburb]'), 'Select Suburb', [], '');
			refreshareas();
			changed();
		});

		$(document).on('input', '#psan-review-date', function() {
			psan.reviewDate = this.value;
			overviewstatus();
			changed();
		});

		$(document).on('input', '#psan-general-comments', function() {
			psan.comments = this.value;
			overviewstatus();
			changed();
		});

		$(document).on('change', '#psan-declaration-confirmed', function() {
			psan.declarationConfirmed = this.checked;
			changed();
		});

		/* ===================== Start ===================== */

		function renderall() {
			rendergallery();
			renderassessment();
			renderpin();
			refreshreadiness();
		}

		if (!psan.overviewRevision) psan.overviewRevision = fingerprint();
		if (psan.overviewAcknowledged && !psan.overviewAcknowledgedRevision) psan.overviewAcknowledgedRevision = ackkey();
		/* Searchable area dropdowns, as on the COC page (only the main form; the map popup keeps plain selects) */
		if ($.fn.select2) $('#form [name=province], #form [name=city], #form [name=suburb]').select2({
			width: '100%'
		});
		$.each(psan.data, function(name, value) {
			setfield(name, value);
		});

		renderall();
		refreshareas();
		/* The saved observations (psan_observation rows) of this PSAN; drawn only, nothing changed yet so no autosave */
		post('<?php echo base_url() . "ajax/index/ajaxpsanobservations"; ?>', {
			psanid: '<?php echo $psanId; ?>'
		}, function(res) {
			if (res.status != 1) {
				toast(res.message || 'The observations could not be loaded. Reload the page.');
				return;
			}
			psan.observations = res.result || [];

			/* psan_log keeps the overview text and whether it was acknowledged; the revision keys are rebuilt for what was loaded.
			   Every observation change is saved with overview_acknowledged = 0, so a saved acknowledgement is still valid. */
			if (psan.overview) {
				psan.overviewRevision = fingerprint();
				psan.overviewAcknowledgedRevision = psan.overviewAcknowledged ? ackkey() : '';
			}
			renderall();
		});
	});
</script>