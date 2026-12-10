<?php

// get core include files, this includes all classes and configuration needed to run
require_once("../../controllers/core/core.class.php");
if (!isset($_REQUEST['pw']) || $_REQUEST['pw'] != 'Rf1mp0Rt34') {
	die('forbidden');
}
$region = Yunk::getModel('RegionData');
?>

<!doctype html>
<html class="no-js" lang="en-us">
	<head>
		<title>Import Regions</title>
	</head>
	<body>
		<table width="600">
			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post" enctype="multipart/form-data">
				<tr>
					<td colspan="2">
            <?php
            // has file been uploaded?
            if ( isset($_POST["submit"]) ) {

               if ( isset($_FILES["file"])) {

                        //if there was an error uploading the file
                    if ($_FILES["file"]["error"] > 0) {
                        echo "Return Code: " . $_FILES["file"]["error"] . "<br />";

                    }
                    else {
                             //Print file details
                         echo "Upload: " . $_FILES["file"]["name"] . "<br />";
                         echo "Type: " . $_FILES["file"]["type"] . "<br />";
                         echo "Size: " . ($_FILES["file"]["size"] / 1024) . " Kb<br />";
                         echo "Temp file: " . $_FILES["file"]["tmp_name"] . "<br />";

                             //if file already exists
                         if (file_exists("upload/" . $_FILES["file"]["name"])) {
                    echo $_FILES["file"]["name"] . " already exists. ";
                         }
                         else {
                                //Store file in directory "upload" with the name of "uploaded_file.txt"
                        $storagename = "uploaded_file.txt";
                        move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $storagename);
                        echo "Stored in: " . "upload/" . $_FILES["file"]["name"] . "<br />";

                          if ( $file = fopen( "upload/" . $storagename , r ) ) {

                      while ($line = fgetcsv($file)) {
                        if ($line[0] == 'RegionState') {
                          continue;
                        }

                        $regionDetails = array(
                          'RegionState' => $line[0],
                          'RegionCity' => $line[1],
                          'RegionCode' => $line[2],
                          'DomainKey' => $line[3],
                          'Custom1' => $line[4],
                          'Custom2' => $line[5],
                          'RegionStatePart' => $line[6]
                        );

                        // check to see if region exists
                        $isRegion = $region->getRegionByKey($line[3]);
                        if (!$isRegion) {
                          // if not then insert region
                          $regionID = $region->addRegion($line[0],$line[1]);
                          $region->setInfoArray($regionDetails,$regionID);
                          echo 'Region '.$line[2].' inserted<br />';
                        } else {
                          echo 'Region '.$line[2].' already exists, did not overwrite<br />';
                        }

                      }

                    }
                    unlink("upload/" . $storagename);

                        }
                    }
                 } else {
                         echo "No file selected <br />";
                 }
            }
            ?>
          </td>
				</tr>
				<tr>
					<td width="20%">Select file</td>
					<td width="80%"><input type="file" name="file" id="file" /></td>
				</tr>
				<tr>
					<td>Submit</td>
					<td><input type='hidden' name='pw' value='<?php echo $_REQUEST['pw']; ?>' /><input type="submit" name="submit" /></td>
				</tr>
			</form>
		</table>
	</body>
</html>