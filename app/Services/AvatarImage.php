<?php

namespace App\Services;

final class AvatarImage
{
    public static function fromUpload(array $file): ?string
    {
        $path = $file['tmp_name'] ?? null;
        if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)
            || filesize($path) > 2 * 1024 * 1024 || !function_exists('imagecreatefromstring')) {
            return null;
        }

        $size = @getimagesize($path);
        if ($size === false || !in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
            || min($size[0], $size[1]) < 1 || $size[0] * $size[1] > 10000000) {
            return null;
        }

        $bytes = file_get_contents($path);
        $source = $bytes === false ? false : @imagecreatefromstring($bytes);
        if ($source === false) {
            return null;
        }

        $avatar = imagecreatetruecolor(256, 256);
        if ($avatar === false) {
            return null;
        }
        imagefill($avatar, 0, 0, imagecolorallocate($avatar, 255, 250, 243));
        $side = min($size[0], $size[1]);
        imagecopyresampled($avatar, $source, 0, 0, intdiv($size[0] - $side, 2), intdiv($size[1] - $side, 2), 256, 256, $side, $side);

        ob_start();
        $encoded = imagejpeg($avatar, null, 86);
        $jpeg = ob_get_clean();
        return $encoded && $jpeg ? $jpeg : null;
    }
}
