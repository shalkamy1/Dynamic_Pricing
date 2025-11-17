<?php
namespace App\Services;

use App\Models\PricingRecommendation;
use App\Repositories\PricingRecommendationRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PricingRecommendationService
{
	/**
     * @var PricingRecommendationRepository $pricingRecommendationRepository
     */
    protected $pricingRecommendationRepository;

    /**
     * DummyClass constructor.
     *
     * @param PricingRecommendationRepository $pricingRecommendationRepository
     */
    public function __construct(PricingRecommendationRepository $pricingRecommendationRepository)
    {
        $this->pricingRecommendationRepository = $pricingRecommendationRepository;
    }

    /**
     * Get all pricingRecommendationRepository.
     *
     * @return String
     */
    public function getAll()
    {
        return $this->pricingRecommendationRepository->all();
    }

    /**
     * Get pricingRecommendationRepository by id.
     *
     * @param $id
     * @return String
     */
    public function getById(int $id)
    {
        return $this->pricingRecommendationRepository->getById($id);
    }

    /**
     * Validate pricingRecommendationRepository data.
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function save(array $data)
    {
        return $this->pricingRecommendationRepository->save($data);
    }

    /**
     * Update pricingRecommendationRepository data
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $pricingRecommendationRepository = $this->pricingRecommendationRepository->update($data, $id);
            DB::commit();
            return $pricingRecommendationRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update post data');
        }
    }

    /**
     * Delete pricingRecommendationRepository by id.
     *
     * @param $id
     * @return String
     */
    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $pricingRecommendationRepository = $this->pricingRecommendationRepository->delete($id);
            DB::commit();
            return $pricingRecommendationRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete post data');
        }
    }

}
