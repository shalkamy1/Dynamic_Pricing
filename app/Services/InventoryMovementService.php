<?php
namespace App\Services;

use App\Models\InventoryMovement;
use App\Repositories\InventoryMovementRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryMovementService
{
	/**
     * @var InventoryMovementRepository $inventoryMovementRepository
     */
    protected $inventoryMovementRepository;

    /**
     * DummyClass constructor.
     *
     * @param InventoryMovementRepository $inventoryMovementRepository
     */
    public function __construct(InventoryMovementRepository $inventoryMovementRepository)
    {
        $this->inventoryMovementRepository = $inventoryMovementRepository;
    }

    /**
     * Get all inventoryMovementRepository.
     *
     * @return String
     */
    public function getAll()
    {
        return $this->inventoryMovementRepository->all();
    }

    /**
     * Get inventoryMovementRepository by id.
     *
     * @param $id
     * @return String
     */
    public function getById(int $id)
    {
        return $this->inventoryMovementRepository->getById($id);
    }

    /**
     * Validate inventoryMovementRepository data.
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function save(array $data)
    {
        return $this->inventoryMovementRepository->save($data);
    }

    /**
     * Update inventoryMovementRepository data
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $inventoryMovementRepository = $this->inventoryMovementRepository->update($data, $id);
            DB::commit();
            return $inventoryMovementRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update post data');
        }
    }

    /**
     * Delete inventoryMovementRepository by id.
     *
     * @param $id
     * @return String
     */
    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $inventoryMovementRepository = $this->inventoryMovementRepository->delete($id);
            DB::commit();
            return $inventoryMovementRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete post data');
        }
    }

}
