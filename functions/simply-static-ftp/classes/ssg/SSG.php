<?php
namespace Catpow\ssg;

class SSG{
	public static function on_save_post(...$args){
		error_log(var_export($args,1));
	}
}