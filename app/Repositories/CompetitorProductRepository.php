<?php
namespace App\Repositories;

use App\Models\CompetitorProduct;

class CompetitorProductRepository
{
	 /**
     * @var CompetitorProduct
     */
    protected CompetitorProduct $competitorProduct;

    /**
     * CompetitorProduct constructor.
     *
     * @param CompetitorProduct $competitorProduct
     */
    public function __construct(CompetitorProduct $competitorProduct)
    {
        $this->competitorProduct = $competitorProduct;
    }

    /**
     * Get all competitorProduct.
     *
     * @return CompetitorProduct $competitorProduct
     */
    public function all()
    {
        return $this->competitorProduct->get();
    }

     /**
     * Get competitorProduct by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->competitorProduct->find($id);
    }

    /**
     * Save CompetitorProduct
     *
     * @param $data
     * @return CompetitorProduct
     */
     public function save(array $data)
    {
        return CompetitorProduct::create($data);
    }

     /**
     * Update CompetitorProduct
     *
     * @param $data
     * @return CompetitorProduct
     */
    public function update(array $data, int $id)
    {
        $competitorProduct = $this->competitorProduct->find($id);
        $competitorProduct->update($data);
        return $competitorProduct;
    }

    /**
     * Delete CompetitorProduct
     *
     * @param $data
     * @return CompetitorProduct
     */
   	 public function delete(int $id)
    {
        $competitorProduct = $this->competitorProduct->find($id);
        $competitorProduct->delete();
        return $competitorProduct;
    }
}
