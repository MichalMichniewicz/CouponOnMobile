<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Api\Data;

interface ResponseInterface
{
    /**
     * Get message.
     *
     * @return string
     */
    public function getMessage(): string;

    /**
     * Set message.
     *
     * @param string $message
     * @return ResponseInterface
     */
    public function setMessage(string $message): ResponseInterface;

    /**
     * Get success.
     *
     * @return bool
     */
    public function getSuccess(): bool;

    /**
     * Set success.
     *
     * @param bool $success
     * @return ResponseInterface
     */
    public function setSuccess(bool $success): ResponseInterface;
}
