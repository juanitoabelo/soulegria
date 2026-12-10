<?php



/**
 * This class defines the structure of the 'tblClientInvoices' table.
 *
 *
 *
 * This map class is used by Propel to do runtime db structure discovery.
 * For example, the createSelectSql() method checks the type of a given column used in an
 * ORDER BY clause to know whether it needs to apply SQL to make the ORDER BY case-insensitive
 * (i.e. if it's a text column type).
 *
 * @package    propel.generator.zyndio.map
 */
class TblclientinvoicesTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblclientinvoicesTableMap';

	/**
	 * Initialize the table attributes, columns and validators
	 * Relations are not initialized by this method since they are lazy loaded
	 *
	 * @return     void
	 * @throws     PropelException
	 */
	public function initialize()
	{
	  // attributes
		$this->setName('tblClientInvoices');
		$this->setPhpName('Tblclientinvoices');
		$this->setClassname('Tblclientinvoices');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CLIENTINVOICEID', 'ClientInvoiceID', 'INTEGER', true, null, null);
		$this->addColumn('CLIENTID', 'ClientID', 'INTEGER', false, null, null);
		$this->addColumn('CAMPAIGNID', 'CampaignID', 'INTEGER', false, null, null);
		$this->addColumn('INVOICEAMOUNT', 'InvoiceAmount', 'DECIMAL', false, 10, null);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('CHARGEDATE', 'ChargeDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('ISATTEMPT', 'IsAttempt', 'TINYINT', false, null, 0);
		$this->addColumn('ISAPPROVED', 'IsApproved', 'TINYINT', false, null, 0);
		$this->addColumn('ISDECLINED', 'IsDeclined', 'TINYINT', false, null, 0);
		$this->addColumn('ISERROR', 'IsError', 'TINYINT', false, null, 0);
		$this->addColumn('RESPONSEMESSAGE', 'ResponseMessage', 'VARCHAR', false, 255, null);
		$this->addColumn('TRANSACTIONID', 'TransactionID', 'VARCHAR', false, 255, null);
		$this->addColumn('ENTIRERESPONSE', 'EntireResponse', 'LONGVARCHAR', false, null, null);
		$this->addColumn('ISREFUND', 'IsRefund', 'TINYINT', false, null, 0);
		$this->addColumn('REFUNDAMOUNT', 'RefundAmount', 'DECIMAL', false, 10, 0);
		$this->addColumn('REFUNDDATE', 'RefundDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('REFUNDBY', 'RefundBy', 'INTEGER', false, null, 0);
		$this->addColumn('REFUNDTRANSACTIONID', 'RefundTransactionID', 'VARCHAR', false, 255, null);
		$this->addColumn('REFUNDRESPONSE', 'RefundResponse', 'LONGVARCHAR', false, null, null);
		$this->addColumn('ISCHARGEBACK', 'IsChargeback', 'TINYINT', false, null, 0);
		$this->addColumn('CHARGEBACKDATE', 'ChargebackDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('CHARGEBACKBY', 'ChargebackBy', 'INTEGER', false, null, 0);
		$this->addColumn('CHARGEBACKCASENUM', 'ChargebackCaseNum', 'VARCHAR', false, 255, null);
		$this->addColumn('ISRETRY', 'IsRetry', 'TINYINT', false, null, 0);
		$this->addColumn('RETRYNUM', 'RetryNum', 'TINYINT', false, null, 0);
		$this->addColumn('MERCHANTID', 'MerchantID', 'INTEGER', false, null, null);
		$this->addColumn('PUBLISHERID', 'PublisherID', 'INTEGER', false, null, 0);
		$this->addColumn('SUBID', 'SubID', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('PRODUCTID', 'ProductID', 'INTEGER', false, null, null);
		$this->addColumn('RATINGID', 'RatingID', 'INTEGER', false, null, null);
		$this->addColumn('CHARGENUM', 'ChargeNum', 'INTEGER', false, null, 1);
		$this->addColumn('MERCHANTPAYQUEUE', 'MerchantPayQueue', 'TINYINT', false, null, 0);
		$this->addColumn('MERCHANTPAYMENTID', 'MerchantPaymentID', 'INTEGER', false, null, 0);
		$this->addColumn('ISSHIPPED', 'IsShipped', 'TINYINT', false, null, 0);
		$this->addColumn('TRACKINGNUM', 'TrackingNum', 'VARCHAR', false, 255, null);
		$this->addColumn('TRACKINGCARRIER', 'TrackingCarrier', 'VARCHAR', false, 255, null);
		$this->addColumn('CRMINVOICEID', 'CRMInvoiceID', 'INTEGER', false, null, 0);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblclientinvoicesTableMap
