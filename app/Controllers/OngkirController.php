<?php

namespace App\Controllers;


class OngkirController extends BaseController
{
    private $apiKey = 'a4443d7cb03c593e2996cb3667187f78c9ed5fdc9bdcfdfad46d70dd47132797';

    // =========================
    // PROVINSI
    // =========================
    public function provinces()
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL =>
                "https://api.binderbyte.com/wilayah/provinsi?api_key=" . $this->apiKey,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $this->response->setJSON(json_decode($response, true));
    }

    // =========================
    // KOTA / KABUPATEN
    // =========================
    public function cities($provinceId)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL =>
                "https://api.binderbyte.com/wilayah/kabupaten?api_key="
                . $this->apiKey .
                "&id_provinsi=" . $provinceId,

            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $this->response->setJSON(json_decode($response, true));
    }

    // =========================
    // KECAMATAN
    // =========================
    public function districts($cityId)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL =>
                "https://api.binderbyte.com/wilayah/kecamatan?api_key="
                . $this->apiKey .
                "&id_kabupaten=" . $cityId,

            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $this->response->setJSON(json_decode($response, true));
    }

    // =========================
    // DESA / KELURAHAN
    // =========================
    public function villages($districtId)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL =>
                "https://api.binderbyte.com/wilayah/kelurahan?api_key="
                . $this->apiKey .
                "&id_kecamatan=" . $districtId,

            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $this->response->setJSON(json_decode($response, true));
    }

    // =========================
    // CEK ONGKIR J&T (FIXED ORIGIN)
    // =========================
    public function cost()
    {
        $destination = $this->request->getPost('destination');
        $weightInput = $this->request->getPost('weight') ?? 1000;

        // API Binderbyte menggunakan satuan KG. 
        // Jika dari JS dikirim 1000 (gram), kita bagi 1000 menjadi 1 KG.
        $weight = ($weightInput >= 100) ? ($weightInput / 1000) : $weightInput;

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.binderbyte.com/v1/cost",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'origin'      => 'village_12.71.21.1006', // Asal Toko
                'destination' => $destination,            // Sudah berformat village_ID dari JS
                'weight'      => $weight,                 // Nilai dalam satuan KG (misal: 1)
                'courier'     => 'jnt',
                'api_key'     => $this->apiKey
            ]),
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/x-www-form-urlencoded"
            ],
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $this->response->setJSON(json_decode($response, true));
    }
}