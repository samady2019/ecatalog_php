<?php 
/* Initial Timezoone */
date_default_timezone_set('Asia/Phnom_Penh');
/* Application path */
define('BASE_PATH', str_replace("\\", "/", dirname(__FILE__)).'/'); 
define('ADMIN_PATH',BASE_PATH . 'sp-admin/'); 
$selfPath  = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https://'?'https://':'http://';
$selfPath .= $_SERVER['HTTP_HOST'].'/';
$selfPath .= trim(str_replace($_SERVER['DOCUMENT_ROOT'],'',BASE_PATH),"/");
// define('BASE_URL',$selfPath); 
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
             || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domain = $_SERVER['HTTP_HOST'];
$projectFolder = ''; // set 'home' if your project is in public_html/home/
define('BASE_URL', $protocol . $domain . ($projectFolder ? '/' . trim($projectFolder,'/') : '') . '/');
    
define('ADMIN_URL',BASE_URL . 'sp-admin/'); 
unset($selfPath);