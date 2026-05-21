<?php

use App\Models\DLogs;
use App\Models\PCurrentPiece;
use App\Models\PDocumentStep;
use App\Models\PPreference;
use App\Models\PSociety;
use App\Models\User;
use App\Models\PState;
use App\Notifications\SendUserNotification;
use App\Services\DUserNotificationsServices\DUserNotificationsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\PPermissionRole;
use App\Models\PRole;

function getNextReference(string $type, $userModel = null): ?string
{
    $currentPieces = PCurrentPiece::where('type', $type)->first();
    if (!$currentPieces) {
        return null;
    } elseif ($currentPieces->table_nom == class_basename($userModel)) {
        $lastRecord = $userModel::role(
            $type,
        )->orderBy('reference', 'DESC')->first();
    } else {
        $modelClassName = "App\\Models\\" . $currentPieces->table_nom;
        $modelInstance = new $modelClassName;
        if (!$modelInstance) {
            return null;
        }
        $lastRecord = $modelInstance::orderBy('reference', 'DESC')->first();
    }
    if (!$lastRecord) {
        return $currentPieces->format;
    }
    $lastRef = $lastRecord->reference;
    $currentNumber = intval(substr($lastRef, 4)) + 1;
    $nextNumber = str_pad($currentNumber, 4, '0', STR_PAD_LEFT);
    return substr($lastRef, 0, 4) . $nextNumber;
}


function getNextDocumentReference(string $type, $nature = null): ?string
{
    $currentPieces = PCurrentPiece::where('type', $type)->first();
    if (!$currentPieces) {
        return null;
    } else {
        $modelClassName = "App\\Models\\" . $currentPieces->table_nom;
        $modelInstance = new $modelClassName;
        if (!$modelInstance) {
            return null;
        }
        $lastRecord = $modelInstance::where('nature', $nature)->orderBy('reference', 'DESC')->first();
    }
    if (!$lastRecord or $lastRecord->nature !== $nature) {
        return $currentPieces->format;
    }
    $lastRef = $lastRecord->reference;
    $currentNumber = intval(substr($lastRef, 4)) + 1;
    $nextNumber = str_pad($currentNumber, 4, '0', STR_PAD_LEFT);
    return substr($lastRef, 0, 4) . $nextNumber;
}

function getState($model, $normal = false)
{
    if ($normal) {
        return PState::where('model', $model)->whereNotNull('state')->orderBy('state');
    }
    return PState::where('model', class_basename($model))->whereNotNull('state')->orderBy('state');
}

function getStateByModel($model, $state)
{
    $state = getState($model)->where('state', $state)
        ->first();
    return $state;
}
function getStatus($model)
{
    return PState::where('model', class_basename($model))->whereNotNull('status')->orderBy('status');
}


function defaultPagination()
{
    $preference = PPreference::first();
    return $preference ? $preference->pagination : 10;
}

function getRecords($model, $filters, $with = [], $specificIds = [], $canSeeAll = false)
{
    if (!is_array($specificIds)) {
        $specificIds = [];
    }

    if (!empty($specificIds) || $canSeeAll) {
        $orderedModel = $model->whereIn('id', $specificIds)
            ->filter($filters)->with($with)->orderByDesc('id');
    } else {
        $orderedModel = $model->filter($filters)->with($with)->orderByDesc('id');
    }

    $pagination = isset($filters['page_size']) ? $filters['page_size'] : defaultPagination();

    return isset($filters['paginated']) && $filters['paginated'] == "true"
        ? $orderedModel->paginate($pagination)
        : $orderedModel->get();
}


function castingAttributes($model, $casts)
{
    $digitsAfterDecimal = 'decimal:' . config('digits_after_decimal');

    foreach ($model->getAttributes() as $attribute => $value) {

        if (
            in_array($attribute, $model->getFillable(), true)
            &&
            is_numeric($value)
            &&
            strpos($value, '.')  !== false
        ) {
            $casts[$attribute] = $digitsAfterDecimal;
        }
    }

    return $casts;
}



function uploadFile($request, string $path, $attribute): ?string
{
    if ($request->hasFile($attribute)) {
        $fileName = $request->file($attribute)->hashName();
        $path = Storage::disk('local')->putFileAs(
            $path,
            $request->file($attribute),
            $fileName,
            'private'
        );

        return $path;
    }

    return null;
}

function dateNow()
{
    return now()->format('d-m-Y H:i');
}


/**
 * Create notification for the users
 *
 * @param string $titre
 * @param string $description
 * @param ?User $user
 * @param ?string $path
 * @param bool $sendEmail
 * @param string $subject
 * @return int
 */
function notifyUsers($titre, $description, $user = null, $path = null, $sendEmail = false, $subject = null)
{
    $admins = User::role('admin')
        ->whereNot('id', Auth::user()->id)
        ->get();
    try {
        foreach ($admins as $admin) {
            $notification = (new DUserNotificationsService())
                ->createUserNotificationsWithPermissions($titre, $description, $admin->id, $path);
            if (!$admin->can('view notifications ' . $notification->id)) {
                $admin->givePermissionTo('view notifications ' . $notification->id);
            }
            if ($sendEmail) {
                $admin->notify(new SendUserNotification($titre, $description, $notification, $subject));
            }
        }
        if ($user && (Auth::user()->id != $user->id)) {
            $notification = (new DUserNotificationsService())
                ->createUserNotificationsWithPermissions($titre, $description, $user->id, $path);
            if (!$user->can('view notifications ' . $notification->id)) {
                $user->givePermissionTo('view notifications ' . $notification->id);
            }
            if ($sendEmail) {
                $user->notify(new SendUserNotification($titre, $description, $notification, $subject));
            }
        }
        return 1;
    } catch (\Throwable $th) {
        throw new Exception($th);
    }
}

function getTypeUser($model)
{
    return PCurrentPiece::where(
        'table_nom',
        class_basename($model)
    )->first();
}

function getStep($step)
{
    return PDocumentStep::where('step', $step)->first();
}

function getLastStep()
{
    return PDocumentStep::orderBy('step', 'desc')->first();
}

function getPdf($chemin, $wayOfShowing, $nameOfPdf)
{
    if (Storage::disk('local')->exists($chemin)) {
        $contents = Storage::disk('local')->get($chemin);
        return response($contents, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $wayOfShowing . '; filename="' . basename($nameOfPdf) . '.pdf"',
        ]);
    } else {
        return 0;
    }
}

function assignPermissionsTo($user, $roleString)
{
    // $role = PRole::where('name', $roleString)->first();

    collect(config('RolePermissions')[$roleString])
        ?->each(
            fn($permission) => $user->givePermissionTo($permission)
        );
}
