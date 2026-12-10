<?php

class MerchantHealthReportAjaxController extends YunkAjaxController 
{

	protected $invoice;
	protected $merchant;

	public function __construct() {
	
		// get model
		$this->invoice = Yunk::getModel('ClientInvoiceReport');
		$this->merchant = Yunk::getModel('MerchantData');
		
	}
	
	public function report() {
	
		switch (Yunk::getPostVar('SearchBy')) {
			case 'MerchantOwner': // by merchant owner
				$merchantList = $this->merchant->getMerchantListByOwner(Yunk::getPostVar('OwnerID'));
			break;
			case 'MerchantAccount': // by merchant account
				$merchantList = array();
				$merchantList[0] = $this->merchant->getInfoAll(Yunk::getPostVar('MerchantID'));
			break;
			default: // all merchant accounts
				$merchantList = $this->merchant->getMerchantList();
			break;
		}
		
		// initiate running totals
		$totalApprovedAmount = 0;
		$totalApprovedCount = 0;
		$totalChargebackAmount = 0;
		$totalChargebackCount = 0;
		$totalRefundAmount = 0;
		$totalRefundCount = 0;
		
		foreach ($merchantList as $myKey => $myMerchant) {
			// get merchant stats
			$merchantApprovedAmount = $this->invoice->getMerchantInvoiceApprovedAmount($myMerchant['MerchantID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate')); 
			$merchantApprovedCount = $this->invoice->getMerchantInvoiceApprovedCount($myMerchant['MerchantID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate')); 
			$merchantChargebackAmount = $this->invoice->getMerchantInvoiceChargeBackAmount($myMerchant['MerchantID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate')); 
			$merchantChargebackCount = $this->invoice->getMerchantInvoiceChargeBackCount($myMerchant['MerchantID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate')); 
			$merchantRefundAmount = $this->invoice->getMerchantInvoiceRefundAmount($myMerchant['MerchantID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate')); 
			$merchantRefundCount = $this->invoice->getMerchantInvoiceRefundCount($myMerchant['MerchantID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate')); 
			
			// save to merchant list
			$merchantList[$myKey]['Health']['ApprovedAmount'] = $merchantApprovedAmount;
			$merchantList[$myKey]['Health']['ApprovedCount'] = $merchantApprovedCount;
			$merchantList[$myKey]['Health']['ChargebackAmount'] = $merchantChargebackAmount;
			$merchantList[$myKey]['Health']['ChargebackCount'] = $merchantChargebackCount;
			$merchantList[$myKey]['Health']['ChargebackPercent'] = ($merchantChargebackCount / $merchantApprovedCount) * 100;
			$merchantList[$myKey]['Health']['RefundAmount'] = $merchantRefundAmount;
			$merchantList[$myKey]['Health']['RefundCount'] = $merchantRefundCount;
			$merchantList[$myKey]['Health']['RefundPercent'] = ($merchantRefundCount / $merchantApprovedCount) * 100;
			
			// add to running totals
			$totalApprovedAmount += $merchantList[$myKey]['Health']['ApprovedAmount'];
			$totalApprovedCount += $merchantList[$myKey]['Health']['ApprovedCount'];
			$totalChargebackAmount += $merchantList[$myKey]['Health']['ChargebackAmount'];
			$totalChargebackCount += $merchantList[$myKey]['Health']['ChargebackCount'];
			$totalRefundAmount += $merchantList[$myKey]['Health']['RefundAmount'];
			$totalRefundCount += $merchantList[$myKey]['Health']['RefundCount'];
		}
		
		// calculate total percentages
		$totalChargebackPercent = ($totalChargebackCount / $totalApprovedCount) * 100;
		$totalRefundPercent = ($totalRefundCount / $totalApprovedCount) * 100;
		
		// assign template variables
		$this->arguments['merchantList'] = $merchantList;
		$this->arguments['totalApprovedAmount'] = $totalApprovedAmount;
		$this->arguments['totalApprovedCount'] = $totalApprovedCount;
		$this->arguments['totalChargebackAmount'] = $totalChargebackAmount;
		$this->arguments['totalChargebackCount'] = $totalChargebackCount;
		$this->arguments['totalChargebackPercent'] = $totalChargebackPercent;
		$this->arguments['totalRefundAmount'] = $totalRefundAmount;
		$this->arguments['totalRefundCount'] = $totalRefundCount;
		$this->arguments['totalRefundPercent'] = $totalRefundPercent;
		
		// set the template
		$this->template = "/core/back/viewmerchanthealthreport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
}

?>