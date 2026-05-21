<?php

namespace App\Http\Controllers;

use App\Models\PPiece;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PPieceController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(PPiece::all());
    }

    public function create(Request $request): JsonResponse
    {
        $request->validate([
            'entitled' => 'required|string',
        ]);

        $piece = PPiece::create($request->all());
        return response()->json($piece, 201);
    }

    public function destroy($entitled): JsonResponse
    {
        $piece = PPiece::where("entitled", $entitled)->first();
        if ($piece === null) {
            return response()->json([
                "message" => "Piece not found"
            ], 404);
        }
        $piece->delete();
        return response()->json(null, 204);
    }
}
