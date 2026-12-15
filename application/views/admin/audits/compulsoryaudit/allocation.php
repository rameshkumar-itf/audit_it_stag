<?php

$uids = array_unique(array_column($plumbers, 'uid'));

$result = array_map(function($uid) use ($plumbers) {
    $rows = array_filter($plumbers, fn($row) => $row['uid'] == $uid);

    $first = reset($rows);

    // collect installation_type into array
    $first['installation_type'] = array_column($rows, 'installation_type');

    return $first;
}, $uids);
//echo '<pre>';print_r($result);
$compulsoryPlumbers = array_intersect_key($plumbers,array_unique(array_column($plumbers, 'uid')));
$allAuditors	= (isset($auditors) && !empty($auditors)) ? $auditors : [];

//echo '<pre>';print_r($allAuditors);

$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-18 days'));
?>
<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Compulsory Audit COC Allocation for Audits</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Compulsory Audit COC Allocation for Audits</li>
			</ol>
		</div>
	</div>
</div>
<?php //echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<?php if($checkpermission){  ?>
				<div class="row">
					<div class="col-md-9"></div>					
					<div class="col-md-3">
						  <a href="<?php echo base_url();?>admin/audits/Compulsory_audit/coc_allocation" class="active_link_btn">Back</a>
					</div>
				</div>

				<form class="mt-4 form" action="" method="post">
					<div class="row">					
						<div class="col-md-2">
							<div class="form-group">
								<label for="auditor">Auditors</label>
								<select class="form-control"  name="auditor" id="auditor">
									<option value=""> Select Auditor </option>
									<?php 
										foreach($allAuditors as $auditor)
										{													
											echo '<option value="'.$auditor['id'].'"'. $selected.' data-province="'.$auditor['province'].'" data-city="'.$auditor['city'].'" data-suburb="'.$auditor['suburb'].'">'.$auditor['name'].' '.$auditor['surname'].'</option>';
										}
									?>									
									
								</select>
							</div>			
						</div>
						<div class="col-md-6">
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="auditor">Plumbers</label>
								<select class="form-control"  name="plumbers" id="plumbers">
									<option value=""> Select Plumbers </option>
									<?php 
										$total = count($plumbers);
								        foreach($plumbers as $i => $plumber) {
								            $uid = $plumber['uid'];
								            $installation_type = $plumber['installation_type'];

								            $seen[$uid]['installation'][] = $installation_type;
								            $seen[$uid]['name'] = $plumber['name'];
								            $seen[$uid]['registration_no'] = $plumber['registration_no'];

								            $nextUid = $plumbers[$i+1]['uid'] ?? null;
								            if ($nextUid !== $uid) {
								                echo '<option value="'.$uid.'" data-installation="'.implode(',', $seen[$uid]['installation']).'">'
								                    .$seen[$uid]['name'].' ('.$seen[$uid]['registration_no'].')'
								                    .'</option>';
								            }
								        }										
									?>	
								</select>
							</div>		
						</div>
					</div>

					<div class="row">

						<div class="col-md-10">
							<div id="map" style="height: 800px;width: auto;"></div>
						</div>
						<div class="col-md-2 text-right">							
							<button type="submit" name="submit" value="submit" class="btn btn-primary">Allocate</button>
						</div>
					</div>
				</form>
			<?php } ?>			
			</div>
		</div>
	</div>
</div>


<script>
	// var map;
	// var geocoder;
	// var marker;

$(function(){

	// function addMarker(lat, lng, title = '') {
	//     const map = document.querySelector('#myMap');
	//     const marker = document.createElement('gmp-marker');
	//     marker.setAttribute('position', `${lat},${lng}`);
	//     marker.setAttribute('title', title);
	//     map.appendChild(marker);
	// }

	// function initMap() {
	//     // Center map somewhere neutral initially
	//     map = new google.maps.Map(document.getElementById('addressmap'), {
	//         center: { lat: -30.5595, lng: 22.9375 }, // India center
	//         zoom: 5
	//     });
	//     geocoder = new google.maps.Geocoder();
	// }	

	// // Initialize map
	// initMap();

	$('#plumbers').on('change',function(){
		var plumber_id = $(this).val();
		var installation_type = $(this).find('option:selected').data('installation');
        //var installations = installation_type ? installation_type.toString().split(',') : [];

		var results = []; 
        if(plumber_id!='' && installation_type!='0'){
        	var installation_types = installation_type.toString().split(',');        	
            var requestsCompleted = 0;

            installation_types.forEach(function(type) {
                $.ajax({
                    type: "POST",
                    url: '<?php echo base_url()."admin/audits/cocallocate/index/coc"; ?>',
                    data: { 
                        'user_id': plumber_id,
                        'installation_type': type,
                        start_date_range:'<?php echo $start_date?>',
                        end_date_range:'<?php echo $end_date;?>'
                    },
                    //dataType:'json',
                    success: function(data) {
                        results.push(JSON.parse(data));// store this type's result
                    },
                    complete: function() {
                        requestsCompleted++;
                        if (requestsCompleted === installation_types.length) {
                            console.log('All installation types results:', results);

                            if(results.length > 0){
                            	var location = [];

                            	for(var j = 0; j < results.length; j++){
							        var response = results[j].result; 
							        for(var i = 0; i < response.length; i++){
							            location.push({
							                suburb: response[i].suburbname,
							                city: response[i].cityname,
							                province: response[i].provincename,
							                type:'plumber'
							            });
							        }
							    }
							    if(location.length > 0) {
							        addAddress(location);
							    }else{
					          		sweetalertautoclose("No COCs Found.");	
					          	}
				          	}
				          	else{
				          		sweetalertautoclose('No COCs Found.');					
				          	}                            
				            // Loop through all returned COCs
				            // results.forEach(function(coc) {
				            //     var address = `${coc.suburbname}, ${coc.cityname}, ${coc.provincename}, South Africa`;

				            //     // Use Google Maps Geocoding API
				            //     fetch(`https://maps.googleapis.com/maps/api/geocode/json?address=${encodeURIComponent(address)}&key=<?php echo $this->config->item('googleapikey'); ?>`)
				            //         .then(response => response.json())
				            //         .then(geoData => {
				            //             if (geoData.status === "OK") {
				            //                 var location = geoData.results[0].geometry.location;
				            //                 addMarker(location.lat, location.lng, address);
				            //             } else {
				            //                 console.warn('Geocode failed:', geoData.status, address);
				            //             }
				            //         });
				            // });
                        }
                    }
                });
            });
        }else if(plumber_id!='' && installation_type=='0'){
        	$.ajax({
		        type: "POST",
		        url: '<?php echo base_url()."admin/audits/cocallocate/index/coc"; ?>',
		        data: {'user_id' : plumber_id,start_date_range:'<?php echo $start_date?>',end_date_range:'<?php echo $end_date;?>'},       
		        beforeSend: function(){
					//
				},
		        success: function(data){
		        	results.push(JSON.parse(data));
		        },
                complete: function() {		        	
		        	if(results.length > 0){
                    	var location = [];

                    	for(var j = 0; j < results.length; j++){
					        var response = results[j].result; 
					        for(var i = 0; i < response.length; i++){
					            location.push({
					                suburb: response[i].suburbname,
					                city: response[i].cityname,
					                province: response[i].provincename,
					                type:'plumber'
					            });
					        }
					    }
					    if(location.length > 0) {
					        addAddress(location);
					    }else{
			          		sweetalertautoclose("No COCs Found.");	
			          	}
		          	} else{
		          		sweetalertautoclose('No COCs Found.');					
		          	}
		        }
		    });
        }        
	});

	$('#auditor').on('change',function(){
		var auditor 	= $(this).val();
		var province 	= $(this).find('option:selected').data('province');
		var city 		= $(this).find('option:selected').data('city');
		var suburb 		= $(this).find('option:selected').data('suburb');

		var location = [{suburb: suburb, city:city, province: province,type:'auditor'}];
		addAddress(location);
	});
});

</script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
	// Example addresses
	let addresses = [
	    "1600 Amphitheatre Parkway, Mountain View, CA",
	    "1 Infinite Loop, Cupertino, CA",
	    "Eiffel Tower, Paris, France"
	];

	var map = L.map('map').setView([-30.5595, 22.9375], 6);
	L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
	    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
	}).addTo(map);

	var currentAuditorMarker = null;
	function addAddress(address,type){
		if(address !=''){

			for(var i=0; i<address.length; i++){
				let loc = address[i];
				let location = (encodeURIComponent(`${loc.suburb}, ${loc.city}, ${loc.province}, South Africa`));
				let url = `https://nominatim.openstreetmap.org/search?q=${location}&format=json&limit=1&countrycodes=za`;

				$.ajax({
			          url: url,
			          type: "GET",
			          dataType: "json",
			          //headers: { "User-Agent": "YourAppName/1.0" },
			          success: function(data){
			          	console.log(data);
			          	if(data.length > 0){	
			          		if(loc.type == 'auditor'){
				          		if (currentAuditorMarker) {
			                        map.removeLayer(currentAuditorMarker);
			                    }		          		
							    currentAuditorMarker = L.marker([parseFloat(data[0].lat), parseFloat(data[0].lon)]).addTo(map);
	         					currentAuditorMarker.bindPopup(`<b>Auidtor:${loc.suburb}, ${loc.city}, ${loc.province}</b><br/>Lat: ${parseFloat(data[0].lat)}, Lon: ${parseFloat(data[0].lon)}`).openPopup();
         					}else{
         						let marker = L.marker([parseFloat(data[0].lat), parseFloat(data[0].lon)]).addTo(map);
	         					marker.bindPopup(`<b>COC:${loc.suburb}, ${loc.city}, ${loc.province}</b><br/>Lat: ${parseFloat(data[0].lat)}, Lon: ${parseFloat(data[0].lon)}`).openPopup();
         					}
			          	}else{
			          		sweetalertautoclose("Cant able to find locations");	
			          	}
			          },
			          error: function(err){
			            console.error("AJAX error for:", key, err);			           
			          }
			        });
			}

		}
		//L.marker([51.5, -0.09]).addTo(map)
		//let marker = L.marker([loc.lat, loc.lon]).addTo(map);
	}

	// L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
	//     maxZoom: 19,
	//     attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
	// }).addTo(map);

	// L.marker([51.5, -0.09]).addTo(map)
    // .bindPopup('A pretty CSS popup.<br> Easily customizable.')
    // .openPopup();


</script>