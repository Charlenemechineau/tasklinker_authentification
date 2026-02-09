<?php

namespace App\Security;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

//permet de gérer l'authentification de l'utilisateur lors de la connexion//
class LoginFormAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;
    //permet de définir la route de connexion pour rediriger l'utilisateur vers le formulaire de connexion si il n'est pas authentifié//
    public const LOGIN_ROUTE = 'app_login';

    //permet de rediriger l'utilisateur vers la page d'accueil après une connexion réussie//
    public function __construct(private UrlGeneratorInterface $urlGenerator)
    {
    }
    //permet de gérer l'authentification de l'utilisateur lors de la connexion//
    public function authenticate(Request $request): Passport
    {
        $email = $request->request->get('email', '');// permet de récupérer l'email entré par l'utilisateur dans le formulaire de connexion//

        $request->getSession()->set(Security::LAST_USERNAME, $email);// permet de stocker l'email dans la session pour pouvoir le réafficher dans le formulaire de connexion en cas d'erreur d'authentification//

        return new Passport(
            new UserBadge($email),
            new PasswordCredentials($request->request->get('password', '')),
            [
                new CsrfTokenBadge('authenticate', $request->request->get('_csrf_token')),
                new RememberMeBadge(),
            ]
        );
    }

    //permet de rediriger l'utilisateur vers la page d'accueil après une connexion réussie//
    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
            return new RedirectResponse($targetPath);
        }

        // Redirection après connexion
        return new RedirectResponse($this->urlGenerator->generate('app_projets'));
    }

    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }
}
