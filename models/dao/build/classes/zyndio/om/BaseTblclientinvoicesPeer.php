<?php


/**
 * Base static class for performing query and update operations on the 'tblClientInvoices' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientinvoicesPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblClientInvoices';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblclientinvoices';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblclientinvoices';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblclientinvoicesTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 38;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the CLIENTINVOICEID field */
	const CLIENTINVOICEID = 'tblClientInvoices.CLIENTINVOICEID';

	/** the column name for the CLIENTID field */
	const CLIENTID = 'tblClientInvoices.CLIENTID';

	/** the column name for the CAMPAIGNID field */
	const CAMPAIGNID = 'tblClientInvoices.CAMPAIGNID';

	/** the column name for the INVOICEAMOUNT field */
	const INVOICEAMOUNT = 'tblClientInvoices.INVOICEAMOUNT';

	/** the column name for the CREATEDDATE field */
	const CREATEDDATE = 'tblClientInvoices.CREATEDDATE';

	/** the column name for the CHARGEDATE field */
	const CHARGEDATE = 'tblClientInvoices.CHARGEDATE';

	/** the column name for the ISATTEMPT field */
	const ISATTEMPT = 'tblClientInvoices.ISATTEMPT';

	/** the column name for the ISAPPROVED field */
	const ISAPPROVED = 'tblClientInvoices.ISAPPROVED';

	/** the column name for the ISDECLINED field */
	const ISDECLINED = 'tblClientInvoices.ISDECLINED';

	/** the column name for the ISERROR field */
	const ISERROR = 'tblClientInvoices.ISERROR';

	/** the column name for the RESPONSEMESSAGE field */
	const RESPONSEMESSAGE = 'tblClientInvoices.RESPONSEMESSAGE';

	/** the column name for the TRANSACTIONID field */
	const TRANSACTIONID = 'tblClientInvoices.TRANSACTIONID';

	/** the column name for the ENTIRERESPONSE field */
	const ENTIRERESPONSE = 'tblClientInvoices.ENTIRERESPONSE';

	/** the column name for the ISREFUND field */
	const ISREFUND = 'tblClientInvoices.ISREFUND';

	/** the column name for the REFUNDAMOUNT field */
	const REFUNDAMOUNT = 'tblClientInvoices.REFUNDAMOUNT';

	/** the column name for the REFUNDDATE field */
	const REFUNDDATE = 'tblClientInvoices.REFUNDDATE';

	/** the column name for the REFUNDBY field */
	const REFUNDBY = 'tblClientInvoices.REFUNDBY';

	/** the column name for the REFUNDTRANSACTIONID field */
	const REFUNDTRANSACTIONID = 'tblClientInvoices.REFUNDTRANSACTIONID';

	/** the column name for the REFUNDRESPONSE field */
	const REFUNDRESPONSE = 'tblClientInvoices.REFUNDRESPONSE';

	/** the column name for the ISCHARGEBACK field */
	const ISCHARGEBACK = 'tblClientInvoices.ISCHARGEBACK';

	/** the column name for the CHARGEBACKDATE field */
	const CHARGEBACKDATE = 'tblClientInvoices.CHARGEBACKDATE';

	/** the column name for the CHARGEBACKBY field */
	const CHARGEBACKBY = 'tblClientInvoices.CHARGEBACKBY';

	/** the column name for the CHARGEBACKCASENUM field */
	const CHARGEBACKCASENUM = 'tblClientInvoices.CHARGEBACKCASENUM';

	/** the column name for the ISRETRY field */
	const ISRETRY = 'tblClientInvoices.ISRETRY';

	/** the column name for the RETRYNUM field */
	const RETRYNUM = 'tblClientInvoices.RETRYNUM';

	/** the column name for the MERCHANTID field */
	const MERCHANTID = 'tblClientInvoices.MERCHANTID';

	/** the column name for the PUBLISHERID field */
	const PUBLISHERID = 'tblClientInvoices.PUBLISHERID';

	/** the column name for the SUBID field */
	const SUBID = 'tblClientInvoices.SUBID';

	/** the column name for the COMPANYID field */
	const COMPANYID = 'tblClientInvoices.COMPANYID';

	/** the column name for the PRODUCTID field */
	const PRODUCTID = 'tblClientInvoices.PRODUCTID';

	/** the column name for the RATINGID field */
	const RATINGID = 'tblClientInvoices.RATINGID';

	/** the column name for the CHARGENUM field */
	const CHARGENUM = 'tblClientInvoices.CHARGENUM';

	/** the column name for the MERCHANTPAYQUEUE field */
	const MERCHANTPAYQUEUE = 'tblClientInvoices.MERCHANTPAYQUEUE';

	/** the column name for the MERCHANTPAYMENTID field */
	const MERCHANTPAYMENTID = 'tblClientInvoices.MERCHANTPAYMENTID';

	/** the column name for the ISSHIPPED field */
	const ISSHIPPED = 'tblClientInvoices.ISSHIPPED';

	/** the column name for the TRACKINGNUM field */
	const TRACKINGNUM = 'tblClientInvoices.TRACKINGNUM';

	/** the column name for the TRACKINGCARRIER field */
	const TRACKINGCARRIER = 'tblClientInvoices.TRACKINGCARRIER';

	/** the column name for the CRMINVOICEID field */
	const CRMINVOICEID = 'tblClientInvoices.CRMINVOICEID';

	/**
	 * An identiy map to hold any loaded instances of Tblclientinvoices objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblclientinvoices[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('ClientInvoiceID', 'ClientID', 'CampaignID', 'InvoiceAmount', 'CreatedDate', 'ChargeDate', 'IsAttempt', 'IsApproved', 'IsDeclined', 'IsError', 'ResponseMessage', 'TransactionID', 'EntireResponse', 'IsRefund', 'RefundAmount', 'RefundDate', 'RefundBy', 'RefundTransactionID', 'RefundResponse', 'IsChargeback', 'ChargebackDate', 'ChargebackBy', 'ChargebackCaseNum', 'IsRetry', 'RetryNum', 'MerchantID', 'PublisherID', 'SubID', 'CompanyID', 'ProductID', 'RatingID', 'ChargeNum', 'MerchantPayQueue', 'MerchantPaymentID', 'IsShipped', 'TrackingNum', 'TrackingCarrier', 'CRMInvoiceID', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('clientInvoiceID', 'clientID', 'campaignID', 'invoiceAmount', 'createdDate', 'chargeDate', 'isAttempt', 'isApproved', 'isDeclined', 'isError', 'responseMessage', 'transactionID', 'entireResponse', 'isRefund', 'refundAmount', 'refundDate', 'refundBy', 'refundTransactionID', 'refundResponse', 'isChargeback', 'chargebackDate', 'chargebackBy', 'chargebackCaseNum', 'isRetry', 'retryNum', 'merchantID', 'publisherID', 'subID', 'companyID', 'productID', 'ratingID', 'chargeNum', 'merchantPayQueue', 'merchantPaymentID', 'isShipped', 'trackingNum', 'trackingCarrier', 'cRMInvoiceID', ),
		BasePeer::TYPE_COLNAME => array (self::CLIENTINVOICEID, self::CLIENTID, self::CAMPAIGNID, self::INVOICEAMOUNT, self::CREATEDDATE, self::CHARGEDATE, self::ISATTEMPT, self::ISAPPROVED, self::ISDECLINED, self::ISERROR, self::RESPONSEMESSAGE, self::TRANSACTIONID, self::ENTIRERESPONSE, self::ISREFUND, self::REFUNDAMOUNT, self::REFUNDDATE, self::REFUNDBY, self::REFUNDTRANSACTIONID, self::REFUNDRESPONSE, self::ISCHARGEBACK, self::CHARGEBACKDATE, self::CHARGEBACKBY, self::CHARGEBACKCASENUM, self::ISRETRY, self::RETRYNUM, self::MERCHANTID, self::PUBLISHERID, self::SUBID, self::COMPANYID, self::PRODUCTID, self::RATINGID, self::CHARGENUM, self::MERCHANTPAYQUEUE, self::MERCHANTPAYMENTID, self::ISSHIPPED, self::TRACKINGNUM, self::TRACKINGCARRIER, self::CRMINVOICEID, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CLIENTINVOICEID', 'CLIENTID', 'CAMPAIGNID', 'INVOICEAMOUNT', 'CREATEDDATE', 'CHARGEDATE', 'ISATTEMPT', 'ISAPPROVED', 'ISDECLINED', 'ISERROR', 'RESPONSEMESSAGE', 'TRANSACTIONID', 'ENTIRERESPONSE', 'ISREFUND', 'REFUNDAMOUNT', 'REFUNDDATE', 'REFUNDBY', 'REFUNDTRANSACTIONID', 'REFUNDRESPONSE', 'ISCHARGEBACK', 'CHARGEBACKDATE', 'CHARGEBACKBY', 'CHARGEBACKCASENUM', 'ISRETRY', 'RETRYNUM', 'MERCHANTID', 'PUBLISHERID', 'SUBID', 'COMPANYID', 'PRODUCTID', 'RATINGID', 'CHARGENUM', 'MERCHANTPAYQUEUE', 'MERCHANTPAYMENTID', 'ISSHIPPED', 'TRACKINGNUM', 'TRACKINGCARRIER', 'CRMINVOICEID', ),
		BasePeer::TYPE_FIELDNAME => array ('ClientInvoiceID', 'ClientID', 'CampaignID', 'InvoiceAmount', 'CreatedDate', 'ChargeDate', 'IsAttempt', 'IsApproved', 'IsDeclined', 'IsError', 'ResponseMessage', 'TransactionID', 'EntireResponse', 'IsRefund', 'RefundAmount', 'RefundDate', 'RefundBy', 'RefundTransactionID', 'RefundResponse', 'IsChargeback', 'ChargebackDate', 'ChargebackBy', 'ChargebackCaseNum', 'IsRetry', 'RetryNum', 'MerchantID', 'PublisherID', 'SubID', 'CompanyID', 'ProductID', 'RatingID', 'ChargeNum', 'MerchantPayQueue', 'MerchantPaymentID', 'IsShipped', 'TrackingNum', 'TrackingCarrier', 'CRMInvoiceID', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('ClientInvoiceID' => 0, 'ClientID' => 1, 'CampaignID' => 2, 'InvoiceAmount' => 3, 'CreatedDate' => 4, 'ChargeDate' => 5, 'IsAttempt' => 6, 'IsApproved' => 7, 'IsDeclined' => 8, 'IsError' => 9, 'ResponseMessage' => 10, 'TransactionID' => 11, 'EntireResponse' => 12, 'IsRefund' => 13, 'RefundAmount' => 14, 'RefundDate' => 15, 'RefundBy' => 16, 'RefundTransactionID' => 17, 'RefundResponse' => 18, 'IsChargeback' => 19, 'ChargebackDate' => 20, 'ChargebackBy' => 21, 'ChargebackCaseNum' => 22, 'IsRetry' => 23, 'RetryNum' => 24, 'MerchantID' => 25, 'PublisherID' => 26, 'SubID' => 27, 'CompanyID' => 28, 'ProductID' => 29, 'RatingID' => 30, 'ChargeNum' => 31, 'MerchantPayQueue' => 32, 'MerchantPaymentID' => 33, 'IsShipped' => 34, 'TrackingNum' => 35, 'TrackingCarrier' => 36, 'CRMInvoiceID' => 37, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('clientInvoiceID' => 0, 'clientID' => 1, 'campaignID' => 2, 'invoiceAmount' => 3, 'createdDate' => 4, 'chargeDate' => 5, 'isAttempt' => 6, 'isApproved' => 7, 'isDeclined' => 8, 'isError' => 9, 'responseMessage' => 10, 'transactionID' => 11, 'entireResponse' => 12, 'isRefund' => 13, 'refundAmount' => 14, 'refundDate' => 15, 'refundBy' => 16, 'refundTransactionID' => 17, 'refundResponse' => 18, 'isChargeback' => 19, 'chargebackDate' => 20, 'chargebackBy' => 21, 'chargebackCaseNum' => 22, 'isRetry' => 23, 'retryNum' => 24, 'merchantID' => 25, 'publisherID' => 26, 'subID' => 27, 'companyID' => 28, 'productID' => 29, 'ratingID' => 30, 'chargeNum' => 31, 'merchantPayQueue' => 32, 'merchantPaymentID' => 33, 'isShipped' => 34, 'trackingNum' => 35, 'trackingCarrier' => 36, 'cRMInvoiceID' => 37, ),
		BasePeer::TYPE_COLNAME => array (self::CLIENTINVOICEID => 0, self::CLIENTID => 1, self::CAMPAIGNID => 2, self::INVOICEAMOUNT => 3, self::CREATEDDATE => 4, self::CHARGEDATE => 5, self::ISATTEMPT => 6, self::ISAPPROVED => 7, self::ISDECLINED => 8, self::ISERROR => 9, self::RESPONSEMESSAGE => 10, self::TRANSACTIONID => 11, self::ENTIRERESPONSE => 12, self::ISREFUND => 13, self::REFUNDAMOUNT => 14, self::REFUNDDATE => 15, self::REFUNDBY => 16, self::REFUNDTRANSACTIONID => 17, self::REFUNDRESPONSE => 18, self::ISCHARGEBACK => 19, self::CHARGEBACKDATE => 20, self::CHARGEBACKBY => 21, self::CHARGEBACKCASENUM => 22, self::ISRETRY => 23, self::RETRYNUM => 24, self::MERCHANTID => 25, self::PUBLISHERID => 26, self::SUBID => 27, self::COMPANYID => 28, self::PRODUCTID => 29, self::RATINGID => 30, self::CHARGENUM => 31, self::MERCHANTPAYQUEUE => 32, self::MERCHANTPAYMENTID => 33, self::ISSHIPPED => 34, self::TRACKINGNUM => 35, self::TRACKINGCARRIER => 36, self::CRMINVOICEID => 37, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CLIENTINVOICEID' => 0, 'CLIENTID' => 1, 'CAMPAIGNID' => 2, 'INVOICEAMOUNT' => 3, 'CREATEDDATE' => 4, 'CHARGEDATE' => 5, 'ISATTEMPT' => 6, 'ISAPPROVED' => 7, 'ISDECLINED' => 8, 'ISERROR' => 9, 'RESPONSEMESSAGE' => 10, 'TRANSACTIONID' => 11, 'ENTIRERESPONSE' => 12, 'ISREFUND' => 13, 'REFUNDAMOUNT' => 14, 'REFUNDDATE' => 15, 'REFUNDBY' => 16, 'REFUNDTRANSACTIONID' => 17, 'REFUNDRESPONSE' => 18, 'ISCHARGEBACK' => 19, 'CHARGEBACKDATE' => 20, 'CHARGEBACKBY' => 21, 'CHARGEBACKCASENUM' => 22, 'ISRETRY' => 23, 'RETRYNUM' => 24, 'MERCHANTID' => 25, 'PUBLISHERID' => 26, 'SUBID' => 27, 'COMPANYID' => 28, 'PRODUCTID' => 29, 'RATINGID' => 30, 'CHARGENUM' => 31, 'MERCHANTPAYQUEUE' => 32, 'MERCHANTPAYMENTID' => 33, 'ISSHIPPED' => 34, 'TRACKINGNUM' => 35, 'TRACKINGCARRIER' => 36, 'CRMINVOICEID' => 37, ),
		BasePeer::TYPE_FIELDNAME => array ('ClientInvoiceID' => 0, 'ClientID' => 1, 'CampaignID' => 2, 'InvoiceAmount' => 3, 'CreatedDate' => 4, 'ChargeDate' => 5, 'IsAttempt' => 6, 'IsApproved' => 7, 'IsDeclined' => 8, 'IsError' => 9, 'ResponseMessage' => 10, 'TransactionID' => 11, 'EntireResponse' => 12, 'IsRefund' => 13, 'RefundAmount' => 14, 'RefundDate' => 15, 'RefundBy' => 16, 'RefundTransactionID' => 17, 'RefundResponse' => 18, 'IsChargeback' => 19, 'ChargebackDate' => 20, 'ChargebackBy' => 21, 'ChargebackCaseNum' => 22, 'IsRetry' => 23, 'RetryNum' => 24, 'MerchantID' => 25, 'PublisherID' => 26, 'SubID' => 27, 'CompanyID' => 28, 'ProductID' => 29, 'RatingID' => 30, 'ChargeNum' => 31, 'MerchantPayQueue' => 32, 'MerchantPaymentID' => 33, 'IsShipped' => 34, 'TrackingNum' => 35, 'TrackingCarrier' => 36, 'CRMInvoiceID' => 37, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, )
	);

	/**
	 * Translates a fieldname to another type
	 *
	 * @param      string $name field name
	 * @param      string $fromType One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                         BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @param      string $toType   One of the class type constants
	 * @return     string translated name of the field.
	 * @throws     PropelException - if the specified name could not be found in the fieldname mappings.
	 */
	static public function translateFieldName($name, $fromType, $toType)
	{
		$toNames = self::getFieldNames($toType);
		$key = isset(self::$fieldKeys[$fromType][$name]) ? self::$fieldKeys[$fromType][$name] : null;
		if ($key === null) {
			throw new PropelException("'$name' could not be found in the field names of type '$fromType'. These are: " . print_r(self::$fieldKeys[$fromType], true));
		}
		return $toNames[$key];
	}

	/**
	 * Returns an array of field names.
	 *
	 * @param      string $type The type of fieldnames to return:
	 *                      One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                      BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @return     array A list of field names
	 */

	static public function getFieldNames($type = BasePeer::TYPE_PHPNAME)
	{
		if (!array_key_exists($type, self::$fieldNames)) {
			throw new PropelException('Method getFieldNames() expects the parameter $type to be one of the class constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME, BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM. ' . $type . ' was given.');
		}
		return self::$fieldNames[$type];
	}

	/**
	 * Convenience method which changes table.column to alias.column.
	 *
	 * Using this method you can maintain SQL abstraction while using column aliases.
	 * <code>
	 *		$c->addAlias("alias1", TablePeer::TABLE_NAME);
	 *		$c->addJoin(TablePeer::alias("alias1", TablePeer::PRIMARY_KEY_COLUMN), TablePeer::PRIMARY_KEY_COLUMN);
	 * </code>
	 * @param      string $alias The alias for the current table.
	 * @param      string $column The column name for current table. (i.e. TblclientinvoicesPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblclientinvoicesPeer::TABLE_NAME.'.', $alias.'.', $column);
	}

	/**
	 * Add all the columns needed to create a new object.
	 *
	 * Note: any columns that were marked with lazyLoad="true" in the
	 * XML schema will not be added to the select list and only loaded
	 * on demand.
	 *
	 * @param      Criteria $criteria object containing the columns to add.
	 * @param      string   $alias    optional table alias
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function addSelectColumns(Criteria $criteria, $alias = null)
	{
		if (null === $alias) {
			$criteria->addSelectColumn(TblclientinvoicesPeer::CLIENTINVOICEID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CLIENTID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CAMPAIGNID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::INVOICEAMOUNT);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CREATEDDATE);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CHARGEDATE);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ISATTEMPT);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ISAPPROVED);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ISDECLINED);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ISERROR);
			$criteria->addSelectColumn(TblclientinvoicesPeer::RESPONSEMESSAGE);
			$criteria->addSelectColumn(TblclientinvoicesPeer::TRANSACTIONID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ENTIRERESPONSE);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ISREFUND);
			$criteria->addSelectColumn(TblclientinvoicesPeer::REFUNDAMOUNT);
			$criteria->addSelectColumn(TblclientinvoicesPeer::REFUNDDATE);
			$criteria->addSelectColumn(TblclientinvoicesPeer::REFUNDBY);
			$criteria->addSelectColumn(TblclientinvoicesPeer::REFUNDTRANSACTIONID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::REFUNDRESPONSE);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ISCHARGEBACK);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CHARGEBACKDATE);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CHARGEBACKBY);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CHARGEBACKCASENUM);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ISRETRY);
			$criteria->addSelectColumn(TblclientinvoicesPeer::RETRYNUM);
			$criteria->addSelectColumn(TblclientinvoicesPeer::MERCHANTID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::PUBLISHERID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::SUBID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::COMPANYID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::PRODUCTID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::RATINGID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CHARGENUM);
			$criteria->addSelectColumn(TblclientinvoicesPeer::MERCHANTPAYQUEUE);
			$criteria->addSelectColumn(TblclientinvoicesPeer::MERCHANTPAYMENTID);
			$criteria->addSelectColumn(TblclientinvoicesPeer::ISSHIPPED);
			$criteria->addSelectColumn(TblclientinvoicesPeer::TRACKINGNUM);
			$criteria->addSelectColumn(TblclientinvoicesPeer::TRACKINGCARRIER);
			$criteria->addSelectColumn(TblclientinvoicesPeer::CRMINVOICEID);
		} else {
			$criteria->addSelectColumn($alias . '.CLIENTINVOICEID');
			$criteria->addSelectColumn($alias . '.CLIENTID');
			$criteria->addSelectColumn($alias . '.CAMPAIGNID');
			$criteria->addSelectColumn($alias . '.INVOICEAMOUNT');
			$criteria->addSelectColumn($alias . '.CREATEDDATE');
			$criteria->addSelectColumn($alias . '.CHARGEDATE');
			$criteria->addSelectColumn($alias . '.ISATTEMPT');
			$criteria->addSelectColumn($alias . '.ISAPPROVED');
			$criteria->addSelectColumn($alias . '.ISDECLINED');
			$criteria->addSelectColumn($alias . '.ISERROR');
			$criteria->addSelectColumn($alias . '.RESPONSEMESSAGE');
			$criteria->addSelectColumn($alias . '.TRANSACTIONID');
			$criteria->addSelectColumn($alias . '.ENTIRERESPONSE');
			$criteria->addSelectColumn($alias . '.ISREFUND');
			$criteria->addSelectColumn($alias . '.REFUNDAMOUNT');
			$criteria->addSelectColumn($alias . '.REFUNDDATE');
			$criteria->addSelectColumn($alias . '.REFUNDBY');
			$criteria->addSelectColumn($alias . '.REFUNDTRANSACTIONID');
			$criteria->addSelectColumn($alias . '.REFUNDRESPONSE');
			$criteria->addSelectColumn($alias . '.ISCHARGEBACK');
			$criteria->addSelectColumn($alias . '.CHARGEBACKDATE');
			$criteria->addSelectColumn($alias . '.CHARGEBACKBY');
			$criteria->addSelectColumn($alias . '.CHARGEBACKCASENUM');
			$criteria->addSelectColumn($alias . '.ISRETRY');
			$criteria->addSelectColumn($alias . '.RETRYNUM');
			$criteria->addSelectColumn($alias . '.MERCHANTID');
			$criteria->addSelectColumn($alias . '.PUBLISHERID');
			$criteria->addSelectColumn($alias . '.SUBID');
			$criteria->addSelectColumn($alias . '.COMPANYID');
			$criteria->addSelectColumn($alias . '.PRODUCTID');
			$criteria->addSelectColumn($alias . '.RATINGID');
			$criteria->addSelectColumn($alias . '.CHARGENUM');
			$criteria->addSelectColumn($alias . '.MERCHANTPAYQUEUE');
			$criteria->addSelectColumn($alias . '.MERCHANTPAYMENTID');
			$criteria->addSelectColumn($alias . '.ISSHIPPED');
			$criteria->addSelectColumn($alias . '.TRACKINGNUM');
			$criteria->addSelectColumn($alias . '.TRACKINGCARRIER');
			$criteria->addSelectColumn($alias . '.CRMINVOICEID');
		}
	}

	/**
	 * Returns the number of rows matching criteria.
	 *
	 * @param      Criteria $criteria
	 * @param      boolean $distinct Whether to select only distinct columns; deprecated: use Criteria->setDistinct() instead.
	 * @param      PropelPDO $con
	 * @return     int Number of matching rows.
	 */
	public static function doCount(Criteria $criteria, $distinct = false, PropelPDO $con = null)
	{
		// we may modify criteria, so copy it first
		$criteria = clone $criteria;

		// We need to set the primary table name, since in the case that there are no WHERE columns
		// it will be impossible for the BasePeer::createSelectSql() method to determine which
		// tables go into the FROM clause.
		$criteria->setPrimaryTableName(TblclientinvoicesPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblclientinvoicesPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}
		// BasePeer returns a PDOStatement
		$stmt = BasePeer::doCount($criteria, $con);

		if ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$count = (int) $row[0];
		} else {
			$count = 0; // no rows returned; we infer that means 0 matches.
		}
		$stmt->closeCursor();
		return $count;
	}
	/**
	 * Method to select one object from the DB.
	 *
	 * @param      Criteria $criteria object used to create the SELECT statement.
	 * @param      PropelPDO $con
	 * @return     Tblclientinvoices
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblclientinvoicesPeer::doSelect($critcopy, $con);
		if ($objects) {
			return $objects[0];
		}
		return null;
	}
	/**
	 * Method to do selects.
	 *
	 * @param      Criteria $criteria The Criteria object used to build the SELECT statement.
	 * @param      PropelPDO $con
	 * @return     array Array of selected Objects
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelect(Criteria $criteria, PropelPDO $con = null)
	{
		return TblclientinvoicesPeer::populateObjects(TblclientinvoicesPeer::doSelectStmt($criteria, $con));
	}
	/**
	 * Prepares the Criteria object and uses the parent doSelect() method to execute a PDOStatement.
	 *
	 * Use this method directly if you want to work with an executed statement durirectly (for example
	 * to perform your own object hydration).
	 *
	 * @param      Criteria $criteria The Criteria object used to build the SELECT statement.
	 * @param      PropelPDO $con The connection to use
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 * @return     PDOStatement The executed PDOStatement object.
	 * @see        BasePeer::doSelect()
	 */
	public static function doSelectStmt(Criteria $criteria, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblclientinvoicesPeer::addSelectColumns($criteria);
		}

		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		// BasePeer returns a PDOStatement
		return BasePeer::doSelect($criteria, $con);
	}
	/**
	 * Adds an object to the instance pool.
	 *
	 * Propel keeps cached copies of objects in an instance pool when they are retrieved
	 * from the database.  In some cases -- especially when you override doSelect*()
	 * methods in your stub classes -- you may need to explicitly add objects
	 * to the cache in order to ensure that the same objects are always returned by doSelect*()
	 * and retrieveByPK*() calls.
	 *
	 * @param      Tblclientinvoices $value A Tblclientinvoices object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblclientinvoices $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getClientInvoiceID();
			} // if key === null
			self::$instances[$key] = $obj;
		}
	}

	/**
	 * Removes an object from the instance pool.
	 *
	 * Propel keeps cached copies of objects in an instance pool when they are retrieved
	 * from the database.  In some cases -- especially when you override doDelete
	 * methods in your stub classes -- you may need to explicitly remove objects
	 * from the cache in order to prevent returning objects that no longer exist.
	 *
	 * @param      mixed $value A Tblclientinvoices object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblclientinvoices) {
				$key = (string) $value->getClientInvoiceID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblclientinvoices object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
				throw $e;
			}

			unset(self::$instances[$key]);
		}
	} // removeInstanceFromPool()

	/**
	 * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
	 *
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, a serialize()d version of the primary key will be returned.
	 *
	 * @param      string $key The key (@see getPrimaryKeyHash()) for this instance.
	 * @return     Tblclientinvoices Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
	 * @see        getPrimaryKeyHash()
	 */
	public static function getInstanceFromPool($key)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if (isset(self::$instances[$key])) {
				return self::$instances[$key];
			}
		}
		return null; // just to be explicit
	}
	
	/**
	 * Clear the instance pool.
	 *
	 * @return     void
	 */
	public static function clearInstancePool()
	{
		self::$instances = array();
	}
	
	/**
	 * Method to invalidate the instance pool of all tables related to tblClientInvoices
	 * by a foreign key with ON DELETE CASCADE
	 */
	public static function clearRelatedInstancePool()
	{
	}

	/**
	 * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
	 *
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, a serialize()d version of the primary key will be returned.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @return     string A string version of PK or NULL if the components of primary key in result array are all null.
	 */
	public static function getPrimaryKeyHashFromRow($row, $startcol = 0)
	{
		// If the PK cannot be derived from the row, return NULL.
		if ($row[$startcol] === null) {
			return null;
		}
		return (string) $row[$startcol];
	}

	/**
	 * Retrieves the primary key from the DB resultset row 
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, an array of the primary key columns will be returned.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @return     mixed The primary key of the row
	 */
	public static function getPrimaryKeyFromRow($row, $startcol = 0)
	{
		return (int) $row[$startcol];
	}
	
	/**
	 * The returned array will contain objects of the default type or
	 * objects that inherit from the default.
	 *
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function populateObjects(PDOStatement $stmt)
	{
		$results = array();
	
		// set the class once to avoid overhead in the loop
		$cls = TblclientinvoicesPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblclientinvoicesPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblclientinvoicesPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblclientinvoicesPeer::addInstanceToPool($obj, $key);
			} // if key exists
		}
		$stmt->closeCursor();
		return $results;
	}
	/**
	 * Populates an object of the default type or an object that inherit from the default.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 * @return     array (Tblclientinvoices object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblclientinvoicesPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblclientinvoicesPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblclientinvoicesPeer::NUM_COLUMNS;
		} else {
			$cls = TblclientinvoicesPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblclientinvoicesPeer::addInstanceToPool($obj, $key);
		}
		return array($obj, $col);
	}
	/**
	 * Returns the TableMap related to this peer.
	 * This method is not needed for general use but a specific application could have a need.
	 * @return     TableMap
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function getTableMap()
	{
		return Propel::getDatabaseMap(self::DATABASE_NAME)->getTable(self::TABLE_NAME);
	}

	/**
	 * Add a TableMap instance to the database for this peer class.
	 */
	public static function buildTableMap()
	{
	  $dbMap = Propel::getDatabaseMap(BaseTblclientinvoicesPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblclientinvoicesPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblclientinvoicesTableMap());
	  }
	}

	/**
	 * The class that the Peer will make instances of.
	 *
	 * If $withPrefix is true, the returned path
	 * uses a dot-path notation which is tranalted into a path
	 * relative to a location on the PHP include_path.
	 * (e.g. path.to.MyClass -> 'path/to/MyClass.php')
	 *
	 * @param      boolean $withPrefix Whether or not to return the path with the class name
	 * @return     string path.to.ClassName
	 */
	public static function getOMClass($withPrefix = true)
	{
		return $withPrefix ? TblclientinvoicesPeer::CLASS_DEFAULT : TblclientinvoicesPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblclientinvoices or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblclientinvoices object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblclientinvoices object
		}

		if ($criteria->containsKey(TblclientinvoicesPeer::CLIENTINVOICEID) && $criteria->keyContainsValue(TblclientinvoicesPeer::CLIENTINVOICEID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblclientinvoicesPeer::CLIENTINVOICEID.')');
		}


		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		try {
			// use transaction because $criteria could contain info
			// for more than one table (I guess, conceivably)
			$con->beginTransaction();
			$pk = BasePeer::doInsert($criteria, $con);
			$con->commit();
		} catch(PropelException $e) {
			$con->rollBack();
			throw $e;
		}

		return $pk;
	}

	/**
	 * Method perform an UPDATE on the database, given a Tblclientinvoices or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblclientinvoices object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblclientinvoicesPeer::CLIENTINVOICEID);
			$value = $criteria->remove(TblclientinvoicesPeer::CLIENTINVOICEID);
			if ($value) {
				$selectCriteria->add(TblclientinvoicesPeer::CLIENTINVOICEID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblclientinvoicesPeer::TABLE_NAME);
			}

		} else { // $values is Tblclientinvoices object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblClientInvoices table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblclientinvoicesPeer::TABLE_NAME, $con, TblclientinvoicesPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblclientinvoicesPeer::clearInstancePool();
			TblclientinvoicesPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblclientinvoices or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblclientinvoices object or primary key or array of primary keys
	 *              which is used to create the DELETE statement
	 * @param      PropelPDO $con the connection to use
	 * @return     int 	The number of affected rows (if supported by underlying database driver).  This includes CASCADE-related rows
	 *				if supported by native driver or if emulated using Propel.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	 public static function doDelete($values, PropelPDO $con = null)
	 {
		if ($con === null) {
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblclientinvoicesPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblclientinvoices) { // it's a model object
			// invalidate the cache for this single object
			TblclientinvoicesPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblclientinvoicesPeer::CLIENTINVOICEID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblclientinvoicesPeer::removeInstanceFromPool($singleval);
			}
		}

		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		$affectedRows = 0; // initialize var to track total num of affected rows

		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			
			$affectedRows += BasePeer::doDelete($criteria, $con);
			TblclientinvoicesPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblclientinvoices object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblclientinvoices $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblclientinvoices $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblclientinvoicesPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblclientinvoicesPeer::TABLE_NAME);

			if (! is_array($cols)) {
				$cols = array($cols);
			}

			foreach ($cols as $colName) {
				if ($tableMap->containsColumn($colName)) {
					$get = 'get' . $tableMap->getColumn($colName)->getPhpName();
					$columns[$colName] = $obj->$get();
				}
			}
		} else {

		}

		return BasePeer::doValidate(TblclientinvoicesPeer::DATABASE_NAME, TblclientinvoicesPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblclientinvoices
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblclientinvoicesPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblclientinvoicesPeer::DATABASE_NAME);
		$criteria->add(TblclientinvoicesPeer::CLIENTINVOICEID, $pk);

		$v = TblclientinvoicesPeer::doSelect($criteria, $con);

		return !empty($v) > 0 ? $v[0] : null;
	}

	/**
	 * Retrieve multiple objects by pkey.
	 *
	 * @param      array $pks List of primary keys
	 * @param      PropelPDO $con the connection to use
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function retrieveByPKs($pks, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblclientinvoicesPeer::DATABASE_NAME);
			$criteria->add(TblclientinvoicesPeer::CLIENTINVOICEID, $pks, Criteria::IN);
			$objs = TblclientinvoicesPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblclientinvoicesPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblclientinvoicesPeer::buildTableMap();

