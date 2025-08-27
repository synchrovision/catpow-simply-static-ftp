<?php
/**
 * Plugin Name:       Simply Static FTP upload 
 * Description:       Upload data exported by Simply Static with ftp.
 * Version:           0.1.0
 * Author:            synchro vision
 * Author URI:        https://catpow.info
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       simply-static-ftp-upload
 * Domain Path:       /languages
 */

add_filter('catpow_extensions',function($extensions){$extensions[]=basename(__DIR__);return $extensions;});

/**
* on finished fetching pages,
* upload files to the ftp server
*/
add_action('ss_finished_fetching_pages',function(){
	$ss_options=Simply_Static\Options::instance();
	$dir=$ss_options->get_archive_dir();
	$ss_options->add_status_message('Start FTP upload',null)->save();
	$host=get_option('ftp_host');
	$port=get_option('ftp_port');
	$user=get_option('ftp_user');
	$pass=get_option('ftp_pass');
	$rootpath=get_option('ftp_rootpath');
	$ssl=get_option('ftp_ssl');
	$ss_options->add_status_message("connect to {$user}:{$pass}@{$host}:{$port}/{$rootpath}",null)->save();
	if(empty($ssl)){
		$con=ftp_connect($host,(int)($port??21));
	}
	else{
		$con=ftp_ssl_connect($host,(int)($port??21));
	}
	if(!empty($con) && ftp_login($con,$user,$pass)){
		$ss_options->add_status_message('FTP connection start',null)->save();
		ftp_pasv($con,true);
		if(!empty($rootpath)){
			ftp_mkdir_recursive($con,$rootpath);
			ftp_chdir($con,$rootpath);
		}
		$files=[];
		$dirname_len=strlen($dir);
		$iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
		foreach($iterator as $info){
			$file=$info->getPathname();
			if(substr(basename($file),0,1)==='.' || is_dir($file)){continue;}
			$files[]=substr($file,$dirname_len);
		}
		foreach($files as $file){
			if($fp=fopen($dir.'/'.$file,'r')){
				error_log("upload {$file}");
				ftp_mkdir_recursive($con,dirname($file));
				if(ftp_fput($con,$file,$fp,is_ascii_maybe($file)?FTP_ASCII:FTP_BINARY)){
					$ss_options->add_status_message("upload {$file}",null)->save();
				}
				else{
					$ss_options->add_status_message("failed to upload {$file}",null)->save();
				}
				fclose($fp);
			}
			else{
				error_log("file {$file} not found");
				$ss_options->add_status_message("file {$file} not found",null)->save();
			}
		}
		ftp_close($con);
		$ss_options->add_status_message('Finish FTP upload',null)->save();
	}
	else{
		$ss_options->add_status_message('FTP connection failed',null)->save();
	}
	
},20);

function ftp_mkdir_recursive($con,$dir){
	$org=ftp_pwd($con);
	$dir=rtrim($dir,'/');
	if(!empty($dir)){
		$path=explode('/',$dir);
		foreach($path as $dirname){
			if(!@ftp_chdir($con,$dirname)){
				ftp_mkdir($con,$dirname);
				ftp_chdir($con,$dirname);
			}
		}
	}
	@ftp_chdir($con,$org);
	return true;
}
function is_ascii_maybe($file){
	switch(strrchr($file,'.')){
		case '.json':
		case '.js':
		case '.jsx':
		case '.tsx':
		case '.csv':
		case '.html':
		case '.htm':
		case '.php':
		case '.css':
		case '.scss':
		case '.less':
		case '.md':
		case '.txt':
		case '.rtf':
			return true;
	}
	return false;
}