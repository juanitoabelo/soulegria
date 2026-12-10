<?php

/*********************************
*****Yunk Libs - a collection*****
*****of functions for general*****
*****use**************************
*********************************/

// here we have a function that escapes html data to prevent xss attacks
function map_entities($str) {
    return htmlspecialchars($str, ENT_QUOTES);
} 

/**
Validate an email address.
Provide email address (raw input)
Returns true if the email address has the email 
address format and the domain exists.
*/
function validEmail($email)
{
   $isValid = true;
   $atIndex = strrpos($email, "@");
   if (is_bool($atIndex) && !$atIndex)
   {
      $isValid = false;
   }
   else
   {
      $domain = substr($email, $atIndex+1);
      $local = substr($email, 0, $atIndex);
      $localLen = strlen($local);
      $domainLen = strlen($domain);
      if ($localLen < 1 || $localLen > 64)
      {
         // local part length exceeded
         $isValid = false;
      }
      else if ($domainLen < 1 || $domainLen > 255)
      {
         // domain part length exceeded
         $isValid = false;
      }
      else if ($local[0] == '.' || $local[$localLen-1] == '.')
      {
         // local part starts or ends with '.'
         $isValid = false;
      }
      else if (preg_match('/\\.\\./', $local))
      {
         // local part has two consecutive dots
         $isValid = false;
      }
      else if (!preg_match('/^[A-Za-z0-9\\-\\.]+$/', $domain))
      {
         // character not valid in domain part
         $isValid = false;
      }
      else if (preg_match('/\\.\\./', $domain))
      {
         // domain part has two consecutive dots
         $isValid = false;
      }
      else if
(!preg_match('/^(\\\\.|[A-Za-z0-9!#%&`_=\\/$\'*+?^{}|~.-])+$/',
                 str_replace("\\\\","",$local)))
      {
         // character not valid in local part unless 
         // local part is quoted
         if (!preg_match('/^"(\\\\"|[^"])+"$/',
             str_replace("\\\\","",$local)))
         {
            $isValid = false;
         }
      }
   }
   return $isValid;
}

function check_product_limit($productID) {
	$product = Yunk::getModel('ProductData');
	$clientInvoice = Yunk::getModel('ClientInvoiceData');
	
	$productDetails = $product->getInfoAll($productID);
	
	$invoiceAmount = $clientInvoice->getProductInvoiceAmount($productID);
	
	if ($invoiceAmount < $productDetails['LimitAmount']) {
		return true;
	} else {
		return false;
	}
}

function check_merchant_limit($merchantID) {
	// create needed objects
	$clientInvoice = Yunk::getModel('ClientInvoiceData');
	$merchant = Yunk::getModel('MerchantData');
	
	// get amount charged this month for the merchant id
	$chargeAmount = $clientInvoice->getMerchantInvoiceAmount($merchantID);
	
	// get limit amount for this merchant account
	$limitAmount = $merchant->getInfo('LimitAmount',$merchantID);
	
	if ($chargeAmount < $limitAmount) {
		return true;
	} else {
		return false;
	}
}

// load balancing function
function pick_merchant($merchantList,$productID,$isHealthyCharge) {
	// rating info:
	// 1-diamond - 30%
	// 2-platinum - 25%
	// 3-gold - 20%
	// 4-silver - 15%
	// 5-bronze - 10%
	
	// create needed objects
	$clientInvoice = Yunk::getModel('ClientInvoiceData');
	$merchantRating = Yunk::getModel('MerchantRatingData');
	
	// get the rating id's and target percentages
	$ratingList = $merchantRating->getMerchantRatingList();
	
	// get the amount processed for each rating
	$totalAmount = 0;
	foreach ($ratingList as $ratingKey => $ratingVal) {
		// get the amount processed for the rating
		$ratingList[$ratingKey]['Amount'] = $clientInvoice->getProductRatingInvoiceAmount($productID,$ratingVal['MerchantRatingID']);
		
		// calculate the total amount processed
		$totalAmount += $ratingList[$ratingKey]['Amount'];
	}
	
	// make sure total amount is > 0 so we dont get divide by 0 errors
	if ($totalAmount == 0) {
		$totalAmount = 1;
	}
	
	// next we calculate the current percentages for each rating category
	$actual = array();
	foreach ($ratingList as $ratingKey => $ratingVal) {
		$ratingList[$ratingKey]['CurrentPercent'] = ($ratingList[$ratingKey]['Amount'] / $totalAmount) * 100;
		// calculate the current percent of each rating category as it relates to its target load percentage
		$actual[$ratingVal['MerchantRatingID']] = $ratingList[$ratingKey]['CurrentPercent'] / $ratingVal['LoadPercent'];
	}
	
	// get the rating with the lowest ratio to target percentage
	asort($actual);
	foreach ($actual as $aKey => $aVal) {
		$useRating = $aKey;
	
		if (isset($merchantList[$useRating])) {
			$useGroup = $merchantList[$useRating];
	
			$countA = (isset($useGroup['A'])) ? count($useGroup['A']) : 0;
			$countB = (isset($useGroup['B'])) ? count($useGroup['B']) : 0;
			
			// if this is a healthy charge we can use any merchant account
			if ($isHealthyCharge) {
				$countC = (isset($useGroup['C'])) ? count($useGroup['C']) : 0;
				$countD = (isset($useGroup['D'])) ? count($useGroup['D']) : 0;
				$countF = (isset($useGroup['F'])) ? count($useGroup['F']) : 0;
			} else {
				$countC = 0;
				$countD = 0;
				$countF = 0;
			}
			
			$countAll = $countA + $countB + $countC + $countD;
			
			if ($countAll > 0) {
				$lowestCharge['Merchant'] = '';
				$lowestCharge['Amount'] = 999999;
				
				// find the one with the lowest charged for the month so far that fits the
				// health criteria for this charge
				if (isset($useGroup['A'])) {
					$lowestCharge = get_m_lowest($useGroup['A'],$lowestCharge);
				}
				if (isset($useGroup['B'])) {
					$lowestCharge = get_m_lowest($useGroup['B'],$lowestCharge);
				}
				if ($isHealthyCharge) {
					if (isset($useGroup['C'])) {
						$lowestCharge = get_m_lowest($useGroup['C'],$lowestCharge);
					}
					if (isset($useGroup['D'])) {
						$lowestCharge = get_m_lowest($useGroup['D'],$lowestCharge);
					}
					if (isset($useGroup['F'])) {
						$lowestCharge = get_m_lowest($useGroup['F'],$lowestCharge);
					}
				}
				
				$returnMerchant = array();
			
				if ($lowestCharge['Merchant'] != '') {
					$returnMerchant = $lowestCharge['Merchant'];
					$returnMerchant['AmountCharged'] = $lowestCharge['Amount'];
				
					return $returnMerchant;
				}
			}
		}
	
		
	}
	
	return false;
		
}

function get_m_lowest($useGroup,$lowestCharge) {
	// create needed object
	$clientInvoice = Yunk::getModel('ClientInvoiceData');
		
	// loop through all of our merchant accounts and find the one 
	// with the lowest charged for the month so far that fits the
	// health criteria for this charge
	foreach ($useGroup as $myMerchant) {
		// get amount charged so far this month for the merchant account
		$chargeAmount = $clientInvoice->getMerchantInvoiceAmount($myMerchant['MerchantID']);

		// is this merchant account still below its processing limit for the month?
		if ($chargeAmount < $myMerchant['Merchant']['LimitAmount']) {
			if ($chargeAmount < $lowestCharge['Amount'] || $chargeAmount == 0) {
				$lowestCharge['Merchant'] = $myMerchant['Merchant'];
				$lowestCharge['Amount'] = $chargeAmount;
			}
		}
	}
	return $lowestCharge;
}

function ws_cancel($clientID,$productID,$clientCampaignID) {
	// create objects
	$client = Yunk::getModel('ClientData');
	$clientCampaign = Yunk::getModel('ClientCampaignData');
	$productService = Yunk::getModel('ProductServiceData');
	$productServiceArg = Yunk::getModel('ProductServiceArgData');
	//$serviceQueue = Yunk::getModel('ServiceQueueData');
			
	$clientDetails = $client->getInfoAll($clientID);
	$clientDetails['FFID'] = $clientCampaign->getInfo('FulfillmentID',$clientCampaignID);
		
	// get list of services for this product
	$productServiceList = $productService->getProductServiceList($productID);
		
	// loop through product services
	foreach ($productServiceList as $myService) {
		if ($myService['ServiceType'] == 'POSTCANCEL') {
			// this is a post web service for canceling a product, lets run it now
			$postURL = $myService['ServiceURL'];
				
			$postVarList = '';
				
			// get the argument list
			$argList = $productServiceArg->getProductServiceArgList($myService['ProductServiceID']);
			foreach ($argList as $myArg) {
				if ($postVarList != '') {
					$postVarList .= '&';
				}
				if ($myArg['ValFieldName'] == 'Custom') {
					$postVarList .= "{$myArg['ArgName']}=".$myArg['ValCustom'];
				} else {
					$postVarList .= "{$myArg['ArgName']}=".$clientDetails[$myArg['ValFieldName']];
				}
			}
				
			// actually do the curl post now that we have the url and post arguments
			// INITIALIZE ALL VARS
			$ch='';
			$Rec_Data='';
			$Temp_Output='';
	
			$ch = curl_init($postURL);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION,1);
			curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS
			curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);  // RETURN THE CONTENTS OF THE CALL
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_POST,1);
			curl_setopt($ch, CURLOPT_POSTFIELDS,$postVarList);
			$Rec_Data = curl_exec($ch);

			curl_close($ch);
		} elseif ($myService['ServiceType'] == 'CSVCANCEL') {
			// add to the queue
			//$serviceQueue->addQueue($myService['ProductServiceID'],$clientDetails['ClientID'],$productID);
		}
	}
}

function ws_bill($clientID,$productID) {
	// create objects
	$client = Yunk::getModel('ClientData');
	$productService = Yunk::getModel('ProductServiceData');
	$productServiceArg = Yunk::getModel('ProductServiceArgData');
	//$serviceQueue = Yunk::getModel('ServiceQueueData');
			
	$clientDetails = $client->getInfoAll($clientID);
		
	// get list of services for this product
	$productServiceList = $productService->getProductServiceList($productID);
		
	// loop through product services
	foreach ($productServiceList as $myService) {
		if ($myService['ServiceType'] == 'POSTBILLING') {
			// this is a post web service for canceling a product, lets run it now
			$postURL = $myService['ServiceURL'];
				
			$postVarList = '';
				
			// get the argument list
			$argList = $productServiceArg->getProductServiceArgList($myService['ProductServiceID']);
			foreach ($argList as $myArg) {
				if ($postVarList != '') {
					$postVarList .= '&';
				}
				if ($myArg['ValFieldName'] == 'Custom') {
					$postVarList .= "{$myArg['ArgName']}=".$myArg['ValCustom'];
				} else {
					$postVarList .= "{$myArg['ArgName']}=".$clientDetails[$myArg['ValFieldName']];
				}
			}
				
			// actually do the curl post now that we have the url and post arguments
			// INITIALIZE ALL VARS
			$ch='';
			$Rec_Data='';
			$Temp_Output='';
	
			$ch = curl_init($postURL);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION,1);
			curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS
			curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);  // RETURN THE CONTENTS OF THE CALL
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_POST,1);
			curl_setopt($ch, CURLOPT_POSTFIELDS,$postVarList);
			$Rec_Data = curl_exec($ch);

			curl_close($ch);
		} elseif ($myService['ServiceType'] == 'CSVBILLING') {
			// add to the queue
			//$serviceQueue->addQueue($myService['ProductServiceID'],$clientDetails['ClientID'],$productID);
		}
	}
}

##########################################################################################################
# IMAGE FUNCTIONS																						 #
# You do not need to alter these functions																 #
##########################################################################################################
function resizeImageIC($image,$width,$height,$scale) {
	list($imagewidth, $imageheight, $imageType) = getimagesize($image);
	$imageType = image_type_to_mime_type($imageType);
	$newImageWidth = ceil($width * $scale);
	$newImageHeight = ceil($height * $scale);
	$newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
	switch($imageType) {
		case "image/gif":
			$source=imagecreatefromgif($image); 

			imagecolortransparent($newImage, imagecolorallocatealpha($newImage, 0, 0, 0, 127));
			imagealphablending($newImage, false);
			imagesavealpha($newImage, true);
			break;
	    case "image/pjpeg":
		case "image/jpeg":
		case "image/jpg":
			$source=imagecreatefromjpeg($image); 
			break;
	    case "image/png":
		case "image/x-png":
			$source=imagecreatefrompng($image); 
			imagecolortransparent($newImage, imagecolorallocatealpha($newImage, 0, 0, 0, 127));
			imagealphablending($newImage, false);
			imagesavealpha($newImage, true);
			break;
  	}
	imagecopyresampled($newImage,$source,0,0,0,0,$newImageWidth,$newImageHeight,$width,$height);
	
	switch($imageType) {
		case "image/gif":
	  		imagegif($newImage,$image); 
			break;
      	case "image/pjpeg":
		case "image/jpeg":
		case "image/jpg":
	  		imagejpeg($newImage,$image,90); 
			break;
		case "image/png":
		case "image/x-png":
			imagepng($newImage,$image);  
			break;
    }
	
	chmod($image, 0777);
	return $image;
}
//You do not need to alter these functions
function resizeThumbnailImageIC($thumb_image_name, $image, $width, $height, $start_width, $start_height, $scale){
	list($imagewidth, $imageheight, $imageType) = getimagesize($image);
	$imageType = image_type_to_mime_type($imageType);
	
	$newImageWidth = ceil($width * $scale);
	$newImageHeight = ceil($height * $scale);
	$newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
	switch($imageType) {
		case "image/gif":
			$source=imagecreatefromgif($image); 
			imagecolortransparent($newImage, imagecolorallocatealpha($newImage, 0, 0, 0, 127));
			imagealphablending($newImage, false);
			imagesavealpha($newImage, true);
			break;
	    case "image/pjpeg":
		case "image/jpeg":
		case "image/jpg":
			$source=imagecreatefromjpeg($image); 
			break;
	    case "image/png":
		case "image/x-png":
			$source=imagecreatefrompng($image); 
			imagecolortransparent($newImage, imagecolorallocatealpha($newImage, 0, 0, 0, 127));
			imagealphablending($newImage, false);
			imagesavealpha($newImage, true);
			break;
  	}
	imagecopyresampled($newImage,$source,0,0,$start_width,$start_height,$newImageWidth,$newImageHeight,$width,$height);
	switch($imageType) {
		case "image/gif":
	  		imagegif($newImage,$thumb_image_name); 
			break;
      	case "image/pjpeg":
		case "image/jpeg":
		case "image/jpg":
	  		imagejpeg($newImage,$thumb_image_name,90); 
			break;
		case "image/png":
		case "image/x-png":
			imagepng($newImage,$thumb_image_name);  
			break;
    }
	chmod($thumb_image_name, 0777);
	return $thumb_image_name;
}
//You do not need to alter these functions
function getHeightIC($image) {
	$size = getimagesize($image);
	$height = $size[1];
	return $height;
}
//You do not need to alter these functions
function getWidthIC($image) {
	$size = getimagesize($image);
	$width = $size[0];
	return $width;
}

// function is_iterable($var)
// {
//     return $var !== null 
//         && (is_array($var) 
//             || $var instanceof Iterator 
//             || $var instanceof IteratorAggregate
//             );
// }

function dom_link_glossary(&$document, &$glossary) {
  $xpath   = new DOMXPath($document);
  $urls    = array();
  $pattern = array();
  
  $stop_list = array();

  // build a normalized lookup (case-insensitive, whitespace-agnostic)
  foreach ($glossary as $term) {
    $term_norm = preg_replace('/\s+/', ' ', strtoupper(trim($term['Word'])));
    $pattern[] = preg_replace('/ /', '\\s+', preg_quote($term_norm));
    $urls[$term_norm] = '/Glossary/' . rawurlencode($term['Key']) . '/';
  }

  $pattern  = '/\b(' . implode('|', $pattern) . ')\b/i';
  $text_nodes = $xpath->query('//text()[not(ancestor::a | ancestor::h1 | ancestor::h2)]');

  foreach($text_nodes as $original_node) {
    $text     = $original_node->nodeValue;
    $hitcount = preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE);

    if ($hitcount == 0) continue;

    $offset   = 0;
    $parent   = $original_node->parentNode;
    $refnode  = $original_node->nextSibling;

    $parent->removeChild($original_node);

    foreach ($matches[0] as $i => $match) {
      $term_txt = $match[0];
      $term_pos = $match[1];
      $term_norm = preg_replace('/\s+/', ' ', strtoupper($term_txt));
      
      // insert any text before the term instance
	  $prefix = substr($text, $offset, $term_pos - $offset);
	  $parent->insertBefore($document->createTextNode($prefix), $refnode);

	  if (!in_array($term_norm, $stop_list)) {
	      $stop_list[] = $term_norm;	      
	      // insert the actual term instance as a link
		  $link = $document->createElement("a", $term_txt);
		  $link->setAttribute("href", $urls[$term_norm]);
		  $parent->insertBefore($link, $refnode);
      } else {
	      $parent->insertBefore($document->createTextNode($term_txt), $refnode);
      }

      $offset = $term_pos + strlen($term_txt);

      if ($i == $hitcount - 1) {  // last match, append remaining text
        $suffix = substr($text, $offset);
        $parent->insertBefore($document->createTextNode($suffix), $refnode);
      }
    }
  }
}

function makeSEOThumbnail($sourcefile, $endfile, $thumbwidth, $thumbheight, $quality){
	// Takes the sourcefile (path/to/image.jpg) and makes a thumbnail from it
	// and places it at endfile (path/to/thumb.jpg).
	
	if (stripos($sourcefile, '.jpg') === false) {
		return false;
	}
	
	// Load image and get image size.
	$img = imagecreatefromjpeg($sourcefile);
	$width = imagesx( $img );
	$height = imagesy( $img );
	
	if ($width < 300) {
		return false;
	}
	
	if ($width > $height) {
	    $newwidth = $thumbwidth;
	    $divisor = $width / $thumbwidth;
	    $newheight = floor( $height / $divisor);
	}
	else {
		if ($height < 400) {
			return false;
		}
	    $newheight = $thumbheight;
	    $divisor = $height / $thumbheight;
	    $newwidth = floor( $width / $divisor );
	}
	
	// Create a new temporary image.
	$tmpimg = imagecreatetruecolor( $newwidth, $newheight );
	
	// Copy and resize old image into new image.
	imagecopyresampled( $tmpimg, $img, 0, 0, 0, 0, $newwidth, $newheight, $width, $height );
	
	// Save thumbnail into a file.
	imagejpeg( $tmpimg, $endfile, $quality);
	
	// release the memory
	imagedestroy($tmpimg);
	imagedestroy($img);
}

?>