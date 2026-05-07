<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Include koneksi database dan helper
include '../config/database.php';
include '../functions/helper.php';

// Fungsi untuk hitung ongkir via RajaOngkir
function getShippingCostFromAPI($originCityId, $destinationCityId, $weight, $courier) {
    $apiKey = 'YOUR_RAJAONGKIR_API_KEY'; // Ganti dengan API key Anda dari RajaOngkir
    $url = 'https://api.rajaongkir.com/starter/cost';

    $postData = http_build_query([
        'origin' => $originCityId,
        'destination' => $destinationCityId,
        'weight' => $weight, // Dalam gram
        'courier' => $courier
    ]);

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "key: $apiKey\r\nContent-Type: application/x-www-form-urlencoded\r\n",
            'content' => $postData
        ]
    ]);

    $response = file_get_contents($url, false, $context);
    if ($response === false) {
        return ['error' => 'Gagal menghubungi API RajaOngkir'];
    }

    $data = json_decode($response, true);
    if ($data['rajaongkir']['status']['code'] != 200) {
        return ['error' => 'API RajaOngkir error: ' . $data['rajaongkir']['status']['description']];
    }

    // Ambil layanan pertama (reguler)
    $cost = $data['rajaongkir']['results'][0]['costs'][0]['cost'][0]['value'];
    $service = $data['rajaongkir']['results'][0]['costs'][0]['service'];

    return ['cost' => $cost, 'service' => $service];
}

// Fungsi untuk dapat ongkir dasar dari settings
function getFallbackShippingCost($courier) {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT ongkir_dasar FROM settings LIMIT 1");
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);
        $baseCost = $settings['ongkir_dasar'] ?? 0;

        // Template berdasarkan kurir (seperti di checkout.php)
        $templates = [
            'jne' => 18000,
            'tiki' => 20000,
            'pos' => 15000,
            'ambil' => 0
        ];

        return $templates[$courier] ?? $baseCost;
    } catch (Exception $e) {
        // Fallback ke template hardcoded
        $templates = [
            'jne' => 18000,
            'tiki' => 20000,
            'pos' => 15000,
            'ambil' => 0
        ];
        return $templates[$courier] ?? 0;
    }
}

// Fetch data from RajaOngkir endpoint
function fetchFromRajaOngkir($url) {
    $apiKey = 'YOUR_RAJAONGKIR_API_KEY'; // Ganti dengan API key Anda dari RajaOngkir

    // Jika API key masih placeholder, langsung return error untuk fallback ke JSON lokal
    if ($apiKey === 'YOUR_RAJAONGKIR_API_KEY') {
        return ['error' => 'API key tidak dikonfigurasi. Menggunakan data lokal.'];
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "key: $apiKey\r\n"
        ]
    ]);

    $response = file_get_contents($url, false, $context);
    if ($response === false) {
        return ['error' => 'Gagal menghubungi API RajaOngkir'];
    }

    $data = json_decode($response, true);
    if (!isset($data['rajaongkir']['status']['code'])) {
        return ['error' => 'Respon API RajaOngkir tidak valid'];
    }

    if ($data['rajaongkir']['status']['code'] != 200) {
        return ['error' => 'API RajaOngkir error: ' . $data['rajaongkir']['status']['description']];
    }

    return $data;
}

// Fungsi untuk load data provinsi dari file JSON lokal
function getProvincesFromJSON() {
    $filePath = __DIR__ . '/provinces.json';
    if (!file_exists($filePath)) {
        return ['error' => 'File provinces.json tidak ditemukan'];
    }

    $jsonData = file_get_contents($filePath);
    $data = json_decode($jsonData, true);
    
    if (!$data || !isset($data['results'])) {
        return ['error' => 'Format data provinsi tidak valid'];
    }

    return ['data' => $data['results']];
}

// Fungsi untuk load data kota dari file JSON lokal
function getCitiesFromJSON($provinceId) {
    $filePath = __DIR__ . '/cities.json';
    if (!file_exists($filePath)) {
        return ['error' => 'File cities.json tidak ditemukan'];
    }

    $jsonData = file_get_contents($filePath);
    $data = json_decode($jsonData, true);
    
    if (!$data || !isset($data[$provinceId])) {
        return ['error' => 'Data kota untuk provinsi tersebut tidak ditemukan'];
    }

    return ['data' => $data[$provinceId]];
}

// Fungsi untuk mendapatkan ongkir berdasarkan city_id dan courier
function getShippingCostByCity($cityId, $courier) {
    $filePath = __DIR__ . '/shipping_costs.json';
    if (!file_exists($filePath)) {
        return null;
    }

    $jsonData = file_get_contents($filePath);
    $costs = json_decode($jsonData, true);
    
    if (!$costs || !isset($costs[$cityId])) {
        return null;
    }

    $cityCosts = $costs[$cityId];
    return $cityCosts[$courier] ?? null;
}

// Handle request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? 'cost';

    if ($action === 'provinces') {
        $url = 'https://api.rajaongkir.com/starter/province';
        $data = fetchFromRajaOngkir($url);

        // Jika API gagal, gunakan data lokal dari JSON
        if (isset($data['error'])) {
            $localData = getProvincesFromJSON();
            if (isset($localData['error'])) {
                echo json_encode(['success' => false, 'message' => $localData['error']]);
            } else {
                echo json_encode(['success' => true, 'results' => $localData['data']]);
            }
            exit;
        }

        echo json_encode(['success' => true, 'results' => $data['rajaongkir']['results']]);
        exit;
    }

    if ($action === 'cities') {
        $provinceId = $_GET['province'] ?? null;
        if (!$provinceId) {
            echo json_encode(['success' => false, 'message' => 'Parameter province diperlukan']);
            exit;
        }

        $url = 'https://api.rajaongkir.com/starter/city?province=' . intval($provinceId);
        $data = fetchFromRajaOngkir($url);

        // Jika API gagal, gunakan data lokal dari JSON
        if (isset($data['error'])) {
            $localData = getCitiesFromJSON(strval($provinceId));
            if (isset($localData['error'])) {
                echo json_encode(['success' => false, 'message' => $localData['error']]);
            } else {
                echo json_encode(['success' => true, 'results' => $localData['data']]);
            }
            exit;
        }

        echo json_encode(['success' => true, 'results' => $data['rajaongkir']['results']]);
        exit;
    }

    if ($action === 'cost') {
        $destinationCityId = $_GET['destination_city_id'] ?? null;
        $weight = $_GET['weight'] ?? null; // Berat total dalam gram
        $courier = $_GET['courier'] ?? 'jne'; // Default jne

        if (!$weight) {
            echo json_encode(['success' => false, 'message' => 'Parameter weight diperlukan']);
            exit;
        }

        // Cek ongkir dari database lokal berdasarkan city_id
        if ($destinationCityId) {
            $cityCost = getShippingCostByCity($destinationCityId, $courier);
            if ($cityCost !== null) {
                echo json_encode([
                    'success' => true,
                    'cost' => intval($cityCost),
                    'service' => 'REG',
                    'city_id' => $destinationCityId,
                    'source' => 'local'
                ]);
                exit;
            }
        }

        // Jika tidak ada di database lokal, coba API RajaOngkir
        $originCityId = 152; // Ganti sesuai kota toko
        $result = null;
        if ($destinationCityId) {
            $result = getShippingCostFromAPI($originCityId, $destinationCityId, $weight, $courier);
        }

        if (!$result || isset($result['error'])) {
            $cost = getFallbackShippingCost($courier);
            $service = 'REG';

            if (isset($result['error'])) {
                echo json_encode([
                    'success' => false,
                    'message' => $result['error'],
                    'fallback_cost' => $cost,
                    'service' => $service
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'cost' => $cost,
                    'service' => $service,
                    'note' => 'Menggunakan ongkir template dari settings'
                ]);
            }
        } else {
            echo json_encode([
                'success' => true,
                'cost' => $result['cost'],
                'service' => $result['service']
            ]);
        }
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Method atau action tidak didukung']);
?>