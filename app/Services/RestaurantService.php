<?php

namespace App\Services;

use App\Models\RestaurantPhone;
use Illuminate\Support\Facades\DB;
use App\Models\RestaurantImage;
use App\Contracts\Repositories\RestaurantRepositoryInterface;
use App\Contracts\Services\RestaurantServiceInterface;

class RestaurantService implements RestaurantServiceInterface
{
    protected $restaurantRepository;
    protected $imageService;

    public function __construct(RestaurantRepositoryInterface $restaurantRepository, ImageService $imageService)
    {
        $this->restaurantRepository = $restaurantRepository;
        $this->imageService = $imageService;
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
        if(isset($data['logo']))
        {
            $data['logo'] = $this->imageService->upload(
                $data['logo'],
                'restaurants/logos'
            );
        }

        $phones = $data['phones'] ?? [];
        $images = $data['images'] ?? [];
        unset($data['phones'], $data['images']);
        $restaurant = $this->restaurantRepository->create($data);

        if($phones)
        {
            foreach($phones as $phone)
            {
                RestaurantPhone::create([
                    'restaurant_id' => $restaurant->id,
                    'phone' => $phone
                ]);
            }
        }

        if($images)
        {
            foreach($images as $image)
            {
                $path = $this->imageService->upload(
                    $image,
                    'restaurants/images'
                );

                RestaurantImage::create([
                    'restaurant_id' => $restaurant->id,
                    'image' => $path
                ]);
            }
        }

        return $restaurant->load(['phones','images']);
        });
    }

   public function update($id , array $data)
    {
        return DB::transaction(function () use ($id, $data) {
        $restaurant = $this->restaurantRepository->find($id);

        if(isset($data['logo']))
        {
            $data['logo'] = $this->imageService->replace(
                $restaurant->logo,
                $data['logo'],
                'restaurants/logos'
            );
        }

        $phones = $data['phones'] ?? null;
        $images = $data['images'] ?? null;
        unset($data['phones'], $data['images']);
        $restaurant = $this->restaurantRepository->update($id , $data);

        if($phones !== null)
        {
            RestaurantPhone::where('restaurant_id',$id)->delete();

            foreach($phones as $phone)
            {
                RestaurantPhone::create([
                    'restaurant_id'=>$id,
                    'phone'=>$phone
                ]);
            }
        }

        if($images !== null)
        {
            $oldImages = RestaurantImage::where('restaurant_id',$id)->get();

            foreach($oldImages as $oldImage)
            {
                $this->imageService->delete($oldImage->image);
            }

            RestaurantImage::where('restaurant_id',$id)->delete();

            foreach($images as $image)
            {
                $path = $this->imageService->upload(
                    $image,
                    'restaurants/images'
                );

                RestaurantImage::create([
                    'restaurant_id'=>$id,
                    'image'=>$path
                ]);
            }
        }

        return $restaurant->load(['phones','images']);
        });
    }

    public function getAll()
    {
        return $this->restaurantRepository->all();
    }

    public function getById($id)
    {
        return $this->restaurantRepository->find($id);
    }

  
    public function delete($id)
    {
        $restaurant = $this->restaurantRepository->find($id);

        if($restaurant->logo)
        {
            $this->imageService->delete($restaurant->logo);
        }

        $images = RestaurantImage::where('restaurant_id',$id)->get();

        foreach($images as $image)
        {
            $this->imageService->delete($image->image);
        }

        RestaurantImage::where('restaurant_id',$id)->delete();
        RestaurantPhone::where('restaurant_id',$id)->delete();

        return $this->restaurantRepository->delete($id);
    }
}