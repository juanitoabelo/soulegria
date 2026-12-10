<?php

class TroubleTicketData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a Trouble Ticket */
	public function getInfo($fieldName,$rowID) {
		$row = TbltroubleticketsQuery::create()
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
	
	/* Get a piece of data from a Trouble Ticket */
	public function getInfoAll($rowID) {
		$row = TbltroubleticketsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a Trouble Ticket */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbltroubleticketsQuery::create()
		  ->filterByTroubleTicketID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a Trouble Ticket */
	public function setInfoArray($data,$rowID) {
		TbltroubleticketsQuery::create()
		  ->filterByTroubleTicketID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Trouble Ticket Methods*******************
	**********************************************************/
	
	/* Add Trouble Ticket */
	public function addTroubleTicket($userID,$companyID,$ticketMessage) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$Tbltroubletickets = new Tbltroubletickets();
			$Tbltroubletickets->setUserID($userID);
			$Tbltroubletickets->setTicketMessage(map_entities($ticketMessage));
			$Tbltroubletickets->setTicketDate($mysqlNow);
			$Tbltroubletickets->setCompanyID($companyID);
			$Tbltroubletickets->setTicketStatus('Active');
			$Tbltroubletickets->save();
		
		return 1;
	}
	
	/* Get Trouble Tickets */
	public function getTroubleTickets($userID) {
		$TroubleTickets = TbltroubleticketsQuery::create()
  				->filterByUserID($userID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $TroubleTickets;
	}
	
	/* Get Trouble Tickets */
	public function getTroubleTicketsByCo($companyID) {
		$TroubleTickets = TbltroubleticketsQuery::create()
  				->filterByCompanyID($companyID)
  				->filterByTicketStatus('Active')
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $TroubleTickets;
	}
	
	public function replyTicket($ticketID,$replyText,$replyBy) {
		$replyArray = array(
			'TicketReply' => $replyText,
			'ReplyBy' => $replyBy,
			'TicketStatus' => 'Replied'
		);
		
		$this->setInfoArray($replyArray,$ticketID);
		
		return 1;
	}
	
	/********************************************************
	*************** End Trouble Ticket Methods *****************
	*********************************************************/
	
}
?>