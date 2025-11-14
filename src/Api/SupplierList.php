<?php
/**
 * Copyright © Alekseon sp. z o.o.
 * http://www.alekseon.com/
 */
namespace YuppimApi\Api;

use YuppimApi\Common\AbstractApi;

class SupplierList  extends AbstractApi
{
    protected $endpoint = 'suppliers';

    /**
     * @return mixed
     */
    public function get()
    {
        return $this->apiClient->send($this->endpoint);
    }
}