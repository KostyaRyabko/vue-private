<?php

namespace App\Services;

use App\BankidSession;
use App\Task;
use GuzzleHttp\Client;
use Illuminate\Support\Str;

class BankidService
{
    /**
     * @var string
     */
    private $url;
    /**
     * @var string
     */
    private $certPath;
    /**
     * @var string
     */
    private $passphrase;
    /**
     * @var \Illuminate\Config\Repository
     */
    private $dummy;
    /**
     * @var bool
     */
    private $nss;
    /**
     * @var \Illuminate\Config\Repository
     */
    private $certName;

    function __construct()
    {
        $this->url = 'https://bankid.myaudit.app/api/v1/bankid/';
        $this->key = 'cottest';
        $this->dummy = '198812308577';
    }


    // API Rewrite

    private function apiCall($method, $params) {

        $url = $this->url.$method;

        $client = new Client();

        $response = $client->post($url, [
            'headers'=>[
                'token'=>$this->key
            ],
            'form_params'=>$params
        ]);


        if(!$response->getStatusCode() === 200) throw new \Exception("Error BankId API");

        $body = $response->getBody();

        return json_decode($body);
    }

    private  function apiLogin() {
        $data['qr'] = 1; // login through qr-code is required.
        return $this->apiCall('login',$data);
    }

    private  function apiCollect($orderRef) {
        return $this->apiCall('poll/'.$orderRef,[]);
    }

    private  function apiSign($personalNumber, $userVisibleData, $userHiddenData = null ) {
        return $this->apiCall('sign',['ssn'=>$personalNumber, 'text'=>$userVisibleData, 'ref'=>base64_encode($userHiddenData)]);
    }


    public function login() {
        try {
            return $this->apiLogin();
        } catch (\Exception $ex) {
            return ['success'=>false, 'status'=>$ex->getMessage()];
        }
    }



    public function sign($personalNumber, Task $task, $answer, $text, $isQr = false) {
        try {

            if($personalNumber == $this->dummy) {
                return $this->signDummy($task, $answer);
            }

            $response1 = $this->apiSign($personalNumber, $text, $task->id);
            if ($response1) {
                $status = $this->getBankidStatus($response1->orderRef);


                $session = new BankidSession();
                $session->answer = $answer;
                $session->task_id = $task->id;
                $session->orderRef = $response1->orderRef;
                $session->status = $status['status'];
                $session->json_data = json_encode($response1);
                $session->save();
                return ['success' => true, 'orderRef' => $response1->orderRef, 'status' => $status['status'], 'autostart'=>$response1->autostart];
            }
        } catch (\Exception $ex) {
            return ['success'=>false, 'status'=>$ex->getMessage()];
        }
    }

    public function signDummy(Task $task, $answer) {

        $ref = Str::uuid().'-dummy';

        $session = new BankidSession();
        $session->task_id = $task->id;
        $session->answer = $answer;
        $session->orderRef = $ref;
        $session->status = 'DUMMY_START';
        $session->save();

        return ['success' => true, 'orderRef' => $ref, 'status' => 'dummy', 'autostart'=>null];

    }


    public function getBankidStatus($orderRef) {
        try {
            if (preg_match('/-dummy$/', $orderRef)) {
                return $this->statusDummy($orderRef);
            }

            $response =$this->apiCollect($orderRef);
            return [
                'orderRef'=>$orderRef,
                'status' => $response->status,
                'userInfo' => isset($response->userInfo)  ? $response->userInfo : null,
                'qr'=>isset($response->qr)?$response->qr:null
            ];
        } catch (\Exception $ex) {
            return [
                'status' => 'error',
                'userInfo' => null,
                'mesasge'=>$ex->getMessage()
            ];
        }
    }

    public function statusDummy($orderRef)
    {
        return [
            'orderRef' => $orderRef,
            'status' => 'complete',
            'userInfo' => (object)[
                'givenName' => 'John',
                'surname' => 'Doe',
                'name' => 'John Doe',
                'personalNumber' => $this->dummy,
            ]
        ];
    }

}
