<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResources\UserCollection;
use App\Http\Resources\UserResources\UserResource;
use App\Models\PPermission;
use App\Models\PPermissionRole;
use App\Models\PRole;
use Illuminate\Http\JsonResponse;
use App\Services\UserServices\UserService;
use Illuminate\Http\Request;
use Spatie\Permission\Contracts\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{

    private UserService $userService;
    private User $userModel;
    const USER_NOT_FOUND_MESSAGE = "Utilisateur non trouvé.";

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
        $this->userModel = new User();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users =  $this->userService
            ->getUsers($this->userModel, $request);
        return response()->json(
            new UserCollection($users)
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $dUser = $this->userService->createUser($request->validated(), $this->userModel);
        return response()->json([
            'message' => "Utilisateur a été créé avec succès.",
            'data' => $dUser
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
        $user = $this->userService
            ->getUserById($id, $this->userModel);

        if (!$user) {
            return response()->json(['message' => self::USER_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new UserResource($user));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, int $id)
    {
        $user = $this->userService
            ->getUserById($id, $this->userModel);

        if (!$user) {
            return response()->json(['message' => self::USER_NOT_FOUND_MESSAGE], 404);
        }
        $this->userService->editUser($user, $request->validated());

        return response()->json([
            'message' => "User a été modifié avec succée.",
            'data' =>  new UserResource($user)
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = $this->userService
            ->getUserById($id, $this->userModel);
        if (!$user) {
            return response()->json(['message' => self::USER_NOT_FOUND_MESSAGE], 404);
        }
        $this->userService->deleteUser($user);
        return response()->json(['message' => "Client a été supprimé avec succée."], 202);
    }

    public function updateTable()
    {
        $roles = PRole::all();
        foreach ($roles as $role) {
            // if($role->name == 'admin')
            // {
            //     $pPermissions =  PPermission::all();
            //     foreach($pPermissions as $pPermission)
            //     {
            //         if($pPermission->p_resource_id  == 8)
            //         {
            //             $rolePermission = new PPermissionRole();
            //             $rolePermission->p_role_id = $role->id;
            //             $rolePermission->p_permission_id = $pPermission->id;
            //             $rolePermission->spatie_permission_id = $pPermission->permission_id ;
            //             $rolePermission->save();
            //         }
            //     }
            // }
            if ($role->name == 'commercial') {
                $pPermissions =  PPermission::all();
                foreach ($pPermissions as $pPermission) {
                    // if(in_array($pPermission->p_resource_id,[2,3,5,6,7]))
                    // {
                    if ($pPermission->p_resource_id  == 4) {
                        // if(str_contains($pPermission->entitled,'view'))
                        // {
                        $rolePermission = new PPermissionRole();
                        $rolePermission->p_role_id = $role->id;
                        $rolePermission->p_permission_id = $pPermission->id;
                        $rolePermission->spatie_permission_id = $pPermission->permission_id;
                        $rolePermission->save();
                        // }
                    }
                    // }
                }
            }
            // if($role->name == 'client')
            // {
            //     $pPermissions =  PPermission::all();
            //     foreach($pPermissions as $pPermission)
            //     {
            //         if($pPermission->p_resource_id  == 8)
            //         {
            //         if(str_contains($pPermission->entitled,'view'))
            //         {
            //         $rolePermission = new PPermissionRole();
            //         $rolePermission->p_role_id = $role->id;
            //         $rolePermission->p_permission_id = $pPermission->id;
            //         $rolePermission->spatie_permission_id = $pPermission->permission_id ;
            //         $rolePermission->save();
            //         }
            //     }
            // }
        }
    }

    public function disable(int $id)
    {
        $user = $this->userService
            ->getUserById($id, $this->userModel);
        if (!$user) {
            return response()->json(['message' => self::USER_NOT_FOUND_MESSAGE], 404);
        }
        $this->userService->disableUser($user);
        return response()->json(['message' => "Client a été désactivé avec succée."], 202);
    }

    public function getRoles()
    {
        // cache the roles forEver

        return response()->json(Role::select('name', 'display_name')->whereIn('name', ['admin', 'commercial'])->get());
    }

    public function toggleUserStatus(int $id)
    {
        $user = $this->userService
            ->getUserById($id, $this->userModel);
        if (!$user) {
            return response()->json(['message' => self::USER_NOT_FOUND_MESSAGE], 404);
        }
        $this->userService->toggleUserStatus($user);
        return response()->json(['message' => "Client a été désactivé avec succée."], 202);
    }

    public function getNotifications()
    {
        try {
            $user = auth()->user();
            $notifications = $user->notifications()->latest()->get()->map(function ($notification) {
                return [
                    'id'         => $notification->id,
                    'type'       => class_basename($notification->type),
                    'data'       => $notification->data,
                    'read_at'    => $notification->read_at,
                    'created_at' => $notification->created_at,
                ];
            });
            return response()->json(['data' => $notifications]);
        } catch (\Exception $e) {
            return response()->json(['data' => []]);
        }
    }

    public function markNotificationsRead()
    {
        try {
            auth()->user()->unreadNotifications->markAsRead();
        } catch (\Exception $e) {}
        return response()->json(['message' => 'Notifications marquées comme lues.']);
    }

    public function markSingleNotificationRead($id)
    {
        try {
            $notification = auth()->user()->notifications()->where('id', $id)->first();
            if ($notification) $notification->markAsRead();
        } catch (\Exception $e) {}
        return response()->json(['message' => 'Notification marquée comme lue.']);
    }
}
