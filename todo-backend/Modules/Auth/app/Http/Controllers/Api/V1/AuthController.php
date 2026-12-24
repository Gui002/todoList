<?php

namespace Modules\Auth\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Token;
use Modules\Auth\Http\Requests\Api\V1\LoginRequest;
use Modules\Auth\Http\Requests\Api\V1\RegisterRequest;
use Modules\Auth\Transformers\Api\V1\UserResource;
use Pest\Plugins\Retry;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    private const SCOPES = ['notes:read', 'notes:write', 'folders:manage'];
    
    public function register(RegisterRequest $request): JsonResponse 
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']));

        return $this->tokenResponse($user, 201);
    }
    
    public function login(LoginRequest $request):JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if( ! $user || ! Hash::check($request->password, $user->password)){
            return response()->json(['message' => 'Credenciais inválidas.'], 401);
        }

        return $this->tokenResponse($user);
    }
    
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
    
    public function logout(Request $request): JsonResponse
    {
        $request->user()->token()->revoke();

        return response()->json(['message', 'Sessão terminada.']);

    }

    public function tokenResponse(User $user, int $status = 200): JsonResponse
    {
        $token = $user->createToken('spa', self::SCOPES);

        return response()->json([
            'token_type' => 'Bearer',
            'access_token' => $token->accessToken,
            'user'         => new UserResource($user)
        ], $status);
    }
    
}
