<?php

$url = 'http://www.fizber.com/xml_data/xml_neighborhood_info.xml?type=zip&zip='.$_REQUEST['zip'];
			
$xml = simplexml_load_file($url);

$json = json_encode($xml);

$array = json_decode($json,TRUE);

$theHTML = "
<br />
<h2 style='position:relative;left:10px;font-family: Helvetica, Arial, sans-serif;color: #222;font-weight: bold;'>{$array['location']}</h2>

<table style='position:relative;float:left;border-spacing: 2px;border-color: gray;border-collapse: collapse;'>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;font-weight:bold;' width=150>Housing Values</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;' width=100></td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>Less than 50k</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['housing']['value']['less_than_50_000']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>50k to 99k</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['housing']['value']['housing_50_000_to_99_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>100k to 149k</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['housing']['value']['housing_100_000_to_149_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>150k to 199k</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['housing']['value']['housing_150_000_to_199_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>200k to 299k</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['housing']['value']['housing_200_000_to_299_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>300k to 499k</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['housing']['value']['housing_300_000_to_499_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>500k to 999k</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['housing']['value']['housing_500_000_to_999_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>1m or more</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['housing']['value']['housing_1_000_000_or_more']}</td>
</tr>
</table>
<table style='position:relative;float:left;border-spacing: 2px;border-color: gray;border-collapse: collapse;'>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;font-weight:bold;' width=150>Income</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;' width=100></td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>Median Income</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>\${$array['economy']['income']['median_household_income_dollars']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>Less than 10,000</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['less_than_10_000']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>10,000 to 14,999</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_10_000_to_14_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>15,000 to 24,999</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_15_000_to_24_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>25,000 to 34,999</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_25_000_to_34_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>35,000 to 49,999</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_35_000_to_49_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>50,000 to 74,999</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_50_000_to_74_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>75,000 to 99,999</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_75_000_to_99_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>100,000 to 149,999</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_100_000_to_149_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>150,000 to 199,999</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_150_000_to_199_999']}</td>
</tr>
<tr>
	<td style='background: #D0DAFD;border-right: 10px solid transparent;border-left: 10px solid transparent;color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>200,000 or more</td>
	<td style='color: #669;border-top: 1px solid #E8EDFF;padding: 10px 15px;'>{$array['economy']['income']['economy_200_000_or_more']}</td>
</tr>
</table>

";

echo $theHTML;

//var_dump($array);
die();
			
?>