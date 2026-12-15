<?php
    $rootDir = 'plumbers/';

    $name = $userdata['name'];

    /* Audit Statements - Start */
    $total          = isset($audits['total']) ? $audits['total']['count']: 0;
    $inprogress     = isset($audits['inprogress']) ? $audits['inprogress']['count']: 0;
    $refixdue       = isset($audits['refixdue']) ? $audits['refixdue']['count']: 0;

    $failures       = isset($audits['failures']) ? $audits['failures']['count']: 0;

    $audit_failed_ratio = 0;
    if($failures > 0)
    {
        $failure_percentage = ($failures/$total) * 100;
        $audit_failed_ratio = ($failure_percentage>0) ? ceil($failure_percentage):0;
    } 

    $refix_required          = isset($audits['refix_required']) ? $audits['refix_required']: '';
    $pending                 = isset($audits['pending']) ? $audits['pending']: '';
    $completed               = isset($audits['completed']) ? $audits['completed']: '';
    
    $audithtml = '';
    if(empty($refix_required) && empty($pending) && empty($completed))
        $audithtml .= '<tr><td colspan="3"><div class="empty_table"><p class="No_stock_available">You have 0 available audits</p> <button class="buy_more"> <a href="'.base_url().$rootDir.'plumber/auditstatement/index">My Audits</a></button> </div></td></tr>';
    else
    {
        if(!empty($refix_required))
        {
            $audithtml .= '<tr>';
            $audithtml .= '<td class="col-md-4 coc-no">'.$refix_required['id'].'<span class="date">'.date('d/m/Y',strtotime($refix_required['allocation_date'])).'</span></td>';
            $audithtml .= '<td class="col-md-6 status"><span class="refix">Refix Required</span></td>';
            $audithtml .= '<td class="col-md-2 action text-end"><a href="'.base_url().$rootDir.'plumber/auditstatement/index/view/'.$refix_required['id'].'"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none"><path d="M2 2L11 9.5L2 17" stroke="#00ADED" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></a></td>';
            $audithtml .= '</tr>';
        }
        if(!empty($pending))
        {
            $audithtml .= '<tr>';
            $audithtml .= '<td class="col-md-4 coc-no">'.$pending['id'].'<span class="date">'.date('d/m/Y',strtotime($pending['allocation_date'])).'</span></td>';
            $audithtml .= '<td class="col-md-6 status"><span class="pending">Pending</span></td>';
            $audithtml .= '<td class="col-md-2 action text-end"><a href="'.base_url().$rootDir.'plumber/auditstatement/index/view/'.$pending['id'].'"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none"><path d="M2 2L11 9.5L2 17" stroke="#00ADED" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></a></td>';
            $audithtml .= '</tr>';
        }
        if(!empty($completed))
        {
            $audithtml .= '<tr>';
            $audithtml .= '<td class="col-md-4 coc-no">'.$completed['id'].'<span class="date">'.date('d/m/Y',strtotime($completed['allocation_date'])).'</span></td>';
            $audithtml .= '<td class="col-md-6 status"><span class="complete">Completed</span></td>';
            $audithtml .= '<td class="col-md-2 action text-end"><a href="'.base_url().$rootDir.'plumber/auditstatement/index/view/'.$completed['id'].'"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none"><path d="M2 2L11 9.5L2 17" stroke="#00ADED" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></a></td>';
            $audithtml .= '</tr>';
        }
    }
    /* Audit Statements - End */

    /* COC Statements - Start */
    $cocs          = isset($coc) ? $coc: '';

    $cochtml = '';
    if(empty($cocs))
        $cochtml .= '<tr><td colspan="5"><div class="empty_table"><p class="No_stock_available">You have 0 available Electronic COCs in stock.</p> <button class="buy_more"> <a href="'.base_url().$rootDir.'plumber/cocstatement/index">Buy more COCs</a></button> </div></td></tr>';
    else
    {
        $pattern = '/^([^(]+)\s*\(([^)]+)\)/';
        foreach ($cocs as $coc) 
        {       
            $status = isset($this->config->item('cocauditstatus')[$coc['coc_status']]) ? $this->config->item('cocauditstatus')[$coc['coc_status']] : '';
            $coctype = isset($this->config->item('coctype')[$coc['type']]) ? $this->config->item('coctype')[$coc['type']] : '';
            $address = $coc['cl_street'].'<br>'.$coc['cl_suburb_name'].'<br>'.$coc['cl_city_name'].'<br>'.$coc['cl_province_name'];
            if($coc['cl_address']!='')
                    $address = $coc['cl_address'];

            $string = "Non-Logged Allocated (Customer)";
            
            $status1 = $status2 = ''; 
            if (preg_match($pattern, $status, $matches)) 
            {
                $status1 = trim($matches[1]);
                $status2 = trim($matches[2]);
            } 
               

            $cochtml .= '<tr>';
            $cochtml .= '<td class="col-md-2 coc-no">'.$coc['id'].'</td>';
            $cochtml .= '<td class="col-md-2 status">'.(((!empty($status1)) && (!empty($status2))) ? ($status1.'<span>'.$status2.'</span>'): $status).'</td>';
            $cochtml .= '<td class="col-md-2 type">'.$coctype .'</td>';
            $cochtml .= '<td class="col-md-2 Adress">'.$address .'</td>';
            $cochtml .= '<td class="col-md-2 date">'.date('d/m/Y',strtotime($coc['allocation_date'])) .'</td>';
            $cochtml .= '<td class="col-md-1 action text-end"><a href="'.base_url().$rootDir.'plumber/cocstatement/index/action/'.$coc['id'].'"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none"><path d="M2 2L11 9.5L2 17" stroke="#10B2EE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg></a></td>';
            $cochtml .= '</tr>';
        }
    }
    /* COC Statements - End */

    /* Performance - Start */

    $cpdpoints                      = isset($cpdpoints) ? $cpdpoints: [];
    $allcpdpoints                   = isset($allcpdpoints) ? $allcpdpoints: [];
    $myprovinceperformancestatus    = isset($myprovinceperformancestatus) ? $myprovinceperformancestatus: [];
    $mycityperformancestatus        = isset($mycityperformancestatus) ? $mycityperformancestatus: [];
    $province_rank                  = isset($myprovinceperformancestatus['rank']) ? $myprovinceperformancestatus['rank']: 0;
    $cities =  (isset($cities) && (count($cities) > 0)) ? (['' => 'Select Province']+array_column($cities, 'name', 'id')): [];    

    $performance_score = $performance_percentage = 0;
    if(!empty($cpdpoints))
    {
        $cpdpoints = array_sum(array_column($cpdpoints, 'point'));
        $performance_score = ($cpdpoints > 0) ? (number_format($cpdpoints, 2, '.', '')):0;
        $allcpdpoints = array_sum(array_column($allcpdpoints, 'point'));
        $total_score = ($allcpdpoints > 0) ? (number_format($allcpdpoints, 2, '.', '')):0;
        if($performance_score > 0)
        {
            $performance_score_percentage = ($performance_score / $total_score) * 100 ;
            $performance_percentage = ($performance_score_percentage>0) ? ceil($performance_score_percentage):0;
        }
    }

    if(!empty($myprovinceperformancestatus['results']))
    {
        $provicedata = [];
        foreach($myprovinceperformancestatus['results'] as $key=>$item)
        {
            $item['rank'] = $key+1;
            $provicedata[] = $item ;
        }
        $myprovinceperformancestatus['results'] = $provicedata;
    }
    $province_items =[];
    if($myprovinceperformancestatus['rank'] >= 0)
    {
        $filteredData = (array_column($myprovinceperformancestatus['results'],'userid'));
        if((in_array($user_id,$filteredData)))
        {
            $match_key = array_keys($filteredData, $user_id);
            if(count($match_key)>0)
            {
                $exact_key = $match_key[0];
                if($exact_key >= 0)
                {
                    if($myprovinceperformancestatus['rank'] > 0)
                    {
                        if($myprovinceperformancestatus['rank'] <= '5'){
                           
                            if(count($myprovinceperformancestatus['results']) >= 5)
                                $province_items = array_slice($myprovinceperformancestatus['results'], 5);
                            else
                                $province_items = $myprovinceperformancestatus['results'];
                        }
                        else
                        {  
                            for ($i = $exact_key - 2; $i <= $exact_key + 2; $i++) {
                                $province_items = $myprovinceperformancestatus['results'][$i];
                            }
                        }
                    }
                    else
                    {
                        $province_items  = $myprovinceperformancestatus['results'][$exact_key];
                        $result = array_filter($myprovinceperformancestatus['results'], function ($item) use ($valueToFilter) {
                            return $item['points'] != '0';
                        });
                        $province_items = array_slice($result, -4);
                    }
                }
            }
        }
    }

    $province_html = '';
    if(!empty($province_items))
    {
        foreach($province_items as $province_item)
        {
            $province_html .= '<div class="row data m-0 '.(($province_item['userid']==$user_id) ? 'active':'').'">' ;
            $province_html .= '<div class="col-md-3 p-0"><p class="listing">'.$province_item['rank'].'</p></div>' ;
            $province_html .= '<div class="col-md-6 p-0"><p class="listing">'.$province_item['name'].'</p></div>' ;
            $province_html .= '<div class="col-md-3 p-0"><p class="listing">'.$province_item['point'].'</p></div>' ;
            $province_html .= '</div>' ;          
        }
    }
    if($myprovinceperformancestatus['rank'] == 0)
    {
        $province_html .= '<div class="row data m-0 active">' ;
        $province_html .= '<div class="col-md-3 p-0"><p class="listing"> 0 </p></div>' ;
        $province_html .= '<div class="col-md-6 p-0"><p class="listing">'.$name.'</p></div>' ;
        $province_html .= '<div class="col-md-3 p-0"><p class="listing"> 0 </p></div>' ;
        $province_html .= '</div>' ;
    }    

    $region_html = '';
    if(!empty($mycityperformancestatus))
    {
        $i=0;
        foreach($mycityperformancestatus as $key=>$region_item)
        {
            if($i>2)
                break;

            $region_html .= '<div class="list row m-0 mb-2 '.(($region_item['userid']==$user_id) ? 'active':'').'">' ;
            $region_html .= '<div class="col-md-1 p-0"><span>'.($key+1).'</span></div>' ;    
            $region_html .= '<div class="col-md-10">' ;
            $region_html .= '<div class="row image-name">' ;
            $region_html .= '<div class="col-md-3 p-0">' ;
            $region_html .= '<span class="image"><a data-lightbox="img" href="'.base_url().'assets/uploads/plumber/'.$region_item['userid'].'/'.$region_item['image'].'" class="lb-initialized"><img src="'.base_url().'assets/uploads/plumber/'.$region_item['userid'].'/'.$region_item['image'].'" style="width:100%;height:100%;object-fit:cover;"></a></span>' ;
            $region_html .= '</div>' ;
            $region_html .= '<div class="col-md-8 d-grid align-items-center p-0">' ;
            $region_html .= '<p class="name">'.$region_item['name'].'</p>' ;    
            $region_html .= '<span class="company">'.$region_item['company_name'].'</span>' ;    
            $region_html .= '</div>';    
            $region_html .= '</div>';  
            $region_html .= '</div>';  
            $region_html .= '<div class="col-md-1 p-0">' ;
            $region_html .= '<span>'.$region_item['point'].'</span>' ;
            $region_html .= '</div>' ;
            $region_html .= '</div>' ;
            $i++;
        }
    }
    else
    {
        $region_html .= '<span>No results Found.</span>';
    }
    /* Performance - End */

    /* CPD Reward Progress - Start */

    $rewards = isset($rewards) ? $rewards:'';

    $max_reward_point = 0; $titles = $buttons = ''; $curRewardLevel = 0;
    if(!empty($rewards))
    {
        $titles = array_reduce($rewards, function($carry, $reward) use ($userdetails) {
            return $carry .  '<span class="reward_type reward_'.ucwords($reward['reward_level']).'">'.ucwords($reward['reward_level']).'</span>';
        }, '');
        $buttons = array_reduce($rewards, function($carry, $reward) use ($userdetails) {
            return $carry . '<span class="reward_level level_'.ucwords($reward['reward_level']).'">'.
            (($userdetails['cpd_rewards_point'] >= $reward['points']) ?
                '<h5><span class="acheived_status achieved">Achieved</span></h5>' :
                ('<h5><span class="acheived_status">+'.(($reward['points'] - $userdetails['cpd_rewards_point']).' Points</span></h5>'))).
            '</span>';
         }, '');
        
        $i=0;   
        foreach($rewards as $reward)
        {
            //echo $reward['reward_level'];
            //$titles .= '<span class="reward_type reward_'.ucwords($reward['reward_level']).'">'.ucwords($reward['reward_level']).'</span>';
           // $buttons .= '<span class="reward_level level_'.ucwords($reward['reward_level']).'">'.(($userdetails['cpd_rewards_point'] >= $reward['points']) ? '<h5><span class="acheived_status achieved">Achieved</span></h5>': ('<h5><span class="acheived_status">+'.(($reward['points']-$userdetails['cpd_rewards_point']).' Points</span></h5>'))).'</span>';
            $max_reward_point = $userdetails['cpd_rewards_point'];
            if($userdetails['cpd_rewards_point'] < $reward['points'])
            {
                $max_reward_point =  $reward['points'];
                $curRewardLevel = $i;//+1;
                break;
            }   
            if($i=='4')
            {
                $max_reward_point =  $reward['points'];
                $curRewardLevel = $i;//+1;
            }
            $i++;
        }
    }
    $percentage = 0;
    if($max_reward_point > 0)
        $percentage = ((($userdetails['cpd_rewards_point']/$max_reward_point)*100));

    /* CPD Reward Progress - End */

    /* Message - Start */
    $messages = isset($messages) ? $messages: [];

    $msg_html = '';

    if(!empty($messages))
    {
        foreach($messages as $msg)
        {
            $subject_data = (!empty($msg['subject_data']) ? unserialize($msg['subject_data']):'');
            $body_data = (!empty($msg['body_data']) ? unserialize($msg['body_data']):'');            
            $msg_subject = str_replace('{cocno}', '{Number}', $msg['subject']);
            $msg_body = $msg['msg_body'];
            
            $subject    = !empty($subject_data) ? str_replace(array_keys($subject_data), array_values($subject_data), $msg_subject):$msg_subject;
            $body       = !empty($body_data) ? str_replace(array_keys($body_data), array_values($body_data), $msg_body):$msg_body;

            $bodylines = explode("\n", $body);
            $firstLine = $bodylines[0];            
            $datetime1 = new DateTime($msg['created_at']);
            $datetime2 = new DateTime();
            $interval = $datetime1->diff($datetime2);
            $msgTime = date('d/m/Y H:i a',strtotime($msg['created_at']));
            if($interval->d > 0)
                $msgTime = $interval->d.' days ago';
            elseif($interval->h > 12)
                $msgTime = $interval->h.':'.$interval->i.' ago';
            else
                $msgTime = date('h:i a',strtotime($msg['created_at']));
            $msg_html .='<div class="message-body mt-3">';
            if($msg['view_status']=='0'){
            $msg_html .='<span class="notify"></span>';
            }
            $msg_html .='<div class="header d-flex justify-content-between">';
            $msg_html .='<p class="'.(($msg['status']=='1') ? "completed":'').'">'.$subject.'</p>';
            $msg_html .='<span class="read_msg" style="cursor: pointer;" data-item="'.$msg['id'].'"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none"><path d="M2 2L11 9.5L2 17" stroke="'.(($msg['status']=='1') ? "#A9A9A9":'#10B2EE').'" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
            $msg_html .='</div>';
            $msg_html .='<p class="message-content">'.strip_tags($firstLine).'</p>';
            $msg_html .='<div class="footer d-flex justify-content-between"><p>by PIRB</p><p>'.$msgTime.'</p></div>';
            $msg_html .='</div>';           
        }
    }
    else
    {
        $msg_html .= '<span>No messages found.</span>';
    }
    /* Message - End */
?>
<div class="dashboard">
    <div class="row">
        <div class="performace-table col-md-6">
            <h1 class="heading">PERFORMANCE STATUS<span>i</span></h1>
            <div class="status">
                <div class="standing">
                    <div class="circle-big" style="display: none;">                        
                        <svg viewBox="0 0 100 100"  preserveAspectRatio="none" data-value="<?php echo $performance_percentage; ?>"  width="130" height="130">
                            <circle r="45" cx="50" cy="50" stroke="#D4D4D4" stroke-opacity="0.5" stroke-width="7" />
                            <path class="meter" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="#D2E288"/>
                            <text x="50" y="28" text-anchor="middle" dominant-baseline="central" class="prank">Rank #<?php echo $province_rank; ?></text>
                            <text x="50" y="40" text-anchor="middle" dominant-baseline="central" class="pperformance">Overall</text>
                            <text x="50" y="50" text-anchor="middle" dominant-baseline="central" class="pperformance">Performance</text>
                            <text x="50" y="65" text-anchor="middle" dominant-baseline="central" class="small"><?php echo $performance_score;?></text>
                            <text x="50" y="75" text-anchor="middle" dominant-baseline="central" class="cpd">based on CPD</text>
                        </svg>                                                          
                    </div>
                    <div class="sts-performace text-center">
                        <p class="view_performance"><a href="<?php echo base_url().$rootDir.'plumber/performancestatus/index';?>">View Performance</a></p>
                        <h4>YOUR STANDINGS</h4>
                        <div class="row m-0">
                            <div class="col-md-3 p-0">
                                <p class="heading">
                                    Position
                                </p>
                            </div>
                            <div class="col-md-6 p-0">
                                <p class="heading">
                                    Name
                                </p>
                            </div>
                            <div class="col-md-3 p-0">
                                <p class="heading">
                                    Points
                                </p>
                            </div>
                        </div>
                        <?php echo (isset($province_html) ? $province_html: ''); ?>
                    </div>
                </div>
                <div class="leaderboard">
                    <div class="top">
                        <h5 class="heading">LEADERBOARD</h5>
                        <button class="reg">Region</button>                     
                    </div>
                    <div class="region text-end">
                        <?php echo form_dropdown('city', $cities, $userdata['city'], ['id' => 'city', 'class' => 'form-control']); ?>
                        <p><i class="fa-solid fa-angle-left"></i></p>
                    </div>
                    <div class="head d-flex justify-content-between">
                        <span>Pos</span>
                        <span>Points</span>
                    </div>
                    <div class="region-wrapper"> <?php echo (isset($region_html)) ? $region_html:'';?></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="dashabord-audit-statement">
                <h1 class="heading">Audit Statments</h1>
                <div class="row">
                    <div class="status-table col-md-12">
                        <div class="card">
                            <div class="progress-status">
                                <div class="row">
                                    <div class="col-md-9">
                                        <div class="status-count">
                                            <button class="list active">Total Audits<span><?php echo $total;?></span></button>
                                            <button class="list">In Progress<span><?php echo $inprogress;?></span></button>
                                            <button class="list">Refixes Due<span><?php echo $refixdue;?></span></button>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="failed-ratio">
                                            <div class="circle-big">                                               
                                                <svg viewBox="0 0 100 100"  preserveAspectRatio="none" data-value="<?php echo $audit_failed_ratio;?>"  width="90" height="90">
                                                    <circle r="45" cx="50" cy="50" stroke="#D4D4D4" stroke-opacity="0.5" stroke-width="10" />
                                                    <path class="meter" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="#F44F4F" stroke-width="10"/>
                                                    <text x="50" y="38" text-anchor="middle" dominant-baseline="central" class="rank"><?php echo $audit_failed_ratio.'%';?></text>
                                                    <text x="50" y="55" text-anchor="middle" dominant-baseline="central" class="performance">Audit Failed</text>
                                                    <text x="50" y="68" text-anchor="middle" dominant-baseline="central" class="performance">Ratio</text>
                                                </svg>                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="datas">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="col-md-4">COC no.<span>Date</span></th>
                                            <th class="col-md-6 text-center">Status</th>
                                            <th class="col-md-2 text-end">Info</th>
                                        </tr>
                                    </thead>
                                    <tbody><?php echo (isset($audithtml) ? $audithtml: ''); ?></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8 statement">
            <h1 class="heading mt-3 mb-3">CPD REWARD PROGRESS<span>i</span></h1>
            <div class="card">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <div class="points text-center">
                            <p class="title">YOU HAVE</p>
                            <span class="point"><?php echo $userdetails['cpd_rewards_point'];?></span>
                            <p class="title">CPD Points</p>
                        </div>      
                    </div>
                    <div class="col-md-10">
                        <?php
                            if(!empty($rewards))
                            {
                                echo '<div class="circular-progress">';
                                echo '<div class="title-wrapper">';
                                echo $titles;
                                echo '</div>';
                                echo '<div class="progress-wrapper">';
                                $i=0;
                                foreach($rewards as $reward)
                                {                                     
                                    ?>
                                        <div class="svg_content">
                                            <div class="svg_inn">
                                                <svg class="cpd_<?php echo strtolower($reward['reward_level']);?>" viewBox="0 0 100 100"  preserveAspectRatio="none" data-value="<?php echo (($userdetails['cpd_rewards_point']<$reward['points']) ? ((($userdetails['cpd_rewards_id']+1)==$reward['reward_id']) ? $percentage:'0'):'100');?>" width="100">
                                                    <circle r="45" cx="50" cy="50" stroke="#d4d4d4" stroke-opacity="0.5" stroke-width="10" />
                                                    <path class="meter meter2 <?php echo (($userdetails['cpd_rewards_point']<$reward['points']) ? 'meter1':'');?>" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="#00aded" stroke-width="10" style="transition:unset !important;"/>
                                                    <text x="50" y="68" text-anchor="middle" dominant-baseline="central"><?php echo $reward['points']. (($i=='4') ? '+':'');?> CPD</text>
                                                    <image href="<?php echo base_url('assets/images/').strtolower($reward['reward_level']).'.png';?>" width="40"  class="image" x="30" y="20"/> 
                                                </svg>    
                                            </div>
                                        </div>                                    
                                    <?php                                        
                                    /*if($i!='4'):*/
                                    ?>
                                   <!--  <div class="hmeter h_<?php echo ucwords($reward['reward_level']); ?>" style="width: 100px;">
                                        <span style="width: <?php echo (($userdetails['cpd_rewards_point']<$reward['points']) ? '0':'100');?>%;"></span>
                                    </div> -->
                                    <?php
                                    /*endif;*/
                                    $i++;
                                }
                                echo '</div>';
                                echo '<div class="button-wrapper">';
                                //echo '<div class="button-inner-wrapper">';
                                echo $buttons;
                                //echo '</div>';
                                echo '</div>';
                                ?>
                                    <div class="h_Progress">
                                        <div class="hbar_content">
                                            <div class="hmeter h_bar">
                                                <span style="width: 0%;"></span>
                                            </div>
                                            <div class="hmeter h_bar progress_h_bar">
                                                <span style="width: <?php echo (($userdetails['cpd_rewards_point']<$reward['points']) ? '0':'100');?>%;"></span>
                                            </div>  
                                        </div>
                                    </div>                                     
                                <?php
                                echo '</div>';
                            }
                        ?>                       
                        <div class="circular-progress" style="display:none;">         
                            <svg viewBox="0 0 100 100"  preserveAspectRatio="none" data-value="<?php echo $percentage;?>" width="100">
                                <circle r="45" cx="50" cy="50" stroke="blue" stroke-opacity="0.5" />
                                <path class="meter meter1" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="red"/>
                                <text x="50" y="68" text-anchor="middle" dominant-baseline="central">10</text>
                                <text x="50" y="80" text-anchor="middle" dominant-baseline="central">test</text>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <h1 class="heading mt-3 mb-3">COC Statments<span>i</span></h1>
            <div class="card">
            <div class="coc-statement">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="col-md-2">COC no.</th>
                            <th class="col-md-2">Status</th>
                            <th class="col-md-2">Type</th>
                            <th class="col-md-3">Adress</th>
                            <th class="col-md-2">Allocation Date</th>
                            <th class="col-md-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo (isset($cochtml) ? $cochtml: ''); ?>
                    </tbody>
                </table>
            </div>
        </div>
        </div>
        <div class="col-md-4 messages">
            <h1 class="heading mt-3 mb-3">MESSAGES<span>i</span></h1>
            <div class="card">
                <div class="message-container">
                    <?php echo (isset($msg_html) ? $msg_html:'');?>                    
                </div>
            </div>
        </div>
    </div>   
</div>
<div class="modal fade" id="msgModal" tabindex="-1" aria-hidden="true"  aria-labelledby="msgModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="msgModalLabel">Message</h5>
                <!-- <button type="button" class="close" data-bs-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button> -->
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
<!-- Modal -->

<style>
    .circular-progress{
    float: left;
    }
    circle {     
      stroke-dasharray: 0;
      fill: none;
    }
    .meter{
      fill: none !important;
      transition: stroke-dashoffset 1s cubic-bezier(0.43, 0.41, 0.22, 0.91);
      transform-origin: center center;
      transform: rotate(-90deg) scaleX(-1);
    }
    .meter2 {
      /*stroke-width: 10px;*/
      /*stroke: #008eff;*/
      fill: none !important;
    transition: stroke-dashoffset 1s cubic-bezier(0.43, 0.41, 0.22, 0.91);
      transform-origin: center center;
      /*transform: rotate(-91deg) scale(1, 1.03);*/
     /* transform: rotate(-90 150 150) translate(18.75,18.75);*/
    }
    text.rank {
        color: #000;
      font-weight: 500;
      font-size: 13px;
    }
    text.performance {
        color: #000;
      font-weight: 500;
      font-size: 8px;
    }
    text.prank {
        color: #000;
      font-weight: 500;
      font-size: 8px;
    }
    text.pperformance {
        color: #000;
      font-weight: 600;
      font-size: 10px;
    }
    text.small {
      font-weight: 600;
      font-size: 10px;
    }
    text.cpd {
        font-weight: 400;
        font-size: 6px;
        color: #000;
    }
    /* PROGRESS BAR - BASE */
    .hmeter { 
        height: 12px;
        height: 12px;
        position: absolute;
        background: #d4d4d4;
    }

    .hmeter > span {
        display: block;
        height: 100%;
        background-color: #00aded;
        position: relative;
        overflow: hidden;
    }
    .hmeter > span:after {
        content: "";
        position: absolute;
        top: 0; left: 0; bottom: 0; right: 0;    
        overflow: hidden;
    }

    /* PROGRESS BAR - ANIMATION */
    @-webkit-keyframes move {
      0% {background-position: 0 0;}
      100% {background-position: 30px 30px;}
    }
    @-moz-keyframes move {
      0% {background-position: 0 0;}
      100% {background-position: 30px 30px;}
    }
    ::-ms-fill-lower {background: #00aded;}


.empty_table {
    width: 70%;
    margin: auto;
    text-align: center;
}

.empty_table .No_stock_available {
    color: #00aded;
    font-size: 12px;
    font-weight: 600;
}

.empty_table button.buy_more {
    background: #806a50;
    border: none;
    border-radius: 7px;
    color: #fff;
    font-weight: 600;
    font-size: 12px;
    padding: 5px 10px;
}
</style>
<script type="text/javascript">
$(function(){
    var baseurl= '<?php echo base_url();?>';
    var curRewardLevel = '<?php echo $curRewardLevel;?>';

    $('.circle-big').show();
    var meters = document.querySelectorAll('svg[data-value] .meter');
    meters.forEach((path) => {
        var length = path.getTotalLength();  
        var value = parseInt(path.parentNode.getAttribute('data-value'));
        var to = length * ((100 - value) / 100);
        path.getBoundingClientRect();
        path.style.strokeDashoffset = Math.max(0, to);   
        if (path.classList.contains("meter1")) {
            console.log(Math.ceil(180-(value*2)));
            console.log(Math.ceil((-9/5)*value+180));
            $('.meter1').css('transform', "rotate("+Math.ceil((-9/5)*value+180)+"deg) scaleX(-1)");               
        }
    });

    calculateWidth(curRewardLevel); 
    function calculateWidth($level) {
        var tt = Math.min(21 * $level, 100);
        $('.progress_h_bar span').css('width',(tt+'%'));
    }
    
    
    select2('#city');

    $(document).on('select2:select', '#city', function(){
        var city = $(this).val();
        
        ajax('<?php echo base_url().'plumbers/ajax/index/ajaxcityperformancestatus'; ?>', {city: city}, '', { 
            success:function(data){
                var cityHtml = '';
                if (data != '') 
                {
                    $.each(data, function(index, value) {
                        cityHtml += '<div class="list row m-0 mb-2">';
                        cityHtml += '<div class="col-md-1 p-0">';
                        cityHtml += '<span>'+(parseInt(index+1))+'</span>';
                        cityHtml += '</div>';
                        cityHtml += '<div class="col-md-10">';
                        cityHtml += '<div class="row image-name">';
                        cityHtml += '<div class="col-md-3 p-0">';
                        cityHtml += '<span class="image"><a data-lightbox="img" href="'+baseurl+'assets/uploads/plumber/'+value.userid+'/'+value.image+'" class="lb-initialized"><img src="'+baseurl+'assets/uploads/plumber/'+value.userid+'/'+value.image+'" style="width:100%;height:100%;object-fit:contain;"></a></span>';
                        cityHtml += '</div>';
                        cityHtml += '<div class="col-md-8 d-grid align-items-center p-0">';
                        cityHtml += '<p class="name">'+value.name+'</p>';
                        cityHtml += '<span class="company">'+value.company_name+'</span>';
                        cityHtml += '</div>';
                        cityHtml += '</div>';
                        cityHtml += '</div>';
                        cityHtml += '<div class="col-md-1 p-0">';
                        cityHtml += '<span>'+value.point+'</span>';
                        cityHtml += '</div>';
                        cityHtml += '</div>';
                    });
                }
                else
                {
                    cityHtml = '<span>No results Found.</span>';
                }
                $('.region-wrapper').html(cityHtml);
            }
        })
    });

    $(document).on('click','.read_msg',function(){
        var curItem = $(this).attr('data-item');
        ajax('<?php echo base_url().'plumbers/plumber/dashboard/index/message'; ?>', {id: curItem,plumberid:'<?php echo $user_id;?>'}, '', { 
            success:function(data){
                var messageHtml = ''; var messageHtmlF='';
                if (data != '') 
                {
                    messageHtml += '<div>';
                    messageHtml += '<div class="header d-flex">';
                    messageHtml += '<p>'+data.subject+'</p>';
                    messageHtml += '</div>';
                    messageHtml += '<div>';
                    messageHtml += data.body;
                    messageHtml += '</div>';
                    messageHtml += '</div>';

                    messageHtmlF += '<button type="button" class="btn btn-secondary markmsg" data-action="2" data-item="'+data.resultData.id+'" data-bs-dismiss="modal">Mark as Unread</button><button type="button" class="btn btn-primary markmsg" data-action="1" data-bs-dismiss="modal" data-item="'+data.resultData.id+'">ok</button>';
                }
                else
                {
                    messageHtml = '<span>No results Found.</span>';
                    messageHtmlF = '<button type="button" class="btn btn-primary">Clode</button>'
                }
                $('.append_msg_body').html(messageHtml);
                $('.append_msg_footer').html(messageHtmlF);
                $('#msgModal').modal('show');
            }
        });
    });


    $(document).on('click','.markmsg',function(){
        var curItem = $(this).attr('data-item');
        var request = $(this).attr('data-action');
        ajax('<?php echo base_url().'plumbers/plumber/dashboard/index/action'; ?>', {id: curItem,plumber_id:'<?php echo $user_id;?>',status:request,action:'update'}, '', { 
            success:function(data){
                $('#msgModal').modal('hide');
                location.reload();
            }
        });
    });

    ajax('<?php echo base_url().'plumbers/plumber/dashboard/index/action'; ?>', {plumber_id:'<?php echo $user_id;?>',action:'view'}, '', { 
        success:function(data){
            if(data)
            {
                $('.notify').remove();
            }
        }
    });
});
</script>