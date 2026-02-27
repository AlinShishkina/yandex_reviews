<?php

namespace App\Http\Controllers;

use App\Models\YandexSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class SettingsController extends Controller
{
    
    public function show(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            $setting = $user->yandexSetting ?? new YandexSetting();
            return response()->json(['yandex_url' => $setting->yandex_url]);
        } catch (\Exception $e) {
            Log::error('Settings show error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    
    public function update(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            $request->validate([
                'yandex_url' => 'required|url'
            ]);

            $setting = $user->yandexSetting()->updateOrCreate(
                ['user_id' => $user->id],
                ['yandex_url' => $request->yandex_url]
            );

            return response()->json(['yandex_url' => $setting->yandex_url]);
        } catch (QueryException $e) {
            Log::error('Database error in settings update: ' . $e->getMessage());
            return response()->json(['error' => 'Database error'], 500);
        } catch (\Exception $e) {
            Log::error('Settings update error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
}