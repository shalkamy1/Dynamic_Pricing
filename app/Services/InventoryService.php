<?php
namespace App\Services;

use App\Models\Inventory;
use App\Repositories\InventoryRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
	/**
     * @var InventoryRepository $inventoryRepository
     */
    protected $inventoryRepository;

    /**
     * DummyClass constructor.
     *
     * @param InventoryRepository $inventoryRepository
     */
    public function __construct(InventoryRepository $inventoryRepository)
    {
        $this->inventoryRepository = $inventoryRepository;
    }

    /**
     * Get all inventoryRepository.
     *
     * @return String
     */
    public function getAll()
    {
        return $this->inventoryRepository->all();
    }

    /**
     * Get inventoryRepository by id.
     *
     * @param $id
     * @return String
     */
    public function getById(int $id)
    {
        return $this->inventoryRepository->getById($id);
    }

    /**
     * Validate inventoryRepository data.
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function save(array $data)
    {
        return $this->inventoryRepository->save($data);
    }

    /**
     * Update inventoryRepository data
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $inventoryRepository = $this->inventoryRepository->update($data, $id);
            DB::commit();
            return $inventoryRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update post data');
        }
    }

    /**
     * Delete inventoryRepository by id.
     *
     * @param $id
     * @return String
     */
    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $inventoryRepository = $this->inventoryRepository->delete($id);
            DB::commit();
            return $inventoryRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete post data');
        }
    }

}
