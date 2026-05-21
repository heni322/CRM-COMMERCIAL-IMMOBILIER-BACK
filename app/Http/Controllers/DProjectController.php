<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDProjectRequest;
use App\Http\Requests\UpdateDProjectRequest;
use App\Http\Resources\DProjectResources\DProjectCollection;
use App\Http\Resources\DProjectResources\DProjectResource;
use App\Models\DProject;
use App\Services\DProjectServices\DProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DProjectController extends Controller
{
    private DProjectService $DProjectService;
    private DProject $DProjectModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Projet non trouvé.";

    public function __construct(DProjectService $DProjectService)
    {
        $this->DProjectService = $DProjectService;
        $this->DProjectModel = new DProject();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $projects = $this->DProjectService
            ->getDProjects($this->DProjectModel, $request);
            return response()->json(
                new DProjectCollection($projects)
           );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDProjectRequest $request): JsonResponse
    {
        $DProject = $this->DProjectService
            ->createDProject($request->validated(), $this->DProjectModel);
        return response()->json([
            'message' => "Projet a été créé avec succès.",
            'data' => new DProjectResource($DProject)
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
        $DProject = $this->DProjectService
            ->getDProjectById($id, $this->DProjectModel);

        if (!$DProject) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DProjectResource($DProject));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDProjectRequest $request, int $id): JsonResponse
    {
        $DProject = $this->DProjectService
            ->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DProjectService->editDProject($DProject, $request->validated());

        return response()->json([
            'message' => "Projet a été modifié avec succée.",
            'data' =>  new DProjectResource($DProject)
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

        $DProject = $this->DProjectService
            ->getDProjectById($id, $this->DProjectModel);

        if (!$DProject) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DProjectService->deleteDProject($DProject);

        return response()->json(['message' => "Projet a été supprimé avec succée."], 202);
    }

    public function createProjectDocuments(Request $request,$id)
    {
        $request->validate([
            "files.*" => 'required|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/gif'
        ]);

        $DProject = $this->DProjectService
        ->getDProjectById($id, $this->DProjectModel);
    if (!$DProject) {
        return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
    }
    $this->DProjectService->addProjectDocument($DProject, $request->all()['files']);
    return response()->json([
        'message' => "Documents ont été ajoutés avec succée.",
    ], 200);
    }

    public function createProjectImages(Request $request,$id)
    {
        $request->validate([
            "files.*" => 'required|mimetypes:image/jpeg,image/png,image/gif'
        ]);
        $DProject = $this->DProjectService
        ->getDProjectById($id, $this->DProjectModel);
    if (!$DProject) {
        return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
    }
    $this->DProjectService->addProjectImages($DProject, $request->all()['files']);
    return response()->json([
        'message' => "Images ont été ajoutés avec succée.",
    ], 200);
    }

    public function getProjectBlocs($id)
    {
        $DProject = $this->DProjectService
        ->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $blocs = $this->DProjectService->projectBlocs($id);
        return response()->json($blocs);
    }

    public function getProjectPropeties($id)
    {
        $DProject = $this->DProjectService
        ->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $blocs = $this->DProjectService->projectProperties($id);
        return response()->json($blocs);
    }

    public function getProjectImages($id)
    {
        $DProject = $this->DProjectService
        ->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $blocs = $this->DProjectService->projectImages($DProject);
        return response()->json($blocs);
    }

    public function getProjectDocuments($id)
    {
        $DProject = $this->DProjectService
        ->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $blocs = $this->DProjectService->projectDocuments($DProject);
        return response()->json($blocs);
    }

    public function updateProjectAvailability($id)
    {
        $DProject = $this->DProjectService
        ->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DProjectService->updateAvailibility($DProject);
        return response()->json([
            'message' => "Projet a été modifié avec succée.",
        ], 200);
    }

    /**
     * FIX #9: Method was registered in web.php but missing from the controller.
     * Every call to GET projects/{id}/download-all-documents returned 500.
     */
    public function downloadAllDocuments($id)
    {
        $DProject = $this->DProjectService->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $documents = $this->DProjectService->downloadAllDocuments($DProject);
        return response()->json($documents);
    }

    public function changeProjectState(Request $request,$id)
    {
        $request->validate([
            "state" => 'required|exists:p_states,state'
        ]);
        $DProject = $this->DProjectService
            ->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DProjectService->changeState($DProject,$request->input('state'));
        return response()->json(['message' => "Projet a été modifié avec succée."], 202);
    }



}
