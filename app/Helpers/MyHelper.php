<?php
namespace App\Helpers;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Mail;

class MyHelper
{
   
    public static function objFromPost($fieldArr = []): ?object
    {
        $request = request();
        $output = new \stdClass;
        if (count($fieldArr)) {
            foreach ($fieldArr as $value) {
                $val = $request->input($value);
                $output->$value = in_array(gettype($val), ['integer', 'double', 'string']) ? trim($val) : $val;
            }
        }
        return $output;
    }


    public static function sendEmail($to, $template, $data, $subject, $attachments = [])
    {
        try {
            $output = new \stdClass;
            $output->to = $to;
            $output->template = $template;
            $output->data = $data;
            $output->subject = $subject;
            $output->attachments = $attachments;
            if (env('APP_ENV') == 'production') {
                $output->response = Mail::send("emails.{$template}", $data, function ($message) use ($to, $subject, $attachments) {
                    $message->subject($subject)->to($to);
                    // ->bcc('development.vk@hotmail.com');
                    if (count($attachments) > 0) {
                        foreach ($attachments as $attachment) {
                            $message->attachData($attachment['file'], $attachment['name']);
                        }
                    }
                });
                $output->failures = Mail::failures();
            }
            \Log::info("Email sending response to:".$to." for subject :".$subject);
            \Log::info(json_encode($output));
            return $output;
        } catch (\Throwable $th) {
            \Log::error("Error while sending email");
            \Log::error($th);
        }
    }

    public static function generateRandomString($length = 6, $characters = 'upper_case,lower_case,numbers') :?string
    {
        // define variables used within the function
        $symbols = array();
        $passwords = array();
        $used_symbols = '';
        $pass = '';

        // an array of different character types
        $symbols['lower_case'] = 'abcdefghijklmnopqrstuvwxyz';
        $symbols['upper_case'] = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $symbols['numbers'] = '1234567890';
        $symbols['special_symbols'] = '!?~@#-_+<>[]{}';

        $characters = explode(',', $characters); // get characters types to be used for the password
        foreach ($characters as $key => $value) {
            $used_symbols .= $symbols[$value]; // build a string with all characters
        }
        $symbols_length = strlen($used_symbols) - 1; //strlen starts from 0 so to get number of characters deduct 1

        for ($p = 0; $p < 1; ++$p) {
            $pass = '';
            for ($i = 0; $i < $length; ++$i) {
                $n = rand(0, $symbols_length); // get a random character from the string with all characters
                $pass .= $used_symbols[$n]; // add the character to the password string
            }
            $passwords = $pass;
        }

        return $passwords; // return the generated password
    }

    public static function getGroupNavigation($all = false)
    {
        $navigations = \App\Models\Navigations::select([
            'id', 'name', 'icon', 'parent_id', 'action_path', 'show_in_menu',
        ])->where([
            'status' => 1,
            'show_in_permission' => 1,
        ])->get();
        if ($navigations->isNotEmpty()) {
            $navigations = self::arrayToTree($navigations->toArray(), null, $all);
        }
        return $navigations;
    }
    
    public static function getRolePermission($accessRoleId)
    {
        return \App\Models\RolePermissions::where([
            'role_id' => $accessRoleId,
        ])->pluck('navigation_id')->toArray();
    }
    
    public static function getAdminPermission($accessAdminId)
    {
        return \App\Models\AdminPermissions::where([
            'admin_id' => $accessAdminId,
        ])->pluck('navigation_id')->toArray();
    }
    
    public static function getAdminPermissionIDs($accessAdminId, $accessRoleId)
    {
        $adminPermissions = self::getAdminPermission($accessAdminId);
        if (count($adminPermissions)) {
            return $adminPermissions;
        } else {
            return self::getRolePermission($accessRoleId);
        }
    }
    
    public static function arrayToTree(array $elements, $parentId = 0, $all = false)
    {
        $branch = array();
        foreach ($elements as $element) {
            if ($all) {
                if ($element['parent_id'] == $parentId) {
                    $children = self::arrayToTree($elements, $element['id'], $all);
                    if ($children) {
                        $element['children'] = $children;
                    }
                    $branch[] = $element;
                }
            } else {
                if ($element['show_in_menu'] == 1) {
                    if ($element['parent_id'] == $parentId) {
                        $children = self::arrayToTree($elements, $element['id'], $all);
                        if ($children) {
                            $element['children'] = $children;
                        }
                        $branch[] = $element;
                    }
                }
            }
        }
        return $branch;
    }

    public static function navigationMenuListing($guard = 'admin', $saveSession = true, $accessAdminId = null, $accessRoleId = null)
    {
        $excludeRoleId = config('app.excludeRoleId');
        if ($saveSession == true) {
            $guardData = \Auth::guard($guard)->user();
            $accessAdminId = $guardData->id;
            $accessRoleId = $guardData->role_id;
        }
        if ($excludeRoleId == $accessRoleId) {
            $navigations = \App\Models\Navigations::select([
                'id', 'name', 'icon', 'parent_id', 'action_path', 'show_in_menu',
            ])
                ->where(['status' => 1])
                ->orderBy('priority', 'asc')
                ->get();
        } else {
            $allowedNavIds = self::getAdminPermissionIDs($accessAdminId, $accessRoleId);
            $navigations = \App\Models\Navigations::select([
                'id', 'name', 'icon', 'parent_id', 'action_path', 'show_in_menu',
            ])
                ->whereIn('id', $allowedNavIds)
                ->where(['status' => 1])
                ->orderBy('priority', 'asc')
                ->get();
        }
        if ($saveSession == true) {
            if (\Session::exists('navigationPermissions')) {
                \Session::remove('navigationPermissions');
            }
            \Session::put('navigationPermissions', $navigations->toArray());
            \Session::save();
        }
        if ($navigations->isNotEmpty()) {
            $navigations = self::arrayToTree($navigations->toArray(), null);
        }
        if ($saveSession == true) {
            if (\Session::exists('navigations')) {
                \Session::remove('navigations');
            }
            \Session::put('navigations', $navigations);
            \Session::save();
        } else {
            return $navigations;
        }
    }

    public static function hasAccess($actionPath, $exclude = false)
    {
        if (\Auth::guard('admin')->check()) {
            if (!\Session::get('navigations')) {
                self::navigationMenuListing();
            }
        }

        if ($exclude === true) {return true;}
        if (\Session::exists('navigationPermissions')) {
            $navigationPermissions = \Session::get('navigationPermissions');
            $key = array_search($actionPath, array_column($navigationPermissions, 'action_path'));
            if ($key !== false) {return true;} else {return false;}
        }
        return false;
    }

    public static function generateFilename()
    {
        return str_replace([' ', ':', '-'], '', \Carbon\Carbon::now()->toDateTimeString()) . generateRandomString(10, 'lower_case,upper_case,numbers');
    }

    public static function filterMobileNo($mobile = null, $dial_code = '91')
    {
        if (!$mobile || !$dial_code) {
            return '';
        }

        $mobile = str_replace('+', '', $mobile);
        if (substr($mobile, 0, strlen($dial_code)) === $dial_code) {
            $mobile = substr($mobile, strlen($dial_code));
        } elseif (substr($mobile, 0, 1) == "0") {
            $mobile = substr($mobile, 1);
        }

        return $mobile;
    }

    public static function getBtwDays($from_date = null, $to_date = null)
    {
        if (!$from_date || !$to_date) {
            return 0;
        }

        $from_date = new \DateTime($from_date);
        $to_date = new \DateTime($to_date);
        $interval = $from_date->diff($to_date);
        return $interval->format('%a');
    }

    public static function getRandomNumber($digits = 6)
    {
        return rand(pow(10, $digits - 1), pow(10, $digits) - 1);
    }

    public static function getDaysBetweenDates($startDate, $endDate, $format = 'Y-m-d')
    {
        $response = [];

        $total_months = \Carbon\Carbon::parse($endDate)->diffInDays(\Carbon\Carbon::parse($startDate)) / 30;
        $format = $total_months >= 2 ? 'M Y' : $format;

        $interval = \DateInterval::createFromDateString($total_months >= 2 ? '1 month' : '1 day');
        $period = new \Carbon\CarbonPeriod($startDate, $interval, $endDate);
        foreach ($period as $date) {
            $response[] = $date->format($format);
        }

        return [
            'dates' => $response,
            'date_format' => $format,
            'sql_date_format' => $format == 'Y-m-d' ? '%Y-%m-%d' : '%b %Y',
        ];
    }

    public static function strpos_arr($haystack, $needle)
    {
        $response = [];
        $needle = !is_array($needle) ? [$needle] : $needle;

        foreach ($needle as $key => $what) {
            if (($pos = strpos($what, $haystack)) !== false) {
                $response[] = $key;
            }
        }
        return $response;
    }

    public static function isCurrentRoute($routeName)
    {
        $routeName = substr($routeName, 0, strrpos($routeName, '.'));

        $currentRoute = \Route::currentRouteName();
        $currentRoute = substr($currentRoute, 0, strrpos($currentRoute, '.'));

        return $routeName == $currentRoute;
    }

    public static function uploadFile($filename, $dir = "files")
    {
        try {
            $file = request()->{$filename};
            $randomString = random_int(0, PHP_INT_MAX) . strtotime(now());
            $filename = $randomString . '.' . $file->getClientOriginalExtension();
            $file->move(public_path("uploads/{$dir}"), $filename);
            
            return $filename;
        } catch (\Throwable $th) {
            \Log::error($th);
            return null;
        }
    }

    public static function formatNumber($num, $decimals = 2)
    {
        return str_replace('.00', '', number_format($num, $decimals));
    }

    public static function saveBase64File($dataArr)
    {
        ['data_url' => $data_url, 'width' => $width, 'height' => $height] = $dataArr;

        $randomString = random_int(0, PHP_INT_MAX) . strtotime(now());
        $extension = explode('/', mime_content_type($data_url))[1];
        $filename = "{$randomString}.{$extension}";
        $imagePath = public_path('uploads/files/');

        /*$manager = new ImageManager(new Driver());
        $image = $manager->read(file_get_contents($data_url));
        $image->resize($width, $height);
        $image->save("{$imagePath}{$filename}");*/

        // $manager = new ImageManager(file_get_contents($data_url));
        // $manager->resize($width, $height)
        //     ->encode($extension)
        //     ->save("{$imagePath}{$filename}");

        // Optimize Image
        // $imagePath = app()->basePath() . "/uploads/images/{$filename}";
        // \ImageOptimizer::optimize($imagePath);

        return $filename;
    }

    public static function createFieldValidationRule($fieldObj)
    {
        $validationRule = '';

        $validationRule .= $fieldObj->is_required?'required|':'nullable|';
        $validationRule .= $fieldObj->is_multiple?'array|':'';
        $validationRule .= $fieldObj->is_email?'email|':'';

        $validationRule .= $fieldObj->field_type == 'String'?'string|':($fieldObj->field_type == 'Integer'?'numeric|':($fieldObj->field_type == 'Date'?'date|date_format:Y-m-d':($fieldObj->field_type == 'DateTime'?'date|date_format:Y-m-d H:i:s':'' )));

        if( !blank($fieldObj->table_name) && !blank($fieldObj->table_column) )
            $validationRule .= 'exists:'.$fieldObj->table_name.",".$fieldObj->table_column."|";

        if($fieldObj->field_type == 'List' || $fieldObj->field_type == 'Options')
            $validationRule .= "in:".$fieldObj->field_options."|";

        if($fieldObj->field_type == 'File')
        {
            if($fieldObj->file_type = "image")
            {
                $validationRule .= 'image|';
                
                $validationRule .= 'mimes:'.blank($fieldObj->allowed_extensions)?'jpeg,png,jpg':$fieldObj->allowed_extensions."|";
                $validationRule .= blank($fieldObj->file_size)?'':'max:'.$fieldObj->file_size."|";
                $validationRule .= $fieldObj->dimensions?'dimensions:width='.$fieldObj->file_width.",height=".$fieldObj->file_height."|":'';
            }
            else
            {
                $validationRule .= 'mimes:'.$fieldObj->allowed_extensions.'|';
                $validationRule .= blank($fieldObj->file_size)?'':'max:'.$fieldObj->file_size."|";
            }
        }

        return $validationRule;
    }


    public static function createValidationArray()
    {
        
        $rules = [
                    'name' =>'required|string|max:255',
                    'email'=>'required|email|unique:contacts',
                    'mobile'=>'required|numeric|unique:contacts'
            ];

        $validationRules = \App\Models\ContactFields::select('field_name','validation_rule')->get()->pluck('field_name','validation_rule')->toArray();

        dd(array_merge($rules,$validationRules));
    }
}

