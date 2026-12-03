<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SecurityMerchantPortalGui\Communication\Canceller;

use Spryker\Zed\SecurityMerchantPortalGui\Dependency\Client\SecurityMerchantPortalGuiToSessionClientInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class PendingMultiFactorAuthCanceller implements PendingMultiFactorAuthCancellerInterface
{
    /**
     * @uses \Spryker\Zed\SecurityMerchantPortalGui\Communication\Authenticator\MerchantLoginFormAuthenticator::ACCESS_MODE_PRE_AUTH
     */
    protected const string ACCESS_MODE_PRE_AUTH = 'ACCESS_MODE_PRE_AUTH';

    /**
     * @uses \Spryker\Zed\SecurityMerchantPortalGui\Communication\Plugin\Security\Handler\MerchantUserAuthenticationSuccessHandler::MULTI_FACTOR_AUTH_LOGIN_USER_EMAIL_SESSION_KEY
     */
    protected const string MULTI_FACTOR_AUTH_LOGIN_USER_EMAIL_SESSION_KEY = '_multi_factor_auth_login_user_email';

    public function __construct(
        protected TokenStorageInterface $tokenStorage,
        protected SecurityMerchantPortalGuiToSessionClientInterface $sessionClient,
    ) {
    }

    public function cancelPendingMultiFactorAuth(): void
    {
        $this->sessionClient->remove(static::MULTI_FACTOR_AUTH_LOGIN_USER_EMAIL_SESSION_KEY);

        $token = $this->tokenStorage->getToken();

        if ($token === null || !in_array(static::ACCESS_MODE_PRE_AUTH, $token->getRoleNames(), true)) {
            return;
        }

        $this->tokenStorage->setToken(null);
    }
}
