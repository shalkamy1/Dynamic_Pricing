<?php
namespace App\Repositories;

use App\Models\CompetitorPriceHistory;

class CompetitorPriceHistoryRepository
{
	 /**
     * @var CompetitorPriceHistory
     */
    protected CompetitorPriceHistory $competitorPriceHistory;

    /**
     * CompetitorPriceHistory constructor.
     *
     * @param CompetitorPriceHistory $competitorPriceHistory
     */
    public function __construct(CompetitorPriceHistory $competitorPriceHistory)
    {
        $this->competitorPriceHistory = $competitorPriceHistory;
    }

    /**
     * Get all competitorPriceHistory.
     *
     * @return CompetitorPriceHistory $competitorPriceHistory
     */
    public function all()
    {
        return $this->competitorPriceHistory->get();
    }

     /**
     * Get competitorPriceHistory by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->competitorPriceHistory->find($id);
    }

    /**
     * Save CompetitorPriceHistory
     *
     * @param $data
     * @return CompetitorPriceHistory
     */
     public function save(array $data)
    {
        return CompetitorPriceHistory::create($data);
    }

     /**
     * Update CompetitorPriceHistory
     *
     * @param $data
     * @return CompetitorPriceHistory
     */
    public function update(array $data, int $id)
    {
        $competitorPriceHistory = $this->competitorPriceHistory->find($id);
        $competitorPriceHistory->update($data);
        return $competitorPriceHistory;
    }

    /**
     * Delete CompetitorPriceHistory
     *
     * @param $data
     * @return CompetitorPriceHistory
     */
   	 public function delete(int $id)
    {
        $competitorPriceHistory = $this->competitorPriceHistory->find($id);
        $competitorPriceHistory->delete();
        return $competitorPriceHistory;
    }
}
