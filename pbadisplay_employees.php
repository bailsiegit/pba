<?php
//Rev 3 6/5/2026 - added details column to results
//this page is called either directly or via javascript by the activity employees page
//this page creates the table for display on that page
if(isset($_GET['java']) && $_GET['java'] == 1)
{
	session_start();
}
if(!isset($_SESSION['userid']) || time() - $_SESSION['timeoutstart'] > $_SESSION['timeoutlimit']) //check if user is logged in
{
	session_unset();
	session_destroy();
	header('Location: pbalogin.php?disp=1');
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../connecttopba.php');

$getyear = (isset($_GET['yid'])) ? (int) $_GET['yid'] : $y;
$getrole = (isset($_GET['rid'])) ? htmlentities($_GET['rid']) : $rl;

//$qyear = "SELECT YearText FROM years WHERE YearId = $getyear";
$qyear = "SELECT YearText FROM years WHERE YearId = ?";
$stmt = mysqli_prepare($link, $qyear);
mysqli_stmt_bind_param($stmt, "i", $getyear);
mysqli_stmt_execute($stmt);
$ryear = mysqli_stmt_get_result($stmt);
//$ryear = mysqli_query($link, $qyear);
if (!$ryear) 
{
	die('Year query failed: ' . mysqli_error($link));
}
$yeartext = mysqli_fetch_assoc($ryear);
    

echo '<table style="width:100%;"><tr>';
echo '<td style="width:50%; background:white; border:0px;">';
if(strlen($getrole) == 1)//if $getrole is zero then display for selected year
{
	$employeeQuery = "SELECT employees.Role, employees.Details, employees.EmpId, members.MemberId, members.FirstName, members.LastName 
	FROM members	 
	INNER JOIN employees ON members.MemberId = employees.MembId 
	WHERE employees.YearId = ?";
	$stmt = mysqli_prepare($link, $employeeQuery);
	mysqli_stmt_bind_param($stmt, "i", $getyear);
	echo '<table style="width:100%"><tr><td style="width:50%; background:white; border:0px;">'; // set up layout table to show copy button
	echo '<h4>'.$yeartext['YearText'].' - Employees</h4></td>';
	echo '<td style="width:50%; background:white; border:0px;">';
	//echo '   <a style="margin:40px 0px 0px 0px;" class="buttonlink" href="pbacopyemployees.php?yid='.$getyear.'">Copy Employees</a>';
	echo '</td></tr></table>';
}
else //if $getrole has something other than zero, display for selected role
{
	$employeeQuery = "SELECT years.YearText, employees.Role, employees.Details, employees.EmpId, members.MemberId, members.FirstName, members.LastName 
	FROM members	 
	INNER JOIN employees ON members.MemberId = employees.MembId
	INNER JOIN years ON employees.YearId = years.YearId WHERE employees.Role = ?
	ORDER BY years.YearText DESC";
	$stmt = mysqli_prepare($link, $employeeQuery);
	mysqli_stmt_bind_param($stmt, "s", $getrole);
	echo '<h4>'.$getrole.' - Employees</h4>';
}
	
mysqli_stmt_execute($stmt);
$employeeResult = mysqli_stmt_get_result($stmt);
if (!$employeeResult) 
{
   die('employee query failed: ' . mysqli_error($link));
}
echo '</td><td style="width:50%; background:white; border:0px;">';
	if($_SESSION['accesslevel'] > 3)
	{
		echo '   <a style="margin:40px 0px 0px 0px;" class="buttonlink" href="pbacopyemployees.php?yid='.$getyear.'">Copy Employees</a>';
	}
	echo '</td></tr></table>';
echo '<p> </p><table width="90%">';
if (mysqli_num_rows($employeeResult) > 0) 
{
	if(strlen($getrole) > 1)
	{
		echo '<tr><th>Year</th><th>Name</th><th>Role</th><th>Details</th></tr>'; //header for role based list
	}
	elseif($_SESSION['accesslevel'] > 3 && strlen($getrole) == 1)
	{
		echo '<tr><th>Name</th><th>Role</th><th>Details</th><th>Delete</th></tr>'; //headers for year based list with delete
	}
	else
	{
		echo '<tr><th>Name</th><th>Role</th><th>Details</th></tr>'; //headers for year based list
	}

	while ($employee = mysqli_fetch_assoc($employeeResult)) 
	{
		if(strlen($getrole) > 1)
		{
			echo '<tr><td>'.$employee['YearText'].'</td>
				<td><a href="pbaperson.php?pid='.$employee['MemberId'].'">'.$employee['FirstName'].' '.$employee['LastName'].'</a></td>
				<td>'.$employee['Role'].'</td><td>'.$employee['Details'].'</td></tr>';
		}
		elseif($_SESSION['accesslevel'] > 3 && strlen($getrole) == 1)
		{
			echo '<tr><td><a href="pbaperson.php?pid='.$employee['MemberId'].'">'.$employee['FirstName'].' '.$employee['LastName'].'</a></td>
				<td>'.$employee['Role'].'</td><td>'.$employee['Details'].'</td>
				<td><a onclick="return confirm(\'Are you sure, delete '.$employee['FirstName'].' '.$employee['LastName'].' record?\');" class="buttonlink" href="pbadeleterecords.php?eid='.$employee['EmpId'].'&yid='.$getyear.'">Delete</a></td></tr>';
		}
		else
		{
			echo '<tr><td><a href="pbaperson.php?pid='.$employee['MemberId'].'">'.$employee['FirstName'].' '.$employee['LastName'].'</a></td>
				<td>'.$employee['Role'].'</td><td>'.$employee['Details'].'</td></tr>';
		}
	}		
}
else 
{
	echo '<option value="">No employees found in '.$yeartext['YearText'].'</option><br><br>';
}
echo '</table>';

?>
