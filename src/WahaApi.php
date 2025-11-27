<?php

namespace NotificationChannels\Waha;

use DomainException;
use GuzzleHttp\Client as HttpClient;
use NotificationChannels\Waha\Exceptions\CouldNotSendNotification;

class WahaApi
{
    const FORMAT_JSON = 3;

    /** @var string */
    protected string $apiUrl;

    /** @var HttpClient */
    protected HttpClient $httpClient;

    /** @var string */
    protected string $sessionId;

    /** @var string */
    protected string $apiKey;

    /** @var boolean */
    public bool $isEnable;

    /** @var boolean */
    public bool $isDebug;

    /** @var string */
    public string $debugReceiveNumber;

    /** @var string */
    protected string $action = 'sendText';

    /** @var string */
    protected string $priority = '10';


    public function __construct($config)
    {
        $this->apiUrl = $config['apiUrl'];
        $this->sessionId = $config['sessionId'];
        $this->apiKey = $config['apiKey'];

        $this->isEnable = ($config['isEnable'] ?? 0);
        $this->isDebug = $config['isDebug'];
        $this->debugReceiveNumber = $config['debugReceiveNumber'];


        $this->httpClient = new HttpClient([
            'base_uri' =>  $this->apiUrl.'/api/'.$this->action,
            'timeout' => 8.0,
        ]);
    }

    /**
     * @param  array  $params
     *
     * @return array
     *
     * @throws CouldNotSendNotification
     */
    public function send(array $params)
    {
        if($this->isEnable)
        {
            try {
                $response = $this->httpClient->request('POST', $this->apiUrl.'/api/'.$this->action, [
                    'json' => [
                        'session' => $this->sessionId,
                        'chatId' => $params['to'].'@c.us',
                        'text' => $params['mesg'],
                        "linkPreview" => true,
                        "linkPreviewHighQuality" => true
                    ],
                    'headers' => [
                        'Accept' => 'application/json',
                        'X-Api-Key' => $this->apiKey,
                    ]
                ]);
                return json_decode((string) $response->getBody(), true);
            } catch (DomainException $exception) {
                throw CouldNotSendNotification::exceptionWahaRespondedWithAnError($exception);
            } catch (\Exception $exception) {
                throw CouldNotSendNotification::couldNotCommunicateWithWaha($exception);
            }
        }
    }
}
