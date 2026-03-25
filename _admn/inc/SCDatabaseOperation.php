<?php
/* SCDatabaseOperation
  Convenient code (not class!) for database operation on 'Syntec Construction' project. */
require_once('PMDatabaseConnector.php');
require_once('PMDatabaseOperation.php');

function getDatabaseOperation()
{
	$host = "localhost";
	/*Localhost */
	$username = "root";
	$password = "";
	$dbname = "ss";

	/*Production*/

	$username = "root";
	$password = "";
	$dbname = "ss";





	return new PMDatabaseOperation(new PMDatabaseConnector($host, $username, $password, $dbname));
}

function getPagination($count, $limit, $currentPage)
{

	$adjacents = "2";
	$path = "index.php?perpage=" . $limit . "&";
	@$page = $_GET['page'];
	if ($page)
		$start = ($page - 1) * $limit;
	else
		$start = 0;

	if ($page == 0)
		$page = 1;
	$prev = $page - 1;
	$next = $page + 1;
	$lastpage = ceil($count / $limit);
	$lpm1 = $lastpage - 1;

	$pagination = "";
	if ($lastpage > 1) 
{
		$pagination .= "<div class='pagination'>";
		if ($page > 1)
			$pagination .= "<a href='" . $path . "page=$prev'> previous</a>";
		else
			$pagination .= "<span class='disabled'> previous</span>";


		
if ($lastpage < 7 + ($adjacents * 2)) 
{

			
for ($counter = 1; $counter <= $lastpage; $counter++) 
{
				if ($counter == $page)
					$pagination .= "<span class='current'>$counter</span>";
				else
					$pagination .= "<a href='" . $path . "page=$counter'>$counter</a>";

			
}
		}
		elseif ($lastpage > 5 + ($adjacents * 2)) 
{
			if ($page < 1 + ($adjacents * 2)) 
{
				for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++) 
{
					if ($counter == $page)
						$pagination .= "<span class='current'>$counter</span>";
					else
						$pagination .= "<a href='" . $path . "page=$counter'>$counter</a>";

				
}
				$pagination .= "...";
				$pagination .= "<a href='" . $path . "page=$lpm1'>$lpm1</a>";
				$pagination .= "<a href='" . $path . "page=$lastpage'>$lastpage</a>";

			
}
			elseif ($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2)) 
{
				$pagination .= "<a href='" . $path . "page=1'>1</a>";
				$pagination .= "<a href='" . $path . "page=2'>2</a>";
				$pagination .= "...";
				for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++) 
{
					if ($counter == $page)
						$pagination .= "<span class='current'>$counter</span>";
					else
						$pagination .= "<a href='" . $path . "page=$counter'>$counter</a>";

				
}
				$pagination .= "..";
				$pagination .= "<a href='" . $path . "page=$lpm1'>$lpm1</a>";
				$pagination .= "<a href='" . $path . "page=$lastpage'>$lastpage</a>";

			
}
			else 
{
				$pagination .= "<a href='" . $path . "page=1'>1</a>";
				$pagination .= "<a href='" . $path . "page=2'>2</a>";
				$pagination .= "..";
				for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++) 
{
					if ($counter == $page)
						$pagination .= "<span class='current'>$counter</span>";
					else
						$pagination .= "<a href='" . $path . "page=$counter'>$counter</a>";

				
}
			}
		}
		if ($page < $counter - 1)
			$pagination .= "<a href='" . $path . "page=$next'>next </a>";
		else
			$pagination .= "<span class='disabled'>next </span>";
		$pagination .= "</div>\n";

	
}



	return $pagination;
}


function getPaginationMember($count, $limit, $currentPage, $cond)
{

	$adjacents = "2";
	$path_member = "member.php?" . $cond . "";
	@$page = $_GET['page'];
	if ($page)
		$start = ($page - 1) * $limit;
	else
		$start = 0;

	if ($page == 0)
		$page = 1;
	$prev = $page - 1;
	$next = $page + 1;
	$lastpage = ceil($count / $limit);
	$lpm1 = $lastpage - 1;

	$pagination = "";
	if ($lastpage > 1) 
{
		$pagination .= "<div class='pagination'>";
		if ($page > 1)
			$pagination .= "<a href='" . $path_member . "page=$prev'> previous</a>";
		else
			$pagination .= "<span class='disabled'> previous</span>";


		
if ($lastpage < 7 + ($adjacents * 2)) 
{

			
for ($counter = 1; $counter <= $lastpage; $counter++) 
{
				if ($counter == $page)
					$pagination .= "<span class='current'>$counter</span>";
				else
					$pagination .= "<a href='" . $path_member . "page=$counter'>$counter</a>";

			
}
		}
		elseif ($lastpage > 5 + ($adjacents * 2)) 
{
			if ($page < 1 + ($adjacents * 2)) 
{
				for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++) 
{
					if ($counter == $page)
						$pagination .= "<span class='current'>$counter</span>";
					else
						$pagination .= "<a href='" . $path_member . "page=$counter'>$counter</a>";

				
}
				$pagination .= "...";
				$pagination .= "<a href='" . $path_member . "page=$lpm1'>$lpm1</a>";
				$pagination .= "<a href='" . $path_member . "page=$lastpage'>$lastpage</a>";

			
}
			elseif ($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2)) 
{
				$pagination .= "<a href='" . $path . "page=1'>1</a>";
				$pagination .= "<a href='" . $path . "page=2'>2</a>";
				$pagination .= "...";
				for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++) 
{
					if ($counter == $page)
						$pagination .= "<span class='current'>$counter</span>";
					else
						$pagination .= "<a href='" . $path . "page=$counter'>$counter</a>";

				
}
				$pagination .= "..";
				$pagination .= "<a href='" . $path . "page=$lpm1'>$lpm1</a>";
				$pagination .= "<a href='" . $path . "page=$lastpage'>$lastpage</a>";

			
}
			else 
{
				$pagination .= "<a href='" . $path . "page=1'>1</a>";
				$pagination .= "<a href='" . $path . "page=2'>2</a>";
				$pagination .= "..";
				for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++) 
{
					if ($counter == $page)
						$pagination .= "<span class='current'>$counter</span>";
					else
						$pagination .= "<a href='" . $path . "page=$counter'>$counter</a>";

				
}
			}
		}
		if ($page < $counter - 1)
			$pagination .= "<a href='" . $path . "page=$next'>next </a>";
		else
			$pagination .= "<span class='disabled'>next </span>";
		$pagination .= "</div>\n";

	
}



	return $pagination;
}

?>