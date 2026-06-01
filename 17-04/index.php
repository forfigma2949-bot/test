<?php
	require_once 'core/data/index.php';
?>

<?php
	require_once 'admin/page.php';
	require_once 'users/page.php';
	
	$adminPage = new \Admin\Page;
	$usersPage = new \Users\Page;
?>

<?php
	require_once 'admin/data/page.php';
	require_once 'admin/view/page.php';
	
	spl_autoload_register(function($class) {
		$root = $_SERVER['DOCUMENT_ROOT'];
		$ds = DIRECTORY_SEPARATOR;
		
		$filename = $root . $ds . 
			str_replace('\\', $ds, $class) . '.php'; 
		require($filename);
	});

	$adminDataPage = new \Admin\Data\Page;
	$adminViewPage = new \Admin\View\Page;
?>

<?php
	require_once 'admin/controller.php';

	new \Admin\Controller;
?>
