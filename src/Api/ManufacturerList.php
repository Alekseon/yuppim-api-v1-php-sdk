<?php
/**
 * Copyright © Alekseon sp. z o.o.
 * http://www.alekseon.com/
 */
namespace YuppimApi\Api;

class ManufacturerList  extends AbstractApi
{
    protected $endpoint = 'manufacturers';

    /**
     * @return mixed
     */
    public function get()
    {
        return $this->apiClient->send($this->endpoint);
    }
}