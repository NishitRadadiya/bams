<?php

namespace Modules\Admin\Entities;

use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminUser extends Authenticatable implements JWTSubject
{
    use Notifiable, SoftDeletes;

    protected $table = 'adminusers';
    protected $primaryKey = 'adminuserid';
    protected $guarded = ['adminuserid'];

    protected $dates = ['deleted_at'];

    protected $timestemp = true;

    protected $hidden = [
        'password',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    /*
		use 	: Store Admin User
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/
    public static function StoreAdminUser($request, $id = null)
    {

        try {

            $user = new self;

            if (isset($id) && !empty($id)) {
                $user = self::find($id);
            }
            if (!empty($user)) {
                $user->company_id            = (isset($request['company_id'])   && !empty($request['company_id']))     ?  $request['company_id']                  : "";
                $user->username              = (isset($request['username'])     && !empty($request['username']))     ?  $request['username']                 : "";

                if (isset($request['password']) && !empty($request['password'])) {
                    $user->password          =  Hash::make($request['password']);
                }

                // $user->password          = (isset($request['password'])     && !empty($request['password']))     ?  Hash::make($request['password'])     : "";
                $user->email                 = (isset($request['admin_email'])   && !empty($request['admin_email'])) ?  $request['admin_email']            : "";
                $user->firstname             = (isset($request['firstname'])     && !empty($request['firstname']))     ?  $request['firstname']               : "";
                $user->lastname              = (isset($request['lastname'])      && !empty($request['lastname']))     ?  $request['lastname']                  : "";
                $user->mobile                = (isset($request['mobile'])        && !empty($request['mobile']))         ?  $request['mobile']                     : "";
                $user->is_active             = (isset($request['is_active'])     && !empty($request['is_active']))     ?  $request['is_active']                  : true;
                $user->user_type             = (isset($request['user_type'])     && !empty($request['user_type']))     ?  $request['user_type']                  : "";

                if ($user->save()) {
                    return $user->adminuserid;
                } else {
                    return false;
                }
            }

            return  false;
        } catch (\Exception $e) {
            return $e;
        }
    }

    /*
		use 	: User Delete
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

    public static function UserDestroy($id)
    {
        if (isset($id) && !empty($id)) {
            $data = self::where(['adminuserid' => $id])->first();
            if (!empty($data)) {
                $data->is_active    =   false;
                $data->save();
                return ($data->delete()) ? true : false;
            }

            return false;
        }
    }




    // Role Base rights
    public function roles()
    {
        return $this
            ->belongsToMany(AdminGroupMaster::class)
            ->withTimestamps();
    }

    public function authorizeRoles($roles)
    {
      if ($this->hasAnyRole($roles)) {
        return true;
      }
      abort(401, 'This action is unauthorized.');
    }

    public function hasAnyRole($roles)
    {
      if (is_array($roles)) {
        foreach ($roles as $role) {
          if ($this->hasRole($role)) {
            return true;
          }
        }
      } else {
        if ($this->hasRole($roles)) {
          return true;
        }
      }
      return false;
    }

    public function hasRole($role)
    {
      if ($this->roles()->where('user_type', $role)->first()) {
        return true;
      }
      return false;
    }
}
