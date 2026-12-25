<?php

namespace App\Http\Controllers;

use App\Services\Otp\OtpException;
use App\Services\Otp\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function send(Request $request, OtpService $otp): JsonResponse
    {
        $data = $request->validate(['mobile' => ['required', 'regex:/^09\d{9}$/']], [
            'mobile.regex' => 'شماره همراه معتبر نیست.', 'mobile.required' => 'شماره همراه را وارد کنید.',
        ]);

        try {
            $res = $otp->send($data['mobile'], $request->ip());
        } catch (OtpException $e) {
            return $this->fail($e);
        }

        // The code is never returned in the response
        return response()->json(['ok' => true] + $res);
    }

    public function verify(Request $request, OtpService $otp): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'regex:/^09\d{9}$/'],
            'code'   => ['required', 'digits:6'],
        ]);

        try {
            $otp->verify($data['mobile'], $data['code']);
        } catch (OtpException $e) {
            return $this->fail($e);
        }

        $request->session()->regenerate();
        $request->session()->put('individual.mobile', $data['mobile']);   // verified mobile, used by later steps

        return response()->json(['ok' => true]);
    }

    private function fail(OtpException $e): JsonResponse
    {
        $res = response()->json(['ok' => false, 'message' => $e->getMessage(), 'retry_after' => $e->retryAfter], $e->status);
        return $e->retryAfter ? $res->header('Retry-After', (string) $e->retryAfter) : $res;
    }
}
