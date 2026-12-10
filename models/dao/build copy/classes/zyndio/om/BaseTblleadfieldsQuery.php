<?php


/**
 * Base class that represents a query for the 'tblLeadFields' table.
 *
 * 
 *
 * @method     TblleadfieldsQuery orderByLeadFieldID($order = Criteria::ASC) Order by the LeadFieldID column
 * @method     TblleadfieldsQuery orderByLeadID($order = Criteria::ASC) Order by the LeadID column
 * @method     TblleadfieldsQuery orderByFieldID($order = Criteria::ASC) Order by the FieldID column
 * @method     TblleadfieldsQuery orderByFieldValue($order = Criteria::ASC) Order by the FieldValue column
 *
 * @method     TblleadfieldsQuery groupByLeadFieldID() Group by the LeadFieldID column
 * @method     TblleadfieldsQuery groupByLeadID() Group by the LeadID column
 * @method     TblleadfieldsQuery groupByFieldID() Group by the FieldID column
 * @method     TblleadfieldsQuery groupByFieldValue() Group by the FieldValue column
 *
 * @method     TblleadfieldsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblleadfieldsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblleadfieldsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblleadfields findOne(PropelPDO $con = null) Return the first Tblleadfields matching the query
 * @method     Tblleadfields findOneOrCreate(PropelPDO $con = null) Return the first Tblleadfields matching the query, or a new Tblleadfields object populated from the query conditions when no match is found
 *
 * @method     Tblleadfields findOneByLeadFieldID(int $LeadFieldID) Return the first Tblleadfields filtered by the LeadFieldID column
 * @method     Tblleadfields findOneByLeadID(int $LeadID) Return the first Tblleadfields filtered by the LeadID column
 * @method     Tblleadfields findOneByFieldID(int $FieldID) Return the first Tblleadfields filtered by the FieldID column
 * @method     Tblleadfields findOneByFieldValue(string $FieldValue) Return the first Tblleadfields filtered by the FieldValue column
 *
 * @method     array findByLeadFieldID(int $LeadFieldID) Return Tblleadfields objects filtered by the LeadFieldID column
 * @method     array findByLeadID(int $LeadID) Return Tblleadfields objects filtered by the LeadID column
 * @method     array findByFieldID(int $FieldID) Return Tblleadfields objects filtered by the FieldID column
 * @method     array findByFieldValue(string $FieldValue) Return Tblleadfields objects filtered by the FieldValue column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblleadfieldsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblleadfieldsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblleadfields', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblleadfieldsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblleadfieldsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblleadfieldsQuery) {
			return $criteria;
		}
		$query = new TblleadfieldsQuery();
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
	 * @return    Tblleadfields|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblleadfieldsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblleadfieldsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblleadfieldsPeer::LEADFIELDID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblleadfieldsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblleadfieldsPeer::LEADFIELDID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the LeadFieldID column
	 * 
	 * @param     int|array $leadFieldID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadfieldsQuery The current query, for fluid interface
	 */
	public function filterByLeadFieldID($leadFieldID = null, $comparison = null)
	{
		if (is_array($leadFieldID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblleadfieldsPeer::LEADFIELDID, $leadFieldID, $comparison);
	}

	/**
	 * Filter the query on the LeadID column
	 * 
	 * @param     int|array $leadID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadfieldsQuery The current query, for fluid interface
	 */
	public function filterByLeadID($leadID = null, $comparison = null)
	{
		if (is_array($leadID)) {
			$useMinMax = false;
			if (isset($leadID['min'])) {
				$this->addUsingAlias(TblleadfieldsPeer::LEADID, $leadID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($leadID['max'])) {
				$this->addUsingAlias(TblleadfieldsPeer::LEADID, $leadID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadfieldsPeer::LEADID, $leadID, $comparison);
	}

	/**
	 * Filter the query on the FieldID column
	 * 
	 * @param     int|array $fieldID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadfieldsQuery The current query, for fluid interface
	 */
	public function filterByFieldID($fieldID = null, $comparison = null)
	{
		if (is_array($fieldID)) {
			$useMinMax = false;
			if (isset($fieldID['min'])) {
				$this->addUsingAlias(TblleadfieldsPeer::FIELDID, $fieldID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($fieldID['max'])) {
				$this->addUsingAlias(TblleadfieldsPeer::FIELDID, $fieldID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadfieldsPeer::FIELDID, $fieldID, $comparison);
	}

	/**
	 * Filter the query on the FieldValue column
	 * 
	 * @param     string $fieldValue The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadfieldsQuery The current query, for fluid interface
	 */
	public function filterByFieldValue($fieldValue = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($fieldValue)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $fieldValue)) {
				$fieldValue = str_replace('*', '%', $fieldValue);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadfieldsPeer::FIELDVALUE, $fieldValue, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblleadfields $tblleadfields Object to remove from the list of results
	 *
	 * @return    TblleadfieldsQuery The current query, for fluid interface
	 */
	public function prune($tblleadfields = null)
	{
		if ($tblleadfields) {
			$this->addUsingAlias(TblleadfieldsPeer::LEADFIELDID, $tblleadfields->getLeadFieldID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblleadfieldsQuery
