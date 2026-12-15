<?php

namespace App\Security\Dev;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Authorization\AccessDeniedHandlerInterface;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

/**
 * A simple handler that redirects 403 errors to the dev login chooser.
 * Also sets target path if that is sensible, so users get redirected to the original desired location.
 * See access_denied_handler in config/packages/security.yaml.
 */
class InsecureDevAccessDeniedHandler implements AccessDeniedHandlerInterface
{
    use TargetPathTrait;

    public function __construct(
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly Security $security,
    ) {
    }

    public function handle(Request $request, AccessDeniedException $accessDeniedException): ?Response
    {
        if ($request->isMethod('GET') && $request->hasSession()) {
            $this->saveTargetPath(
                session: $request->getSession(),
                firewallName: $this->security->getFirewallConfig($request)->getName(),
                uri: $request->getRequestUri(),
            );
        }

        return new RedirectResponse($this->urlGenerator->generate('app_dev_insecure_access_denied'));
    }
}
