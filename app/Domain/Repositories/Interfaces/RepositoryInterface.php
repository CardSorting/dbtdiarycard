<?php

namespace App\Domain\Repositories\Interfaces;

interface RepositoryInterface
{
    /**
     * Get all resources.
     *
     * @param array $columns
     * @return mixed
     */
    public function all($columns = ['*']);

    /**
     * Find a resource by id.
     *
     * @param string $id
     * @param array $columns
     * @return mixed
     */
    public function find($id, $columns = ['*']);

    /**
     * Find a resource by specified field and value.
     *
     * @param string $field
     * @param mixed $value
     * @param array $columns
     * @return mixed
     */
    public function findBy($field, $value, $columns = ['*']);

    /**
     * Find multiple resources by different criteria.
     *
     * @param array $criteria
     * @param array $columns
     * @return mixed
     */
    public function findWhere(array $criteria, $columns = ['*']);

    /**
     * Create a new resource.
     *
     * @param array $data
     * @return mixed
     */
    public function create(array $data);

    /**
     * Update a resource.
     *
     * @param string $id
     * @param array $data
     * @return mixed
     */
    public function update($id, array $data);

    /**
     * Delete a resource.
     *
     * @param string $id
     * @return mixed
     */
    public function delete($id);

    /**
     * Paginate resources.
     *
     * @param int $perPage
     * @param array $columns
     * @return mixed
     */
    public function paginate($perPage = 15, $columns = ['*']);
}
