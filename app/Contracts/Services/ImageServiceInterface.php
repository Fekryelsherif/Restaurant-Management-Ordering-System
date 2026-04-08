<?php

namespace App\Contracts\Repositories;

interface ImageServiceInterface
{
public function upload($file, $folder);

public function delete($path);

public function replace($file, $folder, $oldPath);
}