<?php
//Rev 3 8/12/2026 - sorted team list
//this page is called from either the loading of pbaactivityawards.php, pbapersonaddactivity.php
//or the javascript on those pages
//this page then limits the teams combo box in the add award area to only  
//teams for the selected year
if(isset($_GET['java']) && $_GET['java'] == 1)
{
	session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../connecttopba.php');
//if called from pageload use existing variables else use GET values
$year = (isset($_GET['yid'])) ? (int) $_GET['yid'] : $addyear;
//$getteam = (isset($_GET['tid'])) ? (int)$_GET['tid'] : $formteam;
//find teams that have members for selected year
	$q = 'SELECT 
	tt.TeamName,
	te.TeamEntryId
	FROM teamentries te
	JOIN teamstext tt ON te.TeamEntryId = tt.TeamEntryId
	WHERE te.YearId = '.$year.'
	ORDER BY tt.TeamName';
	require('../connecttopba.php');
	$r = mysqli_query($link, $q);
	echo '<option value="0">Select team...</option>';
	while($row = mysqli_fetch_array($r, MYSQLI_ASSOC))
	{
		echo '<option value="'.$row['TeamEntryId'].'">'.$row['TeamName'].'</option>';
	}
?>
