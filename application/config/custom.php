<?php

$config['sitename']	 				= 	'Audit IT';

$config['mailname']	 				= 	'PIRB';



$file_paymentdetails	=	APPPATH."config/paymentDetailsConfidential.php";

if (file_exists($file_paymentdetails)) {

include_once $file_paymentdetails;

}

	

$config['customstockno']			= 	'444271';





$config['psidconfig']	 			= 	['2', '6'];

$config['roleadmin']	 			= 	'1';

$config['rolesubadmin']	 			= 	'2';

$config['roleplumber']	 			= 	'3';

$config['rolecompany']	 			= 	'4';

$config['roleauditor']	 			= 	'5';

$config['roleresellers']	 		= 	'6';





// Rates Table



$config['learner']	 				= 	'23';

$config['assistant']	 			= 	'3';

$config['operator']	 				= 	'4';

$config['qualified']	 			= 	'5'; // registred plumber

$config['licensed']	 				= 	'6';

$config['master']	 				= 	'7';
 
$config['assessmentfee'] 			= 	'25'; // New Registration - 10/05/2023

$config['adminfee'] 				= 	'26'; // Admin Fee - 08/05/2026

$config['cocpaperwork'] 			= 	'13';

$config['cocelectronic'] 			= 	'14';

$config['psan'] 					= 	'27'; // PIRB System Assessment Notice - 04/11/2026



$config['postage'] 					= 	'2';

$config['couriour'] 				= 	'17';

$config['collectedbypirb'] 			= 	'24';



$config['inspection'] 				= 	'20';



$config['latefee'] 					= 	'10';

$config['cardfee'] 					= 	'11';



$config['specializationfee']		= 	'8';



// Global Performance Table



$config['verypoor']	 				= 	'2';

$config['poor']	 					= 	'3';

$config['good']	 					= 	'4';

$config['excellent']	 			= 	'5';

$config['fair']	 					= 	'20';



$config['plumberverificationyes']	= 	'7';

$config['plumberverificationno']	= 	'8';



$config['cocverificationyes']		= 	'10';

$config['cocverificationno']		= 	'11';



$config['noaudit']					= 	'12';



$config['rollingaverage']			= 	'13';



$config['refixcompletept']			= 	'14';

$config['cautionarypt']				= 	'15';

$config['complimentpt']				= 	'16';

$config['cpdpt']					= 	'17';

$config['bonuspt']					= 	'21';

$config['fpspt']					= 	'22';

$config['daspt']					= 	'23';

$config['clspt']					= 	'24';

$config['apspt']					= 	'25';

$config['cspt']						= 	'26';

$config['num_month_aps']			= 	'29';

$config['num_month_cls']			= 	'30';

$config['num_month_cpd']			= 	'31';





$config['usertype1'] 				= 	[

											'plumber' 	=> '3',

											'company' 	=> '4',

											'auditor' 	=> '5',

											'resellers' => '6',

										];

										

$config['usertype2'] 				= 	[

											'3' 	=> 'plumber',

											'4' 	=> 'company',

											'5' 	=> 'auditor',

											'6' 	=> 'resellers',

										];



$config['status'] 					= 	[

											'' 	=> '',

											'1' => 'Active',

											'0' => 'InActive'

										];

										

$config['status2'] 					= 	[

											'1' => 'Enabled',

											'0' => 'Disabled'

										];



$config['statusicon'] 				= 	[

											'' 	=> '',

											'1' => '<i class="fa fa-check"></i>',

											'0' => '<i class="fa fa-times"></i>'

										];


$config['statusbar']				=	[
											'' 	=> '',
											'1' => '<span class="status_active status" onclick="status(this)">Active</Span>',
											'0' => '<span class="status_inactive status" onclick="status(this)">Inactive</Span>'
										];

$config['statusbar_subtype']		=	[
											'' 	=> '',
											'1' => '<span class="status_active status" onclick="status_sub(this)">Active</Span>',
											'0' => '<span class="status_inactive status" onclick="status_sub(this)">Inactive</Span>'
										];

$config['roletype'] 				= 	[

											'1' => 'Administrator',

											'2' => 'Local Authorities',

											'3' => 'Insurance',

											'4' => 'Guest'

										];



$config['messagegroup'] 			= 	[

											'1' => 'PLUMBER MESSAGE',

											'2' => 'AUDITOR MESSAGE',

											'3' => 'RESELLER MESSAGE',

											'4' => 'COMPANY MESSAGE'

										];



$config['helpgroup'] 			= 	[

											'3' => 'PLUMBER',

											'4' => 'COMPANY',

											'5' => 'AUDITOR',

											'6' => 'RESELLER'

										];



$config['cpdstream'] 				= 	[

											'1' => 'Developmental',

											'2' => 'Work-Based',

											'3' => 'Individual'

										];









$config['titlesign'] 				= 	[
                                            '' 	=> 'Select Your title',
											'1' => 'Mr',

											'2' => 'Mrs',

											'3' => 'Miss',

											'4' => 'Other'

										];

										

$config['gender'] 					= 	[

											'1' => 'Male',

											'2' => 'Female'

										];	

										

$config['racial'] 					= 	[

											'' 	=> 'Select Racial Status',

											'1' => 'Black: African',

											'2' => 'Black: Coloured',

											'3' => 'Black: Indian',

											'4' => 'White',

											'5' => 'Unknown'

										];	

										

$config['yesno'] 					= 	[

											'1' => 'Yes',

											'2' => 'No'

										];

										

$config['homelanguage'] 			= 	[

											'' 	=> 'Select Your Home Language',

											'1' => 'Afrikaans',

											'2' => 'English',

											'3' => 'isiNdebele',

											'4' => 'Other',

											'5' => 'sePedi',

											'6' => 'seSotho',

											'7' => 'seTswana',

											'8' => 'siSwati',

											'9' => 'tshiVenda',

											'10' => 'Unknown',

											'11' => 'isiXhosa',

											'12' => 'xiTsonga',

											'13' => 'isiZulu',

											'14' => 'South African Sign Language'

										];	

										

$config['othernationality'] 		= 	[
                                            '0' => 'South African',

											'1' => 'Asian countries',

											'2' => 'Angola',

											'3' => 'Australia Oceania countries',

											'4' => 'Botswana',

											'5' => 'European countries',

											'6' => 'Lesotho',

											'7' => 'Malawi',

											'8' => 'Mauritius',

											'9' => 'Mozambique',

											'10' => 'Namibia',

											'11' => 'North American countries',

											'12' => 'N/A: Institution',

											'13' => 'Other & rest of Oceania',

											'14' => 'Rest of Africa',

											'15' => 'South Africa',

											'16' => 'SADC except SA',

											'17' => 'Seychelles',

											'18' => 'South / Central American countries',

											'19' => 'Swaziland',

											'20' => 'Tanzania',

											'21' => 'Unspecified',

											'22' => 'Zaire',

											'23' => 'Zambia',

											'24' => 'Zimbabwe'

										];




$config['nationality'] 		= 	[
                                            '' => 'Select Nationality',
                                            '0' => 'South African',

											'1' => 'Asian countries',

											'2' => 'Angola',

											'3' => 'Australia Oceania countries',

											'4' => 'Botswana',

											'5' => 'European countries',

											'6' => 'Lesotho',

											'7' => 'Malawi',

											'8' => 'Mauritius',

											'9' => 'Mozambique',

											'10' => 'Namibia',

											'11' => 'North American countries',

											'12' => 'N/A: Institution',

											'13' => 'Other & rest of Oceania',

											'14' => 'Rest of Africa',

											'15' => 'South Africa',

											'16' => 'SADC except SA',

											'17' => 'Seychelles',

											'18' => 'South / Central American countries',

											'19' => 'Swaziland',

											'20' => 'Tanzania',

											'21' => 'Unspecified',

											'22' => 'Zaire',

											'23' => 'Zambia',

											'24' => 'Zimbabwe'

										];

		

$config['disability'] 				= 	[

											'' 	=> 'None',

											'1' => 'Sight (even with glasses)',

											'2' => 'Hearing (even with h. aid)',

											'3' => 'Communication(talk/listen)',

											'4' => 'Physical (move/stand etc)',

											'5' => 'Intellectual (learn etc)',

											'6' => 'Emotional (behav/psych)',

											'7' => 'Multiple',

											'8' => 'Disabled but unspecified',

											'9' => 'None',

											'10' => 'None now - was Sight',

											'11' => 'None now - was Hearing',

											'12' => 'None now - was Communic',

											'13' => 'None now - was Physical',

											'14' => 'None now - was Intellect',

											'15' => 'None now - was Emotional',

											'16' => 'None now - was Multiple',

											'17' => 'None now - was Disabled but unspecified'

										];	

										

$config['citizen'] 					= 	[

											'1' => 'Dual (South African & Other)',

											'2' => 'Other',

											'3' => 'Permanent',

											'4' => 'South African'

										];		

										

$config['deliverycard'] 			= 	[
											/*'1' => 'Postage',
											'2' => 'Courier',
											'3' => 'Collected at PIRB'*/
											'1' => 'Post',
											'2' => 'Courier',
											'3' => 'Collect at PIRB Office (Centurion)'
										];

										

$config['employmentdetail'] 		= 	[

											'1' => 'Employed',

											'2' => 'Unemployed'

										];	

										

$config['companydetail'] 			= 	[

											'1' => 'From Data Listing'

										];	

										

$config['designation1'] 			= 	[

											'1' => 	'

													<div class="des_points">

														<label>

														<input type="radio" value="1" name="designation" class="designation" data-radio="radio1"> <p>Learner Plumber</p>

														</label>

														<p>The following designation requirements must be met to hold and/or maintain a Learner Plumber designation;</p>

														<ul>

															<li>Completion of the PIRB induction course;</li>

															<li>Must preferably be employed and must work under the supervision and/or mentorship of a Licensed or Registered Plumber;</li>

															<li>Provide details of the PIRB Licensed/Registered Plumber under whose adequate supervision and/or mentorship you will be doing your plumbing training;</li>

															<li>Obtain 10 CPD points over 12-month cycle</li>

															<li>Re-register every 12 months.</li>

														</ul>

														<p>Current Registration Fee : %s</p>

													</div>

													',

											'2' => 	'

													<div class="des_points">

													<label>

														<input type="radio" value="2" name="designation" class="designation"  data-radio="radio1"> <p>Technical Assistant Practitioner</p>

													</label

														<p>The following designation requirements must be met to hold and/or maintain a Technical Assistant Practitioner designation;</p>

														<ul>

															<li>3 Years proven practicing experience in the plumbing industry</li>

															<li>Completion of the PIRB online induction course;</li>

															<li>Obtain 10 CPD points over 12-month cycle</li>

															<li>Re-register every 12 months</li>

														</ul>

														<p>Current Registration Fee : %s</p>

													</div>

													',

											'3' => 	'

													<div class="des_points">

													<label>

														<input type="radio" value="3" name="designation" class="designation"  data-radio="radio1"> <p>Technical Operator Practitioner</p>

													</label>

														<p>The following designation requirements must be met to hold and/or maintain a Technical Operating Practitioner:</p>

														<ul>

															<li>3 Years proven practicing experience in the plumbing industry and respective designation being applied for;</li>

															<li>Completion of the PIRB online induction course;</li>

															<li>Pass the PIRB’s written and/or practical assessment;</li>

															<li>Obtain 10 CPD points over 12-month cycle;</li>

															<li>Re-register every 12 months.</li>

														</ul>

														<p>Current Registration Fee : %s</p>

													</div>

													',

											'4' => 	'

													<div class="des_points">

													<label>

														<input type="radio" value="4" name="designation" class="designation"  data-radio="radio1"> <p>Licensed Plumber</p>

													</label>

														<p>The following designation requirements must be met to hold and/or maintain a Licensed Plumber Designation;</p>

														<ul>

															<li>Must have completed and passed the relevant plumber trade test as specified in the Manpower Training Act Section 28 or 13 and/or have obtained a plumber qualification in terms of the Skills Development Act;</li>

															<li>Completion of the PIRB online induction course; </li>

															<li>Pass PIRB’s practical and/or written board assessment in the 5 Core PIRB designation levels;</li>

															<li>Obtain 25 CPD points over your respective 12-month registration cycle;</li>

															<li>Re-register every 12 months.</li>

														</ul>

														<p>Current Registration Fee : %s</p>

													</div>

													'

										];		

				

$config['designation2'] 			= 	[ 

											'1' => 'Learner Plumber',

											'2' => 'Technical Assistant Practitioner',

											'3' => 'Technical Operator Practitioner',

											'4' => 'Licensed Plumber',

											'5' => 'Registered Plumber',

											'6' => 'Master Plumber'

										];

				

$config['designation3'] 			= 	[ 

											'1' => 'Learner Plumber',

											'2' => 'Technical Assistant',

											'3' => 'Technical Operator',

											'4' => 'Licensed Plumber',

											'5' => 'Registered Plumber',

											'6' => 'Master Plumber'

										];

$config['designation4'] 			= 	[ 

											'' => 'Select designation',

											'1' => 'Learner Plumber',

											'2' => 'Technical Assistant Practitioner',

											'3' => 'Technical Operator Practitioner',

											'4' => 'Licensed Plumber',

											

										];

				

$config['criminalact'] 				= 	'<div class="custom-control custom-checkbox"><input type="checkbox" name="criminalact" id="criminalact" class="criminalact custom-control-input " value="1"> <label for="criminalact" class="custom-control-label">I fully understand that providing false information regarding my qualification during this application is a criminal offense and can lead to criminal conviction.</label></div>';



$config['registerprocedure'] 		= 	'

											<div class="des_points">

											<h4 class="card-title">The Registered Procedure</h4>

											<ul>

												<li>All qualifications submitted by applicants will be vetted and verified with the relevant authenticating bodies.</li>

												<li>If discrepancies are found, the applicant will be notified via email, SMS, or telephone. The application process will be placed on hold until the discrepancies are resolved.</li>

												<li>Upon approval of the application, a pro forma invoice for the annual registration fee will be sent to the contact details provided. (Current fees are available at <a href="https://www.pirb.co.za" target="_blank" rel="noopener noreferrer">www.pirb.co.za</a>.)</li>

												<li>The registration process will only proceed once payment is received. The applicant will then be registered and added to the PIRB registration database.</li>

												<li>If the applicant requests a registration card, it will either be:
												        ◦ Sent via courier to the address provided on the application form, or
												        ◦ Collected from the PIRB registration office or a designated collection point.</li>

												<li>If sent via courier, a tracking number will be provided via SMS. The applicant is responsible for tracking the delivery. Uncollected items returned to the PIRB will only be resent upon payment of an additional administration fee or can be collected in person.</li>

												<li>Provided all requirements are met and payment is received on time, the PIRB registration process should not take longer than 20 working days from the date of application submission.</li>

												<li>If no payment is received within 30 days from the date of invoice, the application will be removed from the system, and the applicant will need to reapply.</li>

												<li>For further information, visit <a href="https://www.pirb.co.za" target="_blank" rel="noopener noreferrer">www.pirb.co.za</a> or email registration@pirb.co.za.</li>
											</ul>

											</div>

										';

					

$config['acknowledgement'] 			= 	'

											<div class="des_points">

											<h4 class="card-title">Acknowledgement</h4>

											<p>I acknowledge and agree to the following terms as part of my registration or renewal with the Plumbing Industry Registration Board (PIRB):</p>
											<ul>

												<li>I understand that all qualifications submitted during the PIRB registration process will be subject to verification by the relevant authenticating bodies. If a qualification cannot be verified, the matter will be referred to the PIRB Board for review, and registration will proceed only upon their approval.</li>

												<li>I understand that if, at any stage, an authenticating body advises the PIRB that a qualification is invalid or fraudulent, the PIRB reserves the right to immediately revoke my registration status. I accept that it will be my responsibility to resolve any such disputes directly with the authenticating body, and I agree that the PIRB will not be liable for any resulting consequences or damages.</li>

												<li>I understand that plumber registration is an annual process and is subject to the payment of a registration fee, which may be revised from time to time.</li>

												<li>I agree to apply for re-registration at least one calendar month before the expiry date indicated on my registration card. I acknowledge that the PIRB may impose a penalty for late registration.</li>

												<li>I accept that the PIRB may suspend or terminate my registration if I act in a manner contrary to its objectives, violate the PIRB Plumbers’ Code of Conduct, or otherwise act against the interests of the PIRB. I understand that such suspension or termination, along with the reasons, may be publicly disclosed in accordance with PIRB’s disciplinary procedures.</li>

												<li>As a Licensed Plumber, I agree to issue a PIRB Plumbing Certificate of Compliance (COC) for all plumbing work I undertake or supervise.</li>

												<li>I agree to follow all prescribed procedures for issuing PIRB Plumbing COCs and understand that random audits may be conducted to verify compliance. I undertake to cooperate fully with any such audit.</li>

												<li>I acknowledge that failure to issue a PIRB Plumbing COC for applicable work may result in disciplinary action. In the event of a complaint regarding my work or conduct, I accept that I may be held liable for the cost of rectifying any non-compliant work, as well as for any related administrative or investigative costs, should I be found in breach of the PIRB’s Code of Conduct.</li>

												<li>I understand that my registration details and COC records will be processed and stored using the Audit-It system, which serves as PIRB’s official compliance and data management platform.</li>

												<li>I consent to the collection, processing, and secure storage of my personal and professional information by the PIRB and the Audit-It system, in accordance with the Protection of Personal Information Act (POPIA). I understand that such data will be processed lawfully, responsibly, and solely for purposes related to registration, compliance monitoring, and statutory obligations.</li>

												<li>I agree to notify the PIRB in writing within 14 days of any changes to my personal or professional details, including contact information, employment status, or qualifications.</li>

												<li>I understand that it is my responsibility to stay informed of any updates to the PIRB’s registration policies, Code of Conduct, or COC requirements, which may be communicated through official PIRB channels.</li>

												<li>I acknowledge that the PIRB may require proof of ongoing professional development, and I agree to comply with any such requirements in accordance with the PIRB’s Continuing Professional Development (CPD) policy, where applicable.</li>

												<li>I understand that PIRB registration is granted to me as an individual professional and may not be transferred or assigned to any other person or entity.</li>

												<li>I agree not to use the PIRB logo, name, or credentials in any way that could mislead the public or imply endorsement beyond the scope of my valid registration status.</li>

												<li>I acknowledge the PIRB’s authority to conduct investigations, audits, or disciplinary proceedings in response to complaints, suspected misconduct, or regulatory breaches, and I agree to fully cooperate with such processes.</li>

											</ul>

											</div>

										';

					

$config['codeofconduct'] 			= 	'

											<div class="des_points">

											<h4 class="card-title">PIRBs Code of Conduct</h4>

											<p>As a PIRB-registered plumber, I agree to:</p>

											<ul>

												<li>Conduct myself and my business in a professional, honorable, transparent, and fair manner.</li>

												<li>Promote plumbing practices that protect public health and safety and uphold the integrity of water supply and wastewater systems.</li>

												<li>Encourage skills development and training in line with the National Skills Development Act for both myself and others in the plumbing industry.</li>

												<li>Ensure that all plumbing work complies with SANS standards, the Water Services Act relevant municipal bylaws and any other current or future legislative or regulatory requirements.</li>

												<li>Support the creation of a consistent and effective regulatory plumbing environment across South Africa.</li>

												<li>Engage with the plumbing industry in an open, non-political, and non-commercial manner to discuss matters affecting the profession and community well-being.</li>

												<li>Maintain and improve expertise and competencies within the plumbing sector.</li>

												<li>To not to make any statement or take any action that could bring the PIRB in disrepute and that could have a negative effect on fellow plumbers or the plumbing industry in whole.</li>

												<li>If registered as a Licensed plumber or Master plumber, to issue a PIRB Certificate of Compliance (COC) to all parties requesting a COC and shall further issue the COC in terms of the prescribe requirements for issuing of a PIRB COC and accepts full responsibility for all COCs issued.</li>

												<li>Refrain from issuing any document that misrepresents or imitates a PIRB COC.</li>

												<li>Abide by PIRB’s disciplinary policies and proactively address any non-compliant or behavior identified through the disciplinary process. I acknowledge that failure to comply may lead to suspension or termination of registration.</li>
											</ul>

											</div>

										';		

										

$config['declaration'] 				= 	'

											<div class="info_text">Declare that the information contained in this application, or attached by me to this application, is complete, accurate and true to the best of my knowledge. I further declare that by forwarding this completed application form to the PIRB I am acknowledging that I have read and fully understood what is required of me as a PIRB registered and professional plumber and that I adhere to all aims and objectives of the PIRB and the PIRB’s Plumber Code of Conduct. I give consent for enquiries for verification purposes to be made into any information I have given on this application.</div>

										';

$config['companyregisterprocedure'] 		= 	'

										<div class="des_points">

										<h4 class="card-title">The Registered Procedure</h4>

										<ul style = "margin-left: 30px;">

											<li>PIRB company registration is free. However, a PIRB registered company must have at least one active PIRB licensed plumber reflecting (employed) in their company profile, to be active.</li>

											<li>Only active licensed plumbers are allowed to log CoC’s. However, a PIRB company registration company will be allowed to purchase electronic CoC’s and in turn, manage and allocate to the COC’s to the company’s active licensed plumbers.</li>

											<li>Please note that all active licensed plumbers are still able to purchase CoC’s.</li>

											<li>Updating your company profile allows for better search results to be returned to a consumer searching for a plumbing service. For example: if your company does leak detection and this is not indicated on your profile, when a consumer searches for a leak detection your company will not be returned to the consumer. Alternate if you do not indicate the area your company operates in when a consumer searches for plumbers operating in their area, your company will not be returned to the consumer.</li>

											<li>Further information can be obtained from <a href="https://www.pirb.co.za" target="_blank" rel="noopener noreferrer">www.pirb.co.za</a> or you may email companies@pirb.co.za</li>

										</ul>

										</div>

									';



$config['companyregisterrequirement'] 		= 	'

											<div class="des_points">

											<h4 class="card-title">Registration Requirements</h4>

											<ul style = "margin-left: 30px;">

												<li>Company registration with the Plumbing Industry Registration Board (PIRB) is free of charge. However, to remain active, each company must employ at least one PIRB-licensed plumber whose status is also active and who is registered under the company’s profile.</li>

												<li>Only licensed plumbers who are actively registered with PIRB are authorised to log PIRB Plumbing Certificates of Compliance (CoCs).</li>

												<li>Registered companies are authorised to purchase electronic CoCs and allocate them internally to their PIRB-licensed plumbers. Individual licensed plumbers also retain the right to purchase their own CoCs.</li>

											</ul>

											</div>

										';



$config['companyacknowledgement'] 			= 	'

											<div class="des_points">

											<h4 class="card-title">Acknowledgement</h4>

											<ul style = "margin-left: 30px;">

												<li>The company acknowledges that a PIRB registered company must have at least one active PIRB licensed plumber reflecting (employed) in their company profile, to be active.</li>

												<li>The company acknowledge that the PIRB has the authority to suspend or terminate registration if the company act against the best interest of the PIRB, its aims and objectives and the PIRB’s Company Code of Conduct. The company further acknowledge that in the event of a suspension and or termination the PIRB’s reserves the right to notify this fact publicly and the reason for the suspension and/or termination.</li>

												<li>The company acknowledge that upon registration, a licensed plumber agrees to issue a PIRB Plumbing Certificate of Compliance (COC) on all plumbing works undertaken, that the issuing of the PIRB Plumbing COC shall be done in the strict defined terms of the prescribe requirements for issuing of a PIRB Plumbing COC and that random audits will take place on the COC’s.</li>

												<li>The company acknowledge that if a licensed plumber fails to issue a PIRB Plumbing Certificate of Compliance (COC) for work undertaken, carried out and or work adequately supervised; and a complaint is raised against the said plumbing works and the plumber’s actions; or if the said plumbing works and the plumber’s actions are found to be in contrast to the PIRB’s Company Code of Conduct, the company may and can be held accountable for all cost incurred in resolving the said complaint.</li>

												

											</ul>

											</div>

										';


$config['companyprofilemanagement'] 			= 	'

										<div class="des_points">

										<h4 class="card-title">Company Profile Management</h4>

										<ul style = "margin-left: 30px;">

											<li> Companies are responsible for maintaining accurate and current information on their PIRB profile, including, but not limited to:<ol> • Areas of service </ol><ol>• Specialised services offered (e.g., leak detection, solar heating).</ol></li>

											<li> Companies acknowledge that accurate profile information enables better consumer search results and business visibility.</li>											

										</ul>

										</div>

									';


$config['companycodeofconduct'] 			= 	"

											<div class='des_points'>

											<h4 class='card-title'>PIRB Code of Conduct</h4>

											<p>By registering, companies commit to upholding the PIRB’s Code of Conduct, including:</p>

											<ul style = 'margin-left: 30px;'>

												<li>Professionalism: Operating transparently, fairly, and honorably in all business dealings.</li>

												<li>Compliance: Actively ensuring plumbing works comply with national and local regulations, including the Water Service Act (1997, amended 2001) and applicable SANS standards.</li>

												<li>Health & Safety: Maintaining high standards of occupational health and safety to ensure the wellbeing of all employees, customers, and the community. Companies shall ensure appropriate safety measures, equipment, training, and procedures are implemented consistently and reviewed regularly in line with regulatory requirements.</li>

												<li>Skills Development: Actively promoting skills development in line with the National Skills Act.</li>

												<li>Industry Engagement: Participating proactively in discussions regarding industry improvements, without political or commercial bias.</li>

												<li>Certification Obligations: Issuing PIRB Plumbing CoCs accurately and in strict compliance with prescribed requirements.</li>

												<li>Reputation and Conduct: Refraining from making any statements or taking actions that could bring the PIRB into disrepute or negatively affect fellow plumbers or the plumbing industry as a whole.</li>

												<li>Companies agree to issue a PIRB Plumbing Certificate of Compliance (CoC) promptly upon request from any client for plumbing works conducted by PIRB-licensed plumbers in their employ. This obligation applies irrespective of whether the client explicitly requested a CoC prior to the commencement of work, provided the work falls within the scope of work that requires certification.</li>

												<li>Companies commit to adhering strictly to the PIRB Code of Conduct, maintaining compliance and professional standards for all plumbing work performed. This responsibility extends to all work executed under the company's name or authority, irrespective of whether the plumbing services were conducted directly by a licensed plumber, supervised personnel, employees, subcontractors, or third parties engaged by the company. The company acknowledges full accountability for upholding these standards across all work associated with its registration.</li>

											</ul>

											</div>

										";

$config['jobmanagementsystem']         = 	"

										<div class='des_points'>

										<h4 class='card-title'>Job Management System (JMS)</h4>

										<ul style = 'margin-left: 30px;'>

											<li>Companies acknowledge that the Job Management System (JMS) is integrated with the PIRB Audit-IT system and is provided as an optional, opt-in service.</li>

											<li>Selected features of the JMS are free to use provided that the company maintains at least one active PIRB-licensed plumber in its employment. Free access is limited and directly linked to the number of PIRB-licensed plumbers employed by the company. Specifically:<br>
												 <ol>• Companies employing one registered plumber receive up to three free JMS user accounts.</ol>
												 <ol>• Additional registered plumbers employed by the company entitle the company to an
											increased number of free JMS user accounts proportionally.</ol>
											<ol>• Companies requiring additional JMS user accounts beyond their allocated free quota,
											without increasing their number of registered plumbers, will incur charges.</ol></li>

											<li>Companies explicitly acknowledge that if they do not have any active PIRB-licensed plumbers employed, their free JMS access will automatically be suspended and revert to a pay-for-use option. PIRB takes no responsibility for any costs or consequences arising from this suspension of the Company’s access.</li>

											<li>Companies acknowledge that while many features within the JMS are available free of charge, there are optional, premium features and services available for purchase or at a fee.</li>

											<li>Companies can use the JMS to manage job-related data, including, but not limited to job management and dispatching, quotes, pricing, invoicing, and scheduling.</li>

											<li>Companies accept full responsibility for the accuracy, protection, and appropriate management of sensitive information entered into the JMS.</li>

											<li>PIRB bears no liability for data misuse, errors, inaccuracies, or losses resulting from the company's use of the JMS.</li>

										</ul>

										</div>
										";
$config['popia'] 			= 	"

										<div class='des_points'>

										<h4 class='card-title'>Protection of Personal Information (POPIA Compliance)</h4>
										
										<ul style = 'margin-left: 30px;'>

											<li>Companies acknowledge that, through the use of PIRB and Audit-IT/JMS systems, personal and sensitive business data may be collected and processed.</li>

											<li>PIRB commits to treating all personal information with confidentiality and in strict accordance with South Africa's Protection of Personal Information Act (POPIA).</li>

											<li>PIRB commits to using third-party service providers, essential to the functioning and further development of the JMS and PIRB’s operations, that also commits to treating all personal information with confidentiality and in strict accordance with South Africa's Protection of Personal Information Act (POPIA).</li>

											<li>Companies remain solely responsible for ensuring the security, accuracy, and lawful processing of their own data and information entered into the PIRB and Audit-IT/JMS systems.</li>

											<li>PIRB shall not be liable for any unauthorised access, misuse, alteration, or loss of company data resulting from the company's own management or misuse of system access credentials or internal controls.</li>

										</ul>

										</div>

									";

$config['systemuseandmisuse'] 		    	= 	'

										<div class="des_points">

										<h4 class="card-title">System Use and Misuse</h4>

										<ul style = "margin-left: 30px;">

											<li>Companies acknowledge that the use of the PIRB’s Audit-IT/JMS platform is entirely voluntary (opt-in).</li>

											<li>Companies accept sole responsibility for ensuring the legitimate and appropriate use of these systems.</li>

											<li>PIRB retains the right to suspend or terminate access if a company is found abusing, misusing, or exploiting PIRB’s systems in a manner contrary to their intended purpose or PIRB’s Code of Conduct.</li>

											<li>PIRB reserves the right to publicly disclose suspension or termination actions along with reasons for such actions.</li>

											

										</ul>

										</div>

									';

$config['companyliability'] 		    	= 	'

									<div class="des_points">

									<h4 class="card-title">Company Liability and Accountability</h4>

									<ul style = "margin-left: 30px;">

										<li>Companies acknowledge and accept liability for costs and resolution efforts in the event of complaints resulting from failure by their licensed plumbers to issue CoCs or from plumbing work that breaches the PIRB Code of Conduct or applicable regulations.</li>

									</ul>

									</div>

								';



$config['companydeclaration'] 				= 	'

											<div class="info_text"> hereby declares that the information contained in this application, or attached to this application, is complete, accurate and true to the best of the company’s knowledge. The company further declares that by forwarding this application form to the PIRB, the company acknowledge that representatives of the company have read and fully understood what is required as a PIRB registered company and that the company and individual plumbers of the company will aim to follow the PIRB’s Company Code of Conduct. The company hereby gives permission to the PIRB to conduct enquiries for verification purposes to be made into any information the company shared on this application.</div>

										';



$config['companyregisterprocedure1'] 		= 	'

											<div class="des_points">

											<h4 class="card-title">Registration Requirements</h4>

											<ul style = "margin-left: 30px;">

												<li>Company registration with the Plumbing Industry Registration Board (PIRB) is free of charge. However, to remain active, each company must employ at least one PIRB-licensed plumber whose status is also active and who is registered under the company’s profile.</li>

												<li>Only licensed plumbers who are actively registered with PIRB are authorised to log PIRB Plumbing Certificates of Compliance (CoCs).</li>

												<li>Registered companies are authorised to purchase electronic CoCs and allocate them internally to their PIRB-licensed plumbers. Individual licensed plumbers also retain the right to purchase their own CoCs.</li>

											</ul>

											</div>

										';



$config['companyacknowledgement1'] 			= 	'

											<div class="des_points">

											<h4 class="card-title">Acknowledgement</h4>

											<ul style = "margin-left: 30px;">

												<li>The company acknowledges that a PIRB registered company must have at least one active PIRB licensed plumber reflecting (employed) in their company profile, to be active.</li>

												<li>The company acknowledge that the PIRB has the authority to suspend or terminate registration if the company act against the best interest of the PIRB, its aims and objectives and the PIRB’s Company Code of Conduct. The company further acknowledge that in the event of a suspension and or termination the PIRB’s reserves the right to notify this fact publicly and the reason for the suspension and/or termination.</li>

												<li>The company acknowledge that upon registration, a licensed plumber agrees to issue a PIRB Plumbing Certificate of Compliance (COC) on all plumbing works undertaken, that the issuing of the PIRB Plumbing COC shall be done in the strict defined terms of the prescribe requirements for issuing of a PIRB Plumbing COC and that random audits will take place on the COC’s.</li>

												<li>The company acknowledge that if a licensed plumber fails to issue a PIRB Plumbing Certificate of Compliance (COC) for work undertaken, carried out and or work adequately supervised; and a complaint is raised against the said plumbing works and the plumber’s actions; or if the said plumbing works and the plumber’s actions are found to be in contrast to the PIRB’s Company Code of Conduct, the company may and can be held accountable for all cost incurred in resolving the said complaint.</li>

												

											</ul>

											</div>

										';



$config['companyprofilemanagement1'] 			= 	'

										<div class="des_points">

										<h4 class="card-title">Company Profile Management</h4>

										<ul style = "margin-left: 30px;">

											<li> Companies are responsible for maintaining accurate and current information on their PIRB profile, including, but not limited to:<ol> • Areas of service </ol><ol>• Specialised services offered (e.g., leak detection, solar heating).</ol></li>

											<li> Companies acknowledge that accurate profile information enables better consumer search results and business visibility.</li>											

										</ul>

										</div>

									';


$config['companycodeofconduct1'] 			= 	"

											<div class='des_points'>

											<h4 class='card-title'>PIRB Code of Conduct</h4>

											<p>By registering, companies commit to upholding the PIRB’s Code of Conduct, including:</p>

											<ul style = 'margin-left: 30px;'>

												<li>Professionalism: Operating transparently, fairly, and honorably in all business dealings.</li>

												<li>Compliance: Actively ensuring plumbing works comply with national and local regulations, including the Water Service Act (1997, amended 2001) and applicable SANS standards.</li>

												<li>Health & Safety: Maintaining high standards of occupational health and safety to ensure the wellbeing of all employees, customers, and the community. Companies shall ensure appropriate safety measures, equipment, training, and procedures are implemented consistently and reviewed regularly in line with regulatory requirements.</li>

												<li>Skills Development: Actively promoting skills development in line with the National Skills Act.</li>

												<li>Industry Engagement: Participating proactively in discussions regarding industry improvements, without political or commercial bias.</li>

												<li>Certification Obligations: Issuing PIRB Plumbing CoCs accurately and in strict compliance with prescribed requirements.</li>

												<li>Reputation and Conduct: Refraining from making any statements or taking actions that could bring the PIRB into disrepute or negatively affect fellow plumbers or the plumbing industry as a whole.</li>

												<li>Companies agree to issue a PIRB Plumbing Certificate of Compliance (CoC) promptly upon request from any client for plumbing works conducted by PIRB-licensed plumbers in their employ. This obligation applies irrespective of whether the client explicitly requested a CoC prior to the commencement of work, provided the work falls within the scope of work that requires certification.</li>

												<li>Companies commit to adhering strictly to the PIRB Code of Conduct, maintaining compliance and professional standards for all plumbing work performed. This responsibility extends to all work executed under the company's name or authority, irrespective of whether the plumbing services were conducted directly by a licensed plumber, supervised personnel, employees, subcontractors, or third parties engaged by the company. The company acknowledges full accountability for upholding these standards across all work associated with its registration.</li>

											</ul>

											</div>

										";

$config['jobmanagementsystem1']         = 	"

										<div class='des_points'>

										<h4 class='card-title'>Job Management System (JMS)</h4>

										<ul style = 'margin-left: 30px;'>

											<li>Companies acknowledge that the Job Management System (JMS) is integrated with the PIRB Audit-IT system and is provided as an optional, opt-in service.</li>

											<li>Selected features of the JMS are free to use provided that the company maintains at least one active PIRB-licensed plumber in its employment. Free access is limited and directly linked to the number of PIRB-licensed plumbers employed by the company. Specifically:<br>
												 <ol>• Companies employing one registered plumber receive up to three free JMS user accounts.</ol>
												 <ol>• Additional registered plumbers employed by the company entitle the company to an
											increased number of free JMS user accounts proportionally.</ol>
											<ol>• Companies requiring additional JMS user accounts beyond their allocated free quota,
											without increasing their number of registered plumbers, will incur charges.</ol></li>

											<li>Companies explicitly acknowledge that if they do not have any active PIRB-licensed plumbers employed, their free JMS access will automatically be suspended and revert to a pay-for-use option. PIRB takes no responsibility for any costs or consequences arising from this suspension of the Company’s access.</li>

											<li>Companies acknowledge that while many features within the JMS are available free of charge, there are optional, premium features and services available for purchase or at a fee.</li>

											<li>Companies can use the JMS to manage job-related data, including, but not limited to job management and dispatching, quotes, pricing, invoicing, and scheduling.</li>

											<li>Companies accept full responsibility for the accuracy, protection, and appropriate management of sensitive information entered into the JMS.</li>

											<li>PIRB bears no liability for data misuse, errors, inaccuracies, or losses resulting from the company's use of the JMS.</li>

										</ul>

										</div>
										";
$config['popia1'] 			= 	"

										<div class='des_points'>

										<h4 class='card-title'>Protection of Personal Information (POPIA Compliance)</h4>
										
										<ul style = 'margin-left: 30px;'>

											<li>Companies acknowledge that, through the use of PIRB and Audit-IT/JMS systems, personal and sensitive business data may be collected and processed.</li>

											<li>PIRB commits to treating all personal information with confidentiality and in strict accordance with South Africa's Protection of Personal Information Act (POPIA).</li>

											<li>PIRB commits to using third-party service providers, essential to the functioning and further development of the JMS and PIRB’s operations, that also commits to treating all personal information with confidentiality and in strict accordance with South Africa's Protection of Personal Information Act (POPIA).</li>

											<li>Companies remain solely responsible for ensuring the security, accuracy, and lawful processing of their own data and information entered into the PIRB and Audit-IT/JMS systems.</li>

											<li>PIRB shall not be liable for any unauthorised access, misuse, alteration, or loss of company data resulting from the company's own management or misuse of system access credentials or internal controls.</li>

										</ul>

										</div>

									";

$config['systemuseandmisuse1'] 		    	= 	'

										<div class="des_points">

										<h4 class="card-title">System Use and Misuse</h4>

										<ul style = "margin-left: 30px;">

											<li>Companies acknowledge that the use of the PIRB’s Audit-IT/JMS platform is entirely voluntary (opt-in).</li>

											<li>Companies accept sole responsibility for ensuring the legitimate and appropriate use of these systems.</li>

											<li>PIRB retains the right to suspend or terminate access if a company is found abusing, misusing, or exploiting PIRB’s systems in a manner contrary to their intended purpose or PIRB’s Code of Conduct.</li>

											<li>PIRB reserves the right to publicly disclose suspension or termination actions along with reasons for such actions.</li>

											

										</ul>

										</div>

									';

$config['companyliability1'] 		    	= 	'

									<div class="des_points">

									<h4 class="card-title">Company Liability and Accountability</h4>

									<ul style = "margin-left: 30px;">

										<li>Companies acknowledge and accept liability for costs and resolution efforts in the event of complaints resulting from failure by their licensed plumbers to issue CoCs or from plumbing work that breaches the PIRB Code of Conduct or applicable regulations.</li>

									</ul>

									</div>

								';






$config['applicationstatus'] 		= 	[

											'1' => 'ID Attached',

											'2' => 'Qualification Verified',

											'3' => 'Proof of Experience',

											'4' => 'Declaration Signed',

											'5' => 'Initial each page',

											'6' => 'Photo Correct',

											'7' => 'Company Details Correct',

											'8' => 'Induction Completed',

											'9' => 'Payment Recieved',

										];



$config['approvalstatus'] 			= 	[

											'1' => 'Approved',

											'2' => 'Rejected'

										];



$config['rejectreason'] 			= 	[

											'1' => 'No Supporting Evidence',

											'2' => 'Cannot Verifiy Qualification/Certificates',

											'3' => 'No Payment Recieved',

											'4' => 'Other',

										];			



/*$config['companyrejectreason'] 		= 	[

											'1' => 'Cannot Verifiy',

											'2' => 'Other',

										];		*/	

$config['companyrejectreason'] 		= 	[

											'1' => 'No Evidance',

											'2' => 'Cannot Verifiy',

											'3' => 'Other',

										];



$config['plumberstatus'] 			= 	[

											'0' => 'Pending',

											'1' => 'Active',

											'2' => 'CPD Suspention',

											'3' => 'Expired',

											'4' => 'Deceased',

											'5' => 'Resigned',

											'6' => 'Suspended',

											'7' => 'Active (CPD Exempted)',
											'8' => 'Active (New)'

										];



$config['auditorstatus'] 			= 	[

											'0' => 'Pending',

											'1' => 'Active',

											'2' => 'Inactive'

										];



$config['qualificationtype'] 		= 	[

                                            ''  => 'Select Qualification Type',

											'1' => 'Learner Plumber',

											'2' => 'Technical Assistant',

											'3' => 'Technical Operator',

											'4' => 'Licensed Plumber',

											'5' => 'Registered Plumber',

											'6' => 'Master Plumber',

											'7' => 'Solar',

											'8' => 'Gas',

											'9' => 'Plumbing estimator',

											'10' => 'Heat Pump',

											'11' => 'Plumbing Training Assessor',

											'12' => 'Plumbing Arbitrator'

										];

										

$config['companystatus'] 			= 	[

											'0' => 'Pending',

											'1' => 'Active',

											'2' => 'Expired',

											'3' => 'Suspended',

											'4' => 'Closed Down'

										];

										

$config['specialisations'] 			= 	[

											'1' => 'Solar',

											'2' => 'Gas',

											'3' => 'Plumbing estimator',

											'4' => 'Heat Pump',

											'5' => 'Plumbing Training Assessor',

											'6' => 'Plumbing Arbitrator',

										];	



$config['specialisations_logcoc'] 			= 	[											

											'4' => 'Solar',

											'8' => 'Heatpump',

										];			



$config['worktype'] 				= 	[

											'1' => 'Maintenance - Residential',

											'2' => 'Maintenance - Industrial',

											'3' => 'Maintenance - Commercial',

											'4' => 'Construction - Residential',

											'5' => 'Construction - Industrial',

											'6' => 'Construction - Commercial',

											'7' => 'Construction - Civil Works'

										];

/*$config['worktype1'] 				= 	[

											'1' => 'After Hours Emergency',

											'2' => 'Drainage',

											'3' => 'Hot Water Systems',

											'4' => 'New Housing',

											'5' => 'Roofing',

											'6' => 'Water Leak Detection',

											'7' => 'Backflow',

											'8' => 'Gas Installations',

											'9' => 'Industrial',

											'10' => 'Part Payments',

											'11' => 'Seniors Discount',

											'12' => 'Commercial',

											'13' => 'Gas Servicing',

											'14' => 'Maintenance- Commercial',

											'15' => 'Renovations',

											'16' => 'Sewer Conversion',

											'17' => 'Consultency or Design',

											'18' => 'Greywater',

											'19' => 'Maintenance - Domestic',

											'19' => 'Restricted Electrical',

											'20' => 'Solar',

											'21' => 'Other',

										];*/

$config['worktype1'] 				= 	[

											'1' => 'After Hours Emergency',

											'2' => 'Maintenance- Commercial',

											'3' => 'Bathroom renovations',

											'4' => 'Maintenance - Domestic',

											'5' => 'Commercial Plumbing Work',

											'6' => 'New Housing Plumbing Work',

											'7' => 'Industrial Plumbing Work',

											'8' => 'Renovations'

										];



$config['document_type'] 			= 	[

											'1' => 'BEE Certificate',

											'2' => 'Proof of Association Member',

											'3' => 'Proof of InProof of Tax Clearance',

										];



$config['company_performance'] 			= 	[

											''  => 'Select Document Type',

											'1' => 'BEE Certificate',											

											'2' => 'IOPSA Membership',

											'3' => 'Master Builders',

											'4' => 'Public Liability Insurance',

											'5' => 'Contractors Liability Insurance',

											'6' => 'Tax Clearance Certificate',

											'7' => 'COIDA Letter of Good Standing',

										];

				

/*$config['specialization'] 			= 	[

											'1' => 'Leak Detection',

											'2' => 'Drain Cleaning',

											'3' => 'Solar Water Heating',

											'4' => 'Heat Pumps',

											'5' => 'Gas',

											'6' => 'Bathroom renovations'

										];*/



$config['specialization'] 			= 	[

											'1' => 'Backflow',

											'2' => 'Geysers and Hot Water Systems',

											'3' => 'Boreholes',

											'4' => 'Greywater',

											'5' => 'Drain Cleaning',

											'6' => 'Heat Pumps',

											'7' => 'Drain Jetting',

											'8' => 'Leak Detection',

											'9' => 'Drain Camera Inspection',

											'10' => 'Solar Water Heating',

											'11' => 'Gas Installations',

											'12' => 'Rainwater',

										];


/* 18/01/2023 */
$config['purchasecocdelivery'] 		= 	[

	                                        '' => 'Select Delivery Method',

											'1' => 'Collected at PIRB',

											'2' => 'By Courier',

											//'3' => 'By Registered Post'

										];					





$config['coctype'] 					= 	[											

											'1' => 'Electronic',

											'2' => 'Paper'

										];

				

$config['coctype2'] 				= 	[

											'0' => '',

											'1' => 'Electronic',

											'2' => 'Paper Based'

										];

										

$config['payment_status'] 			=	[

											'0'	=>	'Not Paid',

											'1'	=>	'Paid'

										];

										

$config['payment_status2'] 			=	[

											'0'	=>	'Unpaid',

											'1'	=>	'Paid'

										];

								

$config['cocdeclaration'] 		=		[
											'id'			=>	'3',
											'statements'	=>	[
												'The information recorded on this Certificate of Compliance is true and correct and has been submitted in accordance with the prescribed PIRB requirements.',
												'I have personally satisfied myself, through the necessary inspection, testing and verification, that the plumbing work detailed in this Certificate of Compliance complies with all applicable plumbing regulations, legislation, National Compulsory Standards and local municipal by-laws, irrespective of whether the work was carried out by me, under my supervision or by another person.',
												'I accept full responsibility and accountability for the compliance of the plumbing work certified under this Certificate of Compliance.',
												'Where I have issued a PIRB System Assessment Notice (PSAN) or assessment notice relating to the installation, I confirm that the notice accurately reflects the observations and findings made during my assessment, in accordance with applicable requirements. Any non-compliance identified outside the scope of the work certified is recorded in the relevant notice, where required.'
											]
										];

$config['cocstatus'] 			=		[

											'1'	=>	'Admin Stock',

											'2'	=>	'Logged',

											'3'	=>	'Allocated (Reseller)',

											'4'	=>	'Allocated (Plumber)',

											'5'	=>	'Non-Logged Allocated (Customer)',

											'6'	=>	'Recalled (unallocated)',

											'7' => 	'Cancelled',

											'9' =>  'Allocated (Company)',

											'10' => 'Expired'

										];

								

$config['cocrecall'] 			=		[

											'1'	=>	'Recalled',

											'2'	=>	'Cancelled',

											'3'	=>	'Reallocated'

										];

														

$config['cocreason'] 			=		[

											'1'	=>	'Lost',

											'2'	=>	'Stolen',

											'3'	=>	'Destroyed'

										];

										

$config['auditstatus'] 			=		[

											'1'		=>	'Audit Complete',

											'2'		=>	'Pending',

											'3'		=>	'Refix Required',

											'4'		=>	'Audit Complete (Refix Incomplete)',

											'5'		=>	'On hold',

											'6'		=>	'Pending (Submitted)',
											'7'		=>	'Pending (Scheduled)',/* New Audit Status*/
											'8'		=>	'Not Submitted',/* New Audit Status*/

										];

										

$config['audits_status1'] 		= 		[

											'1' => 'Available',

											'2' => 'Unavailable'

										];



$config['workmanship'] 			= 		[

											'1' => 'Very Poor',

											'2' => 'Poor',

											'5' => 'Fair',

											'3' => 'Good',

											'4' => 'Excellent',

										];



$config['reviewtype'] 			= 		[

											// '1' => 'Failure',
											'1' => 'Corrective Actions', //failure is rename as corrective actions on oct-2026

											'2' => 'Cautionary',

											'3' => 'Compliment',

											'4' => 'No Audit Findings',

											'5' => 'Disclosure'   // oct-2026 - Added new review type for disclosure

										];										



$config['diary'] 				= 		[

											'1' => 'Registered successfully.',

											'2' => 'Application is approved.',

											'3' => 'Application is rejected.',

											'4' => 'Profile updated successfully.',

											'5' => 'Purchased COC',

											'6' => 'Allocated COC',

											'7' => 'COC Logged',

											'8' => 'Audit Allocated',

											'9' => 'Auditor Review Completed',

											'10' => 'Auditor Review Completed with refix',

											'11' => 'Audit completed With refixes',

											'12' => 'Audit completed',

											'13' => 'Audit put on hold',

											'14' => 'Audit edited',

											'15' => 'Audit Cancelled',

											'16' => 'Auditor login details changed.',

											'17' => 'Auditor set as Available',

											'18' => 'Auditor set as Un-Available',

											'19' => 'Auditor details updated',
											'20' => 'Auditor Report',

										];	



$config['invtype'] 				= 		[

											'1' => 'Coc purchase',

											'2' => 'Renewal',

											'3' => 'Renewal',

											'4' => 'Late Renewal',
											'5' => 'Registration',
											'6' => 'Audit'
										];



$config['ncnotice'] 			= 		[

											'' 	=> 'Select an Option',

											'1' => 'Not Applicable',

											'2' => 'Yes',

											'3' => 'No'

										];	



$config['cocauditstatus'] 		=		[
											'1'     =>  'Admin Stock',
											'2'     =>  'Logged',
											'3'     =>  'Allocated (Reseller)',
											'4'     =>  'Allocated (Plumber)',
											'5'     =>  'Non-Logged Allocated (Customer)',
											'6'     =>  'Recalled (unallocated)',
											'7'     =>  'Cancelled',
											'8'     =>  'Audit Complete',
											'9'     =>  'Pending (Audit)',
											'10'    =>  'Refix Required',
											'11'    =>  'Audit Complete (Refix Incomplete)',
											'12'    =>  'On hold',
											'13'	=>  'Expired'
										];

										

$config['currency'] 			= 		'R';



$config['horizontalline'] 		= 		'--------------------------------------------------------------------------------------------------------------------------';

$config['horizontalline1'] 		= 		'---------------------------------------------';

$config['includeexclude'] 		= 	[

										'1' => 'Include',

										'2' => 'Exclude',

									];

									

$config['invoicestypes'] = [

	''  => 'Select Invoices Type',

    '1' => 'COC Invoices',

    '2' => 'Renewal Invoices',

    '3' => 'Auditor Invoices',

    '4' => 'Reseller Invoices',

    '5' => 'Registration Invoices',

];

//edit

// For company performance score operation

$config['company_performance_calculation'] = 'temporary'; // options - temporary or current



//system will post the plumber profile details to Findar database

$config['findar_api_url'] = 'https://findar.co.za/webservice/api/';

//For - select Active , Active(CPD Exempted) , Active(New) status plumbers
$config['plumber_new_status'] = ['1', '7','8'];

//For - select Not in Active(New) & Active(CPD Exempted) status plumbers

$config['plumber_not_in_status'] = ['7','8'];

$config['cpd_external_links'] = [
	'about_cpd'  		=> 'https://pirb.co.za/cpd/',
    'rewards_benefits' 	=> 'https://pirb.co.za/cpd-rewards/'    
];   

/* 06/07/2023 */
$config['cpd_allow_repeat'] = 	[
									''	=> 'Select Repeat Type',
									'1' => 'Once Per CPD Cycle',
									'2' => 'Repeat for Lifetime',
									'3' => 'Repeat for CPD Cycle'
								]; 

$config['incompleteCOCReasons'] = [
	''  => 'Select Reason',
    '1' => 'COC Invoices',
    '2' => 'Renewal Invoices',
    '3' => 'Auditor Invoices',
    '4' => 'Reseller Invoices',
];

$config['new_usertype2'] 				= 	[

											'3' 	=> 'plumbers'
										];

/* 04/02/2024 - Plumber Redesign */

$config['new_interface'] 	= 'plumbers';	

$config['deliverycard_new'] = 	[

							'1' => 'Post',

							'2' => 'Courier',

							'3' => 'Collect at PIRB Office (Centurion)'

						];	

$config['otherfee']	= 	[
						'2'	=> 'cardfee',
						'3'	=> 'deliveryfee',
						'4' => 'specialisationsfee',
						'5' => 'latesubtotalamount',
						'6' => 'assessmentfee',
						'8' => 'adminfee',
					];							


$config['disciplinary_note']	= 	[
						'1'	=> 'Renewal',
						'2'	=> 'Login',						
					];	

$config['disciplinary_icon']	= 	[
						'1'	=> 'renewal_lock.png',	
						'2'	=> 'user_lock.png',						
					];							

$config['privlige_user_id']	= 	[
						'0'	=> '167257',					
						'1'	=> '163766',		
						'2'	=> '167260',
						'3'	=> '167481',
					];							

$config['findar_url'] = "https://staging.findar.co.za/";


$config['turnstile_script_url'] = 'https://challenges.cloudflare.com/turnstile/v0/api.js';

$config['turnstile_verify_url'] = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';


//Raw Password 
$config['use_raw_password'] = FALSE; 

$config['cpd_act_performance_include'] 	= "Yes";

//new graph colors

$config['fps_colors'] =  [
							"Poor"        => "#DE0000",
							"SubPar"      => "#FF8800",
							"Average"     => "#FFAE00",
							"Good"        => "#9BDE00",
							"Exceptional" => "#00AB26",
						];

$config['cpd_colors'] = [
							"Inactive" => "#DE0000",
							"Limited"  => "#FFFF00",
							"Active"   => "#FFAE00",
							"Leader"   => "#9BDE00",
							"Mastery"  => "#00AB26",
						];
$config['pss_colors'] = [
							// 'blue' 		=> '#2babdb',
							// 'bronze' 	=> '#d67d02',
							// 'silver' 	=> '#b4b6bb',
							// 'gold' 		=> '#ffcd00',
							// 'diamond' 	=> '#d1e7ed'
							'active' 		=> '#2babdb',
							'developing' 	=> '#d67d02',
							'good' 			=> '#b4b6bb',
							'advanced' 		=> '#ffcd00',
							'distinguished' => '#d1e7ed'
						];

$config['cutoffDate'] = '2026-04-01';

/* 01-12-2026: previous designation requirements (replaced by the new registration design below)
$config['designationInfo'] = [
	[
		'title'  => 'Learner Plumber',
		'rate'   => '23',
		'intro'  => 'The following designation requirements must be met to hold and/or maintain a Learner Plumber designation:',
		'points' => [
			'Completion of the PIRB induction course;',
			'Must preferably be employed and must work under the supervision and/or mentorship of a Licensed or Registered Plumber;',
			'Provide details of the PIRB Licensed/Registered Plumber under whose adequate supervision and/or mentorship you will be doing your plumbing training;',
			'Obtain 10 CPD points over 12-month cycle;',
			'Re-register every 12 months.',
		],
	],
	[
		'title'  => 'Technical Assistant Practitioner',
		'rate'   => '3',
		'intro'  => 'The following designation requirements must be met to hold and/or maintain a Technical Assistant Practitioner designation:',
		'points' => [
			'3 years proven practicing experience in the plumbing industry;',
			'Completion of the PIRB online induction course;',
			'Obtain 10 CPD points over 12-month cycle;',
			'Re-register every 12 months.',
		],
	],
	[
		'title'  => 'Technical Operator Practitioner',
		'rate'   => '4',
		'intro'  => 'The following designation requirements must be met to hold and/or maintain a Technical Operator Practitioner designation:',
		'points' => [
			'3 years proven practicing experience in the plumbing industry and respective designation being applied for;',
			'Completion of the PIRB online induction course;',
			'Pass the PIRB’s written and/or practical assessment;',
			'Obtain 10 CPD points over 12-month cycle;',
			'Re-register every 12 months.',
		],
	],
	[
		'title'  => 'Licensed Plumber',
		'rate'   => '6',
		'intro'  => 'The following designation requirements must be met to hold and/or maintain a Licensed Plumber designation:',
		'points' => [
			'Must have completed and passed the relevant plumber trade test as specified in the Manpower Training Act Section 28 or 13 and/or have obtained a plumber qualification in terms of the Skills Development Act;',
			'Completion of the PIRB online induction course;',
			'Pass PIRB’s practical and/or written board assessment in the 5 Core PIRB designation levels;',
			'Obtain 25 CPD points over your respective 12-month registration cycle;',
			'Re-register every 12 months.',
		],
	],
];
*/

// 01-12-2026: designation requirements for the new registration design (application-flow).
// Each category: title, rate (rates table id) and sections of heading / intro / points / outro; optional note.
$config['designationInfo'] = [
	[
		'title'    => 'Learner Plumber',
		'rate'     => '23',
		'sections' => [
			[
				'heading' => 'Designation Requirements',
				'intro'   => 'The following requirements must be observed to hold or maintain a Learner designation:',
				'points'  => [
					'Must be at least 18 years of age and not more than 36 years of age.',
					'Must have successfully attended and passed the PIRB Introduction programme.',
					'Provide details of the Licensed/Qualified Plumber under whose supervision and/or mentorship you will undertake your plumber training.',
					'Provide the training/apprenticeship contract.',
					'A learner candidate may not hold a learner designation for more than four registration cycles, i.e. 48 months.',
					'Plumbers are encouraged to accumulate CPD points to be part of the rewards programme.',
					'Renew every 12 months and pay the prescribed renewal fee.',
				],
			],
		],
	],
	[
		'title'    => 'Technical Assistant Practitioner',
		'rate'     => '3',
		'sections' => [
			[
				'heading' => 'Designation Requirements',
				'intro'   => 'The following requirements must be observed to hold or maintain a Technical Assistant Practitioner designation:',
				'points'  => [
					'Three years of proven practising experience in the plumbing industry.',
					'Plumbers are encouraged to accumulate CPD points to be part of the rewards programme.',
					'Renew every 12 months.',
				],
			],
		],
	],
	[
		'title'    => 'Technical Operator Practitioner',
		'rate'     => '4',
		'sections' => [
			[
				'heading' => 'Technical Operator Practitioner designation',
				'intro'   => 'The Technical Operator Practitioner designation is offered in the following disciplines:',
				'points'  => [
					'Drainage',
					'Cold Water',
					'Hot Water',
					'Water Energy Efficiency',
				],
				'outro'   => 'Applicants must select the discipline(s) they wish to apply for. Each discipline has its own practical assessment and must be applied for and assessed separately.',
			],
			[
				'heading' => 'Designation Requirements',
				'intro'   => 'The following requirements must be observed to hold or maintain a Technical Operator Practitioner designation:',
				'points'  => [
					'Three years of proven practising experience in the plumbing industry and the respective designation being applied for.*',
					'Pass PIRB’s practical test for each respective Technical Operator Practitioner designation being applied for.',
					'Plumbers are encouraged to accumulate CPD points to be part of the rewards programme.',
					'Renew every 12 months.',
				],
			],
		],
		'note'     => '* The proof of practising experience form must be completed and accompany this application.',
	],
	[
		'title'    => 'Licensed Plumber',
		'rate'     => '6',
		'sections' => [
			[
				'heading' => 'Designation requirements',
				'intro'   => 'The following requirements must be observed to hold or maintain a Licensed Plumber designation:',
				'points'  => [
					'Must have completed and passed the relevant plumber trade test as specified in the Manpower Training Act, section 28 or 13, and/or have obtained a plumber qualification in terms of the Skills Development Act.',
					'Pass PIRB’s practical and written board assessment in the five core PIRB designation levels.',
					'Plumbers are encouraged to accumulate CPD points to be part of the rewards programme.',
					'Renew every 12 months.',
				],
			],
		],
	],
];

//added for psan 07-11-2026

$config['riskseverity'] 	= 	[

							'1' => 'Critical – Urgent attention required',

							'2' => 'High – Prompt attention recommended',

							'3' => 'Medium – Attention recommended',

							'4' => 'Low – For your information',

						];

$config['risktype_classification'] 	= 	[

							'1' => 'Safety Risk',

							'2' => 'System Risk',							

						];


// Live: /plumber-demo/ on this site (the web server proxies it to the demo service).
// Staging has no such proxy, so it loads the live demo directly (the live demo allows being shown in an iframe).
$config['psan_demo_url'] = (isset($_SERVER['HTTP_HOST']) && stripos($_SERVER['HTTP_HOST'], 'staging.') !== false)
	? 'https://www.audit-it.co.za/plumber-demo/'
	: '/plumber-demo/';

$config['installationlistingtype'] = [
	'1' => 'Non Compliance',
	'2' => 'PSAN',
];




// Maintenance Mode: set TRUE to show maintenance page to all visitors
$config['maintenance_mode']        = FALSE;
$config['maintenance_allowed_ips'] = [''];

// API Keystore - external verification API (23/11/2026)
// api_key_pepper: secret used to hash API keys. Use a NEW value on each server
// (php -r "echo bin2hex(random_bytes(32));") and never change it after keys are issued.
$config['api_key_pepper']          = '964fa9552bbcb735921e050deb531f6fbdf477abf584f9ef60a2576941fb6dac';
$config['api_key_header']          = 'X-API-Key';
$config['api_rate_limit']          = 60;	// requests per client per minute
$config['api_fail_limit']          = 10;	// failed keys per IP per minute

