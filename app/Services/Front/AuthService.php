<?php
namespace App\Services\Front;
use App\Enums\StatusEnum;
use App\Http\Resources\Front\AuthResource;
use App\Models\User;
use App\Models\VendorDetail;
use App\Repositories\Front\AuthRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthService
{
    use ApiResponseAble;
    public function __construct(public AuthRepository $repository){}
    public function register($request) : JsonResponse
    {
        try{
            DB::beginTransaction();
            $user = $this->repository->createUser(
                [
                    'role_id'       => 2,
                    'currency_id'   => 1,
                    'country_id'    => $request->country_id,
                    'phone_code_id' => $request->phone_code_id,
                    'full_name'     => $request->full_name,
                    'email'         => $request->email,
                    'password'      => Hash::make($request->password),
                    'mobile'         => $request->phone,
                ]
            );

            $this->repository->createUserDetails($user,[
                'date_of_birth' => $request->date_of_birth,
                'interest_type'        => $request->gender,
            ]);
            DB::commit();
            $token = $user->createToken('auth_token')->plainTextToken;
            return $this->ApiSuccessResponseAndToken(AuthResource::make($user),'user registered',$token);
        }catch (\Exception $exception){
            DB::rollBack();
            Log::error('register user' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function login($request) : JsonResponse
    {
        $user = $this->repository->getModelByEmail($request->email);

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return $this->ApiErrorResponse([],'The provided credentials are incorrect',401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->ApiSuccessResponseAndToken(AuthResource::make($user),'user logined',$token);
    }
    public function logout() : JsonResponse
    {
        auth()->user()->currentAccessToken()->delete();
        return $this->ApiSuccessResponse([],'logged out successfully');
    }
    public function profile()
    {
        $user = auth('sanctum')->user();
        if (
            $user->role_id !== 2 ||
            $user->status !== StatusEnum::ACTIVE
        ) {
            return $this->ApiErrorResponse([],'User not allowed', 403);
        }
        return $this->ApiSuccessResponse(AuthResource::make($user),'user profile');
    }
    public function changePassword($request)
    {
        try{
            $user = auth('sanctum')->user();

            if (!Hash::check($request->current_password, $user->password)) {
                return $this->ApiErrorResponse([],'current password not correct', 422);
            }

            $user->update([
                'password' => Hash::make($request->new_password),
            ]);

            return $this->ApiSuccessResponse([],'password changed successfully');
        }catch (\Exception $exception)
        {
            Log::error('error of change password' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
}
