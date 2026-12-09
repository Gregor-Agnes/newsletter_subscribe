<?php

declare(strict_types=1);

namespace Zwo3\NewsletterSubscribe\Tests\Unit\Utility;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;
use Zwo3\NewsletterSubscribe\Utility\TypoScript;

final class TypoScriptTest extends UnitTestCase
{
    private TypoScript $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = new TypoScript();
    }

    #[Test]
    public function overrideFillsEmptyFlexformValueFromTypoScript(): void
    {
        $base = [
            'senderEmail' => '',
            'senderName' => 'Flexform Sender',
            'settings' => [
                'overrideFlexformSettingsIfEmpty' => 'senderEmail,senderName',
                'senderEmail' => 'ts@example.org',
                'senderName' => 'TypoScript Sender',
            ],
        ];

        $result = $this->subject->override($base, $base);

        self::assertSame('ts@example.org', $result['senderEmail']);
    }

    #[Test]
    public function overrideDoesNotTouchNonEmptyFlexformValue(): void
    {
        $base = [
            'senderName' => 'Flexform Sender',
            'settings' => [
                'overrideFlexformSettingsIfEmpty' => 'senderName',
                'senderName' => 'TypoScript Sender',
            ],
        ];

        $result = $this->subject->override($base, $base);

        self::assertSame('Flexform Sender', $result['senderName']);
    }

    #[Test]
    public function overrideSupportsMultiLevelFieldNames(): void
    {
        $base = [
            'salutation' => [
                'de' => [
                    'default' => '',
                ],
            ],
            'settings' => [
                'overrideFlexformSettingsIfEmpty' => 'salutation.de.default',
                'salutation' => [
                    'de' => [
                        'default' => 'Liebe(r) Leser(in)',
                    ],
                ],
            ],
        ];

        $result = $this->subject->override($base, $base);

        self::assertSame('Liebe(r) Leser(in)', $result['salutation']['de']['default']);
    }

    #[Test]
    public function overrideLeavesFieldUntouchedWhenNotListedForOverride(): void
    {
        $base = [
            'adminEmail' => '',
            'settings' => [
                'overrideFlexformSettingsIfEmpty' => 'senderEmail',
                'adminEmail' => 'admin@example.org',
            ],
        ];

        $result = $this->subject->override($base, $base);

        self::assertSame('', $result['adminEmail']);
    }
}
