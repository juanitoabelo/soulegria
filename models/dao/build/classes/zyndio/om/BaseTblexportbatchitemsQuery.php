<?php


/**
 * Base class that represents a query for the 'tblExportBatchItems' table.
 *
 * 
 *
 * @method     TblexportbatchitemsQuery orderByExportBatchItemID($order = Criteria::ASC) Order by the ExportBatchItemID column
 * @method     TblexportbatchitemsQuery orderByExportBatchID($order = Criteria::ASC) Order by the ExportBatchID column
 * @method     TblexportbatchitemsQuery orderByLeadID($order = Criteria::ASC) Order by the LeadID column
 * @method     TblexportbatchitemsQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 *
 * @method     TblexportbatchitemsQuery groupByExportBatchItemID() Group by the ExportBatchItemID column
 * @method     TblexportbatchitemsQuery groupByExportBatchID() Group by the ExportBatchID column
 * @method     TblexportbatchitemsQuery groupByLeadID() Group by the LeadID column
 * @method     TblexportbatchitemsQuery groupByClientID() Group by the ClientID column
 *
 * @method     TblexportbatchitemsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblexportbatchitemsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblexportbatchitemsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblexportbatchitems findOne(PropelPDO $con = null) Return the first Tblexportbatchitems matching the query
 * @method     Tblexportbatchitems findOneOrCreate(PropelPDO $con = null) Return the first Tblexportbatchitems matching the query, or a new Tblexportbatchitems object populated from the query conditions when no match is found
 *
 * @method     Tblexportbatchitems findOneByExportBatchItemID(int $ExportBatchItemID) Return the first Tblexportbatchitems filtered by the ExportBatchItemID column
 * @method     Tblexportbatchitems findOneByExportBatchID(int $ExportBatchID) Return the first Tblexportbatchitems filtered by the ExportBatchID column
 * @method     Tblexportbatchitems findOneByLeadID(int $LeadID) Return the first Tblexportbatchitems filtered by the LeadID column
 * @method     Tblexportbatchitems findOneByClientID(int $ClientID) Return the first Tblexportbatchitems filtered by the ClientID column
 *
 * @method     array findByExportBatchItemID(int $ExportBatchItemID) Return Tblexportbatchitems objects filtered by the ExportBatchItemID column
 * @method     array findByExportBatchID(int $ExportBatchID) Return Tblexportbatchitems objects filtered by the ExportBatchID column
 * @method     array findByLeadID(int $LeadID) Return Tblexportbatchitems objects filtered by the LeadID column
 * @method     array findByClientID(int $ClientID) Return Tblexportbatchitems objects filtered by the ClientID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblexportbatchitemsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblexportbatchitemsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblexportbatchitems', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblexportbatchitemsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblexportbatchitemsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblexportbatchitemsQuery) {
			return $criteria;
		}
		$query = new TblexportbatchitemsQuery();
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
	 * @return    Tblexportbatchitems|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblexportbatchitemsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblexportbatchitemsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblexportbatchitemsPeer::EXPORTBATCHITEMID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblexportbatchitemsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblexportbatchitemsPeer::EXPORTBATCHITEMID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ExportBatchItemID column
	 * 
	 * @param     int|array $exportBatchItemID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchitemsQuery The current query, for fluid interface
	 */
	public function filterByExportBatchItemID($exportBatchItemID = null, $comparison = null)
	{
		if (is_array($exportBatchItemID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblexportbatchitemsPeer::EXPORTBATCHITEMID, $exportBatchItemID, $comparison);
	}

	/**
	 * Filter the query on the ExportBatchID column
	 * 
	 * @param     int|array $exportBatchID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchitemsQuery The current query, for fluid interface
	 */
	public function filterByExportBatchID($exportBatchID = null, $comparison = null)
	{
		if (is_array($exportBatchID)) {
			$useMinMax = false;
			if (isset($exportBatchID['min'])) {
				$this->addUsingAlias(TblexportbatchitemsPeer::EXPORTBATCHID, $exportBatchID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($exportBatchID['max'])) {
				$this->addUsingAlias(TblexportbatchitemsPeer::EXPORTBATCHID, $exportBatchID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblexportbatchitemsPeer::EXPORTBATCHID, $exportBatchID, $comparison);
	}

	/**
	 * Filter the query on the LeadID column
	 * 
	 * @param     int|array $leadID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchitemsQuery The current query, for fluid interface
	 */
	public function filterByLeadID($leadID = null, $comparison = null)
	{
		if (is_array($leadID)) {
			$useMinMax = false;
			if (isset($leadID['min'])) {
				$this->addUsingAlias(TblexportbatchitemsPeer::LEADID, $leadID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($leadID['max'])) {
				$this->addUsingAlias(TblexportbatchitemsPeer::LEADID, $leadID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblexportbatchitemsPeer::LEADID, $leadID, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchitemsQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(TblexportbatchitemsPeer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(TblexportbatchitemsPeer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblexportbatchitemsPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblexportbatchitems $tblexportbatchitems Object to remove from the list of results
	 *
	 * @return    TblexportbatchitemsQuery The current query, for fluid interface
	 */
	public function prune($tblexportbatchitems = null)
	{
		if ($tblexportbatchitems) {
			$this->addUsingAlias(TblexportbatchitemsPeer::EXPORTBATCHITEMID, $tblexportbatchitems->getExportBatchItemID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblexportbatchitemsQuery
