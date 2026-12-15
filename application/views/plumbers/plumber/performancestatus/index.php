<?php
	$rootDir = '';
    $name = $userdata['name'];

	/* Performance - Start */

    $cpdpoints                      = isset($cpdpoints) ? $cpdpoints: [];
    $allcpdpoints                   = isset($allcpdpoints) ? $allcpdpoints: [];
    $myprovinceperformancestatus    = isset($myprovinceperformancestatus) ? $myprovinceperformancestatus: [];
    $myregionperformancestatus        = isset($myregionperformancestatus) ? $myregionperformancestatus: [];
    $province_rank                  = isset($myprovinceperformancestatus['rank']) ? $myprovinceperformancestatus['rank']: 0;
    $provinces =  (isset($provinces) && (count($provinces) > 0)) ? (array_column($provinces, 'name', 'id')): [];    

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
        else
        {
            $province_items = array_slice($myprovinceperformancestatus['results'], -5);           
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
        if($myprovinceperformancestatus['rank'] == 0)
        {
            $province_html .= '<div class="row data m-0 active">' ;
            $province_html .= '<div class="col-md-3 p-0"><p class="listing"> 0 </p></div>' ;
            $province_html .= '<div class="col-md-6 p-0"><p class="listing">'.$name.'</p></div>' ;
            $province_html .= '<div class="col-md-3 p-0"><p class="listing"> 0 </p></div>' ;
            $province_html .= '</div>' ;
        }
    }
    else
    {
        if(($myprovinceperformancestatus['rank'] == 0) && empty($province_items))
        {
            $province_html .= '<div class="row data m-0">' ;
            $province_html .= '<div class="col-md-3 p-0"><p class="listing"></p></div>' ;
            $province_html .= '<div class="col-md-6 p-0"><p class="listing">Performance will be generated soon.</p></div>' ;
            $province_html .= '<div class="col-md-3 p-0"><p class="listing"></p></div>' ;
            $province_html .= '</div>' ;
        }
    }   

    $region_html = '';
    if(!empty($myregionperformancestatus))
    {
        $i=0;
        foreach($myregionperformancestatus as $key=>$region_item)
        {
            if($i>2)
                break;

            $profile_pic = $profile_pic_wrapper = '';
            $core_path = './assets/uploads/plumber/'.$region_item['userid'].'/'.$region_item['image'];
            if(($region_item['image']!='') && (file_exists($core_path)))
            {
                $profile_pic = base_url().'assets/uploads/plumber/'.$region_item['userid'].'/'.$region_item['image'];
                $profile_pic_wrapper = '<a data-lightbox="img" href="'.$profile_pic.'" class="lb-initialized"><img src="'.$profile_pic.'"></a>';
            }

            $region_html .= '<div class="list row m-0 mb-2 '.(($region_item['userid']==$user_id) ? 'active':'').'">' ;
            $region_html .= '<div class="col-md-1 p-0"><span>'.($key+1).'</span></div>' ;    
            $region_html .= '<div class="col-md-10">' ;
            $region_html .= '<div class="row image-name">' ;
            $region_html .= '<div class="col-md-3 p-0">' ;
            $region_html .= '<span class="image">'.$profile_pic_wrapper.'</span>' ;
            $region_html .= '</div>' ;
            $region_html .= '<div class="col-md-9 p-0">' ;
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
?>
<div class="performance">
    <h1 class="heading">PERFORMANCE STATUS<span class="tool-tip">i<span class="tooltiptext">This refers to the individual’s ranking, nationally and regionally, through their accumulated CPD points daily.</span></span></h1>
    <?php echo $notification; ?>
    <div class="row">
        <div class="status-table col-md-7">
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
                        <p>View Performance</p>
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
                        <?php echo form_dropdown('province', $provinces, $userdata['province'], ['id' => 'province', 'class' => 'form-control']); ?>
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
    </div>
    <h1 class="heading mt-3 mb-2">Performance Points<span>i</span></h1>
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="search pt-2 pb-3 newsearch" id="newSearch"></div>
                <div class="datas">                    
                    <table class="table datatables">
                        <thead>
                            <tr>
                                <th>Date of Performance</th>
                                <th>Performance Type</th>
                                <th>Comments</th>
                                <th>Points</th>                     
                            </tr>
                        </thead>                        
                    </table> 
                </div> 
            </div>
        </div>
    </div>
</div>
<script>
	$(function(){	

		var baseurl= '<?php echo base_url();?>';
        var pagestatus = '<?php echo $pagestatus; ?>';

	    $('.circle-big').show();
	    var meters = document.querySelectorAll('svg[data-value] .meter');
	    meters.forEach((path) => {
	        var length = path.getTotalLength();  
	        var value = parseInt(path.parentNode.getAttribute('data-value'));
	        var to = length * ((100 - value) / 100);
	        path.getBoundingClientRect();
	        path.style.strokeDashoffset = Math.max(0, to);   
	    });

	    // select2('#province');
        
	    $(document).on('select2:select', '#province', function(){
	        var province = $(this).val();
	        
	        ajax('<?php echo base_url().'plumbers/ajax/index/ajaxregionperformancestatus'; ?>', {province: province}, '', { 
	            success:function(data){
	                var cityHtml = '';
	                if (data != '') 
	                {
	                    $.each(data, function(index, value) {
                                var  image_template = '';
                                if(value.image!=''){
                                    //checkFileExists(value.image, function (exists) {
                                    //if (exists) {
                                       image_template = '<span class="image"><a data-lightbox="img" href="'+baseurl+'assets/uploads/plumber/'+value.userid+'/'+value.image+'" target="_blank" class="lb-initialized"><img src="'+baseurl+'assets/uploads/plumber/'+value.userid+'/'+value.image+'"></a></span>';
                                    //}
                                //});
                                }
	                        cityHtml += '<div class="list row m-0 mb-2">';
	                        cityHtml += '<div class="col-md-1 p-0">';
	                        cityHtml += '<span>'+(parseInt(index+1))+'</span>';
	                        cityHtml += '</div>';
	                        cityHtml += '<div class="col-md-10">';
	                        cityHtml += '<div class="row image-name">';
	                        cityHtml += '<div class="col-md-3 p-0">';
                            cityHtml += '<span class="image">'+image_template+'</span>';
	                        cityHtml += '</div>';
	                        cityHtml += '<div class="col-md-9 p-0">';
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
        console.log('correct');
		var options = {
            destroy:1,
            search: '0',
			lengthmenu: [5],
            lengthchange: '0',            
            language: { "paginate" :{"next" : '<i class="fa-solid fa-chevron-right"></i>', "sPrevious":'<i class="fa-solid fa-chevron-left"></i>'},"emptyTable": "You have 0 available performance points."},             
			url 	: 	'<?php echo base_url().$rootDir."plumber/performancestatus/index/DTPerformancestatus"; ?>',
			data	: 	{page : 'plumberperformancestatus', archive : pagestatus},
			columns : 	[
							{ "data": "date" ,'class':'date'},
							{ "data": "type", 'class':'type' },
							{ "data": "comments", 'class':'comment' },
							{ "data": "point", 'class':'point' },
							//{ "data": "attachment", 'class':'attachment' }							
						],
			//target : [0],
			sort : '0',
			rowid: 'invoiceno',
			initcomplete :  function(){
		          //$(".dataTables_filter").detach().appendTo('#newSearch');
		       }	
		};		
		ajaxdatatables('.datatables', options);
		//$('.dataTables_paginate').addClass('table-pagination');	
	});

    function checkFileExists(fileUrl, callback) {
        var xhr = new XMLHttpRequest();
        xhr.open('HEAD', fileUrl, true);

        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4) {
                if (xhr.status == 200) {
                    // File exists
                    callback(true);
                } else {
                    // File does not exist
                    callback(false);
                }
            }
        };

        xhr.send();
    }
</script>