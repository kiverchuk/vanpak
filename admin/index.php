<?php
session_start();

require_once ("../config.php");

if (!empty($_SESSION['login']) and !empty($_SESSION['password']))
{
	$myrow = $db->getRow("SELECT id,avatar FROM users WHERE login = ?s AND password = ?s", $_SESSION['login'], $_SESSION['password']); 
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" class=" js canvas no-touch csstransforms csstransforms3d csstransitions video audio localstorage sessionstorage svg inlinesvg">
<?php
include_once 'template/top.php';
if (!isset($myrow['avatar']) or $myrow['avatar']=='') {
include_once 'template/login.php';
}
else
{
include_once 'template/header.php';





print <<<HERE
					<div class="row mg-b">
						<div class="col-xs-6">
							<h3 class="no-margin">Панель управления</h3>
						</div>
						
					</div>
					
					<div class="row"><div class="col-lg-12"><section class="panel"><div class="panel-body"><div class="switcher-content">
				
HERE;




print <<<HERE
					
					</div></div></section></div></div>
					

HERE;

include "template/footer.php";
}
?>
</html>
