<?php
// Copyright 1999-2026. WebPros International GmbH. All rights reserved.
/**
 * Promo block for admin home page
 *
 * @package Plesk_Modules
 * @since 11.0
 */
abstract class pm_Promo_AdminHome implements pm_Hook_Interface
{

    /**
     * Module identity
     *
     * @var string
     */
    protected $_moduleId;

    /**
     * Create promo block
     *
     */
    public function __construct() { }

    /**
     * Retrieve translated message from locale file
     *
     * @param string $key
     * @param array $params
     * @return string
     * @since 12.0 added argument $params
     */
    public function lmsg($key, $params = []) { }

    /**
     * Check if block is active
     *
     * @return bool
     */
    public function isActive() { }

    /**
     * On hide event hook
     *
     */
    public function onHide() { }

    /**
     * Retrieve text for promo title
     *
     * @return string
     */
    public function getTitle() { }

    /**
     * Retrieve promo text
     *
     * @return string
     */
    public function getText() { }

    /**
     * Retrieve icon URL (for 32x32 icon)
     *
     * @return string
     */
    public function getIconUrl() { }

    /**
     * Retrieve position of the promo block among the other promo blocks, the lower value goes first
     *
     * The built-in promo blocks have order 0 and go before the blocks of extensions with the same order,
     * so a negative value places the block before them.
     *
     * @return int
     * @since 18.0.82
     */
    public function getOrder() { }

    /**
     * Retrieve text for Hide link
     *
     * @return string
     */
    public function getHideText() { }

    /**
     * Retrieve URL for promo button
     *
     * @return string
     */
    public function getButtonUrl() { }

    /**
     * Retrieve text for promo button
     *
     * @return string
     */
    public function getButtonText() { }

    /**
     * Retrieve a stable identifier for the Home promo button, collected by user activity tracking.
     * The default combines the module ID and the normalized promo class name.
     *
     * @return string
     * @since 18.0.83
     */
    public function getButtonId() { }

}
