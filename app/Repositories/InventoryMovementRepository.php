<?php
namespace App\Repositories;

use App\Models\InventoryMovement;

class InventoryMovementRepository
{
	 /**
     * @var InventoryMovement
     */
    protected InventoryMovement $inventoryMovement;

    /**
     * InventoryMovement constructor.
     *
     * @param InventoryMovement $inventoryMovement
     */
    public function __construct(InventoryMovement $inventoryMovement)
    {
        $this->inventoryMovement = $inventoryMovement;
    }

    /**
     * Get all inventoryMovement.
     *
     * @return InventoryMovement $inventoryMovement
     */
    public function all()
    {
        return $this->inventoryMovement->get();
    }

     /**
     * Get inventoryMovement by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->inventoryMovement->find($id);
    }

    /**
     * Save InventoryMovement
     *
     * @param $data
     * @return InventoryMovement
     */
     public function save(array $data)
    {
        return InventoryMovement::create($data);
    }

     /**
     * Update InventoryMovement
     *
     * @param $data
     * @return InventoryMovement
     */
    public function update(array $data, int $id)
    {
        $inventoryMovement = $this->inventoryMovement->find($id);
        $inventoryMovement->update($data);
        return $inventoryMovement;
    }

    /**
     * Delete InventoryMovement
     *
     * @param $data
     * @return InventoryMovement
     */
   	 public function delete(int $id)
    {
        $inventoryMovement = $this->inventoryMovement->find($id);
        $inventoryMovement->delete();
        return $inventoryMovement;
    }
}
