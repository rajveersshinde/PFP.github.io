<?php
declare(strict_types=1);
/* Configure a Google reCAPTCHA v2 Checkbox site key in contact.html and secret key here. */
$recipient = 'team@photofrolicpro.com';
$recaptchaSecret = '6Lcz1SIuAAAAAEkuPIWMAHfOLXq8KKXyKWdVikw2';
function responsePage(string $title,string $message,bool $ok=false): never {
  $t=htmlspecialchars($title,ENT_QUOTES,'UTF-8'); $m=htmlspecialchars($message,ENT_QUOTES,'UTF-8');
  $c=$ok?'#354a31':'#96352c';
  echo "<!doctype html><html lang='en'><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>$t</title><body style='font:16px/1.6 Arial;background:#f4f6f1;padding:40px;color:#263429'><main style='max-width:620px;margin:8vh auto;background:white;padding:35px;border:1px solid #e3e8e0'><h1 style='font:normal 32px Georgia;color:$c'>$t</h1><p>$m</p><a href='contact.html'>Return to Contact</a></main></body></html>"; exit;
}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);responsePage('Method not allowed','Please submit the contact form.');}
$name=trim((string)($_POST['name']??'')); $email=trim((string)($_POST['email']??'')); $message=trim((string)($_POST['message']??''));
$captcha=trim((string)($_POST['g-recaptcha-response']??'')); $trap=trim((string)($_POST['company']??''));
if($trap!=='') responsePage('Thank you','Your enquiry could not be processed.');
if($name===''||strlen($name)>100||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190||$message===''||strlen($message)>5000){http_response_code(400);responsePage('Please check your details','Enter a valid name, email address and message.');}
if($recaptchaSecret==='YOUR_RECAPTCHA_SECRET_KEY'||$captcha===''){http_response_code(503);responsePage('Form setup required','The website administrator must configure Google reCAPTCHA keys before enquiries can be submitted.');}
$ctx=stream_context_create(['http'=>['method'=>'POST','header'=>"Content-type: application/x-www-form-urlencoded\r\n",'content'=>http_build_query(['secret'=>$recaptchaSecret,'response'=>$captcha,'remoteip'=>$_SERVER['REMOTE_ADDR']??'']),'timeout'=>10]]);
$verify=@file_get_contents('https://www.google.com/recaptcha/api/siteverify',false,$ctx); $result=$verify?json_decode($verify,true):null;
if(!is_array($result)||empty($result['success'])){http_response_code(400);responsePage('Verification failed','Please complete the reCAPTCHA check and try again.');}
$host=preg_replace('/[^a-z0-9.-]/i','',$_SERVER['HTTP_HOST']??'photofrolicpro.com');
$subject='New PhotoFrolic Pro website enquiry';
$body="New website enquiry\n\nName: $name\nEmail: $email\n\nMessage:\n$message\n";
$headers="From: Website Enquiry <no-reply@$host>\r\nReply-To: ".str_replace(["\r","\n"],'',$email)."\r\nContent-Type: text/plain; charset=UTF-8";
$sent=mail($recipient,'=?UTF-8?B?'.base64_encode($subject).'?=',$body,$headers);
if(!$sent){http_response_code(500);responsePage('Message not sent','The hosting mail service could not send your enquiry. Please email team@photofrolicpro.com directly.');}
responsePage('Thank you for contacting us','Your enquiry has been sent to PhotoFrolic Pro. We will get back to you by email.',true);
