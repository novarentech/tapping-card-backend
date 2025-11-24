<?php

namespace App\Traits;

use App\Models\Pick;

trait WhatsApp
{
    protected function send($target, $message, $delay = 2)
    {
        $token = config('services.whatsapp');
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => [
                'target' => $target,
                'message' => $message,
                'schedule' => 0,
                'typing' => false,
                'delay' => $delay,
                'countryCode' => '62',
            ],
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $token,
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return json_decode($response)->status;
    }

    protected function notify(Pick $pick)
    {
        $parentName = $pick->student->guardiant->name;
        $childName = $pick->student->name;
        $time = now()->format('H:i');

        $message = "Halo $parentName, anak Anda $childName telah dijemput pada pukul $time. Terima kasih atas perhatian Anda.";

        $phone = '6289636055420';
        $id = $pick->id;
        dispatch(function () use ($phone, $message, $id) {
            if ($this->isWhatsapp($phone)) {
                if ($this->send($phone, $message)) {
                    Pick::whereId($id)->update(['sended' => true]);
                }
            }
        });
    }

    private function isWhatsapp($number)
    {
        $token = config('services.whatsapp');
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.fonnte.com/validate',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => [
                'target' => $number,
                'countryCode' => '62',
            ],
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $token,
            ],
        ]);

        $response = json_decode(curl_exec($curl));

        curl_close($curl);
        $res = $response->registered[0] ?? 'false';

        return $res != 'false';
    }
}
