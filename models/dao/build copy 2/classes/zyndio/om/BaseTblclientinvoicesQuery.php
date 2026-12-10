<?php


/**
 * Base class that represents a query for the 'tblClientInvoices' table.
 *
 * 
 *
 * @method     TblclientinvoicesQuery orderByClientInvoiceID($order = Criteria::ASC) Order by the ClientInvoiceID column
 * @method     TblclientinvoicesQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     TblclientinvoicesQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TblclientinvoicesQuery orderByInvoiceAmount($order = Criteria::ASC) Order by the InvoiceAmount column
 * @method     TblclientinvoicesQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblclientinvoicesQuery orderByChargeDate($order = Criteria::ASC) Order by the ChargeDate column
 * @method     TblclientinvoicesQuery orderByIsAttempt($order = Criteria::ASC) Order by the IsAttempt column
 * @method     TblclientinvoicesQuery orderByIsApproved($order = Criteria::ASC) Order by the IsApproved column
 * @method     TblclientinvoicesQuery orderByIsDeclined($order = Criteria::ASC) Order by the IsDeclined column
 * @method     TblclientinvoicesQuery orderByIsError($order = Criteria::ASC) Order by the IsError column
 * @method     TblclientinvoicesQuery orderByResponseMessage($order = Criteria::ASC) Order by the ResponseMessage column
 * @method     TblclientinvoicesQuery orderByTransactionID($order = Criteria::ASC) Order by the TransactionID column
 * @method     TblclientinvoicesQuery orderByEntireResponse($order = Criteria::ASC) Order by the EntireResponse column
 * @method     TblclientinvoicesQuery orderByIsRefund($order = Criteria::ASC) Order by the IsRefund column
 * @method     TblclientinvoicesQuery orderByRefundAmount($order = Criteria::ASC) Order by the RefundAmount column
 * @method     TblclientinvoicesQuery orderByRefundDate($order = Criteria::ASC) Order by the RefundDate column
 * @method     TblclientinvoicesQuery orderByRefundBy($order = Criteria::ASC) Order by the RefundBy column
 * @method     TblclientinvoicesQuery orderByRefundTransactionID($order = Criteria::ASC) Order by the RefundTransactionID column
 * @method     TblclientinvoicesQuery orderByRefundResponse($order = Criteria::ASC) Order by the RefundResponse column
 * @method     TblclientinvoicesQuery orderByIsChargeback($order = Criteria::ASC) Order by the IsChargeback column
 * @method     TblclientinvoicesQuery orderByChargebackDate($order = Criteria::ASC) Order by the ChargebackDate column
 * @method     TblclientinvoicesQuery orderByChargebackBy($order = Criteria::ASC) Order by the ChargebackBy column
 * @method     TblclientinvoicesQuery orderByChargebackCaseNum($order = Criteria::ASC) Order by the ChargebackCaseNum column
 * @method     TblclientinvoicesQuery orderByIsRetry($order = Criteria::ASC) Order by the IsRetry column
 * @method     TblclientinvoicesQuery orderByRetryNum($order = Criteria::ASC) Order by the RetryNum column
 * @method     TblclientinvoicesQuery orderByMerchantID($order = Criteria::ASC) Order by the MerchantID column
 * @method     TblclientinvoicesQuery orderByPublisherID($order = Criteria::ASC) Order by the PublisherID column
 * @method     TblclientinvoicesQuery orderBySubID($order = Criteria::ASC) Order by the SubID column
 * @method     TblclientinvoicesQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblclientinvoicesQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblclientinvoicesQuery orderByRatingID($order = Criteria::ASC) Order by the RatingID column
 * @method     TblclientinvoicesQuery orderByChargeNum($order = Criteria::ASC) Order by the ChargeNum column
 * @method     TblclientinvoicesQuery orderByMerchantPayQueue($order = Criteria::ASC) Order by the MerchantPayQueue column
 * @method     TblclientinvoicesQuery orderByMerchantPaymentID($order = Criteria::ASC) Order by the MerchantPaymentID column
 * @method     TblclientinvoicesQuery orderByIsShipped($order = Criteria::ASC) Order by the IsShipped column
 * @method     TblclientinvoicesQuery orderByTrackingNum($order = Criteria::ASC) Order by the TrackingNum column
 * @method     TblclientinvoicesQuery orderByTrackingCarrier($order = Criteria::ASC) Order by the TrackingCarrier column
 * @method     TblclientinvoicesQuery orderByCRMInvoiceID($order = Criteria::ASC) Order by the CRMInvoiceID column
 *
 * @method     TblclientinvoicesQuery groupByClientInvoiceID() Group by the ClientInvoiceID column
 * @method     TblclientinvoicesQuery groupByClientID() Group by the ClientID column
 * @method     TblclientinvoicesQuery groupByCampaignID() Group by the CampaignID column
 * @method     TblclientinvoicesQuery groupByInvoiceAmount() Group by the InvoiceAmount column
 * @method     TblclientinvoicesQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblclientinvoicesQuery groupByChargeDate() Group by the ChargeDate column
 * @method     TblclientinvoicesQuery groupByIsAttempt() Group by the IsAttempt column
 * @method     TblclientinvoicesQuery groupByIsApproved() Group by the IsApproved column
 * @method     TblclientinvoicesQuery groupByIsDeclined() Group by the IsDeclined column
 * @method     TblclientinvoicesQuery groupByIsError() Group by the IsError column
 * @method     TblclientinvoicesQuery groupByResponseMessage() Group by the ResponseMessage column
 * @method     TblclientinvoicesQuery groupByTransactionID() Group by the TransactionID column
 * @method     TblclientinvoicesQuery groupByEntireResponse() Group by the EntireResponse column
 * @method     TblclientinvoicesQuery groupByIsRefund() Group by the IsRefund column
 * @method     TblclientinvoicesQuery groupByRefundAmount() Group by the RefundAmount column
 * @method     TblclientinvoicesQuery groupByRefundDate() Group by the RefundDate column
 * @method     TblclientinvoicesQuery groupByRefundBy() Group by the RefundBy column
 * @method     TblclientinvoicesQuery groupByRefundTransactionID() Group by the RefundTransactionID column
 * @method     TblclientinvoicesQuery groupByRefundResponse() Group by the RefundResponse column
 * @method     TblclientinvoicesQuery groupByIsChargeback() Group by the IsChargeback column
 * @method     TblclientinvoicesQuery groupByChargebackDate() Group by the ChargebackDate column
 * @method     TblclientinvoicesQuery groupByChargebackBy() Group by the ChargebackBy column
 * @method     TblclientinvoicesQuery groupByChargebackCaseNum() Group by the ChargebackCaseNum column
 * @method     TblclientinvoicesQuery groupByIsRetry() Group by the IsRetry column
 * @method     TblclientinvoicesQuery groupByRetryNum() Group by the RetryNum column
 * @method     TblclientinvoicesQuery groupByMerchantID() Group by the MerchantID column
 * @method     TblclientinvoicesQuery groupByPublisherID() Group by the PublisherID column
 * @method     TblclientinvoicesQuery groupBySubID() Group by the SubID column
 * @method     TblclientinvoicesQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblclientinvoicesQuery groupByProductID() Group by the ProductID column
 * @method     TblclientinvoicesQuery groupByRatingID() Group by the RatingID column
 * @method     TblclientinvoicesQuery groupByChargeNum() Group by the ChargeNum column
 * @method     TblclientinvoicesQuery groupByMerchantPayQueue() Group by the MerchantPayQueue column
 * @method     TblclientinvoicesQuery groupByMerchantPaymentID() Group by the MerchantPaymentID column
 * @method     TblclientinvoicesQuery groupByIsShipped() Group by the IsShipped column
 * @method     TblclientinvoicesQuery groupByTrackingNum() Group by the TrackingNum column
 * @method     TblclientinvoicesQuery groupByTrackingCarrier() Group by the TrackingCarrier column
 * @method     TblclientinvoicesQuery groupByCRMInvoiceID() Group by the CRMInvoiceID column
 *
 * @method     TblclientinvoicesQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblclientinvoicesQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblclientinvoicesQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblclientinvoices findOne(PropelPDO $con = null) Return the first Tblclientinvoices matching the query
 * @method     Tblclientinvoices findOneOrCreate(PropelPDO $con = null) Return the first Tblclientinvoices matching the query, or a new Tblclientinvoices object populated from the query conditions when no match is found
 *
 * @method     Tblclientinvoices findOneByClientInvoiceID(int $ClientInvoiceID) Return the first Tblclientinvoices filtered by the ClientInvoiceID column
 * @method     Tblclientinvoices findOneByClientID(int $ClientID) Return the first Tblclientinvoices filtered by the ClientID column
 * @method     Tblclientinvoices findOneByCampaignID(int $CampaignID) Return the first Tblclientinvoices filtered by the CampaignID column
 * @method     Tblclientinvoices findOneByInvoiceAmount(string $InvoiceAmount) Return the first Tblclientinvoices filtered by the InvoiceAmount column
 * @method     Tblclientinvoices findOneByCreatedDate(string $CreatedDate) Return the first Tblclientinvoices filtered by the CreatedDate column
 * @method     Tblclientinvoices findOneByChargeDate(string $ChargeDate) Return the first Tblclientinvoices filtered by the ChargeDate column
 * @method     Tblclientinvoices findOneByIsAttempt(int $IsAttempt) Return the first Tblclientinvoices filtered by the IsAttempt column
 * @method     Tblclientinvoices findOneByIsApproved(int $IsApproved) Return the first Tblclientinvoices filtered by the IsApproved column
 * @method     Tblclientinvoices findOneByIsDeclined(int $IsDeclined) Return the first Tblclientinvoices filtered by the IsDeclined column
 * @method     Tblclientinvoices findOneByIsError(int $IsError) Return the first Tblclientinvoices filtered by the IsError column
 * @method     Tblclientinvoices findOneByResponseMessage(string $ResponseMessage) Return the first Tblclientinvoices filtered by the ResponseMessage column
 * @method     Tblclientinvoices findOneByTransactionID(string $TransactionID) Return the first Tblclientinvoices filtered by the TransactionID column
 * @method     Tblclientinvoices findOneByEntireResponse(string $EntireResponse) Return the first Tblclientinvoices filtered by the EntireResponse column
 * @method     Tblclientinvoices findOneByIsRefund(int $IsRefund) Return the first Tblclientinvoices filtered by the IsRefund column
 * @method     Tblclientinvoices findOneByRefundAmount(string $RefundAmount) Return the first Tblclientinvoices filtered by the RefundAmount column
 * @method     Tblclientinvoices findOneByRefundDate(string $RefundDate) Return the first Tblclientinvoices filtered by the RefundDate column
 * @method     Tblclientinvoices findOneByRefundBy(int $RefundBy) Return the first Tblclientinvoices filtered by the RefundBy column
 * @method     Tblclientinvoices findOneByRefundTransactionID(string $RefundTransactionID) Return the first Tblclientinvoices filtered by the RefundTransactionID column
 * @method     Tblclientinvoices findOneByRefundResponse(string $RefundResponse) Return the first Tblclientinvoices filtered by the RefundResponse column
 * @method     Tblclientinvoices findOneByIsChargeback(int $IsChargeback) Return the first Tblclientinvoices filtered by the IsChargeback column
 * @method     Tblclientinvoices findOneByChargebackDate(string $ChargebackDate) Return the first Tblclientinvoices filtered by the ChargebackDate column
 * @method     Tblclientinvoices findOneByChargebackBy(int $ChargebackBy) Return the first Tblclientinvoices filtered by the ChargebackBy column
 * @method     Tblclientinvoices findOneByChargebackCaseNum(string $ChargebackCaseNum) Return the first Tblclientinvoices filtered by the ChargebackCaseNum column
 * @method     Tblclientinvoices findOneByIsRetry(int $IsRetry) Return the first Tblclientinvoices filtered by the IsRetry column
 * @method     Tblclientinvoices findOneByRetryNum(int $RetryNum) Return the first Tblclientinvoices filtered by the RetryNum column
 * @method     Tblclientinvoices findOneByMerchantID(int $MerchantID) Return the first Tblclientinvoices filtered by the MerchantID column
 * @method     Tblclientinvoices findOneByPublisherID(int $PublisherID) Return the first Tblclientinvoices filtered by the PublisherID column
 * @method     Tblclientinvoices findOneBySubID(string $SubID) Return the first Tblclientinvoices filtered by the SubID column
 * @method     Tblclientinvoices findOneByCompanyID(int $CompanyID) Return the first Tblclientinvoices filtered by the CompanyID column
 * @method     Tblclientinvoices findOneByProductID(int $ProductID) Return the first Tblclientinvoices filtered by the ProductID column
 * @method     Tblclientinvoices findOneByRatingID(int $RatingID) Return the first Tblclientinvoices filtered by the RatingID column
 * @method     Tblclientinvoices findOneByChargeNum(int $ChargeNum) Return the first Tblclientinvoices filtered by the ChargeNum column
 * @method     Tblclientinvoices findOneByMerchantPayQueue(int $MerchantPayQueue) Return the first Tblclientinvoices filtered by the MerchantPayQueue column
 * @method     Tblclientinvoices findOneByMerchantPaymentID(int $MerchantPaymentID) Return the first Tblclientinvoices filtered by the MerchantPaymentID column
 * @method     Tblclientinvoices findOneByIsShipped(int $IsShipped) Return the first Tblclientinvoices filtered by the IsShipped column
 * @method     Tblclientinvoices findOneByTrackingNum(string $TrackingNum) Return the first Tblclientinvoices filtered by the TrackingNum column
 * @method     Tblclientinvoices findOneByTrackingCarrier(string $TrackingCarrier) Return the first Tblclientinvoices filtered by the TrackingCarrier column
 * @method     Tblclientinvoices findOneByCRMInvoiceID(int $CRMInvoiceID) Return the first Tblclientinvoices filtered by the CRMInvoiceID column
 *
 * @method     array findByClientInvoiceID(int $ClientInvoiceID) Return Tblclientinvoices objects filtered by the ClientInvoiceID column
 * @method     array findByClientID(int $ClientID) Return Tblclientinvoices objects filtered by the ClientID column
 * @method     array findByCampaignID(int $CampaignID) Return Tblclientinvoices objects filtered by the CampaignID column
 * @method     array findByInvoiceAmount(string $InvoiceAmount) Return Tblclientinvoices objects filtered by the InvoiceAmount column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblclientinvoices objects filtered by the CreatedDate column
 * @method     array findByChargeDate(string $ChargeDate) Return Tblclientinvoices objects filtered by the ChargeDate column
 * @method     array findByIsAttempt(int $IsAttempt) Return Tblclientinvoices objects filtered by the IsAttempt column
 * @method     array findByIsApproved(int $IsApproved) Return Tblclientinvoices objects filtered by the IsApproved column
 * @method     array findByIsDeclined(int $IsDeclined) Return Tblclientinvoices objects filtered by the IsDeclined column
 * @method     array findByIsError(int $IsError) Return Tblclientinvoices objects filtered by the IsError column
 * @method     array findByResponseMessage(string $ResponseMessage) Return Tblclientinvoices objects filtered by the ResponseMessage column
 * @method     array findByTransactionID(string $TransactionID) Return Tblclientinvoices objects filtered by the TransactionID column
 * @method     array findByEntireResponse(string $EntireResponse) Return Tblclientinvoices objects filtered by the EntireResponse column
 * @method     array findByIsRefund(int $IsRefund) Return Tblclientinvoices objects filtered by the IsRefund column
 * @method     array findByRefundAmount(string $RefundAmount) Return Tblclientinvoices objects filtered by the RefundAmount column
 * @method     array findByRefundDate(string $RefundDate) Return Tblclientinvoices objects filtered by the RefundDate column
 * @method     array findByRefundBy(int $RefundBy) Return Tblclientinvoices objects filtered by the RefundBy column
 * @method     array findByRefundTransactionID(string $RefundTransactionID) Return Tblclientinvoices objects filtered by the RefundTransactionID column
 * @method     array findByRefundResponse(string $RefundResponse) Return Tblclientinvoices objects filtered by the RefundResponse column
 * @method     array findByIsChargeback(int $IsChargeback) Return Tblclientinvoices objects filtered by the IsChargeback column
 * @method     array findByChargebackDate(string $ChargebackDate) Return Tblclientinvoices objects filtered by the ChargebackDate column
 * @method     array findByChargebackBy(int $ChargebackBy) Return Tblclientinvoices objects filtered by the ChargebackBy column
 * @method     array findByChargebackCaseNum(string $ChargebackCaseNum) Return Tblclientinvoices objects filtered by the ChargebackCaseNum column
 * @method     array findByIsRetry(int $IsRetry) Return Tblclientinvoices objects filtered by the IsRetry column
 * @method     array findByRetryNum(int $RetryNum) Return Tblclientinvoices objects filtered by the RetryNum column
 * @method     array findByMerchantID(int $MerchantID) Return Tblclientinvoices objects filtered by the MerchantID column
 * @method     array findByPublisherID(int $PublisherID) Return Tblclientinvoices objects filtered by the PublisherID column
 * @method     array findBySubID(string $SubID) Return Tblclientinvoices objects filtered by the SubID column
 * @method     array findByCompanyID(int $CompanyID) Return Tblclientinvoices objects filtered by the CompanyID column
 * @method     array findByProductID(int $ProductID) Return Tblclientinvoices objects filtered by the ProductID column
 * @method     array findByRatingID(int $RatingID) Return Tblclientinvoices objects filtered by the RatingID column
 * @method     array findByChargeNum(int $ChargeNum) Return Tblclientinvoices objects filtered by the ChargeNum column
 * @method     array findByMerchantPayQueue(int $MerchantPayQueue) Return Tblclientinvoices objects filtered by the MerchantPayQueue column
 * @method     array findByMerchantPaymentID(int $MerchantPaymentID) Return Tblclientinvoices objects filtered by the MerchantPaymentID column
 * @method     array findByIsShipped(int $IsShipped) Return Tblclientinvoices objects filtered by the IsShipped column
 * @method     array findByTrackingNum(string $TrackingNum) Return Tblclientinvoices objects filtered by the TrackingNum column
 * @method     array findByTrackingCarrier(string $TrackingCarrier) Return Tblclientinvoices objects filtered by the TrackingCarrier column
 * @method     array findByCRMInvoiceID(int $CRMInvoiceID) Return Tblclientinvoices objects filtered by the CRMInvoiceID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientinvoicesQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblclientinvoicesQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblclientinvoices', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblclientinvoicesQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblclientinvoicesQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblclientinvoicesQuery) {
			return $criteria;
		}
		$query = new TblclientinvoicesQuery();
		if (null !== $modelAlias) {
			$query->setModelAlias($modelAlias);
		}
		if ($criteria instanceof Criteria) {
			$query->mergeWith($criteria);
		}
		return $query;
	}

	/**
	 * Find object by primary key
	 * Use instance pooling to avoid a database query if the object exists
	 * <code>
	 * $obj  = $c->findPk(12, $con);
	 * </code>
	 * @param     mixed $key Primary key to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    Tblclientinvoices|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblclientinvoicesPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
			// the object is alredy in the instance pool
			return $obj;
		} else {
			// the object has not been requested yet, or the formatter is not an object formatter
			$criteria = $this->isKeepQuery() ? clone $this : $this;
			$stmt = $criteria
				->filterByPrimaryKey($key)
				->getSelectStatement($con);
			return $criteria->getFormatter()->init($criteria)->formatOne($stmt);
		}
	}

	/**
	 * Find objects by primary key
	 * <code>
	 * $objs = $c->findPks(array(12, 56, 832), $con);
	 * </code>
	 * @param     array $keys Primary keys to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    PropelObjectCollection|array|mixed the list of results, formatted by the current formatter
	 */
	public function findPks($keys, $con = null)
	{	
		$criteria = $this->isKeepQuery() ? clone $this : $this;
		return $this
			->filterByPrimaryKeys($keys)
			->find($con);
	}

	/**
	 * Filter the query by primary key
	 *
	 * @param     mixed $key Primary key to use for the query
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblclientinvoicesPeer::CLIENTINVOICEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblclientinvoicesPeer::CLIENTINVOICEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ClientInvoiceID column
	 * 
	 * @param     int|array $clientInvoiceID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByClientInvoiceID($clientInvoiceID = null, $comparison = null)
	{
		if (is_array($clientInvoiceID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CLIENTINVOICEID, $clientInvoiceID, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID)) {
			$useMinMax = false;
			if (isset($campaignID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CAMPAIGNID, $campaignID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CAMPAIGNID, $campaignID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the InvoiceAmount column
	 * 
	 * @param     string|array $invoiceAmount The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByInvoiceAmount($invoiceAmount = null, $comparison = null)
	{
		if (is_array($invoiceAmount)) {
			$useMinMax = false;
			if (isset($invoiceAmount['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::INVOICEAMOUNT, $invoiceAmount['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($invoiceAmount['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::INVOICEAMOUNT, $invoiceAmount['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::INVOICEAMOUNT, $invoiceAmount, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the ChargeDate column
	 * 
	 * @param     string|array $chargeDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByChargeDate($chargeDate = null, $comparison = null)
	{
		if (is_array($chargeDate)) {
			$useMinMax = false;
			if (isset($chargeDate['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CHARGEDATE, $chargeDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($chargeDate['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CHARGEDATE, $chargeDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CHARGEDATE, $chargeDate, $comparison);
	}

	/**
	 * Filter the query on the IsAttempt column
	 * 
	 * @param     int|array $isAttempt The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByIsAttempt($isAttempt = null, $comparison = null)
	{
		if (is_array($isAttempt)) {
			$useMinMax = false;
			if (isset($isAttempt['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISATTEMPT, $isAttempt['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isAttempt['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISATTEMPT, $isAttempt['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ISATTEMPT, $isAttempt, $comparison);
	}

	/**
	 * Filter the query on the IsApproved column
	 * 
	 * @param     int|array $isApproved The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByIsApproved($isApproved = null, $comparison = null)
	{
		if (is_array($isApproved)) {
			$useMinMax = false;
			if (isset($isApproved['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISAPPROVED, $isApproved['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isApproved['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISAPPROVED, $isApproved['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ISAPPROVED, $isApproved, $comparison);
	}

	/**
	 * Filter the query on the IsDeclined column
	 * 
	 * @param     int|array $isDeclined The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByIsDeclined($isDeclined = null, $comparison = null)
	{
		if (is_array($isDeclined)) {
			$useMinMax = false;
			if (isset($isDeclined['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISDECLINED, $isDeclined['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isDeclined['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISDECLINED, $isDeclined['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ISDECLINED, $isDeclined, $comparison);
	}

	/**
	 * Filter the query on the IsError column
	 * 
	 * @param     int|array $isError The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByIsError($isError = null, $comparison = null)
	{
		if (is_array($isError)) {
			$useMinMax = false;
			if (isset($isError['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISERROR, $isError['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isError['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISERROR, $isError['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ISERROR, $isError, $comparison);
	}

	/**
	 * Filter the query on the ResponseMessage column
	 * 
	 * @param     string $responseMessage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByResponseMessage($responseMessage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($responseMessage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $responseMessage)) {
				$responseMessage = str_replace('*', '%', $responseMessage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::RESPONSEMESSAGE, $responseMessage, $comparison);
	}

	/**
	 * Filter the query on the TransactionID column
	 * 
	 * @param     string $transactionID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByTransactionID($transactionID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($transactionID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $transactionID)) {
				$transactionID = str_replace('*', '%', $transactionID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::TRANSACTIONID, $transactionID, $comparison);
	}

	/**
	 * Filter the query on the EntireResponse column
	 * 
	 * @param     string $entireResponse The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByEntireResponse($entireResponse = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($entireResponse)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $entireResponse)) {
				$entireResponse = str_replace('*', '%', $entireResponse);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ENTIRERESPONSE, $entireResponse, $comparison);
	}

	/**
	 * Filter the query on the IsRefund column
	 * 
	 * @param     int|array $isRefund The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByIsRefund($isRefund = null, $comparison = null)
	{
		if (is_array($isRefund)) {
			$useMinMax = false;
			if (isset($isRefund['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISREFUND, $isRefund['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isRefund['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISREFUND, $isRefund['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ISREFUND, $isRefund, $comparison);
	}

	/**
	 * Filter the query on the RefundAmount column
	 * 
	 * @param     string|array $refundAmount The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByRefundAmount($refundAmount = null, $comparison = null)
	{
		if (is_array($refundAmount)) {
			$useMinMax = false;
			if (isset($refundAmount['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::REFUNDAMOUNT, $refundAmount['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($refundAmount['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::REFUNDAMOUNT, $refundAmount['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::REFUNDAMOUNT, $refundAmount, $comparison);
	}

	/**
	 * Filter the query on the RefundDate column
	 * 
	 * @param     string|array $refundDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByRefundDate($refundDate = null, $comparison = null)
	{
		if (is_array($refundDate)) {
			$useMinMax = false;
			if (isset($refundDate['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::REFUNDDATE, $refundDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($refundDate['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::REFUNDDATE, $refundDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::REFUNDDATE, $refundDate, $comparison);
	}

	/**
	 * Filter the query on the RefundBy column
	 * 
	 * @param     int|array $refundBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByRefundBy($refundBy = null, $comparison = null)
	{
		if (is_array($refundBy)) {
			$useMinMax = false;
			if (isset($refundBy['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::REFUNDBY, $refundBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($refundBy['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::REFUNDBY, $refundBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::REFUNDBY, $refundBy, $comparison);
	}

	/**
	 * Filter the query on the RefundTransactionID column
	 * 
	 * @param     string $refundTransactionID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByRefundTransactionID($refundTransactionID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($refundTransactionID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $refundTransactionID)) {
				$refundTransactionID = str_replace('*', '%', $refundTransactionID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::REFUNDTRANSACTIONID, $refundTransactionID, $comparison);
	}

	/**
	 * Filter the query on the RefundResponse column
	 * 
	 * @param     string $refundResponse The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByRefundResponse($refundResponse = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($refundResponse)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $refundResponse)) {
				$refundResponse = str_replace('*', '%', $refundResponse);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::REFUNDRESPONSE, $refundResponse, $comparison);
	}

	/**
	 * Filter the query on the IsChargeback column
	 * 
	 * @param     int|array $isChargeback The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByIsChargeback($isChargeback = null, $comparison = null)
	{
		if (is_array($isChargeback)) {
			$useMinMax = false;
			if (isset($isChargeback['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISCHARGEBACK, $isChargeback['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isChargeback['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISCHARGEBACK, $isChargeback['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ISCHARGEBACK, $isChargeback, $comparison);
	}

	/**
	 * Filter the query on the ChargebackDate column
	 * 
	 * @param     string|array $chargebackDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByChargebackDate($chargebackDate = null, $comparison = null)
	{
		if (is_array($chargebackDate)) {
			$useMinMax = false;
			if (isset($chargebackDate['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CHARGEBACKDATE, $chargebackDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($chargebackDate['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CHARGEBACKDATE, $chargebackDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CHARGEBACKDATE, $chargebackDate, $comparison);
	}

	/**
	 * Filter the query on the ChargebackBy column
	 * 
	 * @param     int|array $chargebackBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByChargebackBy($chargebackBy = null, $comparison = null)
	{
		if (is_array($chargebackBy)) {
			$useMinMax = false;
			if (isset($chargebackBy['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CHARGEBACKBY, $chargebackBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($chargebackBy['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CHARGEBACKBY, $chargebackBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CHARGEBACKBY, $chargebackBy, $comparison);
	}

	/**
	 * Filter the query on the ChargebackCaseNum column
	 * 
	 * @param     string $chargebackCaseNum The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByChargebackCaseNum($chargebackCaseNum = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($chargebackCaseNum)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $chargebackCaseNum)) {
				$chargebackCaseNum = str_replace('*', '%', $chargebackCaseNum);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CHARGEBACKCASENUM, $chargebackCaseNum, $comparison);
	}

	/**
	 * Filter the query on the IsRetry column
	 * 
	 * @param     int|array $isRetry The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByIsRetry($isRetry = null, $comparison = null)
	{
		if (is_array($isRetry)) {
			$useMinMax = false;
			if (isset($isRetry['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISRETRY, $isRetry['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isRetry['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISRETRY, $isRetry['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ISRETRY, $isRetry, $comparison);
	}

	/**
	 * Filter the query on the RetryNum column
	 * 
	 * @param     int|array $retryNum The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByRetryNum($retryNum = null, $comparison = null)
	{
		if (is_array($retryNum)) {
			$useMinMax = false;
			if (isset($retryNum['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::RETRYNUM, $retryNum['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($retryNum['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::RETRYNUM, $retryNum['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::RETRYNUM, $retryNum, $comparison);
	}

	/**
	 * Filter the query on the MerchantID column
	 * 
	 * @param     int|array $merchantID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByMerchantID($merchantID = null, $comparison = null)
	{
		if (is_array($merchantID)) {
			$useMinMax = false;
			if (isset($merchantID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::MERCHANTID, $merchantID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($merchantID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::MERCHANTID, $merchantID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::MERCHANTID, $merchantID, $comparison);
	}

	/**
	 * Filter the query on the PublisherID column
	 * 
	 * @param     int|array $publisherID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByPublisherID($publisherID = null, $comparison = null)
	{
		if (is_array($publisherID)) {
			$useMinMax = false;
			if (isset($publisherID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::PUBLISHERID, $publisherID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($publisherID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::PUBLISHERID, $publisherID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::PUBLISHERID, $publisherID, $comparison);
	}

	/**
	 * Filter the query on the SubID column
	 * 
	 * @param     string $subID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterBySubID($subID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($subID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $subID)) {
				$subID = str_replace('*', '%', $subID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::SUBID, $subID, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the RatingID column
	 * 
	 * @param     int|array $ratingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByRatingID($ratingID = null, $comparison = null)
	{
		if (is_array($ratingID)) {
			$useMinMax = false;
			if (isset($ratingID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::RATINGID, $ratingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ratingID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::RATINGID, $ratingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::RATINGID, $ratingID, $comparison);
	}

	/**
	 * Filter the query on the ChargeNum column
	 * 
	 * @param     int|array $chargeNum The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByChargeNum($chargeNum = null, $comparison = null)
	{
		if (is_array($chargeNum)) {
			$useMinMax = false;
			if (isset($chargeNum['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CHARGENUM, $chargeNum['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($chargeNum['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CHARGENUM, $chargeNum['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CHARGENUM, $chargeNum, $comparison);
	}

	/**
	 * Filter the query on the MerchantPayQueue column
	 * 
	 * @param     int|array $merchantPayQueue The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByMerchantPayQueue($merchantPayQueue = null, $comparison = null)
	{
		if (is_array($merchantPayQueue)) {
			$useMinMax = false;
			if (isset($merchantPayQueue['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::MERCHANTPAYQUEUE, $merchantPayQueue['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($merchantPayQueue['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::MERCHANTPAYQUEUE, $merchantPayQueue['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::MERCHANTPAYQUEUE, $merchantPayQueue, $comparison);
	}

	/**
	 * Filter the query on the MerchantPaymentID column
	 * 
	 * @param     int|array $merchantPaymentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByMerchantPaymentID($merchantPaymentID = null, $comparison = null)
	{
		if (is_array($merchantPaymentID)) {
			$useMinMax = false;
			if (isset($merchantPaymentID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::MERCHANTPAYMENTID, $merchantPaymentID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($merchantPaymentID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::MERCHANTPAYMENTID, $merchantPaymentID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::MERCHANTPAYMENTID, $merchantPaymentID, $comparison);
	}

	/**
	 * Filter the query on the IsShipped column
	 * 
	 * @param     int|array $isShipped The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByIsShipped($isShipped = null, $comparison = null)
	{
		if (is_array($isShipped)) {
			$useMinMax = false;
			if (isset($isShipped['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISSHIPPED, $isShipped['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isShipped['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::ISSHIPPED, $isShipped['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::ISSHIPPED, $isShipped, $comparison);
	}

	/**
	 * Filter the query on the TrackingNum column
	 * 
	 * @param     string $trackingNum The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByTrackingNum($trackingNum = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($trackingNum)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $trackingNum)) {
				$trackingNum = str_replace('*', '%', $trackingNum);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::TRACKINGNUM, $trackingNum, $comparison);
	}

	/**
	 * Filter the query on the TrackingCarrier column
	 * 
	 * @param     string $trackingCarrier The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByTrackingCarrier($trackingCarrier = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($trackingCarrier)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $trackingCarrier)) {
				$trackingCarrier = str_replace('*', '%', $trackingCarrier);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::TRACKINGCARRIER, $trackingCarrier, $comparison);
	}

	/**
	 * Filter the query on the CRMInvoiceID column
	 * 
	 * @param     int|array $cRMInvoiceID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function filterByCRMInvoiceID($cRMInvoiceID = null, $comparison = null)
	{
		if (is_array($cRMInvoiceID)) {
			$useMinMax = false;
			if (isset($cRMInvoiceID['min'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CRMINVOICEID, $cRMInvoiceID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($cRMInvoiceID['max'])) {
				$this->addUsingAlias(TblclientinvoicesPeer::CRMINVOICEID, $cRMInvoiceID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientinvoicesPeer::CRMINVOICEID, $cRMInvoiceID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblclientinvoices $tblclientinvoices Object to remove from the list of results
	 *
	 * @return    TblclientinvoicesQuery The current query, for fluid interface
	 */
	public function prune($tblclientinvoices = null)
	{
		if ($tblclientinvoices) {
			$this->addUsingAlias(TblclientinvoicesPeer::CLIENTINVOICEID, $tblclientinvoices->getClientInvoiceID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblclientinvoicesQuery
