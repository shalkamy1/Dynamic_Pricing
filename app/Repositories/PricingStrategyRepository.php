<?php
namespace App\Repositories;

use App\Models\PricingStrategy;

class PricingStrategyRepository
{
	 /**
     * @var PricingStrategy
     */
    protected PricingStrategy $pricingStrategy;

    /**
     * PricingStrategy constructor.
     *
     * @param PricingStrategy $pricingStrategy
     */
    public function __construct(PricingStrategy $pricingStrategy)
    {
        $this->pricingStrategy = $pricingStrategy;
    }

    /**
     * Get all pricingStrategy.
     *
     * @return PricingStrategy $pricingStrategy
     */
    public function all()
    {
        return $this->pricingStrategy->get();
    }

     /**
     * Get pricingStrategy by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->pricingStrategy->find($id);
    }

    /**
     * Save PricingStrategy
     *
     * @param $data
     * @return PricingStrategy
     */
     public function save(array $data)
    {
        return PricingStrategy::create($data);
    }

     /**
     * Update PricingStrategy
     *
     * @param $data
     * @return PricingStrategy
     */
    public function update(array $data, int $id)
    {
        $pricingStrategy = $this->pricingStrategy->find($id);
        $pricingStrategy->update($data);
        return $pricingStrategy;
    }

    /**
     * Delete PricingStrategy
     *
     * @param $data
     * @return PricingStrategy
     */
   	 public function delete(int $id)
    {
        $pricingStrategy = $this->pricingStrategy->find($id);
        $pricingStrategy->delete();
        return $pricingStrategy;
    }
}
