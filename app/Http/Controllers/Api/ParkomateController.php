<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ParkomateController extends Controller
{
    public function fetchOccupancy(Request $request)
    {
        $request->validate([
            'site' => 'required|string',
        ]);

        $site = $request->site;
        $url = config('services.parkomate.base_url');
        $key = config('services.parkomate.api_key');

        $fullUrl = $url . '?property=' . urlencode($site) . '&key=' . urlencode($key) . '&granularity=sensor';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $fullUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // INSECURE, use true with valid CA in production

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            return response()->json([
                'status' => false,
                'message' => 'cURL Error: ' . curl_error($ch),
            ]);
        }

        curl_close($ch);
        $data = json_decode($result, true);

        if (!isset($data['status']) || $data['status'] != 1) {
            return response()->json([
                'status' => false,
                'message' => $data['message'] ?? 'Invalid response from API',
            ]);
        }

        return response()->json([
            'status' => true,
            'site' => $site,
            'property_name' => $data['property_name'] ?? '',
            'available_slots' => $data['available_slots'] ?? 0,
            'occupied_slots' => $data['occupied_slots'] ?? 0,
            'total_slots' => $data['total_slots'] ?? 0,
            'status_timestamp' => $data['status_timestamp'] ?? '',
            'data' => [
                'floors' => $data['floors'] ?? [],
                'sensors' => $data['sensors'] ?? [],
            ],
        ]);
    }

    // NEW: Summary count only (no sensor granularity)
    public function fetchOccupancySummary(Request $request)
    {
        $request->validate([
            'site' => 'required|string',
        ]);

        $site = $request->site;
        $url = config('services.parkomate.base_url');
        $key = config('services.parkomate.api_key');

        $fullUrl = $url . '?property=' . urlencode($site) . '&key=' . urlencode($key);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $fullUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // INSECURE for local testing only

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            return response()->json([
                'status' => false,
                'message' => 'cURL Error: ' . curl_error($ch),
            ]);
        }

        curl_close($ch);
        $data = json_decode($result, true);

        if (!isset($data['status']) || $data['status'] != 1) {
            return response()->json([
                'status' => false,
                'message' => $data['message'] ?? 'Invalid response from API',
            ]);
        }

        return response()->json([
            'status' => true,
            'site' => $site,
            'available' => $data['available_slots'] ?? 0,
            'occupied' => $data['occupied_slots'] ?? 0,
            'timestamp' => $data['status_timestamp'] ?? now(),
        ]);
    }
}