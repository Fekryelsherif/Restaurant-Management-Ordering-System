<?php


namespace App\Services;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Contracts\Services\ProductServiceInterface;
class ProductService implements ProductServiceInterface
{
    protected $repo;
    protected $imageService;

    public function __construct(ProductRepositoryInterface $repo,ImageService $imageService)
    {
        $this->repo = $repo;
        $this->imageService = $imageService;
    }

    public function getAll()
    {
        return $this->repo->paginate();
    }

    public function getById($id)
    {
        return $this->repo->find($id);
    }

    public function create($data)
    {
        if(isset($data['image']))
        {
            $data['image'] = $this->imageService->upload(
                $data['image'],
                'products'
            );
        }

        return $this->repo->create($data);
    }

    public function update($id,$data)
    {
        $product = $this->repo->find($id);

        if(isset($data['image']))
        {
            $data['image'] = $this->imageService->replace(
                $product->image,
                $data['image'],
                'products'
            );
        }

        return $this->repo->update($id,$data);
    }

    public function delete($id)
    {
        $product = $this->repo->find($id);

        if($product->image)
        {
            $this->imageService->delete($product->image);
        }
        return $this->repo->delete($id);
    }

    public function getProductsByCategory($categoryId)
    {
        return $this->repo->getProductsByCategory($categoryId);
    }
}