<?php
// Copyright 1999-2026. WebPros International GmbH. All rights reserved.
/**
 * Email notification class
 *
 * @package Plesk_Modules
 * @since 18.0
 */
abstract class pm_Notifications_EmailNotification
{

    /** @since 18.0.83 */
    public const RECIPIENT_ADMIN = 'admin';

    /** @since 18.0.83 */
    public const RECIPIENT_RESELLER = 'reseller';

    /** @since 18.0.83 */
    public const RECIPIENT_CUSTOMER = 'customer';

    /**
     * Retrieve title of notification, which will be shown at settings page
     *
     * @return string
     */
    public function getTitle() { }

    /**
     * Retrieve notification message
     *
     * @return string
     */
    public function getMessage() { }

    /**
     * Retrieve notification subject
     *
     * @return string
     */
    public function getSubject() { }

    /**
     * Check that notification will send to admin by default
     *
     * @return bool
     */
    public function sendToAdmin() { }

    /**
     * Check that notification will send to reseller by default
     *
     * @return bool
     */
    public function sendToReseller() { }

    /**
     * Check that notification will send to customer by default
     *
     * @return bool
     */
    public function sendToCustomer() { }

    /**
     * Retrieve recipients to which notification can be possibly sent
     *
     * @return string[]
     * @since 18.0.83
     */
    public function getAllowedRecipients(): array { }

}
