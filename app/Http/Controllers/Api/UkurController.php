<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ukur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class UkurController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'id'        => 'required|string',
                'berat'     => 'required|numeric|min:1',
                'tinggi'    => 'required|numeric|min:1',
                'sistolik'  => 'required|numeric|min:1',
                'diastolik' => 'required|numeric|min:1',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $e->errors(),
            ], 422);
        }

        $user = User::find((int) $validated['id']);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan',
                'errors'  => null,
            ], 404);
        }

        $tinggiMeter = $validated['tinggi'] / 100;
        $bmi = round($validated['berat'] / ($tinggiMeter ** 2), 1);

        $kategoriId = 2;
        if ($bmi < 18.5) {
            $kategoriId = 1;
        } elseif ($bmi >= 25 && $bmi < 30) {
            $kategoriId = 3;
        } elseif ($bmi >= 30) {
            $kategoriId = 4;
        }

        $ukur = Ukur::create([
            'user_id'     => $user->id,
            'kategori_id' => $kategoriId,
            'bmi'         => $bmi,
            'tinggi'      => $validated['tinggi'],
            'berat'       => $validated['berat'],
            'sistolik'    => $validated['sistolik'],
            'diastolik'   => $validated['diastolik'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'data'    => [
                'id'        => str_pad($ukur->user_id, 8, '0', STR_PAD_LEFT),
                'berat'     => (float) $ukur->berat,
                'tinggi'    => (float) $ukur->tinggi,
                'sistolik'  => (float) $ukur->sistolik,
                'diastolik' => (float) $ukur->diastolik,
                'bmi'       => (float) $ukur->bmi,
            ],
        ], 201);
    }
}
