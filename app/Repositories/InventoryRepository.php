<?php
namespace App\Repositories;

use App\Models\Inventory;

class InventoryRepository
{
	 /**
     * @var Inventory
     */
    protected Inventory $inventory;

    /**
     * Inventory constructor.
     *
     * @param Inventory $inventory
     */
    public function __construct(Inventory $inventory)
    {
        $this->inventory = $inventory;
    }

    /**
     * Get all inventory.
     *
     * @return Inventory $inventory
     */
    public function all()
    {
        return $this->inventory->get();
    }

     /**
     * Get inventory by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->inventory->find($id);
    }

    /**
     * Save Inventory
     *
     * @param $data
     * @return Inventory
     */
     public function save(array $data)
    {
        return Inventory::create($data);
    }

     /**
     * Update Inventory
     *
     * @param $data
     * @return Inventory
     */
    public function update(array $data, int $id)
    {
        $inventory = $this->inventory->find($id);
        $inventory->update($data);
        return $inventory;
    }

    /**
     * Delete Inventory
     *
     * @param $data
     * @return Inventory
     */
   	 public function delete(int $id)
    {
        $inventory = $this->inventory->find($id);
        $inventory->delete();
        return $inventory;
    }
}
