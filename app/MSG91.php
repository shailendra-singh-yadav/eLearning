<?php
namespace app;
use Auth;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Http\Controllers\Api\BaseController as BaseController;



/**
* class MSG91 to send SMS on Mobile Numbers.
* @author Shailendra Singh
*/
class MSG91 extends BaseController{

    function __construct() {

    }

    private $API_KEY = 'API_KEY';
    private $SENDER_ID = "VERIFY";
    private $ROUTE_NO = 4;
    private $RESPONSE_TYPE = 'json';


    public function sendOtp($mobile)
    {
        $response = array();
        //$userId = Auth::user()->id;

        $users = User::where('mobile_no', $mobile)->first();

        if ( isset($users['mobile_no']) && $users['mobile_no'] =="" ) {
            $response['error'] = 1;
            $response['message'] = 'Invalid mobile number';
            $response['loggedIn'] = 1;
        } 
        else {
          
            $otp = rand(100000, 999999);
            $MSG91 = new MSG91();

            $msg91Response = $MSG91->sendSMS($otp,$users['mobile']);

            if($msg91Response['error']){
                $response['error'] = 1;
                $response['message'] = $msg91Response['message'];
                $response['loggedIn'] = 1;
            }
            else{

                $response['error'] = 0;
                $response['message'] = 'Your OTP is created.';
                $response['OTP'] = $otp;
                $response['loggedIn'] = 1;

                //entry into verification_codes table
                $MobileOtp = VerificationCode::updateOrCreate(['mobile_no' => $mobile],
                                                [
                                                    'otp' => $otp,
                                                    'mobile_no'=>$mobile,
                                                    'user_id'=>$users['id'],
                                                    'role'=>$users['role'],
                                                    'expire_at'=> Carbon::now()->addMinutes(2)
                                                ]
                                        );

            }
        }
        return json_encode($response);
    }


    //Using curl
    public function sendSMS($OTP, $mobileNumber){
        $isError = 0;
        $errorMessage = true;

        //Your message to send, Adding URL encoding.
        $message = urlencode("Welcome to www.codershood.info , Your OPT is : $OTP");
     

        //Preparing post parameters
        $postData = array(
            'authkey' => $this->API_KEY,
            'mobiles' => $mobileNumber,
            'message' => $message,
            'sender' => $this->SENDER_ID,
            'route' => $this->ROUTE_NO,
            'response' => $this->RESPONSE_TYPE
        );
     
        $url = "https://control.msg91.com/sendhttp.php";
     
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData
        ));
     
     
        //Ignore SSL certificate verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
     
     
        //get response
        $output = curl_exec($ch);
     
        //Print error if any
        if (curl_errno($ch)) {
            $isError = true;
            $errorMessage = curl_error($ch);
        }
        curl_close($ch);
        if($isError){
            return array('error' => 1 , 'message' => $errorMessage);
        }else{
            return array('error' => 0 );
        }
    }

    /**
    * Function to verify OTP.
    *
    * @return Response
    */

    public function verifyOtp($request){

        //print_r($request);
        $response = array();
        $enteredOtp = $request['otp'];
        $user = GetUserDetails($request['mobile_no'],$email="");
        
        if($user->id == "" || $user->id == null){
            echo 'a';

            $response['error'] = 1;
            $response['message'] = 'You are logged out, Login again.';
            $response['loggedIn'] = 0;

        }
        else
        {
            #Validation Logic
            $verificationCode = VerificationCode::where('user_id', $user->id)
                                //->where('otp', $enteredOtp)
                                ->first();

            $now = Carbon::now();
           
            if($verificationCode && $now->isAfter($verificationCode->expire_at))
            {
                $response['error'] = 1;
                $response['OTP'] = $verificationCode->otp;
                $response['mobile_no'] = $verificationCode->mobile_no;
                $response['message'] = "Your OTP has been expired";
            }
            else if($verificationCode->otp == $enteredOtp)
            {
                # Updating user's status "is_verified" as 1.

                $status = $this->UpdateUserStatus($user->id);
                
                $response['error'] = 0;
                $response['OTP'] = $verificationCode->otp;
                $response['mobile_no'] = $verificationCode->mobile_no;
                $response['message'] = "Your Number is Verified.";
            }
            else{
                $response['error'] = 1;
                $response['OTP'] = $verificationCode->otp;
                $response['mobile_no'] = $verificationCode->mobile_no;
                $response['message'] = "OTP does not match.";
            }

        }
        return  json_encode($response);
    }

    public function UpdateUserStatus($userId)
    {
        $user = User::where('id', $userId)->update(['mobile_verified_at' => '1']);
        if($user){
            $verificationCode = VerificationCode::where('user_id', $userId)
                                                ->update([
                                                    'is_verified' => 1
                                                ]);
            if($verificationCode){
                return true;
            }else{
                return false;
            }
        }

    }


}


?>