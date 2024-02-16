<?php


namespace App\Utils;

use App\Exceptions\WebException;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\Notification;

class Helper
{


    static function generateJwtToken()
    {

    }

    static function generateUrl()
    {

    }


    static function sendNotif($tokenDestination, Notification $notification, $data)
    {

        $serviceAccountPath = storage_path(env('FIREBASE_CREDENTIALS', 'app/firebase/tefa-kasir-firebase-adminsdk-4twbk-566f9af39e.json'));


        $factory = (new Factory)
            ->withServiceAccount($serviceAccountPath);
        $messaging = $factory->createMessaging();
        try {
            $message = CloudMessage::new()
                ->withTarget('token', $tokenDestination) // Replace with the recipient's FCM token
                ->withNotification($notification)
                ->withData($data);
            $messaging->send($message);
            return;
        } catch (\Throwable $th) {
            throw new WebException($th->getMessage());
        }

    }

    static function successResponse($data, $message, $code, $status)
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'code' => $code,
            'status' => $status
        ], $code);
    }


}