<?php
include_once('db.php');
// Define Output HTML Formating
$html = '';
$html .= '<li class="result">';
$html .= '<a href="urlString">';
$html .= 'functionString';
$html .= '---';
$html .= 'nameString';
$html .= '</a>';
$html .= '</li>';
// Get Search
$search_string = $_POST['query'];
//$slash = chr('2F') ;
//echo $slash ;
// Check Length More Than One Character
if (strlen($search_string) >= 1 && $search_string !== ' ') {
$search_string = explode(" ",$search_string);
$count = count($search_string);
$party = "(code LIKE '%".$search_string[0]."%' OR description LIKE '%".$search_string[0]."%' )" ; 
if($count > 1 ){
for($i=0;$i<$count;$i++){
	$party .="AND (code LIKE '%".$search_string[$i]."%' OR description LIKE '%".$search_string[$i]."%' )" ;
		}
}
$query = "SELECT code,description FROM `Items2` WHERE  ".$party."  LIMIT 100 ";
//$query = "SELECT code,description FROM `Items2` WHERE code  LIKE '%".$search_string."%' OR description LIKE '%".$search_string."%' LIMIT 100 ";
	// Do Search
	$result = $conn->query($query);
	while($results = $result->fetch(PDO::FETCH_ASSOC)) {
		$result_array[] = $results;
	}
	// Check If We Have Results
	if (isset($result_array)) {
		foreach ($result_array as $result) {
			// Format Output Strings And Hightlight Matches
			$display_function = preg_replace("-".$search_string."-", "<b class='highlight'>".$search_string."</b>", $result['code']);
			$display_name = preg_replace("-".$search_string."-", "<b class='highlight'>".$search_string."</b>", $result['description']);
			
			$display_url = '?code='.urlencode($result['code']).'';
			// Insert Name
			$output = str_replace('nameString', $display_name, $html);
			// Insert Function
			$output = str_replace('functionString', $display_function, $output);
			// Insert URL
			$output = str_replace('urlString', $display_url, $output);
			// Output
			echo($output);
		}
	}else{
		// Format No Results Output		
		$output = str_replace('nameString', '<b>No Results Found.</b>', $output);
		$output = str_replace('functionString', 'Sorry :(', $output);

		// Output
		echo($output);
	}
}
?>
