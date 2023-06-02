<?php

use App\Core\Response;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;


function api()
{
    return new Response();
}


function carbon($date)
{
    if ($date === '' || empty($date)){
        return null;
    }
    $date = explode("-" , $date);
    return count($date) === 3 ? Carbon::createMidnightDate( $date[0] , $date[1] , $date[2] ) : now();
}


function obfuscate_email($email)
{
    $em   = explode("@",$email);
    $name = implode('@',array_slice($em, 0, count($em)-1));
    $len  = floor(strlen($name)/2);

    return substr($name,0, $len) . str_repeat('*', $len) . "@" . end($em);
}


function obfuscate_phone_number($number)
{

    return str_repeat("*", strlen($number)-4) . substr($number, -4);
}


function validation_error($field, $message)
{
    throw ValidationException::withMessages([ $field => $message ]);
}

function password_policy($user)
{
    return ['required', 'string', 'min:8', 'max:20' ,  'confirmed' , 'regex:/[a-z]/','regex:/[A-Z]/','regex:/[0-9]/','regex:/[@$!%*#?&]/' ,'password_history_id:' . $user->id ];
}