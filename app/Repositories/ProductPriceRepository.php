<?php
namespace App\Repositories;

use App\Models\ProductPrice;

class ProductPriceRepository
{
	 /**
     * @var ProductPrice
     */
    protected ProductPrice $productPrice;

    /**
     * ProductPrice constructor.
     *
     * @param ProductPrice $productPrice
     */
    public function __construct(ProductPrice $productPrice)
    {
        $this->productPrice = $productPrice;
    }

    /**
     * Get all productPrice.
     *
     * @return ProductPrice $productPrice
     */
    public function all()
    {
        return $this->productPrice->get();
    }

     /**
     * Get productPrice by id
     *
     * @param $id
     * @return mixed
     */
    public function getById(int $id)
    {
        return $this->productPrice->find($id);
    }

    /**
     * Save ProductPrice
     *
     * @param $data
     * @return ProductPrice
     */
     public function save(array $data)
    {
        return ProductPrice::create($data);
    }
// In your ProductPriceRepository class
    public function getByProductId()
    {
//        return ProductPrice::with('strategy')
//            ->where('product_id', $productId)
//            ->get();
        // or with relationships if needed:

         return ProductPrice::with('product')->where('product_id', $productId)->get();
    }
     /**
     * Update ProductPrice
     *
     * @param $data
     * @return ProductPrice
     */
    public function update(array $data, int $id)
    {
        $productPrice = $this->productPrice->find($id);
        $productPrice->update($data);
        return $productPrice;
    }

    /**
     * Delete ProductPrice
     *
     * @param $data
     * @return ProductPrice
     */
   	 public function delete(int $id)
    {
        $productPrice = $this->productPrice->find($id);
        $productPrice->delete();
        return $productPrice;
    }
}
