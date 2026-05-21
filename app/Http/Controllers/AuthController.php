<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{

    // public function sendEmail(Request $request)
    // {

    //     // Mail::to('support@vaerdia.com')->send(new DemoMail($mailData));
    //     $user = User::find(1);
    //     $user->notify(new SupportMail(
    //         $request->mailFrom,
    //         $request->subject,
    //         $request->message
    //     ));
    //     return response('success');
    // }


    /**
     * Auth
     *
     */
    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return  response(
                [
                    'status' => 'failed',
                    'result' => 'Mot de passe ou adresse e-mail incorrecte.'
                ],
                404
            );
        }
        if (auth()->user()->state == 0) {
            return  response(
                [
                    'status' => 'failed',
                    'result' => 'Votre compte a été désactivé.'
                ],
                404
            );
        }
        $user = auth()->user();
        return  response(
            [
                'status' => 'success',
                'result' =>  $user->toArray() +
                    ['role' => $user->getRoleNames()[0]]
                    + ['resources' => $user->resources]
            ],
            200
        );
    }
    /**
     * Auth
     *
     * @return \Illuminate\Http\Response
     */
    public function logout()
    {
        Session::flush();
        Auth::logout();
    }


    public function loggedInUser(Request $request)
    {
        $user = auth()->user();

        $resp =  $user->toArray() + ['role' => $user->getRoleNames()[0]]
            + ['resources' => $user->resources];

        return response()->json($resp);
    }
}
