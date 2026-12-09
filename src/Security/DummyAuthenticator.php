<?php

namespace App\Security;

use App\Controller\Dev\InsecureDevLoginController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\AuthenticationServiceException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;

/**
 * This is a minimal authenticator that does not implement any logic.
 * It is used as a placeholder during early development, as an authenticator is
 * required for insecure dev login.
 *
 * @see InsecureDevLoginController::insecureLogin()
 */
class DummyAuthenticator extends AbstractAuthenticator
{
    public function supports(Request $request): ?bool
    {
        return false;
    }

    public function authenticate(Request $request): Passport
    {
        throw new AuthenticationServiceException('Not implemented.');
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        throw new AuthenticationServiceException('Not implemented.');
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        throw new AuthenticationServiceException('Not implemented.');
    }
}
