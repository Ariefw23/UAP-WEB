<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $token = $request->cookie('token');

            if (!$token) {
                return redirect()->route('login')
                    ->with('error', 'Please login first');
            }

            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return redirect()->route('login')
                    ->with('error', 'User not found');
            }

        } catch (TokenExpiredException $e) {
            return redirect()->route('login')
                ->withCookie(cookie()->forget('token'))
                ->with('error', 'Session expired, please login again');

        } catch (TokenInvalidException $e) {
            return redirect()->route('login')
                ->withCookie(cookie()->forget('token'))
                ->with('error', 'Invalid token, please login again');

        } catch (JWTException $e) {
            return redirect()->route('login')
                ->withCookie(cookie()->forget('token'))
                ->with('error', 'Authentication error: ' . $e->getMessage());

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'An error occurred, please try again');
        }

        return $next($request);
    }
}
