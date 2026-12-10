<?php

class ClientPaymentData extends YunkData
{	
	/* Override Constructer. Initialize all objects */
	public function __construct() {
		if (!isset($_SESSION)) {
		    session_start();
		}
		$this->createLogin();
		$this->createDate();
		$this->createMail();  
		$this->createCache();
	}
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a client payment record */
	public function getInfo($fieldName,$rowID) {
		$row = Tblcd1Query::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		
		if ($row) {
			if (array_key_exists($fieldName,$row)) {
				$tempData = $row[$fieldName];
			} else {
				$tempData = "";
			}
		} else {
			$tempData = "";
		}
		return $tempData;
	}
	
	/* Get a piece of data from a client payment record */
	public function getInfoAll($rowID) {
		$row = Tblcd1Query::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a client payment record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		Tblcd1Query::create()
		  ->filterByCD1ID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a client payment record */
	public function setInfoArray($data,$rowID) {
		Tblcd1Query::create()
		  ->filterByCD1ID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Client Payment Methods****************
	**********************************************************/
	
	public function doEncrypt($input,$key) {
		// filter bad input
        $input = str_replace("\n","",$input);
        $input = str_replace("\t","",$input);
        $input = str_replace("\r","",$input);
		
		// make sure key is max length possible
        $key = substr(md5($key),0,24);
		
		// init mcrypt, get iv and do encryption
		$td = mcrypt_module_open ('tripledes', '', 'ecb', '');
		$iv = mcrypt_create_iv (mcrypt_enc_get_iv_size ($td), MCRYPT_RAND);
		mcrypt_generic_init ($td, $key, $iv);
		$encrypted_data = mcrypt_generic ($td, $input);
		mcrypt_generic_deinit ($td);
		mcrypt_module_close ($td);
		return trim(chop(base64_encode($encrypted_data)));
	}
	
	public function doDecrypt($input,$key) {
		// filter bad input
		$input = str_replace("\n","",$input);
		$input = str_replace("\t","",$input);
		$input = str_replace("\r","",$input);
		$input = base64_decode($input);
		
		// make sure key is max length possible
		$key = substr(md5($key),0,24);
		
		// init mcrypt, get iv and do decryption
		$td = mcrypt_module_open ('tripledes', '', 'ecb', '');
		$iv = mcrypt_create_iv (mcrypt_enc_get_iv_size ($td), MCRYPT_RAND);
		mcrypt_generic_init ($td, $key, $iv);
		$decrypted_data = mdecrypt_generic ($td, $input);
		mcrypt_generic_deinit ($td);
		mcrypt_module_close ($td);
		return trim(chop($decrypted_data));
    }
	
	private function getKey($keyID) {
		// for now we will use a static key
		// this will end up being the default
		// so if the keyid is set to 0, it will
		// return this, otherwise we will be getting
		// our key from a key server and the id
		// will be saved in the database
		return 'n3wcRm34k3y4c@Rd';
	}
	
	private function newKeyID() {
		// for now return 0, this will get
		// the key id from the key server in 
		// the future
		return 0;	
	}
	
	/* Get Client Payment Record for 
	   right now we are planning on
	   one record per client */
	public function getClientPaymentRecord($clientID) {
		// run the query
		$row = Tblcd1Query::create()
			->filterByClientID($clientID)
			->setFormatter('PropelArrayFormatter')
			->findOne();
			
		if (!$row) {
			return $row;	
		}
			
		// now we get the card number from Tblcd2
		$payRow = Tblcd2Query::create()
			->filterByCD1ID($row['CD1ID'])
			->setFormatter('PropelArrayFormatter')
			->findOne();
		
		// get the key from the id saved in the table
		$key = $this->getKey($payRow['CryptDataID']);
		
		// get the encrypted card number
		$cryptCard = stream_get_contents($payRow['CD2Data']);
		
		// decrypt the card number 
		if ($payRow['CryptDataID'] != 9999) {
			$row['CardNum'] = $this->doDecrypt($cryptCard,$key);	
		} else {
			$row['CardNum'] = $cryptCard;
		}
		
		$row['MaskedCard'] = substr($row['CardNum'],0,4).'********'.substr($row['CardNum'],-4);
		
		// save the cd2id
		$row['CD2ID'] = $payRow['CD2ID'];
		
		return $row;
	}
	
	/* add client payment record */
	public function addClientPaymentRecord($clientID,$fullName,$firstName,$lastName,$address,$city,$state,$zip,$country,$cardType,$expMonth,$expYear,$cardNum) {
		// does a payment record already exist, if so we are going to replace it
		$existingRecord = $this->getClientPaymentRecord($clientID);
		
		// encrypt card number and get key id
		$keyID = $this->newKeyID();
		$key = $this->getKey($keyID);
		$safeCard = $this->doEncrypt($cardNum,$key);
		
		// test decryption, if it doesn't work then for right now 
		// we will store it unencrypted ... this is only temporary 
		// to allow us to fix any problems in our encryption
		// methods without turning down business
		// in reality this should never happen though
		$testCard = $this->doDecrypt($safeCard,$key);
		if ($testCard !== $cardNum) {
			// 9999 will be a temporary reserve key ... by the time
			// our key server reaches this number we will no longer 
			// be using it, as we will be comfortable that our
			// encryption algorithm is stable ... this will enable 
			// constant monitoring of the database for encryption 
			// problems as well any misses will be immediately addressed, 
			// in order to protect our clients
			$keyID = 9999;
			// store card in plain text temporarily, will be immediately
			// addressed and encrypted by hand
			$safeCard = $cardNum;
		}
		
		if (!$existingRecord) { // add a new record
			// create cd1 record
			$Tblcd1 = new Tblcd1();
				$Tblcd1->setClientID($clientID);
				$Tblcd1->setBillFullName(map_entities($fullName));
				$Tblcd1->setBillFirstName(map_entities($firstName));
				$Tblcd1->setBillLastName(map_entities($lastName));
				$Tblcd1->setBillAddress1(map_entities($address));
				$Tblcd1->setBillCity(map_entities($city));
				$Tblcd1->setBillState(map_entities($state));
				$Tblcd1->setBillZip(map_entities($zip));
				$Tblcd1->setBillCountry(map_entities($country));
				$Tblcd1->setBillCardType(map_entities($cardType));
				$Tblcd1->setBillExpMonth($expMonth);
				$Tblcd1->setBillExpYear($expYear);
				$Tblcd1->save();
				
			// get the new cd1id
			$CD1ID = $Tblcd1->getCD1ID();
			
			// create cd2 record
			$Tblcd2 = new Tblcd2();
				$Tblcd2->setCD1ID($CD1ID);
				$Tblcd2->setCD2Data($safeCard);
				$Tblcd2->setCryptDataID($keyID);
				$Tblcd2->save();
		} else { // edit existing record
			// edit cd1 record
			$data1['ClientID'] = $clientID;
			$data1['BillFullName'] = $fullName;
			$data1['BillFirstName'] = $firstName;
			$data1['BillLastName'] = $lastName;
			$data1['BillAddress1'] = $address;
			$data1['BillCity'] = $city;
			$data1['BillState'] = $state;
			$data1['BillZip'] = $zip;
			$data1['BillCountry'] = $country;
			$data1['BillCardType'] = $cardType;
			$data1['BillExpMonth'] = $expMonth;
			$data1['BillExpYear'] = $expYear;
		
			Tblcd1Query::create()
			  ->filterByCD1ID($existingRecord['CD1ID'])
			  ->update(array_map('map_entities',$data1));
			  
			// edit cd2 record
			$data2['CD1ID'] = $existingRecord['CD1ID'];
			$data2['CD2Data'] = $safeCard;
			$data2['CryptDataID'] = $keyID;
			
			Tblcd2Query::create()
			  ->filterByCD2ID($existingRecord['CD2ID'])
			  ->update(array_map('map_entities',$data2));
		}

		// return 1 to indicate success	
		return 1;
	}

	/********************************************************
	*************** End Client Payment Methods **************
	*********************************************************/
	
}
?>