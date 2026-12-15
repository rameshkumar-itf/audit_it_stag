<p>Diary of Activities</p>
<div class="row">
	<div class="col-12">
		<?php			
			foreach($results as $result){
				//echo "result";print_r($result);die;
				$id 			= isset($result['id']) ? $result['id'] : '';
				$adminname 		= isset($result['adminname']) ? $result['adminname'] : '';
				$plumbername 	= isset($result['plumbername']) ? $result['plumbername'] : '';
				$companyname 	= isset($result['companyname']) ? $result['companyname'] : '';
				$auditorname 	= isset($result['auditorname']) ? $result['auditorname'] : '';
				$cocid 			= isset($result['coc_id']) ? $result['coc_id'] : '';
				$action 		= isset($result['action']) ? $result['action'] : '';
				$type 			= isset($result['type']) ? $result['type'] : '';
				$message 		= isset($result['message']) ? $result['message'] : '';
				if ($type =='4') {
					$datetime 	= isset($result['datetime']) && $result['datetime']!='1970-01-01' ? date('d-m-Y H:i:s', strtotime($result['datetime'])) : '';
				}else{
					$datetime 	= isset($result['datetime']) && $result['datetime']!='1970-01-01' ? date('d-m-Y', strtotime($result['datetime'])) : '';
				}
				$diary			= $this->config->item('diary');
		?>
			<div>
				<?php if($message!=''){ 
					//echo "messege not empty";
					if($type!=''){
						echo ($datetime!='') ? $datetime.' -  ' : '';
						
							if($type=='1') echo $adminname;
							elseif($type=='2') echo $plumbername;
							elseif($type=='3') echo $companyname;
							elseif($type=='4') echo $auditorname;
							elseif($type=='5') echo 'System';
							
							echo ' : ';
						}						

					echo $message; 

					echo ($cocid!='' && $cocid!='0') ? ' - '.$cocid : '';
				}else{//echo "second"; ?>
					<?php echo ($datetime!='') ? $datetime.' -  ' : ''; ?>
					<?php echo ($type=='') ? $adminname.' : ' : ''; ?>
					<?php 
						if($type!=''){
							if($type=='1') echo $adminname;
							elseif($type=='2') echo $plumbername;
							elseif($type=='3') echo $companyname;
							elseif($type=='4') echo $auditorname;
							elseif($type=='5') echo 'System';
							
							echo ' : ';
						}
					?>
					<?php echo isset($diary[$action]) ? $diary[$action] : ''; ?>
					<?php echo ($cocid!='' && $cocid!='0') ? ' - '.$cocid : ''; ?>
				<?php } ?>
			</div>
		<?php 
			}
		?>
	</div>
</div>