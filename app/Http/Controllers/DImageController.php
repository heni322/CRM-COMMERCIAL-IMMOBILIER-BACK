<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDImageRequest;
use App\Http\Requests\UpdateDImageRequest;
use App\Http\Resources\DImageResources\DImageCollection;
use App\Http\Resources\DImageResources\DImageResource;
use App\Models\DImage;
use App\Services\DImageServices\DImageService;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DImageController extends Controller
{
    private DImageService $DImageService;
    private DImage $DImageModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Image non trouvé.";

    public function __construct(DImageService $DImageService)
    {
        $this->DImageService = $DImageService;
        $this->DImageModel = new DImage();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $documents =  $this->DImageService
            ->getDImages($this->DImageModel, $request);
            return response()->json(
                new DImageCollection($documents)
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDImageRequest $request): JsonResponse
    {
        $DImage = $this->DImageService
            ->createDImage($request->validated(), $this->DImageModel);
        return response()->json([
            'message' => "Document a été créé avec succès.",
            'data' => new DImageResource($DImage)
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $DImage = $this->DImageService
            ->getDImageById($id, $this->DImageModel);

        if (!$DImage) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DImageResource($DImage));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDImageRequest $request, int $id): JsonResponse
    {
        $DImage = $this->DImageService
            ->getDImageById($id, $this->DImageModel);
        if (!$DImage) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DImageService->editDImage($DImage, $request->validated());

        return response()->json([
            'message' => "Image a été modifié avec succée.",
            'data' =>  new DImageResource($DImage)
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {

        $DImage = $this->DImageService
            ->getDImageById($id, $this->DImageModel);
        if (!$DImage) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DImageService->deleteDImage($DImage);
        return response()->json(['message' => "Image a été supprimé avec succée."], 202);
    }

    public function viewImage(int $idFile)
    {
        return response()->download(storage_path('app/resiss/images/aGZYRBTI3yeMGE2xaYnx1wJytwgB4qqP62849boP.png'));
        $dFile = $this->DImageService->getDImageById($idFile, $this->DImageModel);
        if (!$dFile) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $filePath = $dFile->name;

        dd($dFile->path, $dFile->name);
        if (Storage::disk('local')->exists($filePath)) {
            $contents = Storage::disk('local')->get($filePath);
            $contentType = mime_content_type(storage_path('app/' . $filePath));
            $response = response($contents, 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => 'inline; filename="' . basename($dFile->path) . '"',
            ]);
            return $response;
            } else {
            return response()->json(['message' => 'Pas d\'image.'], 404);
        }
    }

}
