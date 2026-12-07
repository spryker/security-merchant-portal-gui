<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SecurityMerchantPortalGui\Communication\Limiter;

use Generated\Shared\Transfer\SecurityCheckAttemptContextTransfer;
use Spryker\Zed\SecurityMerchantPortalGui\Dependency\Client\SecurityMerchantPortalGuiToSecurityBlockerClientInterface;
use Spryker\Zed\SecurityMerchantPortalGui\SecurityMerchantPortalGuiConfig;

class PasswordResetRequestLimiter implements PasswordResetRequestLimiterInterface
{
    protected const string SECURITY_CHECK_TYPE = 'user:password_reset_request';

    protected const string IDENTIFIER_HASH_ALGORITHM = 'sha256';

    public function __construct(
        protected SecurityMerchantPortalGuiToSecurityBlockerClientInterface $securityBlockerClient,
        protected SecurityMerchantPortalGuiConfig $securityMerchantPortalGuiConfig,
    ) {
    }

    public function reserveRequest(string $email): bool
    {
        $limit = $this->securityMerchantPortalGuiConfig->getPasswordResetRequestAttemptLimit();

        if (!$this->securityMerchantPortalGuiConfig->isMerchantPortalSecurityBlockerEnabled() || $limit <= 0) {
            return true;
        }

        $securityCheckAttemptContextTransfer = (new SecurityCheckAttemptContextTransfer())
            ->setType(static::SECURITY_CHECK_TYPE)
            ->setIdentifier(hash(static::IDENTIFIER_HASH_ALGORITHM, mb_strtolower(trim($email))))
            ->setTtl($this->securityMerchantPortalGuiConfig->getPasswordResetRequestAttemptLimitTtl());

        return $this->securityBlockerClient
            ->incrementAttemptCount($securityCheckAttemptContextTransfer)
            ->getNumberOfAttemptsOrFail() <= $limit;
    }
}
