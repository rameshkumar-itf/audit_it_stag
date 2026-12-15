<?php 
$rootDir = 'plumbers/';


$userid 		  = $userdata['id'];
$username 		  = $userdata['name'];
$firstname		  = $userdata['firstname'];
$surname		  = $userdata['surname'];
$designation 	  = $userdata['designation'];
$approvalstatus   = $userdata['approvalstatus'];
$type 		 	  = $userdata['type']; 
$formstatus  	  = $userdata['formstatus']; 
$file1  		  = $userdata['file1']; 
$file2  		  = $userdata['file2']; 
$registrationno   = $userdata['registration_no']; 
$expirydate 	  = $userdata['expirydate']; 
$mobile_phone	  = $userdata['mobile_phone'];
$status  		  = $userdata['status']; 
$company_approval = $userdata['c_approvalstatus'];
$email 			  = $userdata['email'];
$password 		  = '';//$userdata['password_raw'];
$lms_registration = $userdata['lms_registration'];
$lms_status 	  = $userdata['lms_status'];

$menu 				= '1';
if(count($permission) > 0)
{
	$readpermission 	= explode(',', $permission['readpermission']);
	$writepermission 	= explode(',', $permission['writepermission']);
	$parent 			= explode(',', $permission['parent']);
	$menu 				= '2';
}

if($type=='3')
{
	$filepath				= base_url().'assets/uploads/plumber/'.$userid.'/';
	$pdfimg 				= base_url().'assets/images/pdf.png';
	$profileimg 			= base_url().'assets/images/profile.jpg';
	
	if($file2!='')
	{
		$explodefile2 	= explode('.', $file2);
		$extfile2 		= array_pop($explodefile2);
		$photoidimg 	= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$file2;
		$photoidurl		= $filepath.$file2;
	}
	else
	{
		$photoidimg 	= $profileimg;
		$photoidurl		= 'javascript:void(0);';
	}
}
$iopsa_link = base_url().$this->rootDir.'plumber/lms/index'; $target='';
if ($lms_status =='0' && $lms_registration =='1') {
	$iopsa_link = base_url().$this->rootDir.'plumber/lms/index';
}
elseif ($lms_status =='1' && $lms_registration =='1')
{
	$iopsa_link = base_url().$this->rootDir.'plumber/lms/index/iopsa_autologin';
	$target='target="_blank"';
}

// $plumberstatus = !empty($plumber_status_sidebar) ? $plumber_status_sidebar['plumber_status'] : 'Active';
$plumberstatus = $plumber_status_sidebar['plumber_status'] ?? '1';
$statusClass = in_array($plumberstatus, ['1', '7', '8']) ? 'green-status-dot' : 'red-status-dot';
$pss_level_color = !empty($plumber_status_sidebar) ? $plumber_status_sidebar['pss_level_color'] : '#22c55e';

/* ------------------------------------------------------------------
 * NEW SIDEBAR (02-11-2026) – helpers only, no change to the logic above
 * ------------------------------------------------------------------ */
$sb_uri      = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
$sb_doc_type = isset($_GET['type']) ? strtolower(trim($_GET['type'])) : '';      // legacy ?type= flag (no longer used for active state)
$sb_is       = function ($needle) use ($sb_uri) { return $needle !== '' && strpos($sb_uri, $needle) !== false; };

// Menu links (existing routes preserved). PSAN / SAP open the same Document
// Centre page with a ?type= flag – point these at their own routes once they exist.
$sb_links = [
	'dashboard'   => base_url().'plumber/dashboard/index',
	'documentcenter'=> base_url().'plumber/documentcenter/index',
	'coc'         => base_url().'plumber/cocstatement/index',
	'psan'        => base_url().'plumber/psanstatement/index',
	'sap'         => base_url().'plumber/sapstatement/index',
	'audit'       => base_url().'plumber/auditstatement/index',
	'learninghub' => base_url().'plumber/learninghub/index', 
	'pss'         => base_url().'plumber/professionalstandingstatus/index',
	'fps'         => base_url().'plumber/fieldperformancestatus/index',
	'cpd'         => base_url().'plumber/mycpd/index',
	'recognition' => base_url().'plumber/professionalbonusscore/index',
	'accounts'    => base_url().'plumber/myaccounts/index',
	'profile'     => base_url().'plumber/profile/index',
	'switch'      => base_url().'authentication/logout/switchuser',
	'pirb'        => base_url().'plumber/lms/index/pirbonline_autologin',
	'psandemo'    => base_url().'plumber/psandemo/index',   // PSAN demo 12-11-2026 (full screen, Back returns here)
	'logout'      => base_url('authentication/logout'),
];

// Active states
$sb_active = [
	'dashboard'   => $sb_is('plumber/dashboard'),
	'documentcenter'  => $sb_is('plumber/documentcenter'),
	'coc'         => $sb_is('plumber/cocstatement'),
	'psan'        => $sb_is('plumber/psanstatement'),
	'sap'         => $sb_is('plumber/sapstatement'),
	'audit'       => $sb_is('plumber/auditstatement'),
	'learninghub' => $sb_is('plumber/learninghub/index'), 
	'pss'         => $sb_is('plumber/professionalstandingstatus'),
	'fps'         => $sb_is('plumber/fieldperformancestatus'),
	'cpd'         => $sb_is('plumber/mycpd'),
	'recognition' => $sb_is('plumber/professionalbonusscore'),
	'accounts'    => $sb_is('plumber/myaccounts'),
	'profile'     => $sb_is('plumber/profile'),
];
// Document Centre is highlighted + expanded on its own page AND on any COC / PSAN / SAP page.
// The sub-items are only active on their own page (none active on the Document Centre page itself).
$sb_docs_open     = $sb_active['documentcenter'] || $sb_active['coc'] || $sb_active['psan'] || $sb_active['sap'];
$sb_metrics_open  = $sb_active['pss'] || $sb_active['fps'] || $sb_active['cpd'] || $sb_active['recognition'];
$sb_accounts_open = $sb_active['accounts'] || $sb_active['profile'];
$sb_show_docs     = ($designation == '4' || $designation == '6');
$sb_has_photo     = !empty($photoidimg);
?>

<!-- ==========================================================================
     NEW SIDEBAR ICONS (stroke icons – colour comes from CSS "currentColor")
     ========================================================================== -->
<svg style="display:none;" xmlns="http://www.w3.org/2000/svg">
	<symbol id="sbi-dashboard" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></symbol>
	<symbol id="sbi-folder" viewBox="0 0 24 24"><path d="M3 7V5a2 2 0 0 1 2-2h5l2 3h7a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/><path d="M3 9h18"/></symbol>
	<symbol id="sbi-clipboard" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="18" rx="2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="m8 11 1 1 2-2m2 1h3m-8 6 1 1 2-2m2 1h3"/></symbol>
	<symbol id="sbi-shield" viewBox="0 0 24 24"><path d="m12 2 8 3v6c0 5-4 9-8 11-4-2-8-6-8-11V5l8-3Z"/><path d="m8 12 3 3 5-6"/></symbol>
	<symbol id="sbi-trend" viewBox="0 0 24 24"><path d="M3 3v18h18M7 15l4-5 4 3 5-7m-5 0h5v5"/></symbol>
	<symbol id="sbi-cpd" viewBox="0 0 24 24"><path d="m2 9 10-5 10 5-10 5L2 9Zm4 2v6c3 3 9 3 12 0v-6m4-2v8"/></symbol>
	<symbol id="sbi-award" viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="m8 14-2 8 6-3 6 3-2-8m-4-9 1 2 2 .3-1.5 1.5.4 2.2-1.9-1-1.9 1 .4-2.2L9 7.3l2-.3 1-2Z"/></symbol>
	<symbol id="sbi-wallet" viewBox="0 0 24 24"><path d="M20 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1H5a2 2 0 0 1-2-2"/><path d="M21 11h-6v6h6"/><circle cx="17" cy="14" r=".6"/></symbol>
	<symbol id="sbi-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 22v-3a8 8 0 0 1 16 0v3"/></symbol>
	<symbol id="sbi-diamond" viewBox="0 0 24 24"><path d="M12 3l9 9-9 9-9-9 9-9Z"/></symbol>
	<symbol id="sbi-external" viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></symbol>
	<symbol id="sbi-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></symbol>
	<symbol id="sbi-swap" viewBox="0 0 24 24"><path d="M17 3 21 7l-4 4M21 7H7M7 21l-4-4 4-4M3 17h14"/></symbol>
	<symbol id="sbi-edit" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></symbol>
	<symbol id="sbi-chevron" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
	<symbol id="sbi-pin" viewBox="0 0 24 24"><path d="m16 3 5 5-4 1-4 4-1 4-5-5 4-1 4-4zM7 17l-4 4"/></symbol>
	<symbol id="sbi-demo" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="m10 8 5 2.5-5 2.5V8ZM8 21h8m-4-4v4"/></symbol>
	<!-- Leaning Hub ICON -->
    <symbol id="sbi-book" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 4h6a4 4 0 0 1 3 2 4 4 0 0 1 3-2h6v15h-6a4 4 0 0 0-3 2 4 4 0 0 0-3-2H3Z M12 6v15"></path></symbol>
</svg>

<?php /* Apply the saved "pinned" state before the sidebar paints, so there is no flash/animation on page load */ ?>
<script>
(function () {
	var b = document.body; if (!b) { return; }
	b.classList.add('sb-preload');
	try {
		if (localStorage.getItem('auditit.sidebar.pinned') === '1' && window.innerWidth > 768) { b.classList.add('sb-pinned'); }
	} catch (e) {}
})();
</script>

<div class="sidebar-wrapper">
	<aside class="app-sidebar" id="appSidebar" aria-label="Main navigation">

		<?php if ($approvalstatus=='1'){ ?>

		<!-- ================= PROFILE ================= -->
		<section class="sb-profile">
			<button type="button" class="sb-pin" id="sbPin" aria-pressed="false" aria-label="Pin navigation open" title="Pin navigation open">
				<svg aria-hidden="true"><use href="#sbi-pin"></use></svg>
			</button>
			<div class="sidebar_profile">

			<?php if ($sb_has_photo): ?>
				<a data-lightbox="img" href="<?php echo $photoidimg; ?>" class="lb-initialized sb-avatar" style="background-color:<?= $pss_level_color; ?>">
					<img src="<?php echo $photoidimg; ?>" alt="Profile Image" class="rounded-circle">
					<div class="rounded-circle <?= $statusClass ?>"></div>
				</a>
			<?php else: ?>
				<span class="sb-avatar sb-avatar--empty" style="background-color:<?= $pss_level_color; ?>">
					<span class="sb-avatar__blank"></span>
					<div class="rounded-circle <?= $statusClass ?>"></div>
				</span>
			<?php endif; ?>

			<div class="sb-profile__meta">
				<strong class="sb-profile__name"><?php echo $firstname; ?></strong>
				<strong class="sb-profile__name sb-profile__name--last"><?php echo $surname; ?></strong>
				<small>
					<svg preserveAspectRatio="none" overflow="visible" style="display: block;" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg"> <g id="Icons" clip-path="url(#clip0_0_2459)"> <path id="Vector" d="M1.78571 0C1.1942 0 0.714286 0.503906 0.714286 1.125V10.875C0.714286 11.4961 1.1942 12 1.78571 12H3.92857V10.125C3.92857 9.50391 4.40848 9 5 9C5.59152 9 6.07143 9.50391 6.07143 10.125V12H8.21429C8.8058 12 9.28571 11.4961 9.28571 10.875V1.125C9.28571 0.503906 8.8058 0 8.21429 0H1.78571ZM2.14286 5.625C2.14286 5.41875 2.30357 5.25 2.5 5.25H3.21429C3.41071 5.25 3.57143 5.41875 3.57143 5.625V6.375C3.57143 6.58125 3.41071 6.75 3.21429 6.75H2.5C2.30357 6.75 2.14286 6.58125 2.14286 6.375V5.625ZM4.64286 5.25H5.35714C5.55357 5.25 5.71429 5.41875 5.71429 5.625V6.375C5.71429 6.58125 5.55357 6.75 5.35714 6.75H4.64286C4.44643 6.75 4.28571 6.58125 4.28571 6.375V5.625C4.28571 5.41875 4.44643 5.25 4.64286 5.25ZM6.42857 5.625C6.42857 5.41875 6.58929 5.25 6.78571 5.25H7.5C7.69643 5.25 7.85714 5.41875 7.85714 5.625V6.375C7.85714 6.58125 7.69643 6.75 7.5 6.75H6.78571C6.58929 6.75 6.42857 6.58125 6.42857 6.375V5.625ZM2.5 2.25H3.21429C3.41071 2.25 3.57143 2.41875 3.57143 2.625V3.375C3.57143 3.58125 3.41071 3.75 3.21429 3.75H2.5C2.30357 3.75 2.14286 3.58125 2.14286 3.375V2.625C2.14286 2.41875 2.30357 2.25 2.5 2.25ZM4.28571 2.625C4.28571 2.41875 4.44643 2.25 4.64286 2.25H5.35714C5.55357 2.25 5.71429 2.41875 5.71429 2.625V3.375C5.71429 3.58125 5.55357 3.75 5.35714 3.75H4.64286C4.44643 3.75 4.28571 3.58125 4.28571 3.375V2.625ZM6.78571 2.25H7.5C7.69643 2.25 7.85714 2.41875 7.85714 2.625V3.375C7.85714 3.58125 7.69643 3.75 7.5 3.75H6.78571C6.58929 3.75 6.42857 3.58125 6.42857 3.375V2.625C6.42857 2.41875 6.58929 2.25 6.78571 2.25Z" fill="white"/> </g> <defs> <clipPath id="clip0_0_2459"> <rect width="10" height="12" fill="white"/> </clipPath> </defs> </svg>
					<span>Reg No: <?php echo $registrationno; ?></span>
				</small>
				<small>
					<svg preserveAspectRatio="none" overflow="visible" style="display: block;" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg"> <g id="Icons" clip-path="url(#clip0_0_2459)"> <path id="Vector" d="M1.78571 0C1.1942 0 0.714286 0.503906 0.714286 1.125V10.875C0.714286 11.4961 1.1942 12 1.78571 12H3.92857V10.125C3.92857 9.50391 4.40848 9 5 9C5.59152 9 6.07143 9.50391 6.07143 10.125V12H8.21429C8.8058 12 9.28571 11.4961 9.28571 10.875V1.125C9.28571 0.503906 8.8058 0 8.21429 0H1.78571ZM2.14286 5.625C2.14286 5.41875 2.30357 5.25 2.5 5.25H3.21429C3.41071 5.25 3.57143 5.41875 3.57143 5.625V6.375C3.57143 6.58125 3.41071 6.75 3.21429 6.75H2.5C2.30357 6.75 2.14286 6.58125 2.14286 6.375V5.625ZM4.64286 5.25H5.35714C5.55357 5.25 5.71429 5.41875 5.71429 5.625V6.375C5.71429 6.58125 5.55357 6.75 5.35714 6.75H4.64286C4.44643 6.75 4.28571 6.58125 4.28571 6.375V5.625C4.28571 5.41875 4.44643 5.25 4.64286 5.25ZM6.42857 5.625C6.42857 5.41875 6.58929 5.25 6.78571 5.25H7.5C7.69643 5.25 7.85714 5.41875 7.85714 5.625V6.375C7.85714 6.58125 7.69643 6.75 7.5 6.75H6.78571C6.58929 6.75 6.42857 6.58125 6.42857 6.375V5.625ZM2.5 2.25H3.21429C3.41071 2.25 3.57143 2.41875 3.57143 2.625V3.375C3.57143 3.58125 3.41071 3.75 3.21429 3.75H2.5C2.30357 3.75 2.14286 3.58125 2.14286 3.375V2.625C2.14286 2.41875 2.30357 2.25 2.5 2.25ZM4.28571 2.625C4.28571 2.41875 4.44643 2.25 4.64286 2.25H5.35714C5.55357 2.25 5.71429 2.41875 5.71429 2.625V3.375C5.71429 3.58125 5.55357 3.75 5.35714 3.75H4.64286C4.44643 3.75 4.28571 3.58125 4.28571 3.375V2.625ZM6.78571 2.25H7.5C7.69643 2.25 7.85714 2.41875 7.85714 2.625V3.375C7.85714 3.58125 7.69643 3.75 7.5 3.75H6.78571C6.58929 3.75 6.42857 3.58125 6.42857 3.375V2.625C6.42857 2.41875 6.58929 2.25 6.78571 2.25Z" fill="white"/> </g> <defs> <clipPath id="clip0_0_2459"> <rect width="10" height="12" fill="white"/> </clipPath> </defs> </svg>
					<span>Renewal <?php echo date('d/m/Y', strtotime($expirydate)); ?></span>
				</small>
			</div>
			</div>
		</section>

		<!-- ================= NAVIGATION ================= -->
		<nav class="sb-nav" id="sidebarnav">
			<ul>
				<li>
					<a class="sb-item<?php echo $sb_active['dashboard'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['dashboard']; ?>" title="Dashboard">
						<svg class="sb-ico" aria-hidden="true"><use href="#sbi-dashboard"></use></svg>
						<span class="sb-label">Dashboard</span>
					</a>
				</li>

				<?php if ($sb_show_docs){ ?>
				<!-- Document Centre (COC / PSAN / SAP) -->
				<li class="sb-item--parent<?php echo $sb_docs_open ? ' is-open' : ''; ?>">
					<a class="sb-item<?php echo $sb_docs_open ? ' is-active' : ''; ?>" href="<?php echo $sb_links['documentcenter']; ?>" title="Document Centre">
						<svg class="sb-ico" aria-hidden="true"><use href="#sbi-folder"></use></svg>
						<span class="sb-label">Document Centre</span>
						<button type="button" class="sb-item__chev" aria-controls="sb-docs-submenu" aria-expanded="<?php echo $sb_docs_open ? 'true' : 'false'; ?>" aria-label="Toggle Document Centre menu">
						<svg class="sb-chev" aria-hidden="true"><use href="#sbi-chevron"></use></svg>
					</button>
					</a>
					
					<ul class="sb-submenu sb-submenu--docs" id="sb-docs-submenu">
						<li><a href="<?php echo $sb_links['coc']; ?>"  class="<?php echo $sb_active['coc']  ? 'is-active' : ''; ?>">COC</a></li>
						<li><a href="<?php echo $sb_links['psan']; ?>" class="<?php echo $sb_active['psan'] ? 'is-active' : ''; ?>">PSAN</a></li>
						<li><a href="<?php echo $sb_links['sap']; ?>"  class="<?php echo $sb_active['sap']  ? 'is-active' : ''; ?>">SAP</a></li>
					</ul>
				</li>

				<li>
					<a class="sb-item<?php echo $sb_active['audit'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['audit']; ?>" title="Audit statements">
						<svg class="sb-ico" aria-hidden="true"><use href="#sbi-clipboard"></use></svg>
						<span class="sb-label">Audit statements</span>
					</a>
				</li>
				
				<?php } ?>
				<li>
					<a class="sb-item<?php echo $sb_active['learninghub'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['learninghub']; ?>" title="Learning Hub">
						<svg class="sb-ico" aria-hidden="true"><use href="#sbi-book"></use></svg>
						<span class="sb-label">Learning Hub</span>
					</a>
				</li>

				<!-- PSAN demo 12-11-2026: every plumber, also when the Document Centre menu is not shown -->
				<!-- <li>
					<a class="sb-item" href="<?php echo $sb_links['psandemo']; ?>" title="PSAN demo">
						<svg class="sb-ico" aria-hidden="true"><use href="#sbi-demo"></use></svg>
						<span class="sb-label">PSAN demo</span>
					</a>
				</li> -->

				<!-- Metrics group -->
				<li class="sb-group<?php echo $sb_metrics_open ? ' is-open' : ''; ?>">
					<button type="button" class="sb-group__toggle" aria-controls="sb-metrics" aria-expanded="<?php echo $sb_metrics_open ? 'true' : 'false'; ?>">
						<span>Metrics</span>
						<svg class="sb-chev" aria-hidden="true"><use href="#sbi-chevron"></use></svg>
					</button>
					<ul class="sb-submenu" id="sb-metrics">
						<li>
							<a class="sb-item<?php echo $sb_active['pss'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['pss']; ?>" title="Professional Status">
								<svg class="sb-ico" aria-hidden="true"><use href="#sbi-shield"></use></svg>
								<span class="sb-label">Professional Status</span>
							</a>
						</li>
						<li>
							<a class="sb-item<?php echo $sb_active['fps'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['fps']; ?>" title="Field Performance">
								<svg class="sb-ico" aria-hidden="true"><use href="#sbi-trend"></use></svg>
								<span class="sb-label">Field Performance</span>
							</a>
						</li>
						<li>
							<a class="sb-item<?php echo $sb_active['cpd'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['cpd']; ?>" title="My CPD">
								<svg class="sb-ico" aria-hidden="true"><use href="#sbi-cpd"></use></svg>
								<span class="sb-label">My CPD</span>
							</a>
						</li>
						<li>
							<a class="sb-item<?php echo $sb_active['recognition'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['recognition']; ?>" title="Professional Recognition">
								<svg class="sb-ico" aria-hidden="true"><use href="#sbi-award"></use></svg>
								<span class="sb-label">Professional Recognition</span>
							</a>
						</li>
					</ul>
				</li>

				<!-- Accounts group -->
				<li class="sb-group<?php echo $sb_accounts_open ? ' is-open' : ''; ?>">
					<button type="button" class="sb-group__toggle" aria-controls="sb-accounts" aria-expanded="<?php echo $sb_accounts_open ? 'true' : 'false'; ?>">
						<span>Accounts</span>
						<svg class="sb-chev" aria-hidden="true"><use href="#sbi-chevron"></use></svg>
					</button>
					<ul class="sb-submenu" id="sb-accounts">
						<li>
							<a class="sb-item<?php echo $sb_active['accounts'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['accounts']; ?>" title="My Accounts">
								<svg class="sb-ico" aria-hidden="true"><use href="#sbi-wallet"></use></svg>
								<span class="sb-label">My Accounts</span>
							</a>
						</li>
						<li>
							<a class="sb-item<?php echo $sb_active['profile'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['profile']; ?>" title="My Profile">
								<svg class="sb-ico" aria-hidden="true"><use href="#sbi-user"></use></svg>
								<span class="sb-label">My Profile</span>
							</a>
						</li>
					</ul>
				</li>
			</ul>
		</nav>

		<!-- ================= FOOTER ================= -->
		<?php if ($registrationno !='') { ?>
			<input type="hidden" name="email" value="<?php echo $email; ?>">
			<input type="hidden" name="usersplumberid" value="<?php echo $userid ?>">

			<footer class="sb-footer">
				<a class="sb-item cus_li_name" href="<?php echo $sb_links['switch']; ?>" style="display:none;" title="Switch to Company">
					<svg class="sb-ico" aria-hidden="true"><use href="#sbi-swap"></use></svg>
					<span class="sb-label">Switch to Company</span>
				</a>

				<a class="sb-item cus_li_name" href="<?php echo $iopsa_link; ?>" email="<?php echo $email ?>" password="<?php echo $password ?>" <?php echo $target; ?> title="IOPSA Training">
					<span class="sb-ico" aria-hidden="true">◇</span>
					<span class="sb-label">IOPSA Training</span>
				</a>

				<a class="sb-item cus_li_name" id="pirblmssubmit" href="<?php echo $sb_links['pirb']; ?>" email="<?php echo $email ?>" password="<?php echo $password ?>" target="_blank" title="PIRB Online">
					<span class="sb-ico" aria-hidden="true">↗</span>
					<span class="sb-label">PIRB Online</span>
				</a>

				<a class="sb-item sb-item--logout" href="<?php echo $sb_links['logout']; ?>" title="Logout">
					<span class="sb-ico" aria-hidden="true">↪</span>
					<span class="sb-label">Logout</span>
				</a>
			</footer>
		<?php } ?>

		<!-- Social icons (kept hidden, as before) -->
		<div class="sb-social" style="display:none;">
			<a href="https://www.facebook.com/PIRBSA" target="_blank"><i class="fa-brands fa-facebook"></i></a>
			<a href="https://twitter.com/PIRBSA" target="_blank"><i class="fa-brands fa-twitter"></i></a>
			<a href="https://www.youtube.com/@pirb2765" target="_blank"><i class="fa-brands fa-youtube"></i></a>
			<a href="https://www.instagram.com/pirbsa" target="_blank"><i class="fa-brands fa-instagram"></i></a>
		</div>

		<?php } else { ?>

		<!-- ================= NOT YET APPROVED ================= -->
		<section class="sb-profile">
			<button type="button" class="sb-pin" id="sbPin" aria-pressed="false" aria-label="Pin navigation open" title="Pin navigation open">
				<svg aria-hidden="true"><use href="#sbi-pin"></use></svg>
			</button>
			<?php if ($sb_has_photo): ?>
				<a data-lightbox="img" href="<?php echo $photoidimg; ?>" class="lb-initialized sb-avatar" style="background-color:<?= $pss_level_color; ?>">
					<img src="<?php echo $photoidimg; ?>" alt="Profile Image" class="rounded-circle">
				</a>
			<?php else: ?>
				<span class="sb-avatar sb-avatar--empty"><span class="sb-avatar__blank"></span></span>
			<?php endif; ?>
			<div class="sb-profile__meta">
				<strong class="sb-profile__name"><?php echo $firstname; ?></strong>
				<strong class="sb-profile__name sb-profile__name--last"><?php echo $surname; ?></strong>
			</div>
		</section>

		<nav class="sb-nav">
			<ul>
				<?php if($formstatus=='1'){ ?>
				<li>
					<a class="sb-item cus_li_name" href="<?php echo $sb_links['switch']; ?>" title="Switch to Company">
						<svg class="sb-ico" aria-hidden="true"><use href="#sbi-swap"></use></svg>
						<span class="sb-label">Switch to Company</span>
					</a>
				</li>
				<?php } ?>
				<li>
					<a class="sb-item<?php echo $sb_active['profile'] ? ' is-active' : ''; ?>" href="<?php echo $sb_links['profile']; ?>" title="Edit Profile">
						<svg class="sb-ico" aria-hidden="true"><use href="#sbi-edit"></use></svg>
						<span class="sb-label">Edit Profile</span>
					</a>
				</li>
			</ul>
		</nav>

		<footer class="sb-footer">
			<a class="sb-item sb-item--logout" href="<?php echo $sb_links['logout']; ?>" title="Logout">
				<svg class="sb-ico" aria-hidden="true"><use href="#sbi-logout"></use></svg>
				<span class="sb-label">Logout</span>
			</a>
		</footer>

		<?php } ?>
	</aside>

	<div class="sb-backdrop" id="sbBackdrop" aria-hidden="true"></div>
</div>

<script>
/* ==========================================================================
   SIDEBAR BEHAVIOUR
   - Unpinned : compact rail, expands on hover / focus, collapses on leave
   - Pinned   : stays expanded, content is pushed right (body.sb-pinned)
   - Groups   : hover opens the submenu, click on the chevron/title toggles it
   - Mobile   : off-canvas drawer, opened with the header menu button
   ========================================================================== */
(function () {
	'use strict';

	var body     = document.body;
	var sb       = document.getElementById('appSidebar');
	if (!sb) { return; }

	var pinBtn   = document.getElementById('sbPin');
	var backdrop = document.getElementById('sbBackdrop');
	var KEY      = 'auditit.sidebar.pinned';
	var mqMobile = window.matchMedia('(max-width: 768px)');
	var mqHover  = window.matchMedia('(hover: hover)');
	var pinned   = false;
	var leaveTimer = null;

	function isMobile()   { return mqMobile.matches; }
	function canHover()   { return mqHover.matches; }
	function isOpen()     { return sb.classList.contains('is-open'); }

	function updateSidebarPadding() {
    var hasScrollbar = sb.scrollHeight > sb.clientHeight;

    sb.classList.toggle('has-scrollbar', hasScrollbar);
}

// Check after page rendering
requestAnimationFrame(updateSidebarPadding);

// Recheck when sidebar content changes
var sidebarObserver = new MutationObserver(function () {
    requestAnimationFrame(updateSidebarPadding);
});

sidebarObserver.observe(sb, {
    childList: true,
    subtree: true,
    attributes: true,
    attributeFilter: ['class']
});

// Recheck when window size changes
window.addEventListener('resize', updateSidebarPadding);

// Recheck after sidebar animation
sb.addEventListener('transitionend', updateSidebarPadding);

	/* Keep the sidebar just below the fixed header, whatever its real height is */
	function syncHeaderHeight() {
		var h = document.querySelector('nav.hearder-main');
		if (h && h.offsetHeight) {
			document.documentElement.style.setProperty('--app-header-h', h.offsetHeight + 'px');
		}
	}

	function open() {
		clearTimeout(leaveTimer);
		sb.classList.add('is-open');
		if (isMobile()) { body.classList.add('sb-mobile-open'); }
	}

	function close(force) {
		if (pinned && !isMobile() && !force) { return; }
		sb.classList.remove('is-open');
		body.classList.remove('sb-mobile-open');
	}

	function setPinned(value, persist) {
		pinned = !!value;
		body.classList.toggle('sb-pinned', pinned && !isMobile());
		if (pinBtn) {
			pinBtn.setAttribute('aria-pressed', pinned ? 'true' : 'false');
			pinBtn.setAttribute('aria-label', pinned ? 'Unpin navigation' : 'Pin navigation open');
			pinBtn.setAttribute('title',      pinned ? 'Unpin navigation' : 'Pin navigation open');
		}
		if (persist !== false) {
			try { localStorage.setItem(KEY, pinned ? '1' : '0'); } catch (e) {}
		}
		if (pinned) { open(); }
		else if (!sb.matches(':hover') && !sb.contains(document.activeElement)) { close(true); }
	}

	/* ---------- initial state ---------- */
	syncHeaderHeight();
	var saved = false;
	try { saved = localStorage.getItem(KEY) === '1'; } catch (e) {}
	setPinned(saved, false);

	/* ---------- pin button ---------- */
	if (pinBtn) {
		pinBtn.addEventListener('click', function (e) {
			e.preventDefault();
			e.stopPropagation();
			setPinned(!pinned);
		});
	}

	/* ---------- hover expand / collapse (unpinned, desktop & tablet) ---------- */
	sb.addEventListener('mouseenter', function () {
		if (isMobile() || !canHover()) { return; }
		open();
	});
	sb.addEventListener('mouseleave', function () {
		if (isMobile() || !canHover()) { return; }
		leaveTimer = setTimeout(function () { close(); }, 120);
	});

	/* ---------- keyboard: expand while something inside has focus ---------- */
	sb.addEventListener('focusin', function () { if (!isMobile()) { open(); } });
	sb.addEventListener('focusout', function () {
		setTimeout(function () {
			if (!sb.contains(document.activeElement) && !sb.matches(':hover')) { close(); }
		}, 0);
	});

	/* ---------- touch devices (no hover): first tap on the rail expands it ---------- */
	sb.addEventListener('click', function (e) {
		if (isMobile() || canHover() || isOpen()) { return; }
		var link = e.target.closest('a, button');
		if (link && link.classList.contains('sb-pin')) { return; }
		e.preventDefault();
		e.stopPropagation();
		open();
	}, true);

	document.addEventListener('click', function (e) {
		if (!isOpen() || pinned || sb.contains(e.target)) { return; }
		var toggle = e.target.closest('button.menu-toggle');
		if (toggle) { return; }
		if (isMobile() || !canHover()) { close(true); }
	});

	/* ---------- collapsible groups (Metrics / Accounts) ---------- */
	function setGroup(group, openIt) {
		group.classList.toggle('is-open', openIt);
		var btn = group.querySelector('.sb-group__toggle, .sb-item__chev');
		if (btn) { btn.setAttribute('aria-expanded', openIt ? 'true' : 'false'); }
	}

	Array.prototype.forEach.call(sb.querySelectorAll('.sb-group'), function (group) {
		var btn = group.querySelector('.sb-group__toggle');
		if (!btn) { return; }

		// Click toggles (this is the "collapse" action)
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			if (!isOpen()) { open(); setGroup(group, true); return; }
			setGroup(group, !group.classList.contains('is-open'));
		});

		// Hovering the title opens the submenu automatically
		btn.addEventListener('mouseenter', function () {
			if (!canHover() || !isOpen()) { return; }
			setGroup(group, true);
		});
	});

	/* ---------- Document Centre (link + chevron + submenu) ---------- */
	Array.prototype.forEach.call(sb.querySelectorAll('.sb-item--parent'), function (parent) {
		var chev = parent.querySelector('.sb-item__chev');
		var link = parent.querySelector(':scope > .sb-item');

		if (chev) {
			chev.addEventListener('click', function (e) {
				e.preventDefault();
				e.stopPropagation();
				if (!isOpen()) { open(); setGroup(parent, true); return; }
				setGroup(parent, !parent.classList.contains('is-open'));
			});
		}
		if (link) {
			link.addEventListener('mouseenter', function () {
				if (!canHover() || !isOpen()) { return; }
				setGroup(parent, true);
			});
		}
	});

	/* ---------- header hamburger (button.menu-toggle, visible on <= 1024px) ---------- */
	Array.prototype.forEach.call(document.querySelectorAll('button.menu-toggle'), function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			if (isMobile()) {
				isOpen() ? close(true) : open();
			} else {
				setPinned(!pinned);
			}
		});
	});

	/* ---------- mobile backdrop / escape ---------- */
	if (backdrop) { backdrop.addEventListener('click', function () { close(true); }); }
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && isOpen() && (isMobile() || !pinned)) { close(true); }
	});

	/* ---------- breakpoint changes ---------- */
	function onBreakpoint() {
		if (isMobile()) {
			body.classList.remove('sb-pinned');
			close(true);
		} else {
			body.classList.remove('sb-mobile-open');
			body.classList.toggle('sb-pinned', pinned);
			if (pinned) { open(); } else { close(true); }
		}
		syncHeaderHeight();
	}
	if (mqMobile.addEventListener) { mqMobile.addEventListener('change', onBreakpoint); }
	else if (mqMobile.addListener) { mqMobile.addListener(onBreakpoint); }
	window.addEventListener('resize', syncHeaderHeight);

	/* ---------- enable transitions after first paint ---------- */
	window.requestAnimationFrame(function () {
		window.requestAnimationFrame(function () { body.classList.remove('sb-preload'); });
	});
})();
</script>
