
<style>

.p-point {
    font-size: 37px;
    font-weight: 800;
    color: #dd8102;
    text-wrap: nowrap;
    margin-left: -19px;
}

.circular-progress .p_h_Progress {
    top: 48%;
    width: 112%;
    position: absolute;
    transform: translateY(-50%);
    margin-left: -40px;
}

.hmeter.progress_h_bar_over span {
    background: #dd8102;
}

.pss-percentages {
    position: relative;
    width: 100%;
    margin-top: 12px;
    height: 20px;
}

.pss-percentages span {
    position: absolute;
    transform: translateX(-50%);
    font-size: 13px;
    font-weight: 500;
    color: #6b6b6b;
    white-space: nowrap;
}

.reward_type {
    font-size: 14px;
    font-weight: 600;
}

.circular-progress .title-wrapper span.reward_type.level-current {
    font-size: 13px;
    margin-top: -2px;
    font-weight: 700;
}

.circular-progress .title-wrapper span.reward_type {
    text-transform: uppercase;
}

.fps-percentage,.cpd-percentage{
    font-size: 14px;
    font-weight: 700;
}

    .status-count {
        display: flex;
        gap: 6px;
        padding: 0;
    }

    .status-count button.list {
        text-wrap: wrap;
        height: 54px;
        color: #000;
        font-family: Poppins;
        font-size: 12px;
        text-wrap: nowrap;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        border-radius: 9px;

        background: #fff;
        flex: 1;
    }

    .status-count button.list span {

        font-family: Poppins;
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        display: block;
        line-height: normal;
        margin-top: 5px;
    }

    .status-count button.list.active span {
        color: #fff;
    }

    .coc-status {
        color: #000;
        font-family: Poppins;
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
    }

    .circular-progress .progress-wrapper {
        overflow: hidden;
        position: relative;
        padding: 0 15px;
        margin: 0 -15px;
    }

    h1#userPointsDisplay {
        font-size: 37px !important;
        margin: 0;
    }

    .dashboard .statement .card .coc-statement table tbody tr td.cos-status {
        font-size: 12px;
    }

    @media screen and (max-width: 1400px) {

        h1#userPointsDisplay {
            font-size: 30px !important;
        }

        .pss-percentage {
            font-size: 10px !important;
        }

        span.p-point {
            font-size: 28px !important;
        }

        .reward-status .text-label {
            font-size: 8px !important;
        }
    }

    .bg-brown{
        background-color: #806a50 !important;
        color: #fff !important;
        border: 1px solid #806a50 !important;
    }

    .bg-blue{
        background-color: #7fcbe7 !important;
        color: #000 !important;
        border: 1px solid #7fcbe7 !important;

    }

    .bg-green{
        background-color: #c2d07e !important;
        color: #000 !important;
        border: 1px solid #c2d07e !important;

    }

    .pss-wrapper {
        background: #fff;
        padding: 0px 20px 10px;
        border-radius: 14px;
    }

    .pss-percentage {
        font-size: 37px;
        font-weight: 700;
        color:rgb(255, 176, 0);
    }

    .pss-bar-container {
        display: flex;
        align-items: center;
        margin-top: 10px;

    }

    .pss-segment {
        height: 22px;

        position: relative;
        background: #eee;
        overflow: hidden;
        text-align: center;
    }

    .pss-segment-fill {
        height: 100%;
        background: #000;
    }

    .pss-label-top {
        font-size: 11px;
        font-weight: 500;
        text-align: center;
        margin-bottom: 5px;
    }

    .pss-label-bottom {
        font-size: 13px;
        display: flex;
        justify-content: space-between;
        margin-top: 5px;
        font-weight: 500;
    }

    .pss-label-bottom span:last-child {
        margin-right: -20px;
    }

    .fps-bar-container {
        display: flex;
        align-items: center;
        margin-top: 10px;

    }

    .fps-bar-container > div:first-child .fps-segment {
        border-radius: 15px 0 0 15px;
    }

    .fps-bar-container > div:last-child .fps-segment {
        border-radius: 0 10px 10px 0;
    }

    .fps-segment {
        height: 10px;

        position: relative;
        background: #eee;
        overflow: hidden;
        text-align: center;
    }

    .fps-segment-fill {
        height: 100%;
        background: #000;
    }

    .fps-label-top {
        font-size: 10px;
        font-weight: 400;
        text-align: left;
        padding-left: 3px;
        margin-bottom: 5px;
        color: #9CA3AF;
    }

    .fps-label-bottom {
        font-size: 10px;
        display: flex;
        justify-content: space-between;
        margin-top: 5px;
        font-weight: 400;
        color: #9CA3AF;
    }

    .fps-label-bottom span:last-child {
        margin-right: -10px;
    }

    .cpd-bar-container {
        display: flex;
        align-items: center;
        margin-top: 10px;

    }

    .cpd-bar-container > div:first-child .cpd-segment {
        border-radius: 15px 0 0 15px;
    }

    .cpd-bar-container > div:last-child .cpd-segment {
        border-radius: 0 10px 10px 0;
    }

    .cpd-segment {
        height: 10px;

        position: relative;
        background: #eee;
        overflow: hidden;
        text-align: center;
    }

    .cpd-segment-fill {
        height: 100%;
        background: #000;
    }

    .cpd-label-top {
        font-size: 10px;
        font-weight: 400;
        text-align: left;
        padding-left: 3px;
        margin-bottom: 5px;
        color: #9CA3AF;
    }

    .cpd-label-bottom {
        font-size: 10px;
        display: flex;
        justify-content: space-between;
        margin-top: 5px;
        font-weight: 400;
        color: #9CA3AF;
    }

    .cpd-label-bottom span:last-child {
        margin-right: -10px;
    }

    .prc-percentage {
        font-weight: 700;
        color: #00ADED;
    }

    .dashboard h1.heading {
        font-size: 12px !important;
    }

     #performanceCollapse {
        transition: height 0.35s ease;
    }

    .collapse {
        transition: height 0.35s ease;
    }

    .leaderboard .region-wrapper .active{
        background-color: #6e5b45;
        border-top: 1px solid #565656;
        padding: 10px;
    }

    .leaderboard .reg {
        display: none;
    }

    .coc-card {
        font-size: 12px;
    }

    .fps-wrapper .heading, .cpd-wrapper .heading {
        height: 40px;
        min-height: 40px;
        display: table-cell;
        vertical-align: middle;
    }

    .card-btn-bottom {
        padding: 0;
        margin-block: -3px;
        position: relative;
    }

    span.select2-selection.select2-selection--single {
        background-color: #71614e !important;
        border: none !important;
        color: #fff !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #fff !important;
        font-size: 13px !important;
        font-weight: 400 !important;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        color: #71614e !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        display: none !important;
    }

    .select2-dropdown {
        background-color: #71614e;
        border: none !important;
    }

    li.select2-results__option {
        color: #fff !important;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #fff;
        color: #71614e !important;
    }

    .select2-container--default .select2-results__option[aria-selected="true"] {
        color: #71614e !important;
    }

    .truncate-content {
        font-size: 13px !important;
    }

    .dashboard .tool-tip h1.tooltip-heading {
        color: #00ADED !important;
        font-size: 15px !important;
    }

    .dashboard .tool-tip .card {
        padding: 0 !important;
    }

    .col-12.statement h1 {
        font-size: 15px !important;
    }

    @media screen and (max-width: 768px) {
        .custom-padding {
            padding:0 !important;
        }
    }

    @media screen and (max-width: 640px) {
        .dataTables_wrapper .dataTables_filter {
            text-align: right !important;
        }
    }

    .card-btn-bottom button svg {
    transition: transform 0.3s ease;
    }

    .card-btn-bottom button.collapsed svg {
        transform: rotate(180deg);
    }

    .card-btn-bottom button:not(.collapsed) svg {
        transform: rotate(0deg);
    }

</style>

<?php
    $rootDir = '';

    $inprogress     = isset($audits['inprogress']) ? $audits['inprogress']['count'] : 0;
    $refixdue       = isset($audits['refixdue']) ? $audits['refixdue']['count'] : 0;
    $designation    = isset($userdata['designation']) ? $userdata['designation'] : 0;

    $myregionperformancestatus        = isset($myregionperformancestatus) ? $myregionperformancestatus : [];
    $provinces =  (isset($provinces) && (count($provinces) > 0)) ? (array_column($provinces, 'name', 'id')) : [];

    $region_html = '';
    if (!empty($myregionperformancestatus)) {
        $i = 0;
        foreach ($myregionperformancestatus as $key => $region_item) {
            if ($i > 2)
                break;

            $profile_pic = $profile_pic_wrapper = '';
            $core_path = './assets/uploads/plumber/' . $region_item['userid'] . '/' . $region_item['image'];
            if ($core_path) {
                $profile_pic = base_url() . 'assets/uploads/plumber/' . $region_item['userid'] . '/' . $region_item['image'];
                $profile_pic_wrapper = '<a data-lightbox="img" href="' . $profile_pic . '" class="lb-initialized"><img src="' . $profile_pic . '" style="width:100%;height:100%;object-fit:cover;"></a>';
            }

            $region_html .= '<div class="list row m-0 mb-2 ' . (($region_item['userid'] == $user_id) ? 'active' : '') . '">';
            $region_html .= '<div class="col-1 p-0"><span>' . ($key + 1) . '</span></div>';
            $region_html .= '<div class="col-9">';
            $region_html .= '<div class="row image-name">';
            $region_html .= '<div class="col-3 p-0">';
            $region_html .= '<span class="image">' . $profile_pic_wrapper . '</span>';
            $region_html .= '</div>';
            $region_html .= '<div class="col-8 d-grid align-items-center p-0">';
            $region_html .= '<p class="name">' .(($region_item['userid'] == $user_id) ? 'You' : $region_item['name']) . '</p>';
            $region_html .= '<span class="company">' . $region_item['company_name'] . '</span>';
            $region_html .= '</div>';
            $region_html .= '</div>';
            $region_html .= '</div>';
            $region_html .= '<div class="col-2 p-0 text-end">';

            $region_html .= '<span>' . $region_item['score'] . '%</span>';
            $region_html .= '</div>';
            $region_html .= '</div>';
            $i++;
        }
    } else {
        $region_html .= '<span>No results Found.</span>';
    }

    $pss_colors     = $this->config->item('pss_colors');
    $pss_level     = $overall['psslevel'];
    $highlight_level = ($pss_level) ? $pss_level : '';
    $pssScore           = $overall['overallScore'] ?? 0;

    $fps_colors     = $this->config->item('fps_colors');
    $fpsLevel       = $overall['fps_level'] ?? 'Poor';
    $fpsScore   = $overall['field_performance_score'] ?? 0;

    $fpsLevels = [];

    foreach ($fps_levels as $row) {

        $fpsLevels[] = [
            "name"  =>  $row['level_name'],
            "value" => $row['level_value'],
            "color" => $fps_colors[$row['level_name']] ?? "#CCCCCC"
        ];
    }

    $cpsColors = $this->config->item('cpd_colors');
    $cpdScore = $overall['cpd_point_score'] ?? 0;
    $cpdLevel = $overall['cpd_level'] ?? "Inactive";

    $cpdlevels = [];
    $previousEnd = 0;

    foreach ($cpd_rewards as $lvl) {

        $cpd_reward = $lvl["reward_level"];

        $cpdlevels[] = [
            "reward_level" => $lvl["reward_level"],
            "start"        => $previousEnd,
            "end"          => $lvl["points"],
            "color"        => isset($colors[$cpd_reward]) ? $colors[$cpd_reward] : "#f3f3f3"
        ];

        $previousEnd = $lvl["points"];
    }

    $bonusScore = $overall['bonus_score'] ?? 0;

    $plumberstatus 			 = $userdetails['plumberstatus'];

    $mobile_phone 			 = $userdetails['mobile_phone'];
    $userid		 			 = $user_id;

    $log_coc 				 = $logcoc;

    $VAT 					 = $settings["vat_percentage"];
    $coc_purchase_limit   	 = $userdetails["coc_purchase_limit"] == '' ? '0' : $userdetails["coc_purchase_limit"];
    $electronic_coc_log   	 = $userdetails["coc_electronic"];
    $cocpaperwork 			 = $cocpaperwork["amount"];
    $cocelectronic 			 = $cocelectronic["amount"];
    $postage 			     = $postage["amount"];
    $couriour 			     = $couriour["amount"];
    $collectedbypirb 		 = $collectedbypirb["amount"];
    $admin_allot 			 = isset($userorderstock) ? $userorderstock : '';
    if (empty($coc_count))
        $coc_count['count']  = 0;
    if (($admin_allot + $log_coc) - $coc_purchase_limit != $coc_count['count']) {
        $coc_count['count']      = "";
        $missing_count = $coc_purchase_limit - ($admin_allot + $log_coc);
        $coc_count['count']      = abs($missing_count);
    }
    $coc_counts 			 = $coc_count['count'] == '' ? '0' : $coc_count['count'];

    $regno 					 = $userdetails['registration_no'];
    if ($regno == '') {
        $disabled 		         = 'disabled="disabled"';
    } else {
        $disabled 		         = '';
    }
    $discount                = (($this->settings['cpd_mode'] == '1') ? $reward['coc_discount'] : '');

    $declared_date = !empty($userdata1['declared_at']) ? $userdata1['declared_at'] : '';
    $first_electronic_date = !empty($first_electronic['created_at']) ? $first_electronic['created_at'] : '';

    if (!empty($declared_date)) {
        $final_date = date("d/m/Y", strtotime($declared_date));
    } elseif (!empty($first_electronic_date)) {
        $final_date = date("d/m/Y", strtotime($first_electronic_date));
    } else {
        $final_date = '';
    }

    $pss_images = [
        'active' => base_url('assets/images/circular-star.svg'),
        'developing' => base_url('assets/images/medal.svg'),
        'good' => base_url('assets/images/silver-cup.svg'),
        'advanced' => base_url('assets/images/golden-crown.svg'),
        'distinguished' => base_url('assets/images/green-diamond.svg'),
    ];

?>
<div class="dashboard">
    <div class="row mt-5 px-3">
        <div class="col-lg-8 col-md-7">
            <div class="row">
                <div class="card p-4">

                    <div class="row">
                        <div class="col-12 statement">

                            <h1 class="heading mt-3 mb-3">
                               My Professional Standing
                                <span
                                    data-bs-toggle="popover"
                                    data-bs-html="true"
                                    data-bs-placement="auto"
                                    data-bs-trigger="hover focus"
                                    data-bs-custom-class="custom-popover"

                                    data-bs-title='
                                    <div style="display:flex; justify-content:space-between; align-items:center;">
                                        <span>What is My Professional Status?</span>
                                        <svg width="25" height="22" viewBox="0 0 27 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.1416 0.515676C6.37839 0.194694 6.75726 0 7.15717 0H19.786C20.1859 0 20.5648 0.189432 20.8015 0.515676L26.695 8.51392C27.0528 8.99803 27.016 9.6663 26.6161 10.1136L14.4082 23.5843C14.1714 23.8474 13.8294 24 13.4716 24C13.1138 24 12.777 23.8474 12.5349 23.5843L0.327086 10.1136C-0.0780882 9.6663 -0.10966 8.99803 0.248156 8.51392L6.1416 0.515676ZM8.16747 2.60995C7.99383 2.7415 7.94647 2.97829 8.05697 3.16246L11.0774 8.19294L3.33169 8.84017C3.11595 8.85595 2.94756 9.04012 2.94756 9.26113C2.94756 9.48213 3.11595 9.66104 3.33169 9.68209L13.4347 10.524C13.4558 10.524 13.4821 10.524 13.5031 10.524L23.6062 9.68209C23.8219 9.6663 23.9903 9.48213 23.9903 9.26113C23.9903 9.04012 23.8219 8.86121 23.6062 8.84017L15.8658 8.1982L18.8862 3.16773C18.9967 2.98356 18.9493 2.7415 18.7757 2.61522C18.602 2.48893 18.36 2.50998 18.2126 2.66784L13.4716 7.79829L8.73051 2.66257C8.58317 2.50471 8.34112 2.48367 8.16747 2.60995Z" fill="#F44F4F"/>
                                        </svg>
                                    </div>
                                    '

                                    data-bs-content='
                                    <p>Your Professional Status represents your combined professional performance and development within the PIRB system.</p>
                                        <p>It brings together your field performance (FPS) and your commitment to continuous learning (PCS) into one overall score.</p>
                                        <p>The score is weighted across both components - monitor it closely, as it reflects your overall compliance, workmanship quality, and professional engagement.</p>
                                        <p>Reminder that your status also determines your place in the PIRB Rewards Programme where higher status levels earn greater recognition and access to exclusive benefits.</p>
                                    '

                                    style="cursor:pointer;"
                                >
                                <svg width="20" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                </svg>
                            </span>
                            </h1>
                            <div class="current-level mb-3">
                                <span class="rounded-pill px-3 py-2" style="background-color:<?= $pss_colors[strtolower($pss_level)] ?>;">
                                    <?php echo ($pss_level) ? ucwords($pss_level) : 'No Level'; ?>
                                </span>
                            </div>

                                <div class="dashboard-circular-progress">
                                    <div class="img-sec">
                                        <?php foreach ($prof_rewards as $index => $prof_reward) :
                                            $level_name = strtolower($prof_reward['level']);
                                            $is_highlighted_level = ($level_name == strtolower($highlight_level));
                                            $current_level_class = ($is_highlighted_level) ? ' active' : '';
                                        ?>
                                        <div class="img-cont<?= $current_level_class; ?>">
                                            <?php if ($is_highlighted_level) : ?>
                                                <span style="text-shadow: 0px 0px 2px <?= $pss_colors[strtolower($pss_level)] ?>;">
                                                    <?php echo $pssScore ?>%
                                                </span>
                                            <?php endif; ?>
                                            <img src="<?= $pss_images[$level_name] ?>" alt="<?= $level_name ?>">
                                        </div>
                                        <?php endforeach; ?>

                                        <div class="progress--bar">
                                            <?php
                                                $barWidth = 0;
                                                $width = max(0, min($pssScore, 100));
                                                if($width == 100){
                                                    $barWidth = 100;
                                                }else{
                                                    $barWidth = $width + 20;
                                                }

                                            ?>
                                            <span class="progress-status" style="width: <?= $barWidth; ?>%;background-color: <?= $pss_colors[strtolower($highlight_level)]; ?>;"></span>
                                        </div>
                                    </div>

                                    <div class="progress-inn">
                                        <?php foreach ($prof_rewards as $index => $prof_reward) :
                                            $level_name = strtolower($prof_reward['level']);
                                            $is_highlighted_level = ($level_name == strtolower($highlight_level));
                                            $current_level_class = ($is_highlighted_level) ? ' active' : '';
                                        ?>
                                        <div class="text-sec<?= $current_level_class; ?>">
                                            <h4><?= ucfirst($level_name) ?></h4>
                                            <p><?= $prof_reward['point'] ?>%</p>
                                        </div>
                                        <?php endforeach; ?>

                                    </div>
                                </div>
                            <?php ?>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="collapse show" id="performanceCollapse" >
                                <div class="row m-0">

                                    <div class="col-lg-5">
                                        <div class="statement">
                                            <div class="fps-wrapper">

                                                <h1 class="heading m-0">
                                                    Field Performance Score (FPS)
                                                    <span
                                                        data-bs-toggle="popover"
                                                        data-bs-html="true"
                                                        data-bs-placement="auto"
                                                        data-bs-trigger="hover focus"
                                                        data-bs-custom-class="custom-popover"

                                                        data-bs-title='
                                                        <div style="display:flex; justify-content:space-between; align-items:center;">
                                                            <span>What is Field Performance Score (FPS)?</span>
                                                        </div>
                                                        '

                                                        data-bs-content="
                                                            <p>In line with the PIRB Code of Conduct, registered plumbers are required to issue COCs for all regulated plumbing work. This enables PIRB to measure your field performance.</p>

                                                            <p>The Field Performance Score reflects your on-site performance across all COCs completed within the defined reporting period. It combines audit results, workmanship quality, refix behavior, and compliance accuracy into one overall field-performance rating.</p>

                                                            <p>Each job's result is normalized to a common scale so all plumbers are measured fairly, with activity level factored in.</p>

                                                            <p>This score also determines whether performance alerts are issued. Manage it carefully to maintain your professional standing and avoid disciplinary actions.</p>
                                                        "

                                                        style="cursor:pointer;"
                                                    >
                                                    <svg width="20" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                                    </svg>
                                                    </span>
                                                </h1>
                                                <div class="row align-items-center">

                                                    <div class="col-md-2 text-center p-1">
                                                        <div class="fps-percentage" style="color: <?php echo $fps_colors[$fpsLevel]; ?>"><?php echo $fpsScore; ?>%</div>
                                                    </div>

                                                    <div class="col-md-10 p-1">
                                                        <div class="fps-bar-container">
                                                            <?php
                                                                for ($i = 0; $i < count($fpsLevels); $i++):
                                                                    $start  = $fpsLevels[$i]["value"];
                                                                    $end    = ($i == count($fpsLevels) - 1) ? 100 : $fpsLevels[$i + 1]["value"];
                                                                    $range  = $end - $start;

                                                                    $segmentWidth = 100;

                                                                    if ($fpsScore >= $end) {
                                                                        $fill = 100;
                                                                    } elseif ($fpsScore >= $start && $fpsScore < $end) {
                                                                        $fill = (($fpsScore - $start) / $range) * 100;
                                                                    } else {
                                                                        $fill = 0;
                                                                    }
                                                                ?>

                                                                <div style="width: <?php echo $segmentWidth; ?>%;">
                                                                    <div class="fps-label-top">
                                                                        <?php echo ucwords($fpsLevels[$i]["name"]); ?>
                                                                    </div>

                                                                    <div class="fps-segment">
                                                                        <div class="fps-segment-fill"
                                                                            style="width: <?php echo $fill; ?>%; background:<?php echo $fps_colors[$fpsLevel]; ?>">
                                                                        </div>
                                                                    </div>

                                                                    <div class="fps-label-bottom">
                                                                        <span><?php echo $start; ?>%</span>
                                                                        <?php if ($i == count($fpsLevels) - 1): ?>
                                                                            <span>100%</span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>

                                                            <?php endfor; ?>

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="statement">
                                            <div class="cpd-wrapper">

                                                <h1 class="heading m-0">
                                                    Continuous Professional Development (CPD)
                                                    <span
                                                        data-bs-toggle="popover"
                                                        data-bs-html="true"
                                                        data-bs-placement="auto"
                                                        data-bs-trigger="hover focus"
                                                        data-bs-custom-class="custom-popover"

                                                        data-bs-title='
                                                        <div style="display:flex; justify-content:space-between; align-items:center;">
                                                            <span>What is Continuous Professional Development (CPD)?</span>
                                                        </div>
                                                        '

                                                        data-bs-content="
                                                            <p>Your CPD Score reflects your level of professional growth and engagement within the industry.
                                                                It considers your participation in CPD activities, training programs, and your overall commitment to continuous learning and
                                                                development. The score is based on a <?php echo $rollingavg; ?>-month rolling average, showing how consistently
                                                                you maintain your professional growth over time. Maintaining a string CPD score demonstrates
                                                                your dedication to staying current with industry standards and improving your professional capability.
                                                            </p>
                                                        "
                                                        style="cursor:pointer;"
                                                    >
                                                        <svg width="20" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                                        </svg>
                                                    </span>
                                                </h1>
                                                <div class="row align-items-center">

                                                    <div class="col-md-2 text-center p-1">
                                                        <div class="cpd-percentage" style="color: <?php echo $cpsColors[$cpdLevel]; ?>">
                                                            <?php echo $cpdScore; ?>
                                                            <span style="font-size: 12px;">Points</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-10 p-1">
                                                        <div class="cpd-bar-container">
                                                            <?php
                                                                for ($i = 0; $i < count($cpdlevels); $i++):
                                                                    $start  = $cpdlevels[$i]["start"];
                                                                    $end    = $cpdlevels[$i]["end"];
                                                                    $range  = $end - $start;

                                                                    $segmentWidth = 100;

                                                                    if ($cpdScore >= $end) {
                                                                        $fill = 100;
                                                                    } elseif ($cpdScore >= $start && $cpdScore < $end) {
                                                                        $fill = (($cpdScore - $start) / $range) * 100;
                                                                    } else {
                                                                        $fill = 0;
                                                                    }
                                                                ?>

                                                                <div style="width: <?php echo $segmentWidth; ?>%;">
                                                                    <div class="cpd-label-top">
                                                                        <?php echo ucwords($cpdlevels[$i]["reward_level"]); ?>
                                                                    </div>

                                                                    <div class="cpd-segment">
                                                                        <div class="cpd-segment-fill"
                                                                            style="width: <?php echo $fill; ?>%; background:<?php echo $cpsColors[$cpdLevel]; ?>">
                                                                        </div>
                                                                    </div>

                                                                    <div class="cpd-label-bottom">
                                                                        <span><?php echo $start; ?></span>
                                                                        <?php if ($i == count($cpdlevels) - 1): ?>

                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>

                                                            <?php endfor; ?>

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-2">
                                        <div class="statement">
                                            <div class="cpd-wrapper">

                                                <h1 class="heading m-0">
                                                    Professional Recognition Credits
                                                    <span
                                                        data-bs-toggle="popover"
                                                        data-bs-html="true"
                                                        data-bs-placement="auto"
                                                        data-bs-trigger="hover focus"
                                                        data-bs-custom-class="custom-popover"

                                                        data-bs-title='
                                                        <div style="display:flex; justify-content:space-between; align-items:center;">
                                                            <span>What is Professional Bonus Score?</span>
                                                        </div>
                                                        '

                                                        data-bs-content="
                                                            <p>
                                                                A Professional Bonus may be applied to recognise noteworthy professional conduct or positive trends observed during the reporting period.  Bonuse provide additional acknowledgement for behaviours or outcomes that support overall professionalism and strengthen your standing within the PIRB system.  Where applicable, these uplifts are added after your core scores are calculated and will reflect in your overall status for the period.
                                                            </p>
                                                        "
                                                        style="cursor:pointer;"
                                                    >
                                                        <svg width="20" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                                        </svg>
                                                    </span>
                                                </h1>
                                                <div class="row align-items-center">

                                                    <div class="col-md-12 text-center p-1">
                                                        <div class="prc-percentage" style="font-size: 30px;">
                                                            <?php echo $bonusScore; ?>%
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="card-btn-bottom">
                    <button class="btn p-0 w-100 text-center collapsed" data-bs-toggle="collapse" data-bs-target="#performanceCollapse" role="button" style="background:#8c7355;display:flex;align-items:center;justify-content:center;border-radius: 10px;">
                        <div style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="1.25" y="28.75" width="27.5" height="27.5" rx="13.75" transform="rotate(-90 1.25 28.75)" stroke="white" stroke-width="2.5"/>
                                <g clip-path="url(#clip0_6028_11931)">
                                <path d="M14.1442 10.507C14.6175 10.0337 15.3862 10.0337 15.8595 10.507L23.1298 17.7773C23.6032 18.2507 23.6032 19.0193 23.1298 19.4927C22.6565 19.966 21.8878 19.966 21.4145 19.4927L15 13.0781L8.58547 19.4889C8.11214 19.9622 7.34346 19.9622 6.87013 19.4889C6.39681 19.0155 6.39681 18.2469 6.87013 17.7735L14.1404 10.5032L14.1442 10.507Z" fill="white"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_6028_11931">
                                <rect width="20" height="16.9697" fill="white" transform="matrix(0 -1 1 0 6.51514 25)"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>

            <div class="row mt-5">

                <div class="coc-card-section p-0">
                    <div class="coc-card">
					    <div class="coc-innercard">
                            <svg width="35" height="30" viewBox="0 0 22 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.7143 0C8.3817 0 6.39509 1.56445 5.66406 3.75H3.57143C1.60156 3.75 0 5.43164 0 7.5V26.25C0 28.3184 1.60156 30 3.57143 30H17.8571C19.827 30 21.4286 28.3184 21.4286 26.25V7.5C21.4286 5.43164 19.827 3.75 17.8571 3.75H15.7645C15.0335 1.56445 13.0469 0 10.7143 0ZM10.7143 3.75C11.1879 3.75 11.6421 3.94754 11.977 4.29917C12.3119 4.65081 12.5 5.12772 12.5 5.625C12.5 6.12228 12.3119 6.59919 11.977 6.95083C11.6421 7.30246 11.1879 7.5 10.7143 7.5C10.2407 7.5 9.78648 7.30246 9.45159 6.95083C9.11671 6.59919 8.92857 6.12228 8.92857 5.625C8.92857 5.12772 9.11671 4.65081 9.45159 4.29917C9.78648 3.94754 10.2407 3.75 10.7143 3.75ZM17.0201 15.9961L9.87723 23.4961C9.35268 24.0469 8.50446 24.0469 7.98549 23.4961L4.40848 19.7461C3.88393 19.1953 3.88393 18.3047 4.40848 17.7598C4.93304 17.2148 5.78125 17.209 6.30022 17.7598L8.92299 20.5137L15.1228 14.0039C15.6473 13.4531 16.4955 13.4531 17.0145 14.0039C17.5335 14.5547 17.5391 15.4453 17.0145 15.9902L17.0201 15.9961Z" fill="#806A50" fill-opacity="0.65"/>
                            </svg>
                            <span><?php echo $inprogress; ?></span>
                        </div>
                         <p>Audits In Progress</p>
                    </div>
                    <div class="coc-card">
                        <div class="coc-innercard">
                            <svg width="35" height="30" viewBox="0 0 35 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_6357_11948)">
                                <path d="M20.614 6.79345C20.3248 7.08852 20.1628 7.48524 20.1628 7.89843C20.1628 8.31161 20.3248 8.70833 20.614 9.0034L23.1397 11.5291C23.4347 11.8183 23.8315 11.9803 24.2446 11.9803C24.6578 11.9803 25.0545 11.8183 25.3496 11.5291L31.3007 5.57798C32.0944 7.33203 32.3348 9.28633 31.9897 11.1804C31.6446 13.0745 30.7304 14.8185 29.369 16.1799C28.0076 17.5412 26.2637 18.4554 24.3696 18.8005C22.4755 19.1456 20.5212 18.9053 18.7671 18.1115L7.85945 29.0192C7.23147 29.6472 6.37974 30 5.49165 30C4.60355 30 3.75182 29.6472 3.12384 29.0192C2.49586 28.3912 2.14307 27.5395 2.14307 26.6514C2.14307 25.7633 2.49586 24.9116 3.12384 24.2836L14.0315 13.3759C13.2378 11.6219 12.9974 9.66759 13.3426 7.77349C13.6877 5.87939 14.6018 4.13544 15.9632 2.77406C17.3246 1.41268 19.0685 0.498518 20.9626 0.153409C22.8567 -0.191701 24.811 0.0486293 26.5651 0.842372L20.614 6.79345Z" fill="#806A50" fill-opacity="0.65"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_6357_11948">
                                <rect width="34.2857" height="30" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                            <span><?php echo $refixdue; ?></span>
                        </div>
                         <p>Re-fixes Renaged</p>
                    </div>
                    <div class="coc-card border-blue">
                        <div class="coc-innercard">
                            <svg width="36" height="30" viewBox="0 0 36 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_6357_11956)">
                                <path d="M6.01262 0C4.17376 0 2.67871 1.68164 2.67871 3.75V26.25C2.67871 28.3184 4.17376 30 6.01262 30H19.3483C21.1871 30 22.6822 28.3184 22.6822 26.25V25.1191C22.5415 25.1836 22.4009 25.2363 22.255 25.2773L19.1243 26.1562C18.968 26.1973 18.8117 26.2266 18.6554 26.2383C18.6086 26.2441 18.5617 26.25 18.5148 26.25H15.1809C14.8631 26.25 14.5766 26.0508 14.436 25.7344L13.9775 24.6973C13.889 24.498 13.7119 24.375 13.5191 24.375C13.3264 24.375 13.1441 24.498 13.0607 24.6973L12.6023 25.7344C12.4512 26.0801 12.1231 26.2852 11.7845 26.25C11.4459 26.2148 11.1541 25.9512 11.0604 25.5879L10.18 22.3242L9.66951 24.2461C9.35174 25.4355 8.37762 26.25 7.27326 26.25H6.8461C6.38769 26.25 6.01262 25.8281 6.01262 25.3125C6.01262 24.7969 6.38769 24.375 6.8461 24.375H7.27326C7.64311 24.375 7.96609 24.1055 8.07027 23.707L8.84645 20.8066C9.02356 20.1445 9.56532 19.6875 10.18 19.6875C10.7947 19.6875 11.3365 20.1445 11.5136 20.8066L12.1178 23.0684C12.5033 22.7051 12.993 22.5 13.5139 22.5C14.3422 22.5 15.0975 23.0273 15.4674 23.8594L15.6966 24.375H16.1602C15.9987 23.8594 15.9675 23.2969 16.0873 22.7461L16.8687 19.2246C17.0145 18.5625 17.3167 17.9648 17.7438 17.4844L22.6822 11.9297V9.375H16.0144C15.0923 9.375 14.3474 8.53711 14.3474 7.5V0H6.01262ZM16.0144 0V7.5H22.6822L16.0144 0ZM31.3191 8.18555C30.5065 7.27148 29.1885 7.27148 28.3707 8.18555L26.8392 9.9082L30.5377 14.0684L32.0692 12.3457C32.8819 11.4316 32.8819 9.94922 32.0692 9.0293L31.3191 8.18555ZM18.9263 18.8086C18.7127 19.0488 18.5617 19.3477 18.4887 19.6816L17.7074 23.2031C17.6344 23.5254 17.7178 23.8594 17.9261 24.0938C18.1345 24.3281 18.4314 24.4219 18.718 24.3398L21.8487 23.4609C22.1404 23.3789 22.4113 23.209 22.6249 22.9688L29.3552 15.3926L25.6567 11.2324L18.9263 18.8086Z" fill="#0EA5E9" fill-opacity="0.65"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_6357_11956">
                                <rect width="35.3571" height="30" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                            <span><?php echo $coc_log; ?></span>
                        </div>
                        <p>Logged COCs</p>
                    </div>
                    <div class="coc-card border-blue">
                        <div class="coc-innercard">
                            <svg width="36" height="30" viewBox="0 0 36 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_6357_11966)">
                                <path d="M25.6213 13.4871C26.4581 14.3239 26.4581 15.6828 25.6213 16.5196L12.7684 29.3724C11.9317 30.2092 10.5728 30.2092 9.73598 29.3724C8.89921 28.5356 8.89921 27.1767 9.73598 26.34L21.0759 15L9.74267 3.66005C8.9059 2.82327 8.9059 1.46435 9.74267 0.62758C10.5794 -0.209193 11.9384 -0.209193 12.7751 0.62758L25.628 13.4804L25.6213 13.4871Z" fill="#0EA5E9" fill-opacity="0.65"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_6357_11966">
                                <rect width="35.3571" height="30" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <span><?php echo $coc_unlog; ?></span>
                        </div>
                        <p>Unlogged COCs</p>
                    </div>
                </div>

            </div>

             <div class="row d-none">
                <div class="col-md-12 p-0 statement">

                    <?php if (in_array($designation, ['4', '6'])) { ?>
                        <div class="card coc">
                            <h2 class="heading title--secondary ps-0">My Available COCs </h2>

                            <div class="search p-0">
                            </div>
                            <div class="search pt-2 pb-3 newsearch" id="newSearch">
                                <div class="row datas">

                                    <div class="table-responsive">
                                        <table class="table datatables">
                                            <thead>
                                                <tr>
                                                    <th class="col-md-2">COC no.</th>
                                                    <th class="col-md-2">Status</th>
                                                    <th class="col-md-2">Type</th>
                                                    <th class="col-md-2">Allocation Date</th>
                                                    <th class="col-md-2">Expiration Date</th>
                                                    <th class="col-md-1"></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-5 mt-3 mt-md-0 custom-padding">
            <div class="performace-table">
                <div class="status">
                    <div class="leaderboard" style="width: 100%;">

                        <div class="leaderboard-header d-flex flex-wrap justify-content-between align-items-center gap-2">

                            <h5 class="heading mb-0">LEADERBOARD</h5>

                            <div class="region-dropdown">
                            <?php echo form_dropdown(
                                'province',
                                $provinces,
                                $userdata['province'],
                                ['id' => 'province', 'class' => 'form-control']
                            ); ?>
                            <i class="fa-solid fa-angle-down"></i>
                            </div>

                        </div>
                        <div class="head d-flex justify-content-between">
                            <span>Pos</span>
                            <span>Score</span>
                        </div>
                        <div class="region-wrapper"> <?php echo (isset($region_html)) ? $region_html : ''; ?></div>
                    </div>
                </div>
            </div>

            <?php if (in_array($designation, ['4','6'])) { ?>

                <div class="coc mt-5 d-none">
                    <div class="purchase">
                        <form class="form custom-max-width" method="post">

                            <div class="card primary--card">
                                <div class="row purchase-btns" style="display: none;">
                                    <div class="col-md-6 text-center">
                                        <label class="electronic" id="electronicCOCButton">
                                            <input type="radio" name="coc_type1" value="1" autocomplete="off" style="display: none;" checked onclick="toggleElectronicContent()"> Electronic
                                        </label>
                                        <div class="col-md-6 text-center">
                                            <div class="row"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-center">

                                    </div>
                                </div>
                                <div class="Permission">
                                    <div id="result" style="display: none;" class="<?php echo ($electronic_coc_log == 1) ? 'content_1 pt-0 px-0' : 'content_2 pt-0'; ?>">
                                        <?php if ($electronic_coc_log == 1): ?>
                                            <label class="heading title--secondary">Purchase COCs</label>
                                            <p class="text-content">Select the Amount of COCs you would like to Purchase</p>
                                        <?php else: ?>

                                            <div class="newdesign">
                                                <label class="heading title--secondary mb-2">Purchase COCs</label>
                                                <p class="text-content">Before you can purchase Certificates of Compliance You need to accept the following declaration.</p>
                                            </div>

                                            <label class="heading title--secondary">Accept the Declaration</label>
                                            <p class="text-content">I Accept and Understand:</p>
                                            <div class="newconditions">
                                                <ul>
                                                    <li>That all plumbing work undertaken by me shall, in all aspects, comply with the requirements of the regulations and laws as defined by the Compulsory National Standards and Local By-Laws for plumbing practices.
                                                    </li>
                                                    <li>The PIRB's auditing, rectification and disciplinary policies and procedures, and that I fully comply with said policies and procedures. Should I fail to comply with said policies and procedures, it may result in disciplinary action being taken against me, which may include the suspension of my registration with the PIRB.
                                                    </li>
                                                    <li>That, as a professional Plumber, I will abide by the PIRB’s Code of Conduct.</li>
                                                    <li>That Electronic Certificates Of Compliance will be electronically Signed via the Audit-IT System.</li>
                                                </ul>
                                            </div>
                                            <div class="btn-center">
                                                <button class="electronic" id="updateButton" onclick="sendAjaxRequest()">I Accept and Understand</button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="delivery">

                                    <form>
                                        <div class="row form-group align-items-center mb-3" style="display: none;">
                                            <div class="col-md-4 deliverygroupdiv">
                                                <label class="heading">Delivery Method</label>
                                            </div>
                                            <div class="col-md-8 deliverygroupdiv">
                                                <?php
                                                ?>

                                            </div>
                                        </div>
                                        <div class="count d-flex justify-content-between align-items-center ">
                                            <div class="col-md-4 plumber_paper">
                                                <label class="heading">Quantity:</label>

                                            </div>
                                            <div class="col-md-8 plumber_paper">
                                                <div class="count d-flex justify-content-around align-items-center gap-2">
                                                    <div class="counters disabled" id="decrease" onclick="decreaseValue()" value="Decrease Value">

                                                        -
                                                    </div>
                                                    <h1 class="countervalue" id="number">1</h1>
                                                    <div class="counters" id="increase" onclick="increaseValue()" value="Increase Value"><i class="fa-solid fa-plus"></i>
                                                    </div>
                                                    <input onchange="modifycost()" type="number" id="coc_purchase" class="form-control" style="display: none;" min="1" value="1" name="coc_purchase" for="coc_purchase" max="<?php echo $coc_counts; ?>" <?php echo $disabled; ?>>
                                                </div>

                                            </div>
                                        </div>

                                    </form>
                                    <p class="alert-msg error_class_1"></p>
                                </div>

                                <div class="row plumber_paper">
                                    <div class="form-group">
                                        <div class="row">
                                            <?php
                                            if ($electronic_coc_log == 1) {
                                                $methodof_delivery = 'style="display:none;"';
                                                $i = 1;
                                                foreach ($coctype as $key => $type) {
                                                    if ($i == 1) {
                                                        $check  = 'checked="checked"';
                                                    } else {
                                                        $check  = '';
                                                    }
                                            ?>
                                                    <div class="col-md-3">
                                                        <div class="custom-control custom-radio" style="display: none;">
                                                            <input type="radio"
                                                                id="<?php echo $key . '-' . $type; ?>"
                                                                name="coc_type"
                                                                value="<?php echo $key; ?>"
                                                                class="coc_type custom-control-input"
                                                                onclick="typeclick();"
                                                                <?php echo $disabled; ?>
                                                                <?php echo $key === '1' ? 'checked="checked"' : ''; ?>>
                                                            <label class="custom-control-label" for="<?php echo $key . '-' . $type; ?>"><?php echo $type; ?></label>
                                                        </div>
                                                    </div>
                                                <?php $i++;
                                                } ?>
                                            <?php
                                            } else {
                                                $methodof_delivery = '';
                                            ?>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="calculation plumber_paper">
                                    <div class="row pb-2">
                                        <div class="col-md-7 text-start form-group">
                                            <span class="taxes">Cost of COC</span>
                                        </div>
                                        <div class="col-md-5 text-end form-group">
                                            <input type="hidden" id="coc_cost" class="pricing" readonly name="coc_cost">
                                            <span class="coc_cost_display price" readonly name="coc_cost"></span>
                                        </div>
                                    </div>
                                    <div class="deliverygroupdiv">
                                        <div class="row pb-2">
                                            <div class="col-md-7 text-start">
                                                <span class="taxes">Delivery Fee</span>
                                            </div>
                                            <div class="col-md-5 text-end">
                                                <span class="deliverycost price" readonly name="cost_f_delivery"></span>
                                                <input type="hidden" id="cost_f_delivery" class="price no-border deliveryclass" readonly name="cost_f_delivery">
                                                <input type="hidden" name="deliveryclass1" id="deliveryclass1" value="<?php echo $collectedbypirb ?>">
                                                <input type="hidden" name="deliveryclass2" id="deliveryclass2" value="<?php echo $couriour; ?>">
                                                <input type="hidden" name="deliveryclass3" id="deliveryclass3" value="<?php echo $postage; ?>">
                                                <input type="hidden" name="deliveryclass" id="deliveryclass" value="0.00"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if ($this->settings['cpd_mode'] == '1'): ?>
                                        <div class="row pb-2">
                                            <div class="col-md-7 text-start">
                                                <span class="taxes">Discount @<?php echo $discount; ?>%</span>
                                            </div>
                                            <div class="col-md-5 text-end">
                                                <span class="discountprice price"></span>
                                                <input type="hidden" id="discount" class="price" readonly name="discount">
                                            </div>
                                            <input type="hidden" id="dbdiscount" name="dbdiscount" value="<?php echo $discount; ?>">
                                            <input type="hidden" id="totalamount" name="totalamount">
                                            <input type="hidden" id="totalamount" name="total_amt_with">
                                        </div>
                                    <?php endif; ?>
                                    <div class=" row pb-2 col-md-<?php echo (($this->settings['cpd_mode'] == '1') ? '4' : '6'); ?>">
                                    </div>
                                    <div class="row pb-2">
                                        <div class="col-md-7 text-start">
                                            <span class="taxes">VAT @<?php echo $VAT; ?>%</span>
                                        </div>
                                        <div class="col-md-5 text-end">
                                            <span class="pricevt price" readonly name="vat"></span>
                                            <input type="hidden" id="vat" class="pricevat" readonly name="vat">
                                        </div>
                                    </div>
                                    <div class="row pb-2">
                                        <div class="col-md-7 text-start">
                                            <span class="total_taxes">Total</span>
                                        </div>
                                        <div class="col-md-5 text-end">
                                            <span class="total price"></span>
                                            <input type="hidden" id="totaldue" class="price total_taxes" readonly name="totaldue">
                                        </div>
                                    </div>
                                    <div class="purchase-btn-sec">
                                        <button type="button" id="purchase" name="purchase" value="purchase" class="btn-purchase" onclick="showOtpFields()">Purchase COCs</button>
                                    </div>
                                    <div class="disclaimer py-2">
                                        <div class="declare">
                                            <h3 class="heading title--secondary mb-1">Declaration Accepted</h3>
                                        </div>
                                        <div class="declare">
                                            <label class="heading">You accepted the Decelaration on <?php echo $final_date; ?></label>
                                            <div class="custom-control custom-checkbox">

                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <div class="conditions">
                                                <p class="heading">I Accept and Understand:</p>
                                                <ul>
                                                    <li>That all plumbing work undertaken by me shall, in all aspects, comply with the requirements of the regulations and laws as defined by the Compulsory National Standards and Local By-Laws for plumbing practices.
                                                    </li>
                                                    <li>The PIRB's auditing, rectification and disciplinary policies and
                                                        procedures, and that I fully comply with said policies and procedures.
                                                        Should I fail to comply with said policies and procedures, it may result
                                                        in disciplinary action being taken against me, which may include the
                                                        suspension of my registration with the PIRB.
                                                    </li>
                                                    <li>That, as a professional Plumber, I will abide by the PIRB’s Code of Conduct.</li>
                                                    <li>That Electronic Certificates Of Compliance will be electronically Signed via the Audit-IT System.</li>
                                                </ul>
                                            </div>
                                        </div>

                                        <input type="hidden" id="dbvat" name="dbvat" value="<?php echo $VAT; ?>">
                                        <input type="hidden" id="dbcocpaperwork" name="dbcocpaperwork" value="<?php echo $cocpaperwork; ?>">
                                        <input type="hidden" id="dbcocelectronic" name="dbcocelectronic" value="<?php echo $cocelectronic; ?>">

                                        <input id="merchant_id" name="merchant_id" value="<?php echo $this->config->item('paymentid'); ?>" type="hidden">
                                        <input id="merchant_key" name="merchant_key" value="<?php echo $this->config->item('paymentkey'); ?>" type="hidden">
                                        <input id="return_url" name="return_url" value="<?php echo base_url() . 'plumber/cocstatement/index/paymentsuccess'; ?>" type="hidden">
                                        <input id="cancel_url" name="cancel_url" value="<?php echo base_url() . 'plumber/cocstatement/index/paymentcancel'; ?>" type="hidden">
                                        <input id="notify_url" name="notify_url" value="<?php echo base_url() . 'plumber/purchasecoc/index/paymentnotify'; ?>" type="hidden">
                                        <input id="name_first" name="name_first" value="<?php echo $userdetails['name']; ?>" type="hidden">
                                        <input id="name_last" name="name_last" value="<?php echo $userdetails['surname']; ?>" type="hidden">
                                        <input id="email_address" name="email_address" value="<?php echo $userdetails['email']; ?>" type="hidden">
                                        <input type="hidden" id="totaldue1" class="form-control" readonly name="amount">
                                        <input id="item_name" name="item_name" value="Coc Purchase" type="hidden">
                                        <input id="item_description" name="item_description" value="coc" type="hidden">

                                        <input type="hidden" name="custom_str1" id="paymentcustomdata">
                                        <input type="hidden" name="merchantnumber" id="merchantnumber">
                                        <input type="hidden" name="permittedcoc" id="permittedcoc" value="<?php echo $coc_purchase_limit; ?>">
                                        <input type="hidden" name="user_limit" id="user_limit" value="<?php echo $coc_counts; ?>">

                                        </form>
                                        <div id="skillmodal" class="modal fade" role="dialog">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <form class="skillform">
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-12 text-center">
                                                                    <div class="form-group">
                                                                        <div class="otp_h4">
                                                                            <h4 class="mb-15">OTP Verification</h4>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <div class="sample_otp">
                                                                            <input id="sampleOtp" type="text" class="form-control skill_training displaynone" readonly>
                                                                        </div>
                                                                        <div class="enter_otp">

                                                                            <h3>Enter OTP Sent to <?php echo "&nbsp;"; ?><?php echo $mobile_phone; ?></h3>
                                                                        </div>
                                                                        <div class="purchase_otp">
                                                                            <input type="text" id="num1" maxlength="1" oninput="restrictInput(this); combineNumbers(); moveCursor('num2')">

                                                                            <input type="text" id="num2" maxlength="1" oninput="restrictInput(this); combineNumbers(); moveCursor('num3')">
                                                                            <input type="text" id="num3" maxlength="1" oninput="restrictInput(this); combineNumbers(); moveCursor('num4')">
                                                                            <input type="text" id="num4" maxlength="1" oninput="restrictInput(this); combineNumbers(); moveCursor('num5')">
                                                                            <input type="text" id="num5" maxlength="1" oninput="restrictInput(this); combineNumbers()">
                                                                        </div>

                                                                        <input name="otpnumber" id="otpnumber" type="text" class="form-control skill_training" readonly hidden>
                                                                        <div class="invalidOTP"> Given OTP is Invalid ! </div>
                                                                    </div>
                                                                    <div class="otp-status"></div>
                                                                </div>
                                                                <div class="col-md-12 text-center">
                                                                    <input type="hidden" name="skill_id" class="skill_id">
                                                                    <div class="otp_rest">
                                                                        <P class="resent_text"> Didn't receive OTP code?</P> <button type="button" class="btn btn-success resend" onclick="resend()">Resend</button>
                                                                    </div>
                                                                    <div class="otp_buttons">
                                                                        <input type="hidden" name="skill_id" class="skill_id">
                                                                        <button type="button" class="btn btn-success" data-dismiss="modal" onclick="cancel()">Cancel</button>
                                                                        <button type="button" class="btn btn-success verify">Verify</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            <?php } ?>

        </div>
    </div>

        <div class="performace-table col-md-8">

        </div>
        <?php if (in_array($designation, ['4', '6'])) { ?>
            <div class="col-md-4">

                 <div class="performace-table mt-5">
                    <div class="status">

                    </div>
                 </div>

            </div>
        <?php } ?>
    </div>

</div>
<div class="modal fade" id="msgModal" tabindex="-1" aria-hidden="true" aria-labelledby="msgModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="msgModalLabel">Message</h5>

            </div>
            <div class="modal-body">
                <div class="append_msg_body"></div>
            </div>
            <div class="modal-footer">
                <div class="append_msg_footer"></div>
            </div>
        </div>
    </div>
</div>

<script>

    $(document).ready(function() {

        var options = {
            lengthmenu: [10],
            lengthchange: '0',
            language: {
                search: "",
                "searchPlaceholder": "Search",
                paginate: {
                    next: '<i class="fa-solid fa-chevron-right"></i>',
                    previous: '<i class="fa-solid fa-chevron-left"></i>'
                },
                emptyTable: "You have 0 Available COCs in stock."
            },
            url: '<?php echo base_url()."plumber/dashboard/Index/DTCocStatement"; ?>',
            data: {
                page: 'plumbersdashboard',
            },
            columns: [{
                    "data": "cocno",
                    "className": "col-md-2 coc-no",
                    "render": function(data, type, row) {
                        return '<div class="truncate">' + '<div class="truncate-content">' + data + '</div>' + '</div>';
                    },
                    orderable: true
                },
                {
                    "data": "cocstatus",
                    "className": "status",
                    "render": function(data, type, row) {
                        return '<div class="truncate">' + '<div class="truncate-content">' + data + '</div>' + '</div>';
                    }
                },
                {
                    "data": "coctype",
                    "className": "type",
                    "render": function(data, type, row) {
                        return '<div class="truncate">' + '<div class="truncate-content">' + data + '</div>' + '</div>';
                    }
                },

                {
                    "data": "allocation",
                    "className": "date",
                    "render": function(data, type, row) {
                        return '<div class="truncate">' + '<div class="truncate-content">' + data + '</div>' + '</div>';
                    }
                },
                {
                    "data": "expiration",
                    "className": "date",
                    "render": function(data, type, row) {
                        return '<div class="truncate">' + '<div class="truncate-content">' + data + '</div>' + '</div>';
                    }
                },
                {
                    "data": "action",
                    "className": "action text-end",
                    "render": function(data, type, row) {
                        return '<div class="truncate">' + '<div class="truncate-content">' + data + '</div>' + '</div>';
                    }
                }

            ],
            order: [
                [0, 'desc']
            ],
        };

        ajaxdatatables('.datatables', options);

    });

</script>
<script type="text/javascript">

	var plumberStatus = "<?php echo $plumberstatus; ?>";
    // if (plumberStatus == 1 || plumberStatus == 7 || plumberStatus == 8) {
    //     $('#updateButton').prop('disabled', false).removeClass('disabledClass');
    // } else {
    //     $('#updateButton').prop('disabled', true).addClass('disabledClass');
    // }
    // $('#updateButton').on('click', function() {
    //     sendAjaxRequest();
    // });

    // function sendAjaxRequest() {
    //     var data = {
    //         coc_electronic: 1
    //     };
    //     $.ajax({
    //         type: "POST",
    //         url: "<?php echo base_url() . $rootDir . 'plumber/cocstatement/Index/updateCocElectronic'; ?>",
    //         data: data,
    //         success: function(response) {
    //             //console.log(response);
    //             window.location.href = "<?php echo base_url() . $rootDir . 'plumber/cocstatement/index'; ?>?permission=granted";
    //         }

    //     });

    //     $('#electronicCOCButton').click(function() {
    //         $('input[name="coc_type"][value="1"]').prop('checked', true);
    //         toggleElectronicContent();
    //     });
    // }

    $(document).find(".delivery_card").children('option[value="3"]').hide();

    var cpd_mode = '<?php echo $this->settings["cpd_mode"]; ?>';

    // $(function() {
    //     $('.deliverygroupdiv').hide();
    //     $('#skillmodal').modal('hide');
    //     $('#purchase').prop('disabled', false);

    //     coctype1($('.coc_type:checked').val());
    //     delivery($('.delivery_card').val());

    //     $('.alert-msg').hide();
    //     if ($('#coc_purchase').attr('max') == '0') {
    //         var cocmaxerror = 'Your purchase limit has been exceeded. Please contact the PIRB on coc@pirb.co.za / 0861747275 for assistance.';
    //     } else {
    //         var cocmaxerror = 'You cannot purchase more than ' + $('#coc_purchase').attr('max') + ' COCs. Contact our support for further assistance.';
    //     }

    //     validation(
    //         '.form', {
    //             coc_purchase: {
    //                 required: true,
    //             },
    //             delivery_card: {
    //                 required: true,
    //             },
    //             disclaimer: {
    //                 required: true,
    //             },
    //             coc_type: {
    //                 required: true,
    //             },

    //         }, {
    //             coc_purchase: {
    //                 required: "Number of COC's You Wish to Purchase field is required.",
    //                 max: cocmaxerror
    //             },
    //             delivery_card: {
    //                 required: "Method of delivery field is required."
    //             },
    //             disclaimer: {
    //                 required: "Disclaimer is required."
    //             },
    //             coc_type: {
    //                 required: "Please Select Your COC Type."
    //             },
    //         }
    //     );

    //     if ($('#log_coc').val() != '') {
    //         var coccount = 0
    //         coccount = Math.abs(parseInt($('#log_coc').val()) - parseInt($('#coc_permitted').val()));
    //     }

    //     $("#coc_purchase").keyup(function(e) {
    //         calc();
    //         delivery($('.delivery_card').val());
    //     });

    //     $('#purchase').on('click', function() {
    //         //console.log('Purchase button clicked');
    //         if (!$('.form').valid()) return false;

    //         const numberInput = document.getElementById('number');
    //         const cocPurchaseInput = document.getElementById('coc_purchase');
    //         let value = numberInput.innerText;
    //         value = Number(value);
    //         const maxQuantity = parseInt(cocPurchaseInput.getAttribute('max'), 10);

    //         if (value > maxQuantity) {
    //             const errorMessage = 'You cannot purchase more than ' + $('#coc_purchase').attr('max') + ' COCs. Contact our support for further assistance.';
    //             $('.alert-msg').text(errorMessage).show();
    //             return false;
    //         }
    //         if (value < 1) {
    //             const errorMessage = 'Please enter a value greater than or equal to 1';
    //             $('.alert-msg').text(errorMessage).show();
    //             return false;
    //         }

    //         ajaxotp();
    //         $('#skillmodal').modal('show');
    //         $('.invalidOTP').hide();
    //     });

    //     $('.resend').on('click', function() {
    //         ajaxotp();
    //     });

    //     var plumberStatus = "<?php echo $plumberstatus; ?>";
    //     var disclaimerClickCount = 0;

    //     $('#disclaimer').on('click', function() {
    //         disclaimerClickCount++;

    //         if (disclaimerClickCount % 2 === 1 && (plumberStatus == 1 || plumberStatus == 7 || plumberStatus == 8)) {
    //             $('#purchase').prop('disabled', false);
    //             const numberInput = document.getElementById('number');
    //             const cocPurchaseInput = document.getElementById('coc_purchase');
    //             let value = numberInput.innerText;
    //             value = Number(value);
    //             const maxQuantity = parseInt(cocPurchaseInput.getAttribute('max'), 10);

    //             if (value == maxQuantity) {
    //                 const errorMessage = 'Your purchase limit has been exceeded. Please contact the PIRB on coc@pirb.co.za / 0861747275 for assistance.';
    //                 $('.alert-msg').text(errorMessage).show();
    //             }

    //             $('#purchase').prop('disabled', false);

    //         } else {

    //             $('#purchase').prop('disabled', true);
    //         }
    //     });

    //     $('.verify').on('click', function() {
    //         var otpver = $('#otpnumber').val();

    //         var delivery_type = 0;
    //         var cocType = 0;
    //         var delivery_cost = 0;
    //         if ($('#1-Electronic').is(":checked")) {
    //             delivery_type = 0;
    //             delivery_cost = 0;
    //             cocType = 1;
    //         } else {
    //             delivery_type = $('#delivery_card').val();
    //             cocType = 2;
    //             delivery_cost = $('#cost_f_delivery').val();
    //         }

    //         ajax('<?php echo base_url() . 'ajax/index/ajaxotpverification'; ?>', {
    //             otp: otpver
    //         }, '', {
    //             success: function(data) {
    //                 if (data == 0) {
    //                     $('.invalidOTP').show();
    //                 } else {
    //                     var discountval = ((cpd_mode == '1') ? $('#discount').val() : 0);
    //                     var discountpercentage = ((cpd_mode == '1') ? $('#dbdiscount').val() : 0);
    //                     var customdata = {
    //                         coc_type: $('.coc_type:checked').val(),
    //                         delivery_type: ($('.methodofdelivery').css('display') == 'none') ? 0 : $('#delivery_card').val(),
    //                         cost_value: $('#coc_cost').val(),
    //                         quantity: $('#coc_purchase').val(),
    //                         discount: discountval,
    //                         discountpercentage: discountpercentage,
    //                         vat: $('#vat').val(),
    //                         total_due: $('#totaldue').val(),
    //                         delivery_cost: ($('.deliverygroupdiv').css('display') == 'none') ? 0 : $('#cost_f_delivery').val(),
    //                         permittedcoc: $('#number_of_purchase_coc').val(),
    //                         userid: '<?php echo $userid; ?>'
    //                     };

    //                     if (getTotal() != customdata.total_due) {
    //                         alert(getTotal());
    //                         alert(customdata.total_due);
    //                         alert('Try Again');
    //                         window.location.href = '<?php echo base_url() . "plumber/cocstatement/index"; ?>';
    //                         return false;
    //                     }
    //                     $('#paymentcustomdata').val(JSON.stringify(customdata));

    //                     $('.form').prop('action', '<?php echo $this->config->item('paymenturl'); ?>');
    //                     $('.form').submit();
    //                 }
    //             }
    //         })
    //     });

    //     $('.coc_type').click(function() {
    //         coctype1($(this).val());
    //     });

    //     $('.delivery_card').change(function() {
    //         delivery($(this).val());
    //     });
    // });

    // function typeclick() {
    //     var coc_types = $("input[name='coc_type']:checked").val();

    //     if (coc_types == '1') {
    //         $('.methodofdelivery').hide();
    //     } else {
    //         $('.methodofdelivery').show();
    //     }

    //     delivery($('.delivery_card').val());
    // }

    // var coc = 0;
    // var coc_amount = 0;

    // function ajaxotp() {
    //     ajax('<?php echo base_url() . 'ajax/index/ajaxotp'; ?>', {}, '', {
    //         success: function(data) {
    //             if (data != '') {
    //                 $('#sampleOtp').removeClass('displaynone').val(data);
    //             }
    //         }
    //     })
    // }

    // function calc() {
    //     var coc_cost = parseFloat($('#coc_cost').val());
    //     var costdelivery = ($('.coc_type:checked').val() == '1') ? '0' : parseFloat($('#cost_f_delivery').val());
    //     var parsedValue = parseFloat(costdelivery).toFixed(2);
    //     $('.deliverycost').text("R" + parsedValue);

    //     if (isNaN(costdelivery)) {
    //         costdelivery = 0;
    //     }

    //     var vat = parseFloat($('#dbvat').val());

    //     var actual_amount = parseFloat(coc_cost) + parseFloat(costdelivery);
    //     var discount_amount = 0;
    //     if (cpd_mode == '1') {
    //         var discount_percentage = parseFloat($('#dbdiscount').val());

    //         if (discount_percentage > 0) {
    //             var discount_amount = parseFloat(removelastchr((coc_cost) * (discount_percentage / 100)));
    //             actual_amount = parseFloat(actual_amount - discount_amount);
    //         }

    //         $('#discount').val(discount_amount);
    //         $('.discountprice').text("-R" + discount_amount);
    //     }

    //     var vat1 = parseFloat(removelastchr((actual_amount * vat) / 100));
    //     var total_old = actual_amount + vat1;
    //     var total = total_old.toFixed(2);

    //     $('#vat').val(vat1);
    //     $('.pricevt').text("R" + vat1);

    //     $('#totaldue').val(total);
    //     $('.total').text("R" + total);

    //     $('#totaldue1').val(total);
    // }
    // $('#coc_purchase').on('input', function() {
    //     modifycost();
    // });

    // function modifycost() {
    //     var quan = $("#coc_purchase").val();

    //     var coc_types = $("input[name='coc_type']:checked").val();
    //     if (coc_types == 1) var cost = parseFloat($("#dbcocelectronic").val());
    //     else var cost = parseFloat($("#dbcocpaperwork").val());

    //     var total = cost * quan;
    //     $("#coc_cost").val(removelastchr(total));
    //     $('.coc_cost_display').text('R' + removelastchr(total));
    //     calc();

    // }

    // function delivery(value) {
    //     $('.deliveryclass').val($('#deliveryclass' + value).val());
    //     value = value === "" ? "0" : value;

    //     modifycost();

    // }

    // function getTotal() {

    //     var coctype = $('.coc_type:checked').val();
    //     var coctypenew = $('#coctype_new').val();
    //     var deliverytype = $('.delivery_card').val();
    //     var quantity = $('#coc_purchase').val();

    //     var coctypeval = 0;

    //     if (coctype == 1 || coctypenew == 1) coctypeval = parseFloat($("#dbcocelectronic").val()) * quantity;
    //     else if (coctype == 2 || coctypenew == 2) coctypeval = parseFloat($("#dbcocpaperwork").val()) * quantity;
    //     coctypeval = parseFloat(removelastchr(coctypeval));

    //     var deliverytypeval = 0;
    //     if (coctype == 2 || coctypenew == 2) {
    //         if (deliverytype == 1) deliverytypeval = parseFloat($("#deliveryclass1").val());
    //         else if (deliverytype == 2) deliverytypeval = parseFloat($("#deliveryclass2").val());
    //         else if (deliverytype == 3) deliverytypeval = parseFloat($("#deliveryclass3").val());
    //     }
    //     deliverytypeval = parseFloat(removelastchr(deliverytypeval));

    //     var vat = parseFloat($('#dbvat').val());

    //     var actual_amount = parseFloat(coctypeval) + parseFloat(deliverytypeval);
    //     var discount_amount = 0;
    //     if (cpd_mode == '1') {
    //         var discount_percentage = parseFloat($('#dbdiscount').val());

    //         if (discount_percentage > 0) {
    //             var discount_amount = parseFloat(removelastchr((coctypeval) * (discount_percentage / 100)));
    //             actual_amount = parseFloat(actual_amount - discount_amount);
    //         }
    //     }

    //     var vatval = 0;

    //     if (actual_amount != 0) {
    //         vatval = parseFloat((actual_amount * vat) / 100);
    //     }
    //     vatval = parseFloat(removelastchr(vatval));

    //     totalval_old = actual_amount + vatval;
    //     var totalval = totalval_old.toFixed(2);

    //     return totalval;
    // }

    // function decreaseValue() {
    //     const numberInput = document.getElementById('number');
    //     const cocPurchaseInput = document.getElementById('coc_purchase');
    //     let value = numberInput.innerText;
    //     value = Number(value);

    //     const maxQuantity = parseInt(cocPurchaseInput.getAttribute('max'), 10);

    //     if (value > 1) {
    //         value--;
    //         numberInput.innerHTML = value;
    //         cocPurchaseInput.value = value;
    //         modifycost();

    //         $('.alert-msg').hide();
    //         $('#increase').removeClass('disabled');
    //         $('#decrease').removeClass('disabled');
    //         if (value <= 1) {
    //             $('#decrease').addClass('disabled');
    //         }

    //     } else {

    //     }

    // }

    // function increaseValue() {
    //     const numberInput = document.getElementById('number');
    //     const cocPurchaseInput = document.getElementById('coc_purchase');
    //     let value = numberInput.innerText;
    //     value = Number(value);
    //     const maxQuantity = parseInt(cocPurchaseInput.getAttribute('max'), 10);
    //     if (value < maxQuantity) {
    //         value++;
    //         if (value >= maxQuantity) {
    //             $('#increase').addClass('disabled');
    //         }
    //         numberInput.innerHTML = value;
    //         cocPurchaseInput.value = value;
    //         modifycost();
    //         $('.alert-msg').hide();
    //         $('#decrease').removeClass('disabled');

    //     } else {

    //     }
    // }

    // function myFunction() {
    //     var x = document.getElementById("myDIV");
    //     if (x.style.display === "none") {
    //         x.style.display = "block";
    //     } else {
    //         x.style.display = "none";
    //     }
    // }

	// function toggleElectronicContent() {
	// 	var result = document.getElementById("result");
	// 	var electronicCOCButton = document.getElementById("electronicCOCButton");
	// 	var paperBasedCOCButton = document.getElementById("paperBasedCOCButton");

	// 	if (electronicCOCButton.querySelector("input[type='radio']").checked) {
	// 		result.style.display = "block";
	// 		electronicCOCButton.classList.add('active');
	// 		paperBasedCOCButton.classList.remove('active');
	// 		electronicCOCButton.classList.remove('inactive');
	// 		paperBasedCOCButton.classList.add('inactive');
	// 	} else if (paperBasedCOCButton.querySelector("input[type='radio']").checked) {
	// 		result.style.display = "none";
	// 		paperBasedCOCButton.classList.add('active');
	// 		electronicCOCButton.classList.remove('active');
	// 		paperBasedCOCButton.classList.remove('inactive');
	// 		electronicCOCButton.classList.add('inactive');
	// 	}
	// }

	// $(document).ready(function() {
	// 	var permission = '<?php echo isset($_GET["permission"]) ? $_GET["permission"] : ""; ?>';
	// 	if (permission === 'granted') {
	// 		setTimeout(() => {
	// 			$('#electronicCOCButton').click();
	// 		}, 500);
	// 	}

	// 	$('#electronicCOCButton').click(function() {
	// 		$('input[name="coc_type"][value="1"]').prop('checked', true);
	// 		$('#coctype_new').val(1);
	// 		toggleElectronicContent();
	// 		typeclick();
	// 		coctype1(1);
	// 	});

	// 	$('#paperBasedCOCButton').click(function() {
	// 		$('input[name="coc_type"][value="2"]').prop('checked', true);
	// 		$('#coctype_new').val(2);
	// 		toggleElectronicContent();
	// 		typeclick();
	// 		coctype1(2);

	// 		$('.content_2,.content_1').hide();
	// 		$('.plumber_paper').show();
	// 	});

	// 	$('#electronicCOCButton').click();

	// 	coctype1($('input[name="coc_type"]:checked').val());
	// });

	// function coctype1(value) {

	// 	if (value == '2') {

	// 		$('.deliverygroupdiv').hide();
	// 		$('.count').addClass('d-none');
	// 		$('.calculation').hide();
	// 		$('#waitingHeading').show();
	// 		$('#nopaper').show();

	// 	} else if (value == '1') {

	// 		if ('<?php echo $electronic_coc_log; ?>' == 1) {

	// 			$('.deliverygroupdiv').hide();
	// 			$('#result').show();
	// 			$('.count').removeClass('d-none');
	// 			$('.calculation').show();
	// 			$('#waitingHeading').hide();
	// 			$('#nopaper').hide();

	// 		} else {

	// 			$('#result').show();
	// 			$('.count').addClass('d-none');
	// 			$('.calculation').hide();
	// 			$('#waitingHeading').hide();
	// 			$('#nopaper').hide();
	// 		}
	// 	}
	// }

	// function restrictInput(input) {

	// 	input.value = input.value.replace(/[^0-9]/g, '').substring(0, 1);
	// }

	// function combineNumbers() {
	// 	var num1 = document.getElementById("num1").value;
	// 	var num2 = document.getElementById("num2").value;
	// 	var num3 = document.getElementById("num3").value;
	// 	var num4 = document.getElementById("num4").value;
	// 	var num5 = document.getElementById("num5").value;

	// 	var combinedNumbers = num1 + num2 + num3 + num4 + num5;

	// 	document.getElementById("otpnumber").value = combinedNumbers;

	// 	if (combinedNumbers.length === 5) {
	// 		document.querySelector(".invalidOTP").style.display = "none";
	// 	} else {
	// 		document.querySelector(".invalidOTP").style.display = "block";
	// 	}
	// }

	// function resetInputFields() {
	// 	document.getElementById("num1").value = "";
	// 	document.getElementById("num2").value = "";
	// 	document.getElementById("num3").value = "";
	// 	document.getElementById("num4").value = "";
	// 	document.getElementById("num5").value = "";
	// 	document.getElementById("otpnumber").value = "";
	// }

	// function cancel() {
	// 	$('#skillmodal').modal('hide');
	// }
	// $(document).on('click', '.res_close', function() {
	// 	$('#responsemodal').modal('hide');
	// })

	// function resend() {

	// 	//console.log("Resend clicked");
	// 	resetInputFields();
	// }

	// function moveCursor(nextField) {

	// 	var nextInput = document.getElementById(nextField);

	// 	nextInput.focus();
	// }

	// function showOtpFields() {

	// 	resetInputFields();
	// }
	// $(document).ready(function() {
	// 	typeclick();
	// });
	// $(document).ready(function() {
	// 	coctype1(1);
	// });
</script>
<script type="text/javascript">

    $(function() {
        var baseurl = '<?php echo base_url(); ?>';

        select2('#province');

        $(document).on('select2:select', '#province', function() {
           // console.log('JS LOADED');
            var province = $(this).val();

            ajax('<?php echo base_url() . 'ajax/index/ajaxregionperformancestatus'; ?>', {
                province: province
            }, '', {
                success: function(data) {
                    var cityHtml = '';
                    if (data != '') {
                        $.each(data, function(index, value) {
                            cityHtml += '<div class="list row m-0 mb-2">';
                            cityHtml += '<div class="col-1 p-0">';
                            cityHtml += '<span>' + (parseInt(index + 1)) + '</span>';
                            cityHtml += '</div>';
                            cityHtml += '<div class="col-9">';
                            cityHtml += '<div class="row image-name">';
                            cityHtml += '<div class="col-3 p-0">';
                            cityHtml += '<span class="image"><a data-lightbox="img" href="' + baseurl + 'assets/uploads/plumber/' + value.userid + '/' + value.image + '" class="lb-initialized"><img src="' + baseurl + 'assets/uploads/plumber/' + value.userid + '/' + value.image + '" style="width:100%;height:100%;object-fit:cover;"></a></span>';
                            cityHtml += '</div>';
                            cityHtml += '<div class="col-8 d-grid align-items-center p-0">';
                            cityHtml += '<p class="name">' + value.name + '</p>';
                            cityHtml += '<span class="company">' + value.company_name + '</span>';
                            cityHtml += '</div>';
                            cityHtml += '</div>';
                            cityHtml += '</div>';
                            cityHtml += '<div class="col-2 p-0">';

                            cityHtml += '<span>' + value.score + '%</span>';
                            cityHtml += '</div>';
                            cityHtml += '</div>';
                        });
                    } else {
                        cityHtml = '<span>No results Found.</span>';
                    }
                    $('.region-wrapper').html(cityHtml);
                }
            })
        });

        $(document).on('click', '.read_msg', function() {
            var curItem = $(this).attr('data-item');
            ajax('<?php echo base_url() . 'plumber/dashboard/index/message'; ?>', {
                id: curItem,
                plumberid: '<?php echo $user_id; ?>'
            }, '', {
                success: function(data) {
                    var messageHtml = '';
                    var messageHtmlF = '';
                    if (data != '') {
                        messageHtml += '<div>';
                        messageHtml += '<div class="header d-flex">';
                        messageHtml += '<p>' + data.subject + '</p>';
                        messageHtml += '</div>';
                        messageHtml += '<div>';
                        messageHtml += data.body;
                        messageHtml += '</div>';
                        messageHtml += '</div>';

                        messageHtmlF += '<button type="button" class="btn btn-secondary markmsg" data-action="2" data-item="' + data.resultData.id + '" data-bs-dismiss="modal">Mark as Unread</button><button type="button" class="btn btn-primary markmsg" data-action="1" data-bs-dismiss="modal" data-item="' + data.resultData.id + '">ok</button>';
                    } else {
                        messageHtml = '<span>No results Found.</span>';
                        messageHtmlF = '<button type="button" class="btn btn-primary">Close</button>'
                    }
                    $('.append_msg_body').html(messageHtml);
                    $('.append_msg_footer').html(messageHtmlF);
                    $('#msgModal').modal('show');
                }
            });
        });

        $(document).on('click', '.markmsg', function() {
            var curItem = $(this).attr('data-item');
            var request = $(this).attr('data-action');
            var titleTag = $('.message-title[data-item="' + curItem + '"]');
            //console.log(titleTag);
            ajax('<?php echo base_url() . 'plumber/dashboard/index/action'; ?>', {
                id: curItem,
                plumber_id: '<?php echo $user_id; ?>',
                status: request,
                action: 'update'
            }, '', {
                success: function(data) {
                    if (data) {
                        if (request == '1')
                            titleTag.addClass('completed');
                        else
                            titleTag.removeClass('completed');
                    }
                    $('#msgModal').modal('hide');

                }
            });
        });

        ajax('<?php echo base_url() . 'plumber/dashboard/index/action'; ?>', {
            plumber_id: '<?php echo $user_id; ?>',
            action: 'view'
        }, '', {
            success: function(data) {
                if (data) {
                    $('.notify').remove();
                }
            }
        });
    });

    const button = document.querySelector('[data-bs-target="#performanceCollapse"]');
    const collapse = document.querySelector('#performanceCollapse');

    if (collapse.classList.contains('show')) {
        button.classList.remove('collapsed');
    } else {
        button.classList.add('collapsed');
    }

</script>
