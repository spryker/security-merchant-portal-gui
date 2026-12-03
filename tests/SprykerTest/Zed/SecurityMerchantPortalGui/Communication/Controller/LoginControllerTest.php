<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityMerchantPortalGui\Communication\Controller;

use Codeception\Test\Unit;
use Spryker\Zed\SecurityMerchantPortalGui\Communication\Canceller\PendingMultiFactorAuthCanceller;
use Spryker\Zed\SecurityMerchantPortalGui\Communication\Controller\LoginController;
use Spryker\Zed\SecurityMerchantPortalGui\Communication\SecurityMerchantPortalGuiCommunicationFactory;
use Spryker\Zed\SecurityMerchantPortalGui\Dependency\Client\SecurityMerchantPortalGuiToSessionClientInterface;
use Spryker\Zed\SecurityMerchantPortalGui\Dependency\Facade\SecurityMerchantPortalGuiToSecurityFacadeInterface;
use Spryker\Zed\SecurityMerchantPortalGui\SecurityMerchantPortalGuiConfig;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorage;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityMerchantPortalGui
 * @group Communication
 * @group Controller
 * @group LoginControllerTest
 * Add your own group annotations below this line
 */
class LoginControllerTest extends Unit
{
    protected const string ACCESS_MODE_PRE_AUTH = 'ACCESS_MODE_PRE_AUTH';

    protected const string ROLE_MERCHANT_USER = 'ROLE_MERCHANT_USER';

    protected const string MULTI_FACTOR_AUTH_LOGIN_USER_EMAIL_SESSION_KEY = '_multi_factor_auth_login_user_email';

    protected const string URL_HOME = '/dashboard-merchant-portal-gui/dashboard';

    public function testIndexActionRendersLoginFormAndCancelsPendingMultiFactorAuth(): void
    {
        // Arrange
        $tokenStorage = new TokenStorage();
        $tokenStorage->setToken($this->createTokenMock([static::ACCESS_MODE_PRE_AUTH]));
        $sessionClientMock = $this->createSessionClientMock();
        $sessionClientMock->expects($this->once())
            ->method('remove')
            ->with(static::MULTI_FACTOR_AUTH_LOGIN_USER_EMAIL_SESSION_KEY);
        $loginController = $this->createLoginControllerMock($tokenStorage, true, $sessionClientMock);

        // Act
        $response = $loginController->indexAction(new Request());

        // Assert
        $this->assertIsArray($response);
        $this->assertArrayHasKey('form', $response);
        $this->assertNull($tokenStorage->getToken());
    }

    public function testIndexActionRedirectsFullyAuthenticatedUserToHome(): void
    {
        // Arrange
        $tokenStorage = new TokenStorage();
        $token = $this->createTokenMock([static::ROLE_MERCHANT_USER]);
        $tokenStorage->setToken($token);
        $loginController = $this->createLoginControllerMock($tokenStorage, true);

        // Act
        $response = $loginController->indexAction(new Request());

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame(static::URL_HOME, $response->getTargetUrl());
        $this->assertSame($token, $tokenStorage->getToken());
    }

    public function testIndexActionRendersLoginFormForAnonymousUser(): void
    {
        // Arrange
        $loginController = $this->createLoginControllerMock(new TokenStorage(), false);

        // Act
        $response = $loginController->indexAction(new Request());

        // Assert
        $this->assertIsArray($response);
        $this->assertArrayHasKey('form', $response);
    }

    protected function createLoginControllerMock(
        TokenStorageInterface $tokenStorage,
        bool $isUserLoggedIn,
        ?SecurityMerchantPortalGuiToSessionClientInterface $sessionClient = null,
    ): LoginController {
        $loginControllerMock = $this->getMockBuilder(LoginController::class)
            ->onlyMethods(['getFactory', 'redirectResponse'])
            ->getMock();
        $loginControllerMock->method('getFactory')
            ->willReturn($this->createFactoryMock($tokenStorage, $isUserLoggedIn, $sessionClient ?? $this->createSessionClientMock()));
        $loginControllerMock->method('redirectResponse')
            ->willReturnCallback(fn (string $url): RedirectResponse => new RedirectResponse($url));

        return $loginControllerMock;
    }

    protected function createFactoryMock(
        TokenStorageInterface $tokenStorage,
        bool $isUserLoggedIn,
        SecurityMerchantPortalGuiToSessionClientInterface $sessionClient,
    ): SecurityMerchantPortalGuiCommunicationFactory {
        $securityFacadeMock = $this->createMock(SecurityMerchantPortalGuiToSecurityFacadeInterface::class);
        $securityFacadeMock->method('isUserLoggedIn')
            ->willReturnCallback(fn (): bool => $isUserLoggedIn && $tokenStorage->getToken() !== null);

        $configMock = $this->createMock(SecurityMerchantPortalGuiConfig::class);
        $configMock->method('getDefaultTargetPath')->willReturn(static::URL_HOME);

        $formMock = $this->createMock(FormInterface::class);
        $formMock->method('handleRequest')->willReturn($formMock);
        $formMock->method('createView')->willReturn(new FormView());

        $factoryMock = $this->createMock(SecurityMerchantPortalGuiCommunicationFactory::class);
        $factoryMock->method('createPendingMultiFactorAuthCanceller')
            ->willReturn(new PendingMultiFactorAuthCanceller($tokenStorage, $sessionClient));
        $factoryMock->method('getSecurityFacade')->willReturn($securityFacadeMock);
        $factoryMock->method('getConfig')->willReturn($configMock);
        $factoryMock->method('createLoginForm')->willReturn($formMock);
        $factoryMock->method('getMerchantPortalAuthenticationLinkPlugins')->willReturn([]);

        return $factoryMock;
    }

    protected function createSessionClientMock(): SecurityMerchantPortalGuiToSessionClientInterface
    {
        return $this->createMock(SecurityMerchantPortalGuiToSessionClientInterface::class);
    }

    /**
     * @param list<string> $roleNames
     */
    protected function createTokenMock(array $roleNames): TokenInterface
    {
        $tokenMock = $this->createMock(TokenInterface::class);
        $tokenMock->method('getRoleNames')->willReturn($roleNames);

        return $tokenMock;
    }
}
