<?php
	
/**
* Handles XHR uploads
* Used by FileUpload below -- don't call this class directly.
*/
final class FileUploadXHR {
  public $uploadName;
  final public function Save($savePath) {
    if (false !== file_put_contents($savePath, fopen('php://input', 'r'))) {
      return true;
    }
    return false;
  }
  final public function getFileName() {
    return $_GET[$this->uploadName];
  }
  final public function getFileSize() {
    if (isset($_SERVER['CONTENT_LENGTH'])) {
      return (int)$_SERVER['CONTENT_LENGTH'];
    } else {
      throw new Exception('Content length not supported.');
    }
  }
}

/**
* Handles form uploads through hidden iframe
* Used by FileUpload below -- don't call this class directly.
*/
final class FileUploadPOSTForm {
  public $uploadName;
  final public function Save($savePath) {
    if (move_uploaded_file($_FILES[$this->uploadName]['tmp_name'], $savePath)) {
      return true;
    }
    return false;
  }
  final public function getFileName() {
    return $_FILES[$this->uploadName]['name'];
  }
  final public function getFileSize() {
    return $_FILES[$this->uploadName]['size'];
  }
}

/**
* Main class for handling file uploads
*/
class FileUpload {
  public $uploadDir;                    // File upload directory (include trailing slash)
  public $allowedExtensions;            // Array of permitted file extensions
  public $sizeLimit = 10485760;         // Max file upload size in bytes (default 10MB)
  public $newFileName;                  // Optionally save uploaded files with a new name by setting this
  private $fileName;                    // Filename of the uploaded file
  private $fileSize;                    // Size of uploaded file in bytes
  private $fileExtension;               // File extension of uploaded file
  private $savedFile;                   // Path to newly uploaded file (after upload completed)
  private $errorMsg;                    // Error message if handleUpload() returns false (use getErrorMsg() to retrieve)
  private $handler;

  function __construct($uploadName) {
    if (isset($_FILES[$uploadName])) {
      $this->handler = new FileUploadPOSTForm(); // Form-based upload
    } elseif (isset($_GET[$uploadName])) {
      $this->handler = new FileUploadXHR(); // XHR upload
    } else {
      $this->handler = false;
    }

    if ($this->handler) {
      $this->handler->uploadName = $uploadName;
      $this->fileName = $this->handler->getFileName();
      $this->fileSize = $this->handler->getFileSize();
      $fileInfo = pathinfo($this->fileName);
      if (array_key_exists('extension', $fileInfo)) {
        $this->fileExtension = strtolower($fileInfo['extension']);
      }
    }
  }

  public function getFileName() {
    return $this->fileName;
  }

  public function getFileSize() {
    return $this->fileSize;
  }

  public function getExtension() {
    return $this->fileExtension;
  }

  public function getErrorMsg() {
    return $this->errorMsg;
  }

  public function getSavedFile() {
    return $this->savedFile;
  }

  private function checkExtension($ext, $allowedExtensions) {
    if (!is_array($allowedExtensions)) {
      return false;
    }
    if (!in_array(strtolower($ext), array_map('strtolower', $allowedExtensions))) {
      return false;
    }
    return true;
  }

  private function setErrorMsg($msg) {
    $this->errorMsg = $msg;
  }

  private function fixDir($dir) {
    $last = substr($dir, -1);
    if ($last == '/' || $last == '\\') {
      $dir = substr($dir, 0, -1);
    }
    return $dir . DIRECTORY_SEPARATOR;
  }

  public function handleUpload($uploadDir = null, $allowedExtensions = null) {
    if ($this->handler === false) {
      $this->setErrorMsg('Incorrect upload name or no file uploaded');
      return false;
    }

    if (!empty($uploadDir)) {
      $this->uploadDir = $uploadDir;
    }
    if (is_array($allowedExtensions)) {
      $this->allowedExtensions = $allowedExtensions;
    }

    $this->uploadDir = $this->fixDir($this->uploadDir);

    if (!empty($this->newFileName)) {
      $this->fileName = $this->newFileName;
      $this->savedFile = $this->uploadDir.$this->newFileName;
    }	else {
      $this->savedFile = $this->uploadDir.$this->fileName;
    }

    if ($this->fileSize == 0) {
      $this->setErrorMsg('File is empty');
      return false;
    }
    if (!is_writable($this->uploadDir)) {
      $this->setErrorMsg('Upload directory '.$this->uploadDir.' is not writable');
      return false;
    }
    if ($this->fileSize > $this->sizeLimit) {
      $this->setErrorMsg('File size exceeds limit');
      return false;
    }
    if (!empty($this->allowedExtensions)) {
      if (!$this->checkExtension($this->fileExtension, $this->allowedExtensions)) {
        $this->setErrorMsg('Invalid file type');
        return false;
      }
    }
    if (!$this->handler->Save($this->savedFile)) {
      $this->setErrorMsg('File could not be saved');
      return false;
    }

    return true;
  }

}



class ArticleAPIController extends YunkAPIController
{
	
	protected $searchArticle;
	protected $feedListing;
	protected $searchListing;
	protected $feed;
	protected $user;
	
	public function add() {
		
		// get data
		if (Yunk::getRequestVar('ArticleTitle') != NOTSET) {
			
			$title = Yunk::getRequestVar('ArticleTitle');
		
		} else {
			
			$this->printException('No ArticleTitle Passed',501);
			
		}
		
		if (Yunk::getRequestVar('UserID') != NOTSET) {
			
			$authorID = Yunk::getRequestVar('UserID');
			
		} else {
			
			$authorID = 0;	
			
		}

		if (Yunk::getRequestVar('Tags') != NOTSET) {
			
			$tags = Yunk::getRequestVar('Tags');
			
		} else {
			
			$tags = '';
			
		}

		if (Yunk::getRequestVar('ArticleText') != NOTSET) {
			
			$body = Yunk::getRequestVar('ArticleText');
			
		} else {
			
			$this->printException('No ArticleText Passed',502);
			
		}
		
		if (Yunk::getRequestVar('Published') != NOTSET) {
			
			$isPublished = Yunk::getRequestVar('Published');
			
		} else {
			
			$isPublished = false;
			
		}
		
		// create actual article
		$articleID = $this->searchArticle->add(0,$authorID,$title,$body);
		
		if (!$articleID) {
			
			$this->printException('Error adding article',503);
		
		}
		
		if (Yunk::getRequestVar('FeedImage') != NOTSET) {
			$this->searchArticle->setInfo('FeedImage',Yunk::getRequestVar('FeedImage'),$articleID);
		} 
		
		$this->searchArticle->setInfo('Tags',$tags,$articleID);
		
		if (Yunk::getRequestVar('MetaDesc') != NOTSET) {
			$this->searchArticle->setInfo('MetaDesc',Yunk::getRequestVar('MetaDesc'),$articleID);
		} 
		
		if ($isPublished) {
			$this->searchArticle->setInfo('IsRejected',0,$articleID);
		} else {
			$this->searchArticle->setInfo('IsRejected',1,$articleID);
		}
		
		$this->response['SearchArticleID'] = $articleID;
		
		$this->printResponse();

		return;
		
	}
	
	public function edit() {
		
		// get data
		if (Yunk::getRequestVar('SearchArticleID') != NOTSET) {
			
			$id = Yunk::getRequestVar('SearchArticleID');
		
		} else {
			
			$this->printException('No SearchArticleID Passed',506);
			
		}
		
		if (Yunk::getRequestVar('ArticleTitle') != NOTSET) {
			
			$this->searchArticle->setInfo('ArticleTitle',Yunk::getRequestVar('ArticleTitle'),$id);
		
		}
		
		if (Yunk::getRequestVar('ArticleText') != NOTSET) {
			
			$this->searchArticle->setInfo('ArticleText',Yunk::getRequestVar('ArticleText'),$id);
		
		}
		
		if (Yunk::getRequestVar('UserID') != NOTSET) {
			
			$this->searchArticle->setInfo('UserID',Yunk::getRequestVar('UserID'),$id);
			
		}
		
		if (Yunk::getRequestVar('Tags') != NOTSET) {
			
			$this->searchArticle->setInfo('Tags',Yunk::getRequestVar('Tags'),$id);
			
		}
		
		if (Yunk::getRequestVar('FeedImage') != NOTSET) {
			
			$this->searchArticle->setInfo('FeedImage',Yunk::getRequestVar('FeedImage'),$id);
			
		}
		
		if (Yunk::getRequestVar('MetaDesc') != NOTSET) {
			
			$this->searchArticle->setInfo('MetaDesc',Yunk::getRequestVar('MetaDesc'),$id);
			
		}
		
		if (Yunk::getRequestVar('Published') != NOTSET) {
			
			$isPublished = Yunk::getRequestVar('Published');
			
			if ($isPublished) {
				$this->searchArticle->setInfo('IsRejected',0,$articleID);
			} else {
				$this->searchArticle->setInfo('IsRejected',1,$articleID);
			}
			
		} 
		
		$this->printResponse();

		return;
		
		
	}
	
	public function get() {
		
		// get data
		if (Yunk::getRequestVar('SearchArticleID') != NOTSET) {
			
			$id = Yunk::getRequestVar('SearchArticleID');
		
		} else {
			
			$this->printException('No id Passed',506);
			
		}
		
		$this->response['Details'] = $this->searchArticle->getInfoAll($id);
		
		$this->printResponse();

		return;
		
	}
	
	public function addtofeed() {
		
		$this->feed->addFeed(Yunk::getRequestVar('FeedID'),Yunk::getRequestVar('SearchArticleID'),0,0,0,'ARTICLE');
	
		$this->printResponse();
		
		return;
		
	}
	
	public function getfeedlist() {
		
		$this->response['FeedList'] = $this->feed->getFeedList('');
	
		$this->printResponse();
		
		return;
		
	}
	
	public function remove() {
		
		$this->printException('Not implemented yet',599);
		
		return;
		
	}
	
	public function getcount() {
		
		$articleList = $this->searchArticle->searchAdminArticles('');
		
		$this->response['ArticleCount'] = count($articleList);
		
		$this->printResponse();

		return;
		
	}
	
	public function getlist() {
		
		$articleList = $this->searchArticle->searchAdminArticles('');
		
		$this->response['ArticleList'] = $articleList;
		
		$this->printResponse();

		return;
		
	}
	
	public function authorlist() {
		
		$authorList = TblusersQuery::create()
			->filterByAuthorURL(null, Criteria::NOT_EQUAL)
			->filterByImageURL(null, Criteria::NOT_EQUAL)
			->filterByAuthorURL('', Criteria::NOT_EQUAL)
			->filterByImageURL('', Criteria::NOT_EQUAL)
			->filterByUserStatus('Active')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$this->response['AuthorList'] = $authorList;
		
		$this->printResponse();

		return;
		
	}
	
	public function uploadImage() {
		
		// upload image
		$upload_dir = '/srv/www/masternet/html/img/search/articles/';
		$valid_extensions = array('gif', 'png', 'jpeg', 'jpg');
		
		$Upload = new FileUpload('uploadfile');
		$ext = $Upload->getExtension(); // Get the extension of the uploaded file
		//$Upload->newFileName = $_REQUEST['customname'].'.'.$ext;
		$result = $Upload->handleUpload($upload_dir, $valid_extensions);
		
		// return URL
		if (!$result) {
			$this->printException($Upload->getErrorMsg(),589);
		} else {
		    $this->response['ImageURL'] = json_encode(array('success' => true, 'file' => $Upload->getFileName()));
		}
		
		$this->printResponse();

		return;
		
	}

	public function doAPI() {
		
		// get model
		$this->searchArticle = Yunk::getModel('SearchArticleData');
		$this->feedListing = Yunk::getModel('FeedListingData');
		$this->searchListing = Yunk::getModel('SearchListingData');
		$this->feed = Yunk::getModel('FeedData');
		$this->user = Yunk::getModel('UserData');
		$myDate = Yunk::getObject('Date');
		
		// Response defaults
		$this->response = array(
			'Result' => 'Success',
			'ResultLong' => 'Success',
			'StatusCode' => '200'
		);
		
		/*****************************************
		******Preliminary Validation**************
		*****************************************/
		
		// what are we doing here?
		
		switch (Yunk::getRequestVar('Action')) {
			case 'add':
				$this->add();
			break;
			case 'edit':
				$this->edit();
			break;
			case 'get':
				$this->get();
			break;
			case 'addtofeed':
				$this->addtofeed();
			break;
			case 'getfeedlist':
				$this->getfeedlist();
			break;
			case 'remove':
				$this->remove();
			break;
			case 'count':
				$this->getcount();
			break;
			case 'getlist':
				$this->getlist();
			break;
			case 'authors':
				$this->authors();
			break;
			case 'uploadimage':
				$this->uploadImage();
			break;
			default:
				$this->printException('Invalid action',504);
			break;
		}
		
		$this->printException('Nothing done',505);
		
	}
	
	protected function printException($e, $code=500) {
		
		$this->prepareException($e, $code);
		$this->printResponse();
		
	}
	
	protected function prepareException($e, $code=500) {
		
		$this->response['Result'] = 'Error';
		$this->response['ResultLong'] = $e;
		$this->response['StatusCode'] = $code;
		
	}
	
	protected function printResponse() {
		
		header('Content-Type: application/json');
		
		$resp = json_encode($this->response);
		
		if ($resp) {
			echo $resp;
			die();
		}
		
		array_walk_recursive($this->response, function (&$val, $key) {
			if (is_string($val)) {
				$v = utf8_encode($val);
				if ($v != $val) {
					error_log('utf8 conversion: ' . $key . ': ' . $val);
				}
				$val = $v;
				//$val = YunkData::fixWysiText($val);
				//$val = htmlentities($val, ENT_COMPAT | ENT_HTML5 | ENT_IGNORE);
				//$val = htmlspecialchars($val, ENT_COMPAT | ENT_HTML401 | ENT_SUBSTITUTE);
			}
		});
		
		echo json_encode($this->response);
		
		die();
		
	}
	
}

?>