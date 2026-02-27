<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Route;
use Throwable;
use Log;
use Mail;
use App\Mail\ExceptionOccured;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            
            $this->sendEmail($e);
        });
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function sendEmail(Throwable $exception)
    {
       try {
   
            $content['message'] = $exception->getMessage();
            $content['file'] = $exception->getFile();
            $content['line'] = $exception->getLine();
            $content['trace'] = $exception->getTrace();
  
            $content['url'] = request()->url();
            $content['body'] = request()->all();
            $content['ip'] = request()->ip();

            $from_address           = 'no-reply@nepra.co.in';
            $from_address_name      = env("MAIL_FROM_NAME");
            $emails                 = EXCEPTION_EMAILS;
            $subject                = env('APP_NAME').": Exception Occured!!!";

            $sendEmail      = Mail::send("emails.exception",['content' => $content], function($message) use ($from_address,$subject,$emails) {
                                $message->from($from_address);
                                $message->to($emails);
                                $message->subject($subject);
            });
  
        } catch (Throwable $exception) {
            Log::error($exception);
        }
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if(isset($_SERVER['HTTP_X_DEVICE_TYPE'])) {
            if (in_array($_SERVER['HTTP_X_DEVICE_TYPE'], ['ANDROID','IOS'])) {
                return sendError('Unauthenticated User.',[],UNAUTHENTICATED);
            }
        } else {
            return Redirect()->route("company");
        }
    }
}
