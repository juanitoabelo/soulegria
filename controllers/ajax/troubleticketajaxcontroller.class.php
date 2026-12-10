<?php

class TroubleTicketAjaxController extends YunkAjaxController 
{

	protected $troubleTicket;

	public function __construct() {
	
		// get model
		$this->troubleTicket = Yunk::getModel('TroubleTicketData');
		
	}

	public function add() {
	
		// add the trouble ticket
		$troubleTicketID = $this->troubleTicket->addTroubleTicket(Yunk::getPostVar('UserID'),Yunk::getPostVar('CompanyID'),Yunk::getPostVar('TicketMessage'));
		
		// do the search
		$troubleTicketList = $this->troubleTicket->getTroubleTickets(Yunk::getPostVar('UserID'));

		// assign search results to template variables
		$this->arguments['troubleTicketList'] = $troubleTicketList;

		// set the template
		$this->template = "/core/back/viewtroubleticketlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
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
		echo $this->troubleTicket->setInfoArray($updateArray,Yunk::getPostVar('TroubleTicketID'));
		
	}
		
	public function search() {
		
		// do the search
		$troubleTicketList = $this->troubleTicket->getTroubleTickets(Yunk::getPostVar('UserID'));

		// assign search results to template variables
		$this->arguments['troubleTicketList'] = $troubleTicketList;

		// set the template
		$this->template = "/core/back/viewtroubleticketlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchrespond() {
		
		// do the search
		$troubleTicketList = $this->troubleTicket->getTroubleTicketsByCo(Yunk::getSessionUserVar('CompanyID'));

		// assign search results to template variables
		$this->arguments['troubleTicketList'] = $troubleTicketList;

		// set the template
		$this->template = "/core/back/viewtroubleticketlistrespond.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function replyticket() {
	
		$this->troubleTicket->replyTicket(Yunk::getPostVar('TroubleTicketID'),Yunk::getPostVar('ReplyText'),Yunk::getSessionUserVar('UserID'));
		
		$this->searchrespond();
	
	}
	
}

?>