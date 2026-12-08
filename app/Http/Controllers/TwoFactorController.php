<?php

namespace App\Http\Controllers;

use PragmaRX\Google2FAQRCode\Google2FA;
use PragmaRX\Google2FAQRCode\QRCode\Bacon;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{

public function show(Request $request)
{
    $user = User::findOrFail(
        $request->session()->get('2fa:user_id')
    );

    $qr = null;

    if (!$user->google2fa_enabled) {

        $google2fa = new Google2FA(
            new Bacon(new SvgImageBackEnd())
        );

        $svg = $google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        $qr = 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    return view('auth.two-factor', compact('user', 'qr'));
}

    public function verify(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = User::findOrFail($request->session()->get('2fa:user_id'));

        if (!app('pragmarx.google2fa')->verifyKey(
            $user->google2fa_secret,
            $request->code
        )) {
            return back()->withErrors([
                'code' => 'Código OTP incorrecto.'
            ]);
        }

        $user->google2fa_enabled = true;
        $user->save();

        Auth::login($user);

        $request->session()->forget('2fa:user_id');
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
