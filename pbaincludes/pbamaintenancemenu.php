<?php
//Rev 4 23/11/2026 - made teams avaiable to level 3 and the rest level 4
//this displayed by an include statement in all the maintenance pages
//it provides a consistent menu to switch between the pages in the maintenance group
echo '<div style="margin-bottom:2px;">';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbateamentries.php") ? 'style="background:pink;"' : '' ;
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 3) ? 'style="color:grey;"' : 'href="pbateamentries.php"'; echo '>Teams</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbaleaguestable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbaleaguestable.php"'; echo '>Leagues</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbaseasonstable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbaseasonstable.php"'; echo '>Seasons</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbagradestable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbagradestable.php"'; echo '>Grades</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbagenderstable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbagenderstable.php"'; echo '>Gender</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbadivisionstable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbadivisionstable.php"'; echo '>Divisions</a></div>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbateamnamestable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbateamnamestable.php"'; echo '>Team Names</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbamembershipstable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbamembershipstable.php"'; echo '>Member Types</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbacommitteestable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbacommitteestable.php"'; echo '>Committees</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbaawardstable.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbaawardstable.php"'; echo '>Awards</a>';
echo '<a class="submenu" '; echo (basename($_SERVER['PHP_SELF']) == "pbaemailgroups.php") ? 'style="background:pink;"' : '' ; 
echo (!isset($_SESSION['accesslevel']) || $_SESSION['accesslevel'] < 4) ? 'style="color:grey;"' : 'href="pbaemailgroups.php"'; echo '>Email Groups</a>';
?>