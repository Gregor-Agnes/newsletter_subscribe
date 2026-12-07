<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Domain\Model;

use TYPO3\CMS\Extbase\Annotation\Validate;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Class Subscription
 *
 * @package Zwo3\NewsletterSubscribe\Domain\Model
 */
class Subscription extends AbstractEntity
{
    protected string $name = '';

    protected string $firstName = '';

    protected string $lastName = '';

    #[Validate(['validator' => 'RegularExpression', 'options' => ['regularExpression' => '/^[mfv ]$/']])]
    protected string $gender = '';

    protected string $title = '';

    protected string $company = '';

    #[Validate(['validator' => 'EmailAddress'])]
    #[Validate(['validator' => 'NotEmpty'])]
    protected string $email = '';

    #[Validate(['validator' => 'Boolean', 'options' => ['is' => true]])]
    protected bool $dataProtectionAccepted = false;

    #[Validate(['validator' => 'Boolean'])]
    protected bool $moduleSysDmailHtml = false;

    protected ?string $subscriptionHash = null;

    protected bool $moduleSysDmailNewsletter = false;

    protected bool $hidden = false;

    protected int $crdate = 0;

    protected int $lastHit = 0;

    protected int $hitNumber = 0;

    protected string $salutation = '';

    public function getCrdate(): int
    {
        return $this->crdate;
    }

    public function setCrdate(int $crdate): void
    {
        $this->crdate = $crdate;
    }

    public function isModuleSysDmailHtml(): bool
    {
        return $this->moduleSysDmailHtml;
    }

    public function setModuleSysDmailHtml(bool $moduleSysDmailHtml): void
    {
        $this->moduleSysDmailHtml = $moduleSysDmailHtml;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getCompany(): string
    {
        return $this->company;
    }

    public function setCompany(string $company): void
    {
        $this->company = $company;
    }

    public function isHidden(): bool
    {
        return $this->hidden;
    }

    public function setHidden(bool $hidden): void
    {
        $this->hidden = $hidden;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function isDataProtectionAccepted(): bool
    {
        return $this->dataProtectionAccepted;
    }

    public function setDataProtectionAccepted(bool $dataProtectionAccepted): void
    {
        $this->dataProtectionAccepted = $dataProtectionAccepted;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getSubscriptionHash(): ?string
    {
        return $this->subscriptionHash;
    }

    public function setSubscriptionHash(string $subscriptionHash): void
    {
        $this->subscriptionHash = $subscriptionHash;
    }

    public function isModuleSysDmailNewsletter(): bool
    {
        return $this->moduleSysDmailNewsletter;
    }

    public function setModuleSysDmailNewsletter(bool $moduleSysDmailNewsletter): void
    {
        $this->moduleSysDmailNewsletter = $moduleSysDmailNewsletter;
    }

    public function getLastHit(): int
    {
        return $this->lastHit;
    }

    public function setLastHit(int $lastHit): void
    {
        $this->lastHit = $lastHit;
    }

    public function getHitNumber(): int
    {
        return $this->hitNumber;
    }

    public function setHitNumber(int $hitNumber): void
    {
        $this->hitNumber = $hitNumber;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function setGender(string $gender): void
    {
        $this->gender = $gender;
    }

    public function getSalutation(): string
    {
        return $this->salutation;
    }

    public function setSalutation(string $salutation): void
    {
        $this->salutation = $salutation;
    }
}
