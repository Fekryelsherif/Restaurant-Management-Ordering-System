<?php

namespace App\Contracts\Services;

interface ImageServiceInterface
{
public function upload($file, $folder);

public function delete($path);

public function replace($file, $folder, $oldPath);
}