<?php

namespace App\Services;

use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Contracts\Services\CategoryServiceInterface;

class CategoryService implements CategoryServiceInterface
{
    protected $repo;
    protected $imageService;

    public function __construct(CategoryRepositoryInterface $repo, ImageService $imageService)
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
                'categories'
            );
        }
        return $this->repo->create($data);
    }

    public function update($id,$data)
    {
        $category = $this->repo->find($id);

        if(isset($data['image']))
        {
            $data['image'] = $this->imageService->replace(
                $category->image,
                $data['image'],
                'categories'
            );
        }
        return $this->repo->update($id,$data);
    }

    public function delete($id)
    {
        $category = $this->repo->find($id);

        if($category->image)
        {
            $this->imageService->delete($category->image);
        }
        return $this->repo->delete($id);
    }
}