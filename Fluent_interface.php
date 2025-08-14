<?php
class QueryBuilder
{
    public array $select = [];
    public array $from = [];
    public array $where = [];

    public function select(array $select): QueryBuilder
    {
        $this->select = $select;
        return $this;
    }

    public function from( $from): QueryBuilder
    {
        $this->from[] = $from;
        return $this;
    }

    public function where(array $where): QueryBuilder
    {
        $this->where = $where;
        return $this;
    }

    public function getSelect(): string
    {
        return sprintf('SELECT %s FROM %s WHERE %s',
            join(', ', $this->select),
            join(', ', $this->from),
            join(' AND ', $this->where));
    }
}

$queryBuilder = new QueryBuilder();
$query = $queryBuilder
    ->select(['title', 'id'])
    ->from('posts')
    ->where(['view > 20'])
    ->getSelect();

var_dump($query);