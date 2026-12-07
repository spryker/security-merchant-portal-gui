<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityMerchantPortalGui\Communication;

use Codeception\Test\Unit;
use Spryker\Zed\SecurityMerchantPortalGui\SecurityMerchantPortalGuiConfig;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityMerchantPortalGui
 * @group Communication
 * @group SecurityMerchantPortalGuiConfigTest
 * Add your own group annotations below this line
 */
class SecurityMerchantPortalGuiConfigTest extends Unit
{
    protected const string CONFIGURATION_KEY_NUMBER_OF_REQUESTS = 'security:password_reset:user:number_of_requests';

    protected const string CONFIGURATION_KEY_COUNTING_WINDOW = 'security:password_reset:user:counting_window';

    protected const string CONFIGURED_NUMBER_OF_REQUESTS = '5';

    protected const string CONFIGURED_COUNTING_WINDOW_MINUTES = '20';

    protected const int DEFAULT_NUMBER_OF_REQUESTS = 3;

    protected const int DEFAULT_COUNTING_WINDOW_SECONDS = 900;

    protected const int CONFIGURED_COUNTING_WINDOW_SECONDS = 1200;

    public function testGetPasswordResetRequestAttemptLimitReturnsBackOfficeSettingValue(): void
    {
        // Arrange
        $securityMerchantPortalGuiConfig = $this->createSecurityMerchantPortalGuiConfig([static::CONFIGURATION_KEY_NUMBER_OF_REQUESTS => static::CONFIGURED_NUMBER_OF_REQUESTS]);

        // Act
        $passwordResetRequestAttemptLimit = $securityMerchantPortalGuiConfig->getPasswordResetRequestAttemptLimit();

        // Assert
        $this->assertSame((int)static::CONFIGURED_NUMBER_OF_REQUESTS, $passwordResetRequestAttemptLimit);
    }

    public function testGetPasswordResetRequestAttemptLimitReturnsDefaultWhenBackOfficeSettingHasNoValue(): void
    {
        // Arrange
        $securityMerchantPortalGuiConfig = $this->createSecurityMerchantPortalGuiConfig([]);

        // Act
        $passwordResetRequestAttemptLimit = $securityMerchantPortalGuiConfig->getPasswordResetRequestAttemptLimit();

        // Assert
        $this->assertSame(static::DEFAULT_NUMBER_OF_REQUESTS, $passwordResetRequestAttemptLimit);
    }

    public function testGetPasswordResetRequestAttemptLimitTtlReturnsBackOfficeSettingValueInSeconds(): void
    {
        // Arrange
        $securityMerchantPortalGuiConfig = $this->createSecurityMerchantPortalGuiConfig([static::CONFIGURATION_KEY_COUNTING_WINDOW => static::CONFIGURED_COUNTING_WINDOW_MINUTES]);

        // Act
        $passwordResetRequestAttemptLimitTtl = $securityMerchantPortalGuiConfig->getPasswordResetRequestAttemptLimitTtl();

        // Assert
        $this->assertSame(static::CONFIGURED_COUNTING_WINDOW_SECONDS, $passwordResetRequestAttemptLimitTtl);
    }

    public function testGetPasswordResetRequestAttemptLimitTtlReturnsDefaultWhenBackOfficeSettingHasNoValue(): void
    {
        // Arrange
        $securityMerchantPortalGuiConfig = $this->createSecurityMerchantPortalGuiConfig([]);

        // Act
        $passwordResetRequestAttemptLimitTtl = $securityMerchantPortalGuiConfig->getPasswordResetRequestAttemptLimitTtl();

        // Assert
        $this->assertSame(static::DEFAULT_COUNTING_WINDOW_SECONDS, $passwordResetRequestAttemptLimitTtl);
    }

    /**
     * @param array<string, string> $settingValues
     */
    protected function createSecurityMerchantPortalGuiConfig(array $settingValues): SecurityMerchantPortalGuiConfig
    {
        return new class ($settingValues) extends SecurityMerchantPortalGuiConfig {
            /**
             * @param array<string, string> $settingValues
             */
            public function __construct(protected array $settingValues)
            {
            }

            /**
             * @param array<\Generated\Shared\Transfer\ConfigurationScopeTransfer> $configurationScopes
             */
            protected function getModuleConfig(string $key, mixed $default = null, array $configurationScopes = []): mixed
            {
                return $this->settingValues[$key] ?? $default;
            }
        };
    }
}
