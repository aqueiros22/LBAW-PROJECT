<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Auction;

class FileController extends Controller
{
    static $default = 'default.jpg';
    static $diskName = 'Tutorial02';

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'gif'],
        'post' => ['mp3', 'mp4', 'gif', 'png', 'jpg', 'jpeg'],
        'auction' => ['png', 'jpg', 'jpeg', 'gif'],
    ];
    private static function isValidType(String $type) {
        return array_key_exists($type, self::$systemTypes);
    }
    
    private static function defaultAsset(String $type) {
        return asset($type . 'storage/' . self::$default);
    }
    
    private static function getFileName(String $type, int $id) {
        $fileName = null;
        switch ($type) {
            case 'profile':
                $fileName = User::find($id)->profile_image;
                break;
            case 'post':
                // Add logic for other models
                break;
            case 'auction':
                $fileName = Auction::find($id)->auction_image;
                break;
        }
        return $fileName;
    }
    
    static function getauction(String $type, int $userId) {
    
        // Validation: upload type
        if (!self::isValidType($type)) {
            return self::defaultAsset($type);
        }
    
        // Validation: file exists
        $fileName = self::getFileName($type, $userId);
        if ($fileName) {
            return asset('auction/' . $fileName);
        }
    
        // Not found: returns default asset
        return self::defaultAsset($type);
    }
    static function get(String $type, int $userId) {
    
        // Validation: upload type
        if (!self::isValidType($type)) {
            return self::defaultAsset($type);
        }
    
        // Validation: file exists
        $fileName = self::getFileName($type, $userId);
        if ($fileName) {
            return asset('profile/' . $fileName);
        }
    
        // Not found: returns default asset
        return self::defaultAsset($type);
    }
    static function upload(Request $request) {

        // Parameters
        $file = $request->file('file');
        $type = $request->type;
        $extension = $file->getClientOriginalExtension();
    
        // Hashing
        $fileName = $file->hashName(); // generate a random unique id
    
        // Save in correct folder and disk
        $request->file->storeAs($type, $fileName, self::$diskName);
        $path = 'profile/' . $fileName; 
        return $path;
    }
    static function uploadauction(Request $request) {

        $file = $request->file('file');
        $type = 'auction';
        $extension = $file->getClientOriginalExtension();
    
  
        $fileName = $file->hashName();
    
        $request->file->storeAs($type, $fileName, self::$diskName);
        $path = 'auction/' . $fileName; 
        return $path;
    }
    

}
