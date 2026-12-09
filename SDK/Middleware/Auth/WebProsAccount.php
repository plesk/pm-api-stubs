<?php
// Copyright 1999-2026. WebPros International GmbH. All rights reserved.
namespace Plesk\SDK\Middleware\Auth;
/**
 * Initializes Plesk session from a WebPros Account access token passed as a bearer token
 * in the "Authorization" header. The token is accepted only if it carries every required scope
 * and its subject is linked to a Plesk account.
 * An administrator can act as another user named in the "X-Impersonate-Login" header.
 * @see \Plesk\SDK\Middleware\Access\Session To enforce that session was opened by this middleware.
 * @since 18.0.81
 */
class WebProsAccount implements \Psr\Http\Server\MiddlewareInterface
{

    private const AUTH_SCHEME = 'Bearer ';

    /**
     * @param string|null $requiredScopes Space separated list of scopes the token must carry, all of them.
     *                                    Defaults to the webProsAccount.mcp.scope configuration option.
     * @param ResponseFactoryInterface|null $factory Creates the impersonation error responses. Defaults to Slim.
     *                                               @since 18.0.83
     */
    public function __construct(?string $requiredScopes = null, ?int $loginDelay = null, $connector = null, ?\Psr\Http\Message\ResponseFactoryInterface $factory = null) { }

    public function process(\Psr\Http\Message\ServerRequestInterface $request, \Psr\Http\Server\RequestHandlerInterface $handler): \Psr\Http\Message\ResponseInterface { }

}
