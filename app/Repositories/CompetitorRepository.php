<?php
namespace App\Repositories;

use App\Models\Competitor;

class CompetitorRepository
{
	 /**
     * @var Competitor
     */
    protected Competitor $competitor;

    /**
     * Competitor constructor.
     *
     * @param Competitor $competitor
     */
    public function __construct(Competitor $competitor)
    {
        $this->competitor = $competitor;
    }

    /**
     * Get all competitor.
     *
     * @return Competitor $competitor
     */
    public function all()
    {
        return $this->competitor->get();
    }

     /**
     * Get competitor by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->competitor->find($id);
    }

    /**
     * Save Competitor
     *
     * @param $data
     * @return Competitor
     */
     public function save(array $data)
    {
        return Competitor::create($data);
    }

     /**
     * Update Competitor
     *
     * @param $data
     * @return Competitor
     */
    public function update(array $data, int $id)
    {
        $competitor = $this->competitor->find($id);
        $competitor->update($data);
        return $competitor;
    }

    /**
     * Delete Competitor
     *
     * @param $data
     * @return Competitor
     */
   	 public function delete(int $id)
    {
        $competitor = $this->competitor->find($id);
        $competitor->delete();
        return $competitor;
    }
}
