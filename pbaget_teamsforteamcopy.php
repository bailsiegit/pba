<?php
//Rev 1 24/11/2026 - created for new team structure
//this page is called from pbacopyteam.php when a year is selected for display
//this page then limits the teams combo box to only those teams for the selected year

if(isset($_GET['java']) && $_GET['java'] == 1)
{
	session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../connecttopba.php');
//if called from pageload use existing variables else use GET values
$getyear = (isset($_GET['cyid'])) ? (int)$_GET['cyid'] : (int)$currentyearid;
//find teams that for the selected year
	$q = "SELECT 
    te.TeamEntryId,
    tt.TeamName
    FROM teamentries te
	LEFT JOIN teamstext tt ON te.TeamEntryId = tt.TeamEntryId
    WHERE te.YearId = $getyear
    ORDER BY TeamName";
	require('../connecttopba.php');
	$r = mysqli_query($link, $q);
	//$teams = mysqli_fetch_array($r, MYSQLI_ASSOC);
	echo '<option value="0">Select team...</option>';
	while($row = mysqli_fetch_array($r, MYSQLI_ASSOC))
	{
		echo '<option value="'.$row['TeamEntryId'].'">'.$row['TeamName'].'</option>';
	}
?>
