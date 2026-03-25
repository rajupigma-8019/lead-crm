<?php
use ImageKit\ImageKit;

class ImageKitService
{
    protected $imageKit;

    public function __construct()
    {
        $this->imageKit = new ImageKit(
            env('IMAGEKIT_PUBLIC_KEY'),
            env('IMAGEKIT_PRIVATE_KEY'),
            env('IMAGEKIT_URL_ENDPOINT')
        );
    }

    public function upload($file)
    {
        $response = $this->imageKit->upload([
            "file" => base64_encode(file_get_contents($file)),
            "fileName" => time() . '.' . $file->getClientOriginalExtension(),
        ]);

        return $response->result->url ?? null;
    }
}