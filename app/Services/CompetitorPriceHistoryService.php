<?php
namespace App\Services;

use App\Models\CompetitorPriceHistory;
use App\Repositories\CompetitorPriceHistoryRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CompetitorPriceHistoryService
{
	/**
     * @var CompetitorPriceHistoryRepository $competitorPriceHistoryRepository
     */
    protected $competitorPriceHistoryRepository;

    /**
     * DummyClass constructor.
     *
     * @param CompetitorPriceHistoryRepository $competitorPriceHistoryRepository
     */
    public function __construct(CompetitorPriceHistoryRepository $competitorPriceHistoryRepository)
    {
        $this->competitorPriceHistoryRepository = $competitorPriceHistoryRepository;
    }

    /**
     * Get all competitorPriceHistoryRepository.
     *
     * @return String
     */
    public function getAll()
    {
        return $this->competitorPriceHistoryRepository->all();
    }

    /**
     * Get competitorPriceHistoryRepository by id.
     *
     * @param $id
     * @return String
     */
    public function getById(int $id)
    {
        return $this->competitorPriceHistoryRepository->getById($id);
    }

    /**
     * Validate competitorPriceHistoryRepository data.
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function save(array $data)
    {
        return $this->competitorPriceHistoryRepository->save($data);
    }

    /**
     * Update competitorPriceHistoryRepository data
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $competitorPriceHistoryRepository = $this->competitorPriceHistoryRepository->update($data, $id);
            DB::commit();
            return $competitorPriceHistoryRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update post data');
        }
    }

    /**
     * Delete competitorPriceHistoryRepository by id.
     *
     * @param $id
     * @return String
     */
    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $competitorPriceHistoryRepository = $this->competitorPriceHistoryRepository->delete($id);
            DB::commit();
            return $competitorPriceHistoryRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete post data');
        }
    }

}
