<?php

namespace App\Http\Controllers\Auth\User;

use App\{
  Http\Controllers\Controller,
  Http\Requests\AuthRequest,
};
use App\Helpers\EmailHelper;
use App\Jobs\EmailSendJob;
use App\Models\Setting;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
  public function __construct()
  {

    $this->middleware('guest', ['except' => ['logout', 'userLogout', 'verifySubmit']]);

    $setting = Setting::first();
    if ($setting->recaptcha == 1) {
      Config::set('captcha.sitekey', $setting->google_recaptcha_site_key);
      Config::set('captcha.secret', $setting->google_recaptcha_secret_key);
    }
  }

  public function showForm()
  {

    return view('user.auth.login');
  }

  /*
  old login method
  public function login(AuthRequest $request)
  {

    // Attempt to log the user in
    if (Auth::attempt(['email' => $request->login_email, 'password' => $request->login_password])) {
      // if successful, then redirect to their intended location
      $setting = Setting::first();

      if (!Auth::user()->email_verify && $setting->is_mail_verify == 1) {
        Session::flash('error', __('Email not verify ! Please check your email for verification code.'));

        $user = Auth::user();
        $verify = rand(pow(10, 6 - 1), pow(10, 6) - 1);
        $emailData = [
          'to' => $user->email,
          'subject' => "Email Verification",
          'body' => "Your verification code is " . $verify,
        ];
        $user->update(['email_token' => $verify]);


        if ($setting->is_mail_verify == 1) {
          if ($setting->is_queue_enabled == 1) {
            dispatch(new EmailSendJob($emailData));
          } else {
            $email = new EmailHelper();
            $email->sendCustomMail($emailData, "custom");
          }
          Auth::logout();
          return redirect()->route("user.verify");
        }
      }


      if ($request->has('modal')) {
        return redirect()->back();
      } else {
        return redirect()->intended(route('user.dashboard'));
      }
    }

    // if unsuccessful, then redirect back to the login with the form data
    Session::flash('error', __('Email Or Password Doesn\'t Match !'));
    return redirect()->back();
  }
  */

  public function login(AuthRequest $request)
  {
    $user = \App\Models\User::where('email', $request->login_email)->first();

    if ($user) {
      $isPasswordValid = false;

      // Check if OpenCart-style password should be used
      if (!empty($user->salt)) {
        $inputPassword = $request->login_password;
        $hashedInput = sha1($user->salt . sha1($user->salt . sha1($inputPassword)));

        if ($hashedInput === $user->password) {
          $isPasswordValid = true;

          // 🔐 Optional: Upgrade password to bcrypt
          $user->password = bcrypt($inputPassword);
          $user->salt = null;
          $user->save();

          Auth::login($user); // manually log in
        }
      } else {
        // Laravel default password check
        if (Auth::attempt(['email' => $request->login_email, 'password' => $request->login_password])) {
          $isPasswordValid = true;
        }
      }

      if ($isPasswordValid) {
        $setting = Setting::first();

        if (!Auth::user()->email_verify && $setting->is_mail_verify == 1) {
          Session::flash('error', __('Email not verify ! Please check your email for verification code.'));

          $user = Auth::user();
          $verify = rand(pow(10, 6 - 1), pow(10, 6) - 1);
          $emailData = [
            'to' => $user->email,
            'subject' => "Email Verification",
            'body' => "Your verification code is " . $verify,
          ];
          $user->update(['email_token' => $verify]);

          if ($setting->is_mail_verify == 1) {
            if ($setting->is_queue_enabled == 1) {
              dispatch(new EmailSendJob($emailData));
            } else {
              $email = new EmailHelper();
              $email->sendCustomMail($emailData, "custom");
            }
            Auth::logout();
            return redirect()->route("user.verify");
          }
        }

        if ($request->has('modal')) {
          return redirect()->back();
        } else {
          return redirect()->intended(route('user.dashboard'));
        }
      }
    }

    // Login failed
    Session::flash('error', __('Email Or Password Doesn\'t Match !'));
    return redirect()->back();
  }

  // /**
  //  * Other method for check user password
  //  * @param Request $request
  //  * @return \Illuminate\Http\RedirectResponse
  //  * @throws \Illuminate\Validation\ValidationException
  //  */
  // public function login(AuthRequest $request)
  // {
  //   // First, try Laravel's default authentication
  //   if (Auth::attempt(['email' => $request->login_email, 'password' => $request->login_password])) {
  //     // if successful, then redirect to their intended location
  //     $setting = Setting::first();
  //     if (!Auth::user()->email_verify && $setting->is_mail_verify == 1) {
  //       Session::flash('error', __('Email not verify ! Please check your email for verification code.'));
  //       $user = Auth::user();
  //       $verify = rand(pow(10, 6 - 1), pow(10, 6) - 1);
  //       $emailData = [
  //         'to' => $user->email,
  //         'subject' => "Email Verification",
  //         'body' => "Your verification code is " . $verify,
  //       ];
  //       $user->update(['email_token' => $verify]);
  //       if ($setting->is_mail_verify == 1) {
  //         if ($setting->is_queue_enabled == 1) {
  //           dispatch(new EmailSendJob($emailData));
  //         } else {
  //           $email = new EmailHelper();
  //           $email->sendCustomMail($emailData, "custom");
  //         }
  //         Auth::logout();
  //         return redirect()->route("user.verify");
  //       }
  //     }
  //     if ($request->has('modal')) {
  //       return redirect()->back();
  //     } else {
  //       return redirect()->intended(route('user.dashboard'));
  //     }
  //   }

  //   // If Laravel auth fails, try OpenCart password verification
  //   $user = \App\Models\User::where('email', $request->login_email)->first();

  //   if ($user && $this->verifyOpenCartPassword($request->login_password, $user->password, $user->salt ?? '')) {
  //     // OpenCart password verification successful
  //     // Convert OpenCart password to Laravel hash and update
  //     $user->update([
  //       'password' => Hash::make($request->login_password),
  //       'salt' => null // Clear the salt as we're now using Laravel's hashing
  //     ]);

  //     // Log the user in manually
  //     Auth::login($user);

  //     // Continue with the same logic as Laravel auth success
  //     $setting = Setting::first();
  //     if (!Auth::user()->email_verify && $setting->is_mail_verify == 1) {
  //       Session::flash('error', __('Email not verify ! Please check your email for verification code.'));
  //       $verify = rand(pow(10, 6 - 1), pow(10, 6) - 1);
  //       $emailData = [
  //         'to' => $user->email,
  //         'subject' => "Email Verification",
  //         'body' => "Your verification code is " . $verify,
  //       ];
  //       $user->update(['email_token' => $verify]);
  //       if ($setting->is_mail_verify == 1) {
  //         if ($setting->is_queue_enabled == 1) {
  //           dispatch(new EmailSendJob($emailData));
  //         } else {
  //           $email = new EmailHelper();
  //           $email->sendCustomMail($emailData, "custom");
  //         }
  //         Auth::logout();
  //         return redirect()->route("user.verify");
  //       }
  //     }
  //     if ($request->has('modal')) {
  //       return redirect()->back();
  //     } else {
  //       return redirect()->intended(route('user.dashboard'));
  //     }
  //   }

  //   // if unsuccessful, then redirect back to the login with the form data
  //   Session::flash('error', __('Email Or Password Doesn\'t Match !'));
  //   return redirect()->back();
  // }

  // /**
  //  * Verify OpenCart password with salt
  //  *
  //  * @param string $plainPassword
  //  * @param string $hashedPassword
  //  * @param string $salt
  //  * @return bool
  //  */
  // private function verifyOpenCartPassword($plainPassword, $hashedPassword, $salt = '')
  // {
  //   if (empty($salt)) {
  //     // If no salt, check if it's a simple SHA1 hash (older OpenCart versions)
  //     return sha1($plainPassword) === $hashedPassword;
  //   }

  //   // OpenCart uses SHA1 with salt: sha1(salt + sha1(salt + sha1(password)))
  //   $hash1 = sha1($plainPassword);
  //   $hash2 = sha1($salt . $hash1);
  //   $hash3 = sha1($salt . $hash2);

  //   return $hash3 === $hashedPassword;
  // }

  // /**
  //  * Verify OpenCart password with salt
  //  *
  //  * @param string $plainPassword
  //  * @param string $hashedPassword
  //  * @param string $salt
  //  * @return bool
  //  */
  // private function verifyOpenCartPassword($plainPassword, $hashedPassword, $salt = '')
  // {
  //     if (empty($salt)) {
  //         // If no salt, check if it's a simple SHA1 hash (older OpenCart versions)
  //         return sha1($plainPassword) === $hashedPassword;
  //     }
      
  //     // OpenCart password hashing: sha1(salt + sha1(salt + sha1(password)))
  //     $hashedInput = sha1($salt . sha1($salt . sha1($plainPassword)));
      
  //     return $hashedInput === $hashedPassword;
  // }



  public function showVerifyForm()
  {

    return view('user.auth.verify');
  }

  public function verifySubmit(Request $request)
  {


    $user = User::where('email_token', $request->verify)->first();
    if (!$user) {
      Session::flash('error', __("Verify Code Doesn't Match !"));
      return redirect()->back();
    }
    if ($user->email_token == $request->verify) {
      $user->update(['email_token' => null, 'email_verify' => 1]);

      $setting = Setting::first();
      $emailData = [
        'to' => $user->email,
        'type' => "Registration",
        'user_name' => $user->displayName(),
        'order_cost' => '',
        'transaction_number' => '',
        'site_title' => Setting::first()->title,
      ];

      if ($setting->is_mail_verify == 1) {
        dispatch(new EmailSendJob($emailData, "template"));
      } else {
        $email = new EmailHelper();
        $email->sendTemplateMail($emailData, "template");
      }

      Auth::login($user);
      return redirect()->route('user.dashboard')->withSuccess(__('Email Verified Successfully.'));
    }


    // if unsuccessful, then redirect back to the login with the form data
    Session::flash('error', __('Email Or Password Doesn\'t Match !'));
    return redirect()->back();
  }

  public function logout()
  {
    Auth::logout();
    return redirect('/');
  }
}
