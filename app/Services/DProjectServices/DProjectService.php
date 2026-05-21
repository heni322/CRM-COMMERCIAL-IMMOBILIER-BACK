<?php

namespace App\Services\DProjectServices;

use App\Http\Resources\DProjectResources\DProjectCollection;
use App\Http\Resources\DProjectResources\DProjectResource;
use App\Models\DBloc;
use App\Models\DProject;
use App\Models\DProperty;
use App\Services\DDocumentServices\DDocumentService;
use App\Services\DImageServices\DImageService;

class DProjectService
{

    public function createDProject(array $data, DProject $DProjectModel)
    {
        $project = $DProjectModel::create($data + ['state' => 2]);
        if (isset($data['files'])) {
            $this->addProjectDocument($project, $data['files']);
        }
        return $project;
    }

    public function editDProject(DProject $DProject, array $data)
    {
        return $DProject->update($data);
    }

    public function deleteDProject(DProject $DProject): void
    {
        $DProject->delete();
    }

    public function getDProjectById(int $id, DProject $DProjectModel)
    {
        return $DProjectModel::where('id', $id)->first();
    }

    public function getDProjects(DProject $DProjectModel, $request)
    {
        return getRecords(
            $DProjectModel,
            $request->all(),
            // FIX #1: 'state' renamed to 'stateInfo' on the model to avoid
            // the column/relation name collision.
            ['stateInfo']
        );
    }

    public function addProjectDocument($project, $files)
    {
        foreach ($files as $file) {
            (new DDocumentService())->createDDocument($file, $project);
        }
    }

    public function addProjectImages($project, $files)
    {
        foreach ($files as $file) {
            (new DImageService())->createDImage($file, $project);
        }
    }

    public function projectBlocs($id)
    {
        return DBloc::where('d_project_id', $id)->get();
    }

    public function projectProperties($id)
    {
        return DProperty::where('d_project_id', $id)->get();
    }

    public function projectImages(DProject $DProjectModel)
    {
        return $DProjectModel->images;
    }

    public function projectDocuments(DProject $DProjectModel)
    {
        return $DProjectModel->documents;
    }

    public function updateAvailibility($projet)
    {
        $projet->availability = ($projet->availability) ? 0 : 1;
        $projet->save();
        return true;
    }

    public function changeState($project, $state)
    {
        $project->update(['state' => $state]);
        return true;
    }

    /**
     * FIX #9: downloadAllDocuments was referenced in the route but missing from
     * the service. Added here so DProjectController::downloadAllDocuments works.
     */
    public function downloadAllDocuments(DProject $project)
    {
        return $project->documents;
    }
}
