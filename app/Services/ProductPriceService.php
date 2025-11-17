<?php
namespace App\Services;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Repositories\ProductPriceRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProductPriceService
{
	/**
     * @var ProductPriceRepository $productPriceRepository
     */
    protected $productPriceRepository;

    /**
     * DummyClass constructor.
     *
     * @param ProductPriceRepository $productPriceRepository
     */
    public function __construct(ProductPriceRepository $productPriceRepository)
    {
        $this->productPriceRepository = $productPriceRepository;
    }

    /**
     * Get all productPriceRepository.
     *
     * @return String
     */
    public function getAll()
    {
        return $this->productPriceRepository->all();
    }

    /**
     * Get productPriceRepository by id.
     *
     * @param $id
     * @return String
     */
    public function getById(int $id)
    {
        return $this->productPriceRepository->getById($id);
    }

    public function  getProductId( int $id)
    {
return $this->productPriceRepository->getProductId($id);
    }

    /**
     * Validate productPriceRepository data.
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function save(array $data)
    {
        return $this->productPriceRepository->save($data);
    }

    /**
     * Update productPriceRepository data
     * Store to DB if there are no errors.
     *
     * @param array $data
     * @return String
     */
    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $productPriceRepository = $this->productPriceRepository->update($data, $id);
            DB::commit();
            return $productPriceRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update post data');
        }
    }

    /**
     * Delete productPriceRepository by id.
     *
     * @param $id
     * @return String
     */
    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $productPriceRepository = $this->productPriceRepository->delete($id);
            DB::commit();
            return $productPriceRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete post data');
        }
    }

}
