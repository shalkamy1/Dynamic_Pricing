<?php
namespace App\Services;

use App\Models\Competitor;
use App\Repositories\CompetitorRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CompetitorService
{
	/**
     * @var CompetitorRepository $competitorRepository
     */
    protected $competitorRepository;

    /**
     * DummyClass constructor.
     *
     * @param CompetitorRepository $competitorRepository
     */
    public function __construct(CompetitorRepository $competitorRepository)
    {
        $this->competitorRepository = $competitorRepository;
    }

    /**
     * Get all competitorRepository.
     *
     * @return String
     */
    public function getAll()
    {
        return $this->competitorRepository->all();
    }

    /**
     * Get competitorRepository by id.
     *
     * @param $id
     * @return String
     */
    public function getById(int $id)
    {
        return $this->competitorRepository->getById($id);
    }

    /**
     * Validate competitorRepository data.
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function save(array $data)
    {
        return $this->competitorRepository->save($data);
    }

    /**
     * Update competitorRepository data
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $competitorRepository = $this->competitorRepository->update($data, $id);
            DB::commit();
            return $competitorRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update post data');
        }
    }

    /**
     * Delete competitorRepository by id.
     *
     * @param $id
     * @return String
     */
    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $competitorRepository = $this->competitorRepository->delete($id);
            DB::commit();
            return $competitorRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete post data');
        }
    }

}
