<?php
namespace App\Services;

use App\Models\Retailer;
use App\Repositories\RetailerRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RetailerService
{
	/**
     * @var RetailerRepository $retailerRepository
     */
    protected $retailerRepository;

    /**
     * DummyClass constructor.
     *
     * @param RetailerRepository $retailerRepository
     */
    public function __construct(RetailerRepository $retailerRepository)
    {
        $this->retailerRepository = $retailerRepository;
    }

    /**
     * Get all retailerRepository.
     *
     * @return String
     */
    public function getAll()
    {
        return $this->retailerRepository->all();
    }

    /**
     * Get retailerRepository by id.
     *
     * @param $id
     * @return String
     */
    public function getById(int $id)
    {
        return $this->retailerRepository->getById($id);
    }

    /**
     * Validate retailerRepository data.
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function save(array $data)
    {
        return $this->retailerRepository->save($data);
    }

    /**
     * Update retailerRepository data
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $retailerRepository = $this->retailerRepository->update($data, $id);
            DB::commit();
            return $retailerRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update post data');
        }
    }

    /**
     * Delete retailerRepository by id.
     *
     * @param $id
     * @return String
     */
    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $retailerRepository = $this->retailerRepository->delete($id);
            DB::commit();
            return $retailerRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete post data');
        }
    }

}
