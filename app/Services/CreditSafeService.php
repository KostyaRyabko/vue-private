<?php


namespace App\Services;


use Exception;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7;


class Personnummer
{
    private
        $year = null,
        $month = null,
        $day = null,
        $bn = null;

    public function __construct($year, $month, $day, $bn)
    {
        $this->year = $year;
        $this->month = $month;
        $this->day = $day;
        $this->bn = $bn;
    }

    public static function validateString($personnummer)
    {
        return self::createFromString($personnummer) !== null;
    }

    public static function createFromString($personnummer)
    {
        // Ett personnummer består av 6 siffror (yymmdd), ett skiljetecken som är antingen ett bindestreck
        // eller ett plustecken (i de fall personen är 100 eller äldre), ett tre siffror långt
        // födelsenummer och en kontrollsiffra.
        //
        // Som tidigare påpekats så kan vi inte använda regjuljära uttryck för att validera numret
        // eftersom att vi även måste kontrollera att det är ett giltigt datum samt verifiera
        // att kontrollsiffran stämmer, men vi kan använda det för att kontrollera textformatet
        // och dela upp det i användbara delar:

        if (preg_match("/^
            (\d{2}) # 1: År
            (\d{2}) # 2: Månad
            (\d{2}) # 3: Dag
            (\d{3}) # 5: Födelsenummer
            (\d{1}) # 6: Kontrollsiffra
        $/x", $personnummer, $m)) {
            $year = (int)$m[1];
            $month = (int)$m[2];
            $day = (int)$m[3];
            $bn = (int)$m[4];
            $check = (int)$m[5];

            // Innan vi kan kontrollera datumet så måste vi normalisera födelseåret:
            $year = self::normalizeYear($year, false);

            // Sedan kan vi kontrollera att datumet är giltigt,
            // PHP har en standardfunktion för syftet, använd den:
            if (checkdate($month, $day, $year)) {
                // Sedan verifierar vi kontrollsiffran:
                if ($check === self::calcCheckDigit($year, $month, $day, $bn)) {
                    return new self($year, $month, $day, $bn);
                }
            }
        }

        return null;
    }

    private static function normalizeYear($birthYear, $hundredOrOlder = false)
    {
        $currentYear = (int)date("Y");
        $currentCentury = floor($currentYear / 100) * 100;
        $currentYear = $currentYear % 100;

        if ($hundredOrOlder) {
            if ($birthYear > $currentYear) {
                return $birthYear + $currentCentury - 200;
            } else {
                return $birthYear + $currentCentury - 100;
            }
        } else {
            if ($birthYear > $currentYear) {
                return $birthYear + $currentCentury - 100;
            } else {
                return $birthYear + $currentCentury;
            }
        }
    }

    private static function calcCheckDigit($year, $month, $day, $bn)
    {
        // Skapa en sträng med tvåsiffriga datumkomponenter och födelsenumret:
        $digits = sprintf(
            '%02d%02d%02d%03d',
            substr((string)$year, 2, 2),
            $month,
            $day,
            $bn
        );

        $sum = 0;

        // För varje tecken...
        for ($i = 0, $c1 = strlen($digits); $i < $c1; ++$i) {
            // Multiplicera siffran omväxlande med 1 eller 2:
            $t = (string)((int)$digits[$i] * ($i % 2 === 0 ? 2 : 1));

            // För varje siffra i resultatet:
            for ($n = 0, $c2 = strlen($t); $n < $c2; ++$n) {
                // Addera till summan:
                $sum += (int)$t[$n];
            }
        }

        // Hämta resten och subtrahera den från 10:
        $check = 10 - $sum % 10;

        // Om resten är 10 så blir kontrollsiffran 0:
        return $check === 10 ? 0 : $check;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function getMonth()
    {
        return $this->month;
    }

    public function getDay()
    {
        return $this->day;
    }

    public function getBirthNumber()
    {
        return $this->bn;
    }

    public function getGender()
    {
        return $this->bn % 2;
    }

    public function getCheckDigit()
    {
        return self::calcCheckDigit($this->year, $this->month, $this->day, $this->bn);
    }

    public function toString()
    {
        return sprintf(
            '%s%02d%02d%s%03d%d',
            substr((string)$this->year, 2, 2),
            $this->month,
            $this->day,
            ((int)date("Y") - $this->year < 100 ? "-" : "+"),
            $this->bn,
            $this->getCheckDigit()
        );
    }

    public function __toString()
    {
        return $this->toString();
    }
}

class CreditSafeService
{

    const CREDIT_SAFE_URL = 'https://creditsafe.myaudit.app/api/v1/';

    /**
     * @var HttpClient
     */
    private $httpClient;

    private $token;

    public function __construct()
    {
        $this->token = 'cot123';
        $this->httpClient = new HttpClient([
            'base_uri' => self::CREDIT_SAFE_URL,
            'headers' => [
                'accept' => 'application/json',
            ],
        ]);

    }

    public function getPersonBasicInfo($personNumber): array
    {
        try {

            $uri = 'basic-info/private/' . $personNumber;
            $response = $this->httpClient->request('GET', $uri, [
                'headers' => [
                    'token' => $this->token,
                ],
            ]);
            $responseBody = $response->getBody();
            return json_decode($responseBody, true);
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $reason = $response->getReasonPhrase();
            throw new Exception('CreditSafe Service [getPersonBasicInfo]: ' . $reason);
        } catch (GuzzleException $e) {
            throw new Exception('CreditSafe Service [getPersonBasicInfo]: ' . Psr7\Message::toString($e->getResponse()));
        } catch (Exception $e) {
            throw new Exception('CreditSafe Service [getPersonBasicInfo]: ' . $e->getMessage());
        }
    }

    /**
     * @param $org_number
     * @return mixed
     * @throws Exception
     */
    public function getBasicCompanyInfo($org_number)
    {
        try {
            $uri = 'basic-info/company/' . $org_number;
            $response = $this->httpClient->request('GET', $uri, [
                'headers' => [
                    'token' => $this->token,
                ],
            ]);
            $responseBody = $response->getBody();
            return json_decode($responseBody, true);
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $reason = $response->getReasonPhrase();
            throw new \Exception('CreditSafe Service [getBasicCompanyInfo]: ' . $reason);
        } catch (GuzzleException $e) {
            throw new \Exception('CreditSafe Service [getBasicCompanyInfo]: ' . Psr7\Message::toString($e->getResponse()));
        } catch (Exception $e) {
            throw new \Exception('CreditSafe Service [getBasicCompanyInfo]: ' . $e->getMessage());
        }
    }

    /**
     * @param $org_number
     * @return mixed
     * @throws Exception
     */
    public function getCreditCompanyInfo($org_number)
    {
        try {

            $uri = 'credit-info/company/' . $org_number;
            $response = $this->httpClient->request('GET', $uri, [
                'headers' => [
                    'token' => $this->token,
                ],
            ]);
            $responseBody = $response->getBody();
            return json_decode($responseBody, true);
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $reason = $response->getReasonPhrase();
            throw new \Exception('CreditSafe Service [getCreditCompanyInfo]: ' . $reason);
        } catch (GuzzleException $e) {
            throw new \Exception('CreditSafe Service [getCreditCompanyInfo]: ' . Psr7\Message::toString($e->getResponse()));
        } catch (Exception $e) {
            throw new \Exception('CreditSafe Service [getCreditCompanyInfo]: ' . $e->getMessage());
        }
    }

    /**
     * @param $searchString
     * @return mixed
     * @throws Exception
     */
    public function searchCompany($searchString, $token = null)
    {
        try {
            if (!empty($token)) {
                $this->setToken($token);
            }

            $uri = 'company-search/' . $searchString;
            $response = $this->httpClient->request('GET', $uri, [
                'headers' => [
                    'token' => $this->token,
                ],
            ]);
            $responseBody = $response->getBody();

            return json_decode($responseBody, true);
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $reason = $response->getReasonPhrase();
            throw new \Exception('CreditSafe Service [getCreditCompanyInfo]: ' . $reason);
        } catch (GuzzleException $e) {
            throw new \Exception('CreditSafe Service [getCreditCompanyInfo]: ' . Psr7\Message::toString($e->getResponse()));
        } catch (Exception $e) {
            throw new \Exception('CreditSafe Service [getCreditCompanyInfo]: ' . $e->getMessage());
        }
    }

    public function testIfNotLegal($orgNumber)
    {

        $orgNumber = str_replace('-', '', trim($orgNumber));

        if (str_starts_with($orgNumber, '55')) {
            return true;
        }

        if (str_starts_with($orgNumber, '916') || str_starts_with($orgNumber, '969')) {
            return false;
        }

        $second = intval(substr($orgNumber, 2, 2));
        if ($second > 12) {
            return true;
        }

        if (str_ends_with($orgNumber, '01') && strlen($orgNumber) == 12) {
            return false;
        }
        if (str_ends_with($orgNumber, '02') && strlen($orgNumber) == 12) {
            return false;
        }

        if ((str_starts_with($orgNumber, '19') || str_starts_with($orgNumber, '20')) && strlen($orgNumber) == 12) {
            return false;
        }


        $testPnum = Personnummer::createFromString($orgNumber);
        if ($testPnum) {
            return false;
        }

        return true;
    }

    public function calculateLimits($orgNumber)
    {

        if (!$this->testIfNotLegal($orgNumber)) {
            try {
                $company = $this->getBasicCompanyInfo($orgNumber);
            } catch (\Exception $ex) {
                return [
                    'company_rating' => 0,
                    'register_date' => 'Unknown',
                    'isNew' => false,
                    'payment_period' => 15,
                    'limit' => 0,
                    'csLimit' => 0,
                    'rating_text' => 'Private Error'
                ];
            }
            $mainData = $company['data']['NewDataSet']['GETDATA_RESPONSE'];
            return [
                'company_rating' => 0,
                'register_date' => $mainData['INCORPORATION_DATE'],
                'isNew' => false,
                'payment_period' => 15,
                'limit' => 0,
                'csLimit' => 0,
                'rating_text' => 'Privat'
            ];
        }


        try {
            $company = $this->getCreditCompanyInfo($orgNumber);
        } catch (\Exception $ex) {
            return [
                'company_rating' => 0,
                'register_date' => 'Unknown',
                'isNew' => false,
                'payment_period' => 15,
                'limit' => 0,
                'csLimit' => 0,
                'rating_text' => 'Error'
            ];
        }
        $mainData = $company['data']['NewDataSet']['GETDATA_RESPONSE'];

        $result = [];

        $result['company_rating'] = $mainData['RATING'];
        //$result['company_credit_info'] = json_encode($company['data']['NewDataSet']);

        $result['register_date'] = $mainData['INCORPORATION_DATE'];

        $timeCreated = new \DateTime($mainData['INCORPORATION_DATE']);
        $present = date_create('now');

        $interval = date_diff($present, $timeCreated);
        $isNew = $interval->y == 0;
        $result['isNew'] = $isNew;

        $csLimit = 0;
        if (is_numeric($mainData['LIMIT'])) {
            $csLimit = $mainData['LIMIT'];
        }


        $limit = 5000;

        if ($result['company_rating'] >= 20) {
            $limit = 15000;
        }

        if ($result['company_rating'] >= 30) {
            $limit = 25000;
        }

        if ($result['company_rating'] >= 40) {
            $limit = 75000;
        }

        if ($result['company_rating'] > 50) {
            $payment_period = 30;
        } else {
            $payment_period = 15;
        }

        $result['payment_period'] = $payment_period;
        $result['limit'] = $limit;
        $result['csLimit'] = $csLimit;
        $result['rating_text'] = $mainData['RATING_TEXT'];


        return $result;

    }

}
