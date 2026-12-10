<?php

class CompanyAjaxController extends YunkAjaxController 
{

	protected $company;
	protected $companyType;

	public function __construct() {
	
		// get model
		$this->company = Yunk::getModel('CompanyData');
		$this->companyType = Yunk::getModel('CompanyTypeData');
		
	}

	public function add() {
	
		// add the company
		$companyID = $this->company->addCompany(Yunk::getPostVar('CompanyName'),Yunk::getPostVar('CompanyLogo'));
		
		if (Yunk::getPostVar('CompanyType') != NOTSET) {
			$this->company->setInfoArray(array('CompanyType' => Yunk::getPostVar('CompanyType'),'InfluencerOrAdvocate' => Yunk::getPostVar('InfluencerOrAdvocate')),$companyID);
		}
		
		echo $companyID;
	
	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}
	
		// send array to object
		echo $this->company->setInfoArray($updateArray,Yunk::getPostVar('CompanyID'));
		
	}
		
	public function search() {
	
		// do the search
		$companyList = $this->company->getCompanyList();
		
		// assign search results to template variable
		$this->arguments['companyList'] = $companyList;
		
		// set the template
		$this->template = "/core/back/viewcompanylist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function dosearch() {
		
		// do the search 
		$companyList = $this->company->searchCompany(Yunk::getPostVar('SearchVal'));
		
		$typeList = $this->companyType->getCompanyTypeList();
		
		// assign search results to template variable
		$this->arguments['companyList'] = $companyList;
		$this->arguments['typeList'] = $typeList;
		
		// set the template
		$this->template = "/core/back/viewcompanylist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
		$typeList = $this->companyType->getCompanyTypeList();
		
		$this->arguments['typeList'] = $typeList;
		
		$this->template = "/core/back/viewcompanyadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function view() {
		
		// get client information
		$companyDetails = $this->company->getInfoAll(Yunk::getPostVar('CompanyID'));
		$typeList = $this->companyType->getCompanyTypeList();

		// assign client info to template variable
		$this->arguments['companyDetails'] = $companyDetails;
		$this->arguments['typeList'] = $typeList;

		// set the template
		$this->template = "/core/back/viewcompany.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function uploadthumb() {
		// check login class for authentication, if user does not have access then log them out
		
		// HTTP headers for no cache etc
		header('Content-type: text/plain; charset=UTF-8');
		header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
		header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
		header("Cache-Control: no-store, no-cache, must-revalidate");
		header("Cache-Control: post-check=0, pre-check=0", false);
		header("Pragma: no-cache");
		
		$webLog = new WebLogData();
		
		$webLog->addWebLog(0,'start upload - '.Yunk::getRequestVar('mycompany'),'');
		
		// Settings
		$userDir = THEFULLPATH.'html/thumbnails/';
		$targetDir = THEFULLPATH.'html/thumbnails/tmp';
		
		// Create target dir
		if (!file_exists($userDir))
			@mkdir($userDir);
		if (!file_exists($targetDir))
			@mkdir($targetDir);
		if (file_exists($userDir.'/'.Yunk::getRequestVar('mycompany').'.jpg'))
			@unlink($userDir.'/'.Yunk::getRequestVar('mycompany').'.jpg');
		
		$cleanupTargetDir = false; // Remove old files
		$maxFileAge = 60 * 60; // Temp file age in seconds
		
		// 5 minutes execution time
		@set_time_limit(5 * 60);
		// usleep(5000);
		
		// Get parameters
		$chunk = (Yunk::getRequestVar('chunk') != NOTSET) ? Yunk::getRequestVar('chunk') : 0;
		$chunks = (Yunk::getRequestVar('chunks') != NOTSET) ? Yunk::getRequestVar('chunks') : 0;
		$fileName = (Yunk::getRequestVar('name') != NOTSET) ? Yunk::getRequestVar('name') : '';
		
		$webLog->addWebLog(0,'chunk - '.Yunk::getRequestVar('chunk'),'');
		$webLog->addWebLog(0,'chunks - '.Yunk::getRequestVar('chunks'),'');
		$webLog->addWebLog(0,'name - '.Yunk::getRequestVar('name'),'');
		
		$ext = strrpos($fileName, '.');
		$fileName_a = substr($fileName, 0, $ext);
		$fileName_b = substr($fileName, $ext);
		
		$fileName = Yunk::getRequestVar('mycompany').$fileName_b;
		
		// Clean the fileName for security reasons
		$fileName = preg_replace('/[^\w\._]+/', '', $fileName);
		
		// Make sure the fileName is unique
		if (file_exists($targetDir . DIRECTORY_SEPARATOR . $fileName)) {
			$ext = strrpos($fileName, '.');
			$fileName_a = substr($fileName, 0, $ext);
			$fileName_b = substr($fileName, $ext);
		
			$count = 1;
			while (file_exists($targetDir . DIRECTORY_SEPARATOR . $fileName_a . '_' . $count . $fileName_b))
				$count++;
		
			$fileName = $fileName_a . '_' . $count . $fileName_b;
		}
		
		// Remove old temp files
		if (is_dir($targetDir) && ($dir = opendir($targetDir))) {
			while (($file = readdir($dir)) !== false) {
				$filePath = $targetDir . DIRECTORY_SEPARATOR . $file;
		
				// Remove temp files if they are older than the max age
				if (preg_match('/\\.tmp$/', $file) && (filemtime($filePath) < time() - $maxFileAge))
					@unlink($filePath);
			}
		
			closedir($dir);
		} else {
			die('{"jsonrpc" : "2.0", "error" : {"code": 100, "message": "Failed to open temp directory."}, "id" : "id"}');
		}
		
		// Look for the content type header
		if (isset($_SERVER["HTTP_CONTENT_TYPE"]))
			$contentType = $_SERVER["HTTP_CONTENT_TYPE"];
		
		if (isset($_SERVER["CONTENT_TYPE"]))
			$contentType = $_SERVER["CONTENT_TYPE"];
		
		if (strpos($contentType, "multipart") !== false) {
			if (isset($_FILES['file']['tmp_name']) && is_uploaded_file($_FILES['file']['tmp_name'])) {
				// Open temp file
				$out = fopen($targetDir . DIRECTORY_SEPARATOR . $fileName, $chunk == 0 ? "wb" : "ab");
				if ($out) {
					// Read binary input stream and append it to temp file
					$in = fopen($_FILES['file']['tmp_name'], "rb");
		
					if ($in) {
						while ($buff = fread($in, 4096))
							fwrite($out, $buff);
					} else {
						die('{"jsonrpc" : "2.0", "error" : {"code": 101, "message": "Failed to open input stream."}, "id" : "id"}');
					}
						
					fclose($out);
					unlink($_FILES['file']['tmp_name']);
				} else {
					die('{"jsonrpc" : "2.0", "error" : {"code": 102, "message": "Failed to open output stream."}, "id" : "id"}');
				}
					
			} else {
				die('{"jsonrpc" : "2.0", "error" : {"code": 103, "message": "Failed to move uploaded file."}, "id" : "id"}');
			}
				
		} else {
			// Open temp file
			$out = fopen($targetDir . DIRECTORY_SEPARATOR . $fileName, $chunk == 0 ? "wb" : "ab");
			if ($out) {
				// Read binary input stream and append it to temp file
				$in = fopen("php://input", "rb");
		
				if ($in) {
					while ($buff = fread($in, 4096))
						fwrite($out, $buff);
				} else {
					die('{"jsonrpc" : "2.0", "error" : {"code": 101, "message": "Failed to open input stream."}, "id" : "id"}');
				}
		
				fclose($out);
			} else {
				die('{"jsonrpc" : "2.0", "error" : {"code": 102, "message": "Failed to open output stream."}, "id" : "id"}');
			}
				
		}
		
		//Moves the file from $targetDir to $finalDir after receiving the final chunk
		if($chunk == ($chunks-1) || $chunks == 0){
			
			$handle = new Upload($targetDir . DIRECTORY_SEPARATOR . $fileName);
			$handle->file_add_pre_enc = false;
			$handle->image_convert = 'jpg';
			$handle->image_x = 166;
			$handle->image_y = 144;
			$handle->image_resize = true;
			$handle->image_ratio_fill = true;
			$handle->file_is_image = true;
			$handle->image_src_type = strtolower(end(explode('.',$fileName)));
		    if ($handle->uploaded) {
		        // now, we start the upload 'process'. That is, to copy the uploaded file
		        // from its temporary location to the wanted location
		        // It could be something like $handle->Process('/home/www/my_uploads/');
		        $handle->Process(THEFULLPATH."html/thumbnails/");
		
		        // we check if everything went OK
		        if ($handle->processed) {
		         	$this->company->setInfo('CompanyLogo',Yunk::getRequestVar('mycompany').'.jpg',Yunk::getRequestVar('mycompany'));
		        } else {
		            // one error occured
		            $error = $handle->error;
					$handle->Clean();
		            die('{"jsonrpc" : "2.0", "error" : {"code": 106, "message": "'.$error.'."}, "id" : "id"}');
		        }
		        // we delete the temporary files
		        $handle->Clean();
		    } else {
		     	$error = $handle->error;
				$handle->Clean();
		     	die('{"jsonrpc" : "2.0", "error" : {"code": 106, "message": "'.$error.'."}, "id" : "id"}');
		    }
		}
		
		// Return JSON-RPC response
		die('{"jsonrpc" : "2.0", "result" : null, "id" : "id", "company" : "'.Yunk::getRequestVar('mycompany').'"}');
	}
	
}

?>