<?php

namespace App\Services\UserServices;

use App\Exceptions\ModelDeleteException;
use App\Models\PPermissionRole;
use App\Models\PRole;
use App\Models\PRoleUser;
use App\Models\User;
use App\Models\PState;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use JsonException;

class UserService
{
    private PRole $roleUserModel;
    private PPermissionRole $permissionRoleModel;
    private $authedUser;

    public function __construct(PRole $roleUserModel)
    {
        $this->roleUserModel = $roleUserModel;
        $this->authedUser = Auth::user();
    }

    /**
     * FIX #3: Method previously had no return statement. The controller wrapped
     * the result in a 201 JSON response with a 'data' key, but $dUser was null.
     * Now returns the created $user so the response carries the full user object.
     */
    public function createUser(array $data, User $userModel)
    {
        $user = null;
        try {
            DB::beginTransaction();
            $role = $data['role'];
            $reference = getNextReference($data['role'], new User());
            $user = $userModel::create([
                ...$data,
                'reference' => $reference,
                'state'     => 1,
            ]);
            $user->assignRole($role);
            assignPermissionsTo($user, $role);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw new ModelDeleteException($th);
        }
        return $user;
    }

    public function editUser(User $user, array $data)
    {
        try {
            DB::beginTransaction();
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            if ($user->roles->first()->name !== $data['role']) {
                $user->permissions()->detach();
                $user->roles()->detach();
                $user->assignRole($data['role']);
                assignPermissionsTo($user, $data['role']);
            }
            $user->update($data);
            DB::commit();
            return $user;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw new ModelDeleteException('Erreur lors de la modification de l\'utilisateur');
        }
    }

    public function deleteUser(User $user): void
    {
        $user->delete();
    }

    public function getUsers(User $userModel, $request)
    {
        return getRecords($userModel, $request->all());
    }

    public function getUserById(int $id, User $userModel)
    {
        return $userModel::where('id', $id)->first();
    }

    public function ChangeLoginCredentials(User $user, array $data): User
    {
        $user->update([...$data, "password" => Hash::make($data['password'])]);
        return $user;
    }

    public function userLimitedView($user)
    {
        return ['id' => $user->id, 'name' => $user->name];
    }

    public function disableUser(User $user): User
    {
        $user->update(['state' => 1]);
        return $user;
    }

    public function toggleUserStatus(User $user): User
    {
        $user->update(['state' => !$user->state]);
        return $user;
    }
}
