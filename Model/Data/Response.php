<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model\Data;

use BigTeddies\CouponOnMobile\Api\Data\ResponseInterface;
use Magento\Framework\Api\AbstractSimpleObject;

class Response extends AbstractSimpleObject implements ResponseInterface
{
    CONST string MESSAGE = 'message';
    CONST string SUCCESS = 'success';

    /**
     * Retrieves the message.
     *
     * @return string The message content.
     */
    public function getMessage(): string
    {
        return $this->_get(self::MESSAGE);
    }

    /**
     * Sets the message data.
     *
     * @param string $message The message to be set.
     * @return ResponseInterface The response object after setting the message.
     */
    public function setMessage(string $message): ResponseInterface
    {
        return $this->setData(self::MESSAGE, $message);
    }

    /**
     * Retrieves the success status.
     *
     * @return bool The success status.
     */
    public function getSuccess(): bool
    {
        return $this->_get(self::SUCCESS);
    }

    /**
     * Sets the success status.
     *
     * @param bool $success The success status to be set.
     * @return ResponseInterface The response object after setting the success status.
     */
    public function setSuccess(bool $success): ResponseInterface
    {
        return $this->setData(self::SUCCESS, $success);
    }
}
