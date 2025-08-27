<?php namespace Catpow; ?>
<ul>
	<li>
		<h3>FTP 接続情報</h3>
		<p>アップロード先のサーバーのFPT接続情報を設定</p>
		<dl>
			<dt><i class="fa fa-network-wired"></i>Host</dt>
			<dd><?php input('ftp_host'); ?></dd>
			<dt><i class="fa fa-network-wired"></i>Port</dt>
			<dd><?php input('ftp_port'); ?></dd>
			<dt><i class="fa fa-network-wired"></i>User</dt>
			<dd><?php input('ftp_user'); ?></dd>
			<dt><i class="fa fa-network-wired"></i>Pass</dt>
			<dd><?php input('ftp_pass'); ?></dd>
			<dt><i class="fa fa-network-wired"></i>Root Path</dt>
			<dd><?php input('ftp_rootpath'); ?></dd>
			<dt><i class="fa fa-network-wired"></i>SSL</dt>
			<dd><?php input('ftp_ssl'); ?></dd>
		</dl>
		<ul class="cp-admin-buttons">
			<li class="item edit"><?php button('設定','action','replace'); ?></li>
		</ul>
	</li>
</ul>