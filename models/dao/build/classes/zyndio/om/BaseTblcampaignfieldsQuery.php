<?php


/**
 * Base class that represents a query for the 'tblCampaignFields' table.
 *
 * 
 *
 * @method     TblcampaignfieldsQuery orderByCampaignFieldID($order = Criteria::ASC) Order by the CampaignFieldID column
 * @method     TblcampaignfieldsQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TblcampaignfieldsQuery orderByFieldName($order = Criteria::ASC) Order by the FieldName column
 * @method     TblcampaignfieldsQuery orderByFieldDisplayName($order = Criteria::ASC) Order by the FieldDisplayName column
 *
 * @method     TblcampaignfieldsQuery groupByCampaignFieldID() Group by the CampaignFieldID column
 * @method     TblcampaignfieldsQuery groupByCampaignID() Group by the CampaignID column
 * @method     TblcampaignfieldsQuery groupByFieldName() Group by the FieldName column
 * @method     TblcampaignfieldsQuery groupByFieldDisplayName() Group by the FieldDisplayName column
 *
 * @method     TblcampaignfieldsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblcampaignfieldsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblcampaignfieldsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblcampaignfields findOne(PropelPDO $con = null) Return the first Tblcampaignfields matching the query
 * @method     Tblcampaignfields findOneOrCreate(PropelPDO $con = null) Return the first Tblcampaignfields matching the query, or a new Tblcampaignfields object populated from the query conditions when no match is found
 *
 * @method     Tblcampaignfields findOneByCampaignFieldID(int $CampaignFieldID) Return the first Tblcampaignfields filtered by the CampaignFieldID column
 * @method     Tblcampaignfields findOneByCampaignID(int $CampaignID) Return the first Tblcampaignfields filtered by the CampaignID column
 * @method     Tblcampaignfields findOneByFieldName(string $FieldName) Return the first Tblcampaignfields filtered by the FieldName column
 * @method     Tblcampaignfields findOneByFieldDisplayName(string $FieldDisplayName) Return the first Tblcampaignfields filtered by the FieldDisplayName column
 *
 * @method     array findByCampaignFieldID(int $CampaignFieldID) Return Tblcampaignfields objects filtered by the CampaignFieldID column
 * @method     array findByCampaignID(int $CampaignID) Return Tblcampaignfields objects filtered by the CampaignID column
 * @method     array findByFieldName(string $FieldName) Return Tblcampaignfields objects filtered by the FieldName column
 * @method     array findByFieldDisplayName(string $FieldDisplayName) Return Tblcampaignfields objects filtered by the FieldDisplayName column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcampaignfieldsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblcampaignfieldsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblcampaignfields', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblcampaignfieldsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblcampaignfieldsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblcampaignfieldsQuery) {
			return $criteria;
		}
		$query = new TblcampaignfieldsQuery();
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
	 * @return    Tblcampaignfields|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblcampaignfieldsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblcampaignfieldsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblcampaignfieldsPeer::CAMPAIGNFIELDID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblcampaignfieldsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblcampaignfieldsPeer::CAMPAIGNFIELDID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the CampaignFieldID column
	 * 
	 * @param     int|array $campaignFieldID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignfieldsQuery The current query, for fluid interface
	 */
	public function filterByCampaignFieldID($campaignFieldID = null, $comparison = null)
	{
		if (is_array($campaignFieldID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblcampaignfieldsPeer::CAMPAIGNFIELDID, $campaignFieldID, $comparison);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignfieldsQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID)) {
			$useMinMax = false;
			if (isset($campaignID['min'])) {
				$this->addUsingAlias(TblcampaignfieldsPeer::CAMPAIGNID, $campaignID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignID['max'])) {
				$this->addUsingAlias(TblcampaignfieldsPeer::CAMPAIGNID, $campaignID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignfieldsPeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the FieldName column
	 * 
	 * @param     string $fieldName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignfieldsQuery The current query, for fluid interface
	 */
	public function filterByFieldName($fieldName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($fieldName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $fieldName)) {
				$fieldName = str_replace('*', '%', $fieldName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcampaignfieldsPeer::FIELDNAME, $fieldName, $comparison);
	}

	/**
	 * Filter the query on the FieldDisplayName column
	 * 
	 * @param     string $fieldDisplayName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignfieldsQuery The current query, for fluid interface
	 */
	public function filterByFieldDisplayName($fieldDisplayName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($fieldDisplayName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $fieldDisplayName)) {
				$fieldDisplayName = str_replace('*', '%', $fieldDisplayName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcampaignfieldsPeer::FIELDDISPLAYNAME, $fieldDisplayName, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblcampaignfields $tblcampaignfields Object to remove from the list of results
	 *
	 * @return    TblcampaignfieldsQuery The current query, for fluid interface
	 */
	public function prune($tblcampaignfields = null)
	{
		if ($tblcampaignfields) {
			$this->addUsingAlias(TblcampaignfieldsPeer::CAMPAIGNFIELDID, $tblcampaignfields->getCampaignFieldID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblcampaignfieldsQuery
