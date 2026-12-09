<?php
// Copyright 1999-2026. WebPros International GmbH. All rights reserved.
namespace Plesk\SDK\Middleware\Auth;
/**
 * Initializes Plesk session from the "X-API-Key" header.
 * An administrator's key can act as another user named in the "X-Impersonate-Login" header.
 * @see \Plesk\SDK\Middleware\Access\Session To enforce that session was opened by this middleware.
 * @since 18.0.41
 */
class ApiKey implements \Psr\Http\Server\MiddlewareInterface
{

    /**
     * @param ResponseFactoryInterface|null $factory Creates the impersonation error responses. Defaults to Slim.
     *                                               @since 18.0.83
     */
    public function __construct(?int $loginDelay = null, ?\Psr\Http\Message\ResponseFactoryInterface $factory = null) { }

    public function process(\Psr\Http\Message\ServerRequestInterface $request, \Psr\Http\Server\RequestHandlerInterface $handler): \Psr\Http\Message\ResponseInterface { }

}
