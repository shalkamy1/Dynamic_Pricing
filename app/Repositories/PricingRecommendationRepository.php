<?php
namespace App\Repositories;

use App\Models\PricingRecommendation;

class PricingRecommendationRepository
{
	 /**
     * @var PricingRecommendation
     */
    protected PricingRecommendation $pricingRecommendation;

    /**
     * PricingRecommendation constructor.
     *
     * @param PricingRecommendation $pricingRecommendation
     */
    public function __construct(PricingRecommendation $pricingRecommendation)
    {
        $this->pricingRecommendation = $pricingRecommendation;
    }

    /**
     * Get all pricingRecommendation.
     *
     * @return PricingRecommendation $pricingRecommendation
     */
    public function all()
    {
        return $this->pricingRecommendation->get();
    }

     /**
     * Get pricingRecommendation by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->pricingRecommendation->find($id);
    }

    /**
     * Save PricingRecommendation
     *
     * @param $data
     * @return PricingRecommendation
     */
     public function save(array $data)
    {
        return PricingRecommendation::create($data);
    }

     /**
     * Update PricingRecommendation
     *
     * @param $data
     * @return PricingRecommendation
     */
    public function update(array $data, int $id)
    {
        $pricingRecommendation = $this->pricingRecommendation->find($id);
        $pricingRecommendation->update($data);
        return $pricingRecommendation;
    }

    /**
     * Delete PricingRecommendation
     *
     * @param $data
     * @return PricingRecommendation
     */
   	 public function delete(int $id)
    {
        $pricingRecommendation = $this->pricingRecommendation->find($id);
        $pricingRecommendation->delete();
        return $pricingRecommendation;
    }
}
