<?php


/**
 * Base class that represents a query for the 'tblNoteType' table.
 *
 * 
 *
 * @method     TblnotetypeQuery orderByNoteTypeID($order = Criteria::ASC) Order by the NoteTypeID column
 * @method     TblnotetypeQuery orderByNoteTypeDesc($order = Criteria::ASC) Order by the NoteTypeDesc column
 *
 * @method     TblnotetypeQuery groupByNoteTypeID() Group by the NoteTypeID column
 * @method     TblnotetypeQuery groupByNoteTypeDesc() Group by the NoteTypeDesc column
 *
 * @method     TblnotetypeQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblnotetypeQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblnotetypeQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblnotetype findOne(PropelPDO $con = null) Return the first Tblnotetype matching the query
 * @method     Tblnotetype findOneOrCreate(PropelPDO $con = null) Return the first Tblnotetype matching the query, or a new Tblnotetype object populated from the query conditions when no match is found
 *
 * @method     Tblnotetype findOneByNoteTypeID(int $NoteTypeID) Return the first Tblnotetype filtered by the NoteTypeID column
 * @method     Tblnotetype findOneByNoteTypeDesc(string $NoteTypeDesc) Return the first Tblnotetype filtered by the NoteTypeDesc column
 *
 * @method     array findByNoteTypeID(int $NoteTypeID) Return Tblnotetype objects filtered by the NoteTypeID column
 * @method     array findByNoteTypeDesc(string $NoteTypeDesc) Return Tblnotetype objects filtered by the NoteTypeDesc column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblnotetypeQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblnotetypeQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblnotetype', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblnotetypeQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblnotetypeQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblnotetypeQuery) {
			return $criteria;
		}
		$query = new TblnotetypeQuery();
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
	 * @return    Tblnotetype|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblnotetypePeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblnotetypeQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblnotetypePeer::NOTETYPEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblnotetypeQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblnotetypePeer::NOTETYPEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the NoteTypeID column
	 * 
	 * @param     int|array $noteTypeID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblnotetypeQuery The current query, for fluid interface
	 */
	public function filterByNoteTypeID($noteTypeID = null, $comparison = null)
	{
		if (is_array($noteTypeID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblnotetypePeer::NOTETYPEID, $noteTypeID, $comparison);
	}

	/**
	 * Filter the query on the NoteTypeDesc column
	 * 
	 * @param     string $noteTypeDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblnotetypeQuery The current query, for fluid interface
	 */
	public function filterByNoteTypeDesc($noteTypeDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($noteTypeDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $noteTypeDesc)) {
				$noteTypeDesc = str_replace('*', '%', $noteTypeDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblnotetypePeer::NOTETYPEDESC, $noteTypeDesc, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblnotetype $tblnotetype Object to remove from the list of results
	 *
	 * @return    TblnotetypeQuery The current query, for fluid interface
	 */
	public function prune($tblnotetype = null)
	{
		if ($tblnotetype) {
			$this->addUsingAlias(TblnotetypePeer::NOTETYPEID, $tblnotetype->getNoteTypeID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblnotetypeQuery
