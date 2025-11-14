<?php
/**
 * Copyright © Alekseon sp. z o.o.
 * http://www.alekseon.com/
 */
namespace YuppimApi\Common;

/**
 * Class RestClient
 * @package YuppimApi\Common
 */
class ApiClient
{
    const HTTP_OK = 200;
    const HTTP_NOT_FOUND = 404;
    const HTTP_UNAUTHORIZED = 302;
    /**
     * @var
     */
    protected $apiToken;
    /**
     * @var
     */
    protected $baseUrl;

    /**
     * RestClient constructor.
     * @param $baseUrl
     * @param $apiToken
     */
    public function __construct(
        $baseUrl,
        $apiToken
    )
    {
        $this->baseUrl = $baseUrl;
        $this->apiToken = $apiToken;
    }

    /**
     * @param $endpointUri
     */
    public function send($endpointUri, $params = [])
    {
        $curl = curl_init();

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiToken
        ];

        if (!empty($params)) {
            $endpointUri = $endpointUri . '?' . http_build_query($params);
        }

        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . 'api/' . $endpointUri);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        return $this->handleResponse($httpCode, $response);
    }

    /**
     * @param $httpCode
     * @param $response
     * @return array|mixed
     */
    protected function handleResponse($httpCode, $response)
    {
        switch ($httpCode) {
            case self::HTTP_OK:
                $response = json_decode($response, true);
                break;
            case self::HTTP_NOT_FOUND:
                $response = ['error' => 'Resource not found'];
                break;
            case self::HTTP_UNAUTHORIZED:
                $response = ['error' => 'You are not authorized to access this API'];
                break;
            default:
                $error = 'Http error code: ' . $httpCode . '.';
                try {
                    $response = json_decode($response, true);
                    if (isset($response['message'])) {
                        $error .= ' ' . $response['message'];
                    }
                } catch (\Exception $e) {
                    // nothing
                }
                $response = ['error' => $error];
        }
        $response['status_code'] = $httpCode;
        return $response;
    }
}
