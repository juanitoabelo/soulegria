<?php


/**
 * Base class that represents a query for the 'tblExportBatch' table.
 *
 * 
 *
 * @method     TblexportbatchQuery orderByExportBatchID($order = Criteria::ASC) Order by the ExportBatchID column
 * @method     TblexportbatchQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblexportbatchQuery orderByCreatedBy($order = Criteria::ASC) Order by the CreatedBy column
 * @method     TblexportbatchQuery orderBySentTo($order = Criteria::ASC) Order by the SentTo column
 * @method     TblexportbatchQuery orderByExportCount($order = Criteria::ASC) Order by the ExportCount column
 * @method     TblexportbatchQuery orderByExportType($order = Criteria::ASC) Order by the ExportType column
 *
 * @method     TblexportbatchQuery groupByExportBatchID() Group by the ExportBatchID column
 * @method     TblexportbatchQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblexportbatchQuery groupByCreatedBy() Group by the CreatedBy column
 * @method     TblexportbatchQuery groupBySentTo() Group by the SentTo column
 * @method     TblexportbatchQuery groupByExportCount() Group by the ExportCount column
 * @method     TblexportbatchQuery groupByExportType() Group by the ExportType column
 *
 * @method     TblexportbatchQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblexportbatchQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblexportbatchQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblexportbatch findOne(PropelPDO $con = null) Return the first Tblexportbatch matching the query
 * @method     Tblexportbatch findOneOrCreate(PropelPDO $con = null) Return the first Tblexportbatch matching the query, or a new Tblexportbatch object populated from the query conditions when no match is found
 *
 * @method     Tblexportbatch findOneByExportBatchID(int $ExportBatchID) Return the first Tblexportbatch filtered by the ExportBatchID column
 * @method     Tblexportbatch findOneByCreatedDate(string $CreatedDate) Return the first Tblexportbatch filtered by the CreatedDate column
 * @method     Tblexportbatch findOneByCreatedBy(int $CreatedBy) Return the first Tblexportbatch filtered by the CreatedBy column
 * @method     Tblexportbatch findOneBySentTo(string $SentTo) Return the first Tblexportbatch filtered by the SentTo column
 * @method     Tblexportbatch findOneByExportCount(string $ExportCount) Return the first Tblexportbatch filtered by the ExportCount column
 * @method     Tblexportbatch findOneByExportType(string $ExportType) Return the first Tblexportbatch filtered by the ExportType column
 *
 * @method     array findByExportBatchID(int $ExportBatchID) Return Tblexportbatch objects filtered by the ExportBatchID column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblexportbatch objects filtered by the CreatedDate column
 * @method     array findByCreatedBy(int $CreatedBy) Return Tblexportbatch objects filtered by the CreatedBy column
 * @method     array findBySentTo(string $SentTo) Return Tblexportbatch objects filtered by the SentTo column
 * @method     array findByExportCount(string $ExportCount) Return Tblexportbatch objects filtered by the ExportCount column
 * @method     array findByExportType(string $ExportType) Return Tblexportbatch objects filtered by the ExportType column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblexportbatchQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblexportbatchQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblexportbatch', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblexportbatchQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblexportbatchQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblexportbatchQuery) {
			return $criteria;
		}
		$query = new TblexportbatchQuery();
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
	 * @return    Tblexportbatch|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblexportbatchPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblexportbatchPeer::EXPORTBATCHID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblexportbatchPeer::EXPORTBATCHID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ExportBatchID column
	 * 
	 * @param     int|array $exportBatchID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function filterByExportBatchID($exportBatchID = null, $comparison = null)
	{
		if (is_array($exportBatchID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblexportbatchPeer::EXPORTBATCHID, $exportBatchID, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblexportbatchPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblexportbatchPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblexportbatchPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the CreatedBy column
	 * 
	 * @param     int|array $createdBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function filterByCreatedBy($createdBy = null, $comparison = null)
	{
		if (is_array($createdBy)) {
			$useMinMax = false;
			if (isset($createdBy['min'])) {
				$this->addUsingAlias(TblexportbatchPeer::CREATEDBY, $createdBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdBy['max'])) {
				$this->addUsingAlias(TblexportbatchPeer::CREATEDBY, $createdBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblexportbatchPeer::CREATEDBY, $createdBy, $comparison);
	}

	/**
	 * Filter the query on the SentTo column
	 * 
	 * @param     string $sentTo The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function filterBySentTo($sentTo = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($sentTo)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $sentTo)) {
				$sentTo = str_replace('*', '%', $sentTo);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblexportbatchPeer::SENTTO, $sentTo, $comparison);
	}

	/**
	 * Filter the query on the ExportCount column
	 * 
	 * @param     string $exportCount The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function filterByExportCount($exportCount = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($exportCount)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $exportCount)) {
				$exportCount = str_replace('*', '%', $exportCount);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblexportbatchPeer::EXPORTCOUNT, $exportCount, $comparison);
	}

	/**
	 * Filter the query on the ExportType column
	 * 
	 * @param     string $exportType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function filterByExportType($exportType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($exportType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $exportType)) {
				$exportType = str_replace('*', '%', $exportType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblexportbatchPeer::EXPORTTYPE, $exportType, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblexportbatch $tblexportbatch Object to remove from the list of results
	 *
	 * @return    TblexportbatchQuery The current query, for fluid interface
	 */
	public function prune($tblexportbatch = null)
	{
		if ($tblexportbatch) {
			$this->addUsingAlias(TblexportbatchPeer::EXPORTBATCHID, $tblexportbatch->getExportBatchID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblexportbatchQuery
