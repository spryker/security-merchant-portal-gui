<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityMerchantPortalGui\Communication\Form;

use Codeception\Test\Unit;
use Spryker\Zed\SecurityMerchantPortalGui\Communication\Form\MerchantResetPasswordRequestForm;
use Spryker\Zed\SecurityMerchantPortalGui\SecurityMerchantPortalGuiDependencyProvider;
use Spryker\Zed\SecurityMerchantPortalGuiExtension\Dependency\Plugin\MerchantPortalPasswordResetRequestFormExpanderPluginInterface;
use SprykerTest\Zed\SecurityMerchantPortalGui\SecurityMerchantPortalGuiCommunicationTester;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Forms;
use Symfony\Component\Validator\Validation;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityMerchantPortalGui
 * @group Communication
 * @group Form
 * @group MerchantResetPasswordRequestFormTest
 * Add your own group annotations below this line
 */
class MerchantResetPasswordRequestFormTest extends Unit
{
    protected const string FIELD_CAPTCHA = 'captcha';

    protected SecurityMerchantPortalGuiCommunicationTester $tester;

    public function testBuildFormAddsFieldOfMerchantPortalPasswordResetRequestFormExpanderPluginBeforeSubmitField(): void
    {
        // Arrange
        $this->tester->setDependency(SecurityMerchantPortalGuiDependencyProvider::PLUGINS_MERCHANT_PORTAL_PASSWORD_RESET_REQUEST_FORM_EXPANDER, [
            $this->createCaptchaFieldExpanderPlugin(),
        ]);

        // Act
        $form = $this->createMerchantResetPasswordRequestForm();

        // Assert
        $this->assertSame(
            [MerchantResetPasswordRequestForm::FIELD_EMAIL, static::FIELD_CAPTCHA, MerchantResetPasswordRequestForm::FIELD_SUBMIT],
            array_keys($form->all()),
        );
    }

    public function testBuildFormKeepsFieldsWhenNoMerchantPortalPasswordResetRequestFormExpanderPluginIsRegistered(): void
    {
        // Arrange
        $this->tester->setDependency(SecurityMerchantPortalGuiDependencyProvider::PLUGINS_MERCHANT_PORTAL_PASSWORD_RESET_REQUEST_FORM_EXPANDER, []);

        // Act
        $form = $this->createMerchantResetPasswordRequestForm();

        // Assert
        $this->assertSame(
            [MerchantResetPasswordRequestForm::FIELD_EMAIL, MerchantResetPasswordRequestForm::FIELD_SUBMIT],
            array_keys($form->all()),
        );
    }

    /**
     * @return \Symfony\Component\Form\FormInterface<mixed>
     */
    protected function createMerchantResetPasswordRequestForm(): FormInterface
    {
        $merchantResetPasswordRequestFormMock = $this->getMockBuilder(MerchantResetPasswordRequestForm::class)
            ->onlyMethods(['getFactory'])
            ->getMock();
        $merchantResetPasswordRequestFormMock->method('getFactory')->willReturn($this->tester->getFactory());

        return Forms::createFormFactoryBuilder()
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType($merchantResetPasswordRequestFormMock)
            ->getFormFactory()
            ->create($merchantResetPasswordRequestFormMock::class);
    }

    protected function createCaptchaFieldExpanderPlugin(): MerchantPortalPasswordResetRequestFormExpanderPluginInterface
    {
        $merchantPortalPasswordResetRequestFormExpanderPluginMock = $this->createMock(MerchantPortalPasswordResetRequestFormExpanderPluginInterface::class);
        $merchantPortalPasswordResetRequestFormExpanderPluginMock->expects($this->once())
            ->method('expand')
            ->willReturnCallback(function (FormBuilderInterface $builder): FormBuilderInterface {
                return $builder->add(static::FIELD_CAPTCHA, TextType::class);
            });

        return $merchantPortalPasswordResetRequestFormExpanderPluginMock;
    }
}
