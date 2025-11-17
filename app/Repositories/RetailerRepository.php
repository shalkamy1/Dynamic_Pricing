<?php
namespace App\Repositories;

use App\Models\Retailer;

class RetailerRepository
{
	 /**
     * @var Retailer
     */
    protected Retailer $retailer;

    /**
     * Retailer constructor.
     *
     * @param Retailer $retailer
     */
    public function __construct(Retailer $retailer)
    {
        $this->retailer = $retailer;
    }

    /**
     * Get all retailer.
     *
     * @return Retailer $retailer
     */
    public function all()
    {
        return $this->retailer->get();
    }

     /**
     * Get retailer by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->retailer->find($id);
    }

    /**
     * Save Retailer
     *
     * @param $data
     * @return Retailer
     */
     public function save(array $data)
    {
        return Retailer::create($data);
    }

     /**
     * Update Retailer
     *
     * @param $data
     * @return Retailer
     */
    public function update(array $data, int $id)
    {
        $retailer = $this->retailer->find($id);
        $retailer->update($data);
        return $retailer;
    }

    /**
     * Delete Retailer
     *
     * @param $data
     * @return Retailer
     */
   	 public function delete(int $id)
    {
        $retailer = $this->retailer->find($id);
        $retailer->delete();
        return $retailer;
    }
}
