<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'authentication/login';
$route['404_override'] = 'errors';
$route['translate_uri_dashes'] = FALSE;

$route['test/application_view']         = 'Test/Index/application_view';
$route['test/application_pdf']          = 'Test/Index/application_pdf';
$route['test/application_pdf_download'] = 'Test/Index/application_pdf_download';
$route['test/send_email']               = 'Test/Index/send_email';
$route['test/send_mail']                = 'Test/Index/send_email';

$route['login'] 										= 'authentication/login/index';
$route['login/plumbers'] 								= 'plumbers/authentication/login/index'; /* NEW DESIGN - 07/02/2024 */
$route['login/verification/(:num)/([a-z]+)'] 			= 'authentication/login/verification/$1/$2';
$route['login/([a-z]+)'] 								= 'authentication/login/index/$1';
$route['forgotpassword'] 								= 'authentication/forgotpassword/index';
$route['forgotpassword/verification/(:num)'] 		    = 'authentication/forgotpassword/verification/$1'; /* 01/02/2023 */
$route['forgotpassword/verification/(:num)/([a-z]+)'] 	= 'authentication/forgotpassword/verification/$1/$2';
$route['forgotpassword/([a-z]+)'] 						= 'authentication/forgotpassword/index/$1';
$route['login/nonsubmitted/([a-z]+)/(:any)'] 			= 'authentication/login/nonsubmitted/$1/$2';

/* Revised Plumber Registration Process Routes */
// $route['apply'] 										= 'plumber/registration/index/public_apply';
// $route['plumber/registration/send_otp'] 				= 'plumber/registration/index/send_otp';
// $route['plumber/registration/verify_otp'] 				= 'plumber/registration/index/verify_otp';
// $route['plumber/registration/process_payment'] 		= 'plumber/registration/index/process_payment';
// $route['plumber/registration/payfast_itn'] 				= 'plumber/registration/index/payfast_itn';
// $route['plumber/registration/apply_discount'] 			= 'plumber/registration/index/apply_discount';
// $route['activate/(:any)'] 								= 'authentication/login/activate/$1';


$route['plumber/register'] 							    = 'plumber/registration/Index/index_new';
// $route['registration/([a-z]+)'] 					    = 'plumber/registration/Index/index_new/$1'; // 02-12-2026: moved below registration/plumber
$route['reset_password/(:any)'] 						= 'plumbers/authentication/forgotpassword/reset/$1';
$route['resetpassword/(:any)'] 							= 'plumbers/authentication/forgotpassword/reset/$1';




/* antigravity */


$route['registration_old/plumber'] 					    = 'plumber/registration/Index/index_new/plumber';
$route['registration/plumber'] 					        = 'plumber/registration/Index/index/plumber';
// 02-12-2026: wildcard must stay after registration/plumber, the first matching route wins
$route['registration/([a-z]+)'] 					    = 'plumber/registration/Index/index_new/$1';


$route['plumber/registration/index/validate_data']      = 'plumber/registration/Index/validate_data';
$route['plumber/registration/index/send_email_otp']     = 'plumber/registration/Index/send_email_otp';
$route['plumber/registration/index/verify_email_otp']   = 'plumber/registration/Index/verify_email_otp';
$route['plumber/registration/index/send_otp']           = 'plumber/registration/Index/send_otp';
$route['plumber/registration/index/verify_otp']         = 'plumber/registration/Index/verify_otp';
$route['plumber/registration/index/process_payment']    = 'plumber/registration/Index/process_payment';
$route['plumber/registration/index/paymentsuccess']     = 'plumber/registration/Index/paymentsuccess';
$route['plumber/registration/index/paymentcancel']      = 'plumber/registration/Index/paymentcancel';
$route['plumber/registration/index/paymentnotify']      = 'plumber/registration/Index/paymentnotify';

// External verification API v1 - API key required (23/11/2026)
$route['api/v1/registered-person']       = 'webservice/thirdparty/registered_person';
$route['api/v1/registered-person/match'] = 'webservice/thirdparty/registered_person_match';
$route['api/v1/company']                 = 'webservice/thirdparty/company';
$route['api/v1/company/match']           = 'webservice/thirdparty/company_match';
$route['api/v1/coc']                     = 'webservice/thirdparty/coc';
$route['api/v1/coc/match']               = 'webservice/thirdparty/coc_match';


