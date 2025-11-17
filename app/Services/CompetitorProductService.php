<?php
namespace App\Services;

use App\Models\CompetitorProduct;
use App\Repositories\CompetitorProductRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CompetitorProductService
{
	/**
     * @var CompetitorProductRepository $competitorProductRepository
     */
    protected $competitorProductRepository;

    /**
     * DummyClass constructor.
     *
     * @param CompetitorProductRepository $competitorProductRepository
     */
    public function __construct(CompetitorProductRepository $competitorProductRepository)
    {
        $this->competitorProductRepository = $competitorProductRepository;
    }

    /**
     * Get all competitorProductRepository.
     *
     * @return String
     */
    public function getAll()
    {
        return $this->competitorProductRepository->all();
    }

    /**
     * Get competitorProductRepository by id.
     *
     * @param $id
     * @return String
     */
    public function getById(int $id)
    {
        return $this->competitorProductRepository->getById($id);
    }

    /**
     * Validate competitorProductRepository data.
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function save(array $data)
    {
        return $this->competitorProductRepository->save($data);
    }

    /**
     * Update competitorProductRepository data
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $competitorProductRepository = $this->competitorProductRepository->update($data, $id);
            DB::commit();
            return $competitorProductRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update post data');
        }
    }

    /**
     * Delete competitorProductRepository by id.
     *
     * @param $id
     * @return String
     */
    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $competitorProductRepository = $this->competitorProductRepository->delete($id);
            DB::commit();
            return $competitorProductRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete post data');
        }
    }

}
